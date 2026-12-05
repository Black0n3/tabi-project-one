<?php

namespace App\Support;

use App\Enums\UnitStatus;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Ovaj projekt u centralnom portalu (javni API, v1). Kad je portal postavljen
 * (PORTAL_URL), sadržaj stranice, stanovi, statusi, cijene, tlocrti i PDF dolaze
 * odande, a upiti se šalju tamo. Bez njega stranica radi iz configa i vlastite baze.
 *
 * Ako portal ne odgovara, prikazuje se zadnji uspješno dohvaćeni odgovor.
 */
class PortalProject
{
    private const FRESH_SECONDS = 60;

    private const CACHE_KEY = 'portal.project';

    private const LAST_GOOD_KEY = 'portal.project.last';

    public function enabled(): bool
    {
        return filled(config('project.portal.url'));
    }

    /**
     * @return ?array<string, mixed> podaci projekta, ili null ako portal nije postavljen
     *                               ili još nikad nije odgovorio
     */
    public function data(): ?array
    {
        if (! $this->enabled()) {
            return null;
        }

        // Omotano u polje da se i neuspjeh zapamti, pa se portal koji ne radi ne zove pri svakom posjetu.
        return Cache::remember(self::CACHE_KEY, self::FRESH_SECONDS, fn () => ['project' => $this->fetch() ?? Cache::get(self::LAST_GOOD_KEY)])['project'];
    }

    /**
     * Sadržaj stranice (config/project.php) s onim što je uređeno na portalu. Dok na
     * portalu za projekt nema spremljenih tekstova, vrijedi config.
     *
     * @param  array<string, mixed>  $project
     * @param  array<string, mixed>  $defaults
     * @return array<string, mixed>
     */
    public function content(array $project, array $defaults): array
    {
        $page = $project['page'] ?? null;

        if (! $page) {
            return $defaults;
        }

        $cover = $project['cover_image'] ?? $defaults['hero']['image'];
        $gallery = collect($project['gallery']);

        // Ključevi portalova sadržaja jednaki su onima u configu.
        $content = array_replace($defaults, Arr::only($page, array_keys($defaults)));

        $content['name'] = $project['name'];
        $content['address'] = $project['address'] ?? '';
        $content['map_query'] = $project['map_query'] ?: $content['address'];
        $content['meta_description'] = $project['description'] ?? '';
        $content['contact'] = $project['contact'];
        $content['gallery'] = $gallery->map(fn (array $image) => ['file' => $image['url'], 'caption' => $image['caption']])->all();
        $content['hero'] = [...$page['hero'], 'image' => $cover, 'slides' => $gallery->where('hero', true)->pluck('url')->values()->all()];
        $content['story']['image'] = $page['story']['image'] ?? $cover;
        $content['levels']['items'] = array_map(
            fn (array $level) => [...$level, 'image' => $level['image'] ?? $cover],
            $page['levels']['items']
        );

        return $content;
    }

