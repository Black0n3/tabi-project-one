<?php

namespace App\Http\Controllers;

use App\Enums\UnitStatus;
use App\Models\Building;
use App\Models\Floor;
use App\Models\Room;
use App\Models\Unit;
use App\Support\PortalProject;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Intervention\Image\ImageManager;

/**
 * Javna stranica projekta. Sadržaj, stanovi, pročelja i tlocrti dolaze iz centralnog
 * portala (ili, bez njega, iz config/project.php i vlastite baze) -- ovdje se
 * pripremaju kao JSON za interaktivni odabir stanova.
 */
class ProjectController extends Controller
{
    public function __invoke(Request $request, PortalProject $portal): View
    {
        [$units, $facades] = $this->projectData($portal);
        $shared = $units->firstWhere('code', $request->query('stan'));

        return view('project.home', [
            'share' => $shared ? $this->sharePayload($shared) : null,
            'units' => $units,
            'facades' => $facades,
            'levels' => $this->levelsSummary($units),
            'counts' => collect(UnitStatus::cases())->mapWithKeys(fn (UnitStatus $s) => [$s->value => $units->where('status', $s->value)->count()]),
        ]);
    }

    /**
     * Slika koja se uz poveznicu na stan prikazuje u porukama i na mrežama: prvi prikaz
     * interijera, inače naslovnica. JPEG u omjeru 1,91:1 jer WebP ne čitaju sve aplikacije.
     */
    public function preview(PortalProject $portal, string $code): Response|RedirectResponse
    {
        [$units] = $this->projectData($portal);
        $unit = $units->firstWhere('code', $code);

        abort_unless($unit, 404);

        $source = $this->previewSource($unit);
        $local = public_path(Str::before(Str::after($source, asset('/')), '?'));
        $contents = File::isFile($local) ? File::get($local) : $this->download($source);

        if ($contents === null) {
            return redirect()->away($source);
        }

        return response((string) ImageManager::gd()->read($contents)->cover(1200, 630)->toJpeg(80), 200, [
            'Content-Type' => 'image/jpeg',
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }

    /**
     * Stanovi i pročelja; sadržaj s portala (ako je postavljen) zamjenjuje onaj iz configa.
     *
     * @return array{0: Collection<int, array<string, mixed>>, 1: Collection<int, array<string, mixed>>}
     */
    protected function projectData(PortalProject $portal): array
    {
        $project = $portal->data();

        if ($project) {
            config(['project' => $portal->content($project, config('project'))]);
        }

        [$units, $facades] = $project
            ? [$portal->units($project), $portal->facades($project)]
            : $this->localData();

        $units = $units->map(fn (array $unit) => [
            ...$unit,
            'interiors' => $unit['interiors'] ?? $this->interiorsPayload($unit['code']),
            'url' => route('units.show', $unit['code']),
        ]);

        return [$units, $facades];
    }

    /**
     * Podaci za pregled poveznice na jedan stan. Bez cijene i statusa, jer aplikacije
     * pregled dugo pamte.
     *
     * @param  array<string, mixed>  $unit
     * @return array{title: string, description: string, image: string, url: string}
     */
    protected function sharePayload(array $unit): array
    {
        $area = fn (float $value): string => number_format($value, 2, ',', '.').' m²';

        return [
            'title' => 'Stan '.$unit['code'].' — '.config('project.name'),
            'description' => collect([
                trim($unit['roomLabel'].' stan').', '.$area($unit['area']),
                $unit['outdoor'] > 0 ? '+ '.$area($unit['outdoor']).' vani' : null,
                '· '.$unit['floor'].', '.$unit['building'],
            ])->filter()->implode(' '),
            // Nova slika mora dobiti novu adresu, inače aplikacije prikazuju staru.
            'image' => route('units.preview', ['code' => $unit['code'], 'v' => substr(md5($this->previewSource($unit)), 0, 8)]),
            'url' => $unit['url'],
        ];
    }

    /**
     * @param  array<string, mixed>  $unit
     */
    protected function previewSource(array $unit): string
    {
        return $unit['interiors'][0]['src'] ?? asset(config('project.hero.image'));
    }

    protected function download(string $url): ?string
    {
        try {
            $response = Http::connectTimeout(3)->timeout(8)->get($url);
        } catch (ConnectionException) {
            return null;
        }

        return $response->successful() ? $response->body() : null;
    }

    /**
     * Stanovi i pročelja iz vlastite baze, kad portal nije postavljen.
     *
     * @return array{0: Collection<int, array<string, mixed>>, 1: Collection<int, array<string, mixed>>}
     */
    protected function localData(): array
    {
        $buildings = Building::query()
            ->with(['floors.units.rooms'])
            ->orderBy('name')
            ->get();

        $units = $buildings
            ->flatMap(fn (Building $building) => $building->floors->flatMap(
                fn (Floor $floor) => $floor->units->map(fn (Unit $unit) => $this->unitPayload($unit, $building, $floor))
            ))
            ->values();

        return [$units, $this->facadesPayload($buildings)];
    }

    /**
     * @return array<string, mixed>
     */
    protected function unitPayload(Unit $unit, Building $building, Floor $floor): array
    {
        $rooms = $unit->rooms->sortBy('id');

        return [
            'id' => $unit->id,
            'code' => $unit->code,
            'building' => $building->name,
            'buildingId' => $building->id,
            'floor' => $floor->label,
            'floorOrder' => $floor->order,
            'rooms' => $unit->room_count,
            'roomLabel' => $unit->roomLabel(),
            'area' => (float) $unit->area_m2,
            'outdoor' => round($unit->outdoorArea(), 2),
            'yard' => $unit->yard_area_m2 !== null ? (float) $unit->yard_area_m2 : null,
            'sheet' => route('units.sheet', $unit),
            'price' => $unit->price !== null ? (float) $unit->price : null,
            'status' => $unit->status->value,
            'statusLabel' => $unit->status->label(),
            'description' => $unit->description,
            'plan' => $unit->floor_plan_image ? $this->imageUrl($unit->floor_plan_image) : null,
            // 3D prikazi unose se samo na portalu.
            'tour' => null,
            'interior' => $rooms->where('is_outdoor', false)->map(fn (Room $room) => [
                'id' => $room->id,
                'name' => $room->name,
                'area' => $room->area_m2 !== null ? (float) $room->area_m2 : null,
            ])->values(),
            'exterior' => $rooms->where('is_outdoor', true)->map(fn (Room $room) => [
                'name' => $room->name,
                'area' => $room->area_m2 !== null ? (float) $room->area_m2 : null,
            ])->values(),
        ];
    }

    /**
     * Prostorni prikazi interijera stana, poredani po prostorijama kako su navedene u configu.
     *
     * @return list<array{src: string, thumb: string, caption: string}>
     */
    protected function interiorsPayload(string $code): array
    {
        $folder = config('project.interiors.path').'/'.$code;
        $rooms = config('project.interiors.rooms');
        $order = array_flip(array_keys($rooms));

        return collect(File::glob(public_path($folder.'/*.webp')))
            ->map(fn (string $file) => basename($file))
            ->sortBy(fn (string $name) => sprintf('%02d-%s', $order[Str::before($name, '-')] ?? 99, $name))
            ->map(fn (string $name) => [
                'src' => asset($folder.'/'.$name),
                'thumb' => asset($folder.'/thumbs/'.$name),
                'caption' => $rooms[Str::before($name, '-')] ?? 'Interijer',
            ])
            ->values()
            ->all();
    }

    /**
     * Adresa slike s javnog diska s vremenom zadnje izmjene: preglednici slike čuvaju
     * dugo, pa zamijenjena slika pod istim imenom mora dobiti novu adresu.
     */
    protected function imageUrl(string $path): string
    {
        $disk = Storage::disk('public');

        return $disk->url($path).($disk->exists($path) ? '?v='.$disk->lastModified($path) : '');
    }

    /**
     * Fasade s poligonima katova; svaki kat zna koji su stanovi na njemu.
     */
    protected function facadesPayload(Collection $buildings): Collection
    {
        return $buildings
            ->filter(fn (Building $building) => $building->facade_image)
            ->map(fn (Building $building) => [
                'id' => $building->id,
                'name' => $building->name,
                'image' => $this->imageUrl($building->facade_image),
                'floors' => $building->floors
                    ->filter(fn (Floor $floor) => ! empty($floor->polygon))
                    ->map(fn (Floor $floor) => [
                        'id' => $floor->id,
                        'label' => $floor->label,
                        'order' => $floor->order,
                        'points' => $floor->polygon,
                        'units' => $floor->units->pluck('code')->values(),
                    ])->values(),
            ])->values();
    }

    /**
     * Sažetak po etažama ("Prizemlje: 2 stana, 64 m², do 27 m² vanjskog prostora").
     */
    protected function levelsSummary(Collection $units): Collection
    {
        return $units
            ->groupBy('floorOrder')
            ->sortKeys()
            ->map(fn (Collection $group, $order) => [
                'order' => (int) $order,
                'label' => $group->first()['floor'],
                'count' => $group->count(),
                'roomLabel' => $group->pluck('roomLabel')->filter()->unique()->implode(' / '),
                'area' => $group->min('area') === $group->max('area')
                    ? $group->min('area')
                    : [$group->min('area'), $group->max('area')],
                'outdoor' => $group->max('outdoor'),
                'available' => $group->where('status', UnitStatus::Dostupno->value)->count(),
            ])->values();
    }
}
