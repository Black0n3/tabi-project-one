<?php

use App\Livewire\Admin\Buildings\Form as BuildingForm;
use App\Livewire\Admin\Buildings\ShowPage as BuildingShow;
use App\Livewire\Admin\Buildings\ZonesPage as BuildingZones;
use App\Livewire\Admin\DashboardPage;
use App\Livewire\Admin\Floors\Form as FloorForm;
use App\Livewire\Admin\Floors\ZonesPage as FloorZones;
use App\Livewire\Admin\InquiriesPage;
use App\Livewire\Admin\Rooms\Form as RoomForm;
use App\Livewire\Admin\Units\Form as UnitForm;
use App\Livewire\Admin\Units\ShowPage as UnitShow;
use App\Livewire\Admin\Units\ZonesPage as UnitZones;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('dashboard', DashboardPage::class)->name('dashboard');
        Route::get('upiti', InquiriesPage::class)->name('inquiries.index');

        Route::get('objekti/novi', BuildingForm::class)->name('buildings.create');
        Route::get('objekti/{building}', BuildingShow::class)->name('buildings.show');
        Route::get('objekti/{building}/uredi', BuildingForm::class)->name('buildings.edit');
        Route::get('objekti/{building}/zone-katova', BuildingZones::class)->name('buildings.zones');

        Route::get('katovi/novi', FloorForm::class)->name('floors.create');
        Route::get('katovi/{floor}/uredi', FloorForm::class)->name('floors.edit');
        Route::get('katovi/{floor}/zone-jedinica', FloorZones::class)->name('floors.zones');

        Route::get('jedinice/novi', UnitForm::class)->name('units.create');
        Route::get('jedinice/{unit}', UnitShow::class)->name('units.show');
        Route::get('jedinice/{unit}/uredi', UnitForm::class)->name('units.edit');
        Route::get('jedinice/{unit}/zone-prostorija', UnitZones::class)->name('units.zones');

        Route::get('prostorije/novi', RoomForm::class)->name('rooms.create');
        Route::get('prostorije/{room}/uredi', RoomForm::class)->name('rooms.edit');
    });
