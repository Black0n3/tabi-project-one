<?php

namespace App\Support;

use App\Models\Building;
use App\Models\Room;
use App\Models\Unit;
use GdImage;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Podaci i slike za A4 PDF prezentaciju stana (položeno, tri stupca): pozicija stana
 * (ulično i dvorišno pročelje, situacija), tlocrt i tablica površina.
 *
 * Zone se ucrtavaju u same slike (GD), pa PDF ne ovisi o tome što sve dompdf zna iscrtati.
 */
class UnitSheet
{
    /** Terakota projekta (RGB) -- boja kojom se ističe stan. */
    private const ACCENT = [181, 80, 47];

    public function __construct(private Unit $unit)
    {
        $unit->loadMissing(['building', 'floor', 'rooms']);
    }

    public function filename(): string
    {
        return Str::slug($this->unit->building->name.' stan '.$this->unit->code).'.pdf';
    }

    /**
     * @return array{
     *     unit: Unit,
     *     rows: list<array{number: string, name: string, area: ?float}>,
     *     interior: float,
     *     exterior: float,
     *     yard: ?float,
     *     total: float,
     *     facade: ?array{src: string, width: float, height: float},
     *     yardFacade: ?array{src: string, width: float, height: float},
     *     site: ?array{src: string, width: float, height: float},
     *     siteHasYard: bool,
     *     plan: ?array{src: string, width: float, height: float}
     * }
     */
    public function data(): array
    {
        $exterior = round($this->unit->outdoorArea(), 2);
        $interior = (float) $this->unit->area_m2;
        $zones = config('project.sheet.site_plan.units.'.$this->unit->code);

        return [
            'unit' => $this->unit,
            'rows' => $this->rows(),
            'interior' => $interior,
            'exterior' => $exterior,
            'yard' => $this->unit->yard_area_m2 !== null ? (float) $this->unit->yard_area_m2 : null,
            'total' => round($interior + $exterior, 2),
            'facade' => $this->facade(),
            'yardFacade' => $this->yardFacade(),
            'site' => $zones ? $this->sitePlan($zones) : null,
            'siteHasYard' => isset($zones['yard']),
            'plan' => $this->plan(),
        ];
    }

    /**
     * Prostorije redom kojim su unesene (to su i brojevi na tlocrtu), terase na kraju
     * s oznakom T1, T2... iz naziva.
     *
     * @return list<array{number: string, name: string, area: ?float}>
     */
    private function rows(): array
    {
        $rooms = $this->unit->rooms->sortBy('id');

        $interior = $rooms->where('is_outdoor', false)->values()->map(fn (Room $room, int $i) => [
            'number' => str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT),
            'name' => $room->name,
            'area' => $room->area_m2 !== null ? (float) $room->area_m2 : null,
        ]);

        $exterior = $rooms->where('is_outdoor', true)->values()->map(function (Room $room, int $i) {
            $number = preg_match('/\bT\d+\b/u', $room->name, $match) ? $match[0] : 'T'.($i + 1);

            return [
                'number' => $number,
                'name' => trim((string) preg_replace('/\s*\bT\d+\b/u', '', $room->name)),
                'area' => $room->area_m2 !== null ? (float) $room->area_m2 : null,
            ];
        });

