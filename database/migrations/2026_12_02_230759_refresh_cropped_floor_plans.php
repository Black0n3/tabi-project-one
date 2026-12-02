<?php

use App\Models\Unit;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Storage;

/**
 * Tlocrti stanova u prizemlju rezali su gornji dio dvorišta (i terasu T2), a na 1. katu
 * vanjsko stubište prema dvorištu. Nove slike i pripadajući poligoni nalaze se uz seeder;
 * ovdje ih dobivaju i već postojeće instalacije.
 * Slike koje je netko u međuvremenu zamijenio vlastitima ne diraju se.
 */
return new class extends Migration
{
    public function up(): void
    {
        $data = database_path('seeders/data/pljesevicka');
        $plans = json_decode((string) file_get_contents($data.'/polygons.json'), true)['plans'];

        // Šifra stana => ključ njegova tlocrta u podacima seedera.
        foreach (['1A' => 'A_pri', '1B' => 'B_pri', '2A' => 'A_k1', '2B' => 'B_k1'] as $code => $key) {
            $unit = Unit::query()->where('floor_plan_image', "units/plans/pljesevicka-{$code}.webp")->first();

            if (! $unit) {
                continue;
            }

            $image = (string) file_get_contents($data."/plan-{$key}.webp");

            Storage::disk('public')->put($unit->floor_plan_image, $image);

            if ($unit->floor?->floor_plan_image) {
                Storage::disk('public')->put($unit->floor->floor_plan_image, $image);
            }

            $unit->update(['polygon' => $plans[$key]['unit']]);

            // Unutarnje prostorije unesene su redom kojim su i numerirane na tlocrtu.
            foreach ($unit->rooms()->where('is_outdoor', false)->orderBy('id')->get()->values() as $i => $room) {
                if (isset($plans[$key]['rooms'][$i + 1])) {
                    $room->update(['polygon' => $plans[$key]['rooms'][$i + 1]]);
                }
            }
        }
    }
};
