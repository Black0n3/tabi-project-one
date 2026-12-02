<?php

namespace Database\Seeders;

use App\Enums\BuildingType;
use App\Enums\UnitStatus;
use App\Enums\UnitType;
use App\Models\Building;
use App\Models\Unit;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Objekti, katovi, stanovi i prostorije projekta "Plješevička 11 · 13".
 *
 * Svi podaci (površine, prostorije, terase) preuzeti su iz idejnog rješenja
 * "Obiteljske zgrade P11 i P13" (A-Z Arhitektura, listopad 2023). Fasade, tlocrti i
 * poligoni zona (katovi na fasadi, stanovi na tlocrtu kata, prostorije u stanu) nalaze
 * se u database/seeders/data/pljesevicka/ -- poligoni su u % dimenzija pripadajuće slike.
 * Tekstovi i galerija javne stranice su u config/project.php.
 */
class ProjectSeeder extends Seeder
{
    protected string $dataDir;

    /** @var array{facades: array, plans: array} */
    protected array $polygons;

    /**
     * Etaže se ponavljaju u obje zgrade (A = Plješevička 11, B = Plješevička 13).
     *
     * @var array<string, array<string, mixed>>
     */
    protected array $levels = [
        'pri' => [
            'floor' => 'Prizemlje', 'order' => 0, 'number' => 1, 'facade' => 'Prizemlje',
            'area' => 64.39, 'yard' => 28.89, 'room_count' => 2,
            'description' => 'Stan u prizemlju s dnevnim boravkom, kuhinjom i blagovanjem u jednom prostoru, spavaćom sobom i kupaonicom. Iz dnevnog boravka izlazi se na terasu i u privatno dvorište.',
            'rooms' => [
                '1' => ['Ulaz', 4.66],
                '2' => ['Dnevni boravak + kuhinja + blagovanje', 34.78],
                '3' => ['Hodnik', 2.75],
                '4' => ['Kupaonica', 7.15],
                '5' => ['Spavaća soba', 13.35],
                '6' => ['Spremište', 1.70],
            ],
            'terraces' => [
                ['Terasa T1 (nenatkriveno, u vrtu)', 22.07],
                ['Terasa T2 (nenatkriveno, u vrtu)', 5.25],
            ],
        ],
        'k1' => [
            'floor' => '1. kat', 'order' => 1, 'number' => 2, 'facade' => 'I. kat',
            'area' => 97.46, 'yard' => 36.06, 'room_count' => 4,
            'description' => 'Četverosobni stan na 1. katu s dnevnim boravkom i kuhinjom, spavaćom sobom, dvjema dječjim sobama i dvjema kupaonicama. Uz stan idu natkrivena lođa, terasa i vrtna terasa, a vanjskim stubištem se silazi u dvorište.',
            'rooms' => [
                '1' => ['Hodnik', 9.94],
                '2' => ['Dnevni boravak + kuhinja', 39.10],
                '3' => ['Kupaonica 1', 4.32],
                '4' => ['Spremište', 1.67],
                '5' => ['Dječja soba 2', 10.67],
                '6' => ['Dječja soba 1', 10.67],
                '7' => ['Spavaća soba', 16.56],
                '8' => ['Kupaonica 2', 4.53],
            ],
            'terraces' => [
                ['Terasa T1 (natkriveno)', 17.73],
                ['Terasa T2 (nenatkriveno)', 14.70],
                ['Terasa T3 (nenatkriveno, u vrtu)', 16.48],
            ],
        ],
        'k2' => [
            'floor' => '2. kat', 'order' => 2, 'number' => 3, 'facade' => 'II. kat',
            'area' => 87.22, 'yard' => null, 'room_count' => 3,
            'description' => 'Trosoban stan na 2. katu s dnevnim boravkom i kuhinjom, spavaćom sobom, dječjom sobom i dvjema kupaonicama. Uz stan idu natkrivena lođa prema ulici i terasa.',
            'rooms' => [
                '1' => ['Hodnik', 9.18],
                '2' => ['Dnevni boravak + kuhinja', 39.11],
                '3' => ['Kupaonica 1', 4.08],
                '4' => ['Spremište', 1.55],
                '5' => ['Dječja soba', 14.06],
                '6' => ['Spavaća soba', 15.17],
                '7' => ['Kupaonica 2', 4.07],
            ],
            'terraces' => [
                ['Terasa T1 (natkriveno)', 17.75],
                ['Terasa T2 (nenatkriveno)', 11.76],
            ],
        ],
    ];

    public function run(): void
    {
        $this->dataDir = __DIR__.'/data/pljesevicka';
        $this->polygons = json_decode(file_get_contents($this->dataDir.'/polygons.json'), true);

        foreach ([
            ['house' => '11', 'suffix' => 'A', 'plan' => 'A'],
            ['house' => '13', 'suffix' => 'B', 'plan' => 'B'],
        ] as $def) {
            $building = Building::create([
                'name' => 'Plješevička '.$def['house'],
                'type' => BuildingType::Zgrada,
                'address' => 'Plješevička ulica '.$def['house'].', Osijek',
                'facade_image' => $this->copyAsset("facade-{$def['house']}.webp", "buildings/facades/pljesevicka-{$def['house']}.webp"),
            ]);

            foreach ($this->levels as $levelKey => $level) {
                $this->seedFloor($building, $def, $levelKey, $level);
            }
        }
    }

    protected function seedFloor(Building $building, array $def, string $levelKey, array $level): void
    {
        $planName = $def['plan'].'_'.$levelKey;
        $plan = $this->polygons['plans'][$planName];
        $code = $level['number'].$def['suffix'];

        $floor = $building->floors()->create([
            'label' => $level['floor'],
            'order' => $level['order'],
            'polygon' => $this->polygons['facades'][$def['house']][$level['facade']],
            'floor_plan_image' => $this->copyAsset("plan-{$planName}.webp", "floors/plans/pljesevicka-{$def['house']}-{$levelKey}.webp"),
        ]);

        $unit = Unit::create([
            'building_id' => $building->id,
            'floor_id' => $floor->id,
            'code' => $code,
            'type' => UnitType::Stan,
            'area_m2' => $level['area'],
            'yard_area_m2' => $level['yard'],
            'room_count' => $level['room_count'],
            'status' => UnitStatus::Dostupno,
            'description' => $level['description'],
            'polygon' => $plan['unit'],
            'floor_plan_image' => $this->copyAsset("plan-{$planName}.webp", "units/plans/pljesevicka-{$code}.webp"),
        ]);

        foreach ($level['rooms'] as $label => [$name, $area]) {
            $unit->rooms()->create([
                'name' => $name,
                'area_m2' => $area,
                'polygon' => $plan['rooms'][$label] ?? null,
            ]);
        }

        foreach ($level['terraces'] as [$name, $area]) {
            $unit->rooms()->create(['name' => $name, 'area_m2' => $area, 'is_outdoor' => true]);
        }
    }

    /**
     * Kopira sliku iz seed direktorija na javni disk (stabilna putanja, pa se ponovnim
     * seedanjem samo prepisuje) i vraća relativnu putanju za bazu.
     */
    protected function copyAsset(string $file, string $target): string
    {
        Storage::disk('public')->put($target, file_get_contents($this->dataDir.'/'.$file));

        return $target;
    }
}