    /**
     * Stanovi u obliku koji očekuje javna stranica. Prikazi interijera su null dok
     * se sadržaj ne uređuje na portalu, pa ih stranica uzima iz vlastitih mapa.
     *
     *
     * @param  array<string, mixed>  $project
     * @return Collection<int, array<string, mixed>>
     */
    public function units(array $project): Collection
    {
        $managed = ! empty($project['page']);

        return collect($project['buildings'])->flatMap(function (array $building) use ($managed) {
            $floors = collect($building['floors'])->keyBy('id');

            return collect($building['units'])
                ->filter(fn (array $unit) => $floors->has($unit['floor_id']))
                ->sortBy(fn (array $unit) => sprintf('%05d-%s', $floors[$unit['floor_id']]['order'], $unit['code']))
                ->map(function (array $unit) use ($building, $floors, $managed) {
                    $floor = $floors[$unit['floor_id']];
                    $rooms = collect($unit['rooms']);

                    return [
                        'id' => $unit['id'],
                        'code' => $unit['code'],
                        'building' => $building['name'],
                        'buildingId' => $building['id'],
                        'floor' => $floor['label'],
                        'floorOrder' => $floor['order'],
                        'rooms' => $unit['room_count'],
                        'roomLabel' => $unit['room_label'],
                        'area' => (float) $unit['area_m2'],
                        'outdoor' => (float) $unit['outdoor_area_m2'],
                        'yard' => $this->number($unit['yard_area_m2']),
                        'sheet' => $unit['presentation_url'],
                        'price' => $this->number($unit['price']),
                        'status' => $unit['status'],
                        'statusLabel' => UnitStatus::from($unit['status'])->label(),
                        'description' => $unit['description'],
                        'plan' => $unit['plan_image'],
                        'tour' => $unit['tour_url'] ?? null,
                        'interiors' => $managed ? array_map(
                            fn (array $image) => ['src' => $image['url'], 'thumb' => $image['thumb'], 'caption' => $image['caption']],
                            $unit['interiors'] ?? []
                        ) : null,
                        'interior' => $rooms->where('is_outdoor', false)->values()->map(fn (array $room, int $i) => [
                            'id' => $unit['id'].'-'.$i,
                            'name' => $room['name'],
                            'area' => $this->number($room['area_m2']),
                        ]),
                        'exterior' => $rooms->where('is_outdoor', true)->values()->map(fn (array $room) => [
                            'name' => $room['name'],
                            'area' => $this->number($room['area_m2']),
                        ]),
                    ];
                });
        })->values();
    }

    /**
     * Pročelja zgrada s poligonima katova; svaki kat zna koji su stanovi na njemu.
     *
     * @param  array<string, mixed>  $project
     * @return Collection<int, array<string, mixed>>
     */
    public function facades(array $project): Collection
    {
        return collect($project['buildings'])
            ->filter(fn (array $building) => $building['facade_image'])
            ->map(fn (array $building) => [
                'id' => $building['id'],
                'name' => $building['name'],
                'image' => $building['facade_image'],
                'floors' => collect($building['floors'])
                    ->filter(fn (array $floor) => ! empty($floor['polygon']))
                    ->sortBy('order')
                    ->map(fn (array $floor) => [
                        'id' => $floor['id'],
                        'label' => $floor['label'],
                        'order' => $floor['order'],
                        'points' => $floor['polygon'],
                        'units' => collect($building['units'])->where('floor_id', $floor['id'])->pluck('code')->sort()->values(),
                    ])->values(),
            ])->values();
    }

    /**
     * @param  array{name: string, email: string, phone: ?string, message: ?string, unit_code: ?string}  $inquiry
     * @return bool je li portal zaprimio upit
     */
    public function sendInquiry(array $inquiry): bool
    {
        if (! $this->enabled()) {
            return false;
        }

        try {
            $response = $this->request()->post($this->url('inquiries'), [...$inquiry, 'consent' => true]);
        } catch (ConnectionException $exception) {
            Log::warning('Portal ne prima upit.', ['error' => $exception->getMessage()]);

            return false;
        }

        if (! $response->successful()) {
            Log::warning('Portal nije prihvatio upit.', ['status' => $response->status()]);
        }

        return $response->successful();
    }

    /** JSON cijele brojeve vraća kao int; stranica svugdje računa s decimalnima. */
    private function number(int|float|null $value): ?float
    {
        return $value === null ? null : (float) $value;
    }

    /**
     * @return ?array<string, mixed>
     */
    private function fetch(): ?array
    {
        try {
            $response = $this->request()->get($this->url());
        } catch (ConnectionException $exception) {
            Log::warning('Portal nije dostupan.', ['error' => $exception->getMessage()]);

            return null;
        }

        $project = $response->successful() ? $response->json('data') : null;

        if (! is_array($project) || empty($project['buildings'])) {
            Log::warning('Portal nije vratio podatke projekta.', ['status' => $response->status()]);

            return null;
        }

        Cache::forever(self::LAST_GOOD_KEY, $project);

        return $project;
    }

    private function request(): PendingRequest
    {
        return Http::acceptJson()->asJson()->connectTimeout(3)->timeout(6);
    }

    private function url(string $path = ''): string
    {
        $project = rtrim((string) config('project.portal.url'), '/').'/api/v1/projects/'.config('project.portal.project');

        return $path === '' ? $project : $project.'/'.$path;
    }
}
