<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('units', function (Blueprint $table) {
            // Privatno dvorište (zelena površina) -- ne ulazi ni u neto površinu ni u terase.
            $table->decimal('yard_area_m2', 8, 2)->nullable()->after('area_m2');
        });

        // Postojeći podaci: dvorišta stanova u prizemlju i na 1. katu iz idejnog rješenja.
        $buildingIds = DB::table('buildings')->where('name', 'like', 'Plješevička%')->pluck('id');

        foreach (['1A' => 28.89, '1B' => 28.89, '2A' => 36.06, '2B' => 36.06] as $code => $area) {
            DB::table('units')->whereIn('building_id', $buildingIds)->where('code', $code)->update(['yard_area_m2' => $area]);
        }
    }

    public function down(): void
    {
        Schema::table('units', function (Blueprint $table) {
            $table->dropColumn('yard_area_m2');
        });
    }
};