        return $interior->concat($exterior)->values()->all();
    }

    /**
     * Ulično pročelje: sve zgrade jedna do druge, kao na stranici, s istaknutom etažom
     * stana u njegovoj zgradi.
     *
     * @return ?array{src: string, width: float, height: float}
     */
    private function facade(): ?array
    {
        if (! $this->publicDiskPath($this->unit->building->facade_image)) {
            return null;
        }

        $parts = [];

        foreach (Building::query()->orderBy('name')->get() as $building) {
            $part = $this->load($this->publicDiskPath($building->facade_image), 700, 700);

            if (! $part) {
                continue;
            }

            if ($building->is($this->unit->building) && $this->unit->floor?->polygon) {
                $this->highlight($part, $this->unit->floor->polygon, opacity: 0.45, outline: 4);
            }

            $parts[] = $part;
        }

        return $parts ? $this->embed($this->sideBySide($parts), maxWidth: 201, maxHeight: 106) : null;
    }

    /**
     * Dvorišno pročelje (vizualizacija iz vrta) s istaknutom etažom stana.
     *
     * @return ?array{src: string, width: float, height: float}
     */
    private function yardFacade(): ?array
    {
        $zone = config('project.sheet.yard_facade.units.'.$this->unit->code);

        if (! $zone) {
            return null;
        }

        $image = $this->load(public_path(config('project.sheet.yard_facade.image')), 1100, 1100);

        if (! $image) {
            return null;
        }

        $this->highlight($image, $zone, opacity: 0.45, outline: 4);

        return $this->embed($image, maxWidth: 201, maxHeight: 113);
    }

    /**
     * @param  non-empty-list<GdImage>  $images
     */
    private function sideBySide(array $images): GdImage
    {
        $height = min(array_map('imagesy', $images));
        $widths = array_map(fn (GdImage $image) => (int) round(imagesx($image) * $height / imagesy($image)), $images);
        $canvas = imagecreatetruecolor(array_sum($widths), $height);
        $left = 0;

        foreach ($images as $i => $image) {
            imagecopyresampled($canvas, $image, $left, 0, 0, 0, $widths[$i], $height, imagesx($image), imagesy($image));
            $left += $widths[$i];
        }

        return $canvas;
    }

    /**
     * @param  array{house?: array<int, array<int, float>>, yard?: array<int, array<int, float>>, parking?: array<int, array<int, float>>}  $zones
     * @return ?array{src: string, width: float, height: float}
     */
    private function sitePlan(array $zones): ?array
    {
        $image = $this->load(public_path(config('project.sheet.site_plan.image')), 1100, 1100);

        if (! $image) {
            return null;
        }

        foreach (['house' => 0.7, 'yard' => 0.42, 'parking' => 0.22] as $zone => $opacity) {
            if (! empty($zones[$zone])) {
                $this->highlight($image, $zones[$zone], $opacity, outline: $zone === 'house' ? 3 : 0);
            }
        }

        return $this->embed($image, maxWidth: 201, maxHeight: 90);
    }

    /**
     * @return ?array{src: string, width: float, height: float}
     */
    private function plan(): ?array
    {
        $image = $this->load($this->publicDiskPath($this->unit->floor_plan_image), 1400, 1900);

        return $image ? $this->embed($image, maxWidth: 286, maxHeight: 506) : null;
    }

    private function publicDiskPath(?string $path): ?string
    {
        return $path && Storage::disk('public')->exists($path) ? Storage::disk('public')->path($path) : null;
    }

    /**
     * Učitava sliku (WebP, PNG, JPEG), po potrebi je smanjuje i polaže na bijelu podlogu.
     */
    private function load(?string $path, int $maxWidth, int $maxHeight): ?GdImage
    {
        if (! $path || ! is_file($path)) {
            return null;
        }

        $source = @imagecreatefromstring((string) file_get_contents($path));

        if (! $source) {
            return null;
        }

        $scale = min(1, $maxWidth / imagesx($source), $maxHeight / imagesy($source));
        $width = max(1, (int) round(imagesx($source) * $scale));
        $height = max(1, (int) round(imagesy($source) * $scale));

        $image = imagecreatetruecolor($width, $height);
        imagefill($image, 0, 0, (int) imagecolorallocate($image, 255, 255, 255));
        imagecopyresampled($image, $source, 0, 0, 0, 0, $width, $height, imagesx($source), imagesy($source));

        return $image;
    }

    /**
     * @param  array<int, array<int, float>>  $polygon  točke u % dimenzija slike
     */
    private function highlight(GdImage $image, array $polygon, float $opacity, int $outline = 0): void
    {
        if (count($polygon) < 3) {
            return;
        }

        $points = [];

        foreach ($polygon as [$x, $y]) {
            $points[] = (int) round($x / 100 * imagesx($image));
            $points[] = (int) round($y / 100 * imagesy($image));
        }

        imagealphablending($image, true);
        imagefilledpolygon($image, $points, (int) imagecolorallocatealpha($image, ...[...self::ACCENT, (int) round(127 * (1 - $opacity))]));

        if ($outline > 0) {
            imagesetthickness($image, $outline);
            imagepolygon($image, $points, (int) imagecolorallocate($image, ...self::ACCENT));
        }
    }

    /**
     * Slika kao data URI i njezina veličina u PDF-u (pt) unutar zadanog okvira.
     *
     * @return array{src: string, width: float, height: float}
     */
    private function embed(GdImage $image, float $maxWidth, float $maxHeight): array
    {
        ob_start();
        imagejpeg($image, null, 90);
        $jpeg = (string) ob_get_clean();

        $scale = min($maxWidth / imagesx($image), $maxHeight / imagesy($image));

        return [
            'src' => 'data:image/jpeg;base64,'.base64_encode($jpeg),
            'width' => round(imagesx($image) * $scale, 1),
            'height' => round(imagesy($image) * $scale, 1),
        ];
    }
}
