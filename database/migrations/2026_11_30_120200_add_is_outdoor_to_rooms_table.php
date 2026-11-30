<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            // Terase, lođe i vrtovi: ne ulaze u neto površinu stana, ali se prikazuju kao vanjski prostor.
            $table->boolean('is_outdoor')->default(false)->after('area_m2');
        });

        // Postojeći podaci: terase, lođe i balkoni dosad su se prepoznavali samo po nazivu.
        DB::table('rooms')
            ->where(fn ($q) => $q->where('name', 'like', 'Terasa%')->orWhere('name', 'like', 'Lođa%')->orWhere('name', 'like', 'Balkon%'))
            ->update(['is_outdoor' => true]);
    }

    public function down(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            $table->dropColumn('is_outdoor');
        });
    }
};
