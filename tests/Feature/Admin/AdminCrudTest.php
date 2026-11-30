<?php

namespace Tests\Feature\Admin;

use App\Enums\UnitStatus;
use App\Livewire\Admin\Buildings\Form as BuildingForm;
use App\Livewire\Admin\Floors\Form as FloorForm;
use App\Livewire\Admin\Rooms\Form as RoomForm;
use App\Livewire\Admin\Units\Form as UnitForm;
use App\Models\Building;
use App\Models\Floor;
use App\Models\Room;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        $this->actingAs(User::factory()->admin()->create());
    }

    public function test_admin_can_create_a_building(): void
    {
        Livewire::test(BuildingForm::class)
            ->set('name', 'Zgrada B')
            ->set('type', 'urbana_vila')
            ->set('facade_image', UploadedFile::fake()->image('facade.jpg'))
            ->call('save')
            ->assertHasNoErrors();

        $building = Building::where('name', 'Zgrada B')->firstOrFail();
        Storage::disk('public')->assertExists($building->facade_image);
        $this->assertStringEndsWith('.webp', $building->facade_image);
    }

    public function test_admin_can_create_floor_for_a_building(): void
    {
        $building = Building::factory()->create();

        Livewire::test(FloorForm::class, ['buildingId' => $building->id])
            ->set('label', '3. kat')
            ->set('order', 3)
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('floors', ['building_id' => $building->id, 'label' => '3. kat']);
    }

    public function test_admin_can_create_unit_with_status_and_price(): void
    {
        $building = Building::factory()->create();
        $floor = Floor::factory()->for($building)->create();

        Livewire::test(UnitForm::class, ['buildingId' => $building->id])
            ->set('code', 'B12')
            ->set('area_m2', '55.5')
            ->set('price', '175000')
            ->set('status', UnitStatus::Rezervirano->value)
            ->set('floor_id', $floor->id)
            ->call('save')
            ->assertHasNoErrors();

        $unit = Unit::where('code', 'B12')->firstOrFail();
        $this->assertSame($building->id, $unit->building_id);
        $this->assertSame($floor->id, $unit->floor_id);
        $this->assertSame(UnitStatus::Rezervirano, $unit->status);
    }

    public function test_admin_can_create_room_for_a_unit(): void
    {
        $unit = Unit::factory()->create();

        Livewire::test(RoomForm::class, ['unitId' => $unit->id])
            ->set('name', 'Kuhinja')
            ->set('area_m2', '9.5')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('rooms', ['unit_id' => $unit->id, 'name' => 'Kuhinja']);
    }

    public function test_admin_can_delete_a_room(): void
    {
        $room = Room::factory()->create();

        $this->get(route('admin.units.show', $room->unit))
            ->assertOk();

        $room->delete();

        $this->assertDatabaseMissing('rooms', ['id' => $room->id]);
    }

    public function test_deleting_a_floor_keeps_its_units_but_unassigns_them(): void
    {
        $floor = Floor::factory()->create();
        $unit = Unit::factory()->for($floor->building, 'building')->create(['floor_id' => $floor->id]);

        $floor->delete();

        $this->assertDatabaseHas('units', ['id' => $unit->id, 'floor_id' => null]);
    }

    public function test_show_pages_render_full_hierarchy(): void
    {
        $building = Building::factory()->create();
        $floor = Floor::factory()->for($building)->create();
        $unit = Unit::factory()->for($building)->create(['floor_id' => $floor->id]);
        Room::factory()->for($unit)->create(['name' => 'Dnevni boravak']);

        $this->get(route('admin.dashboard'))->assertOk()->assertSee($building->name)->assertSee($unit->code);
        $this->get(route('admin.buildings.show', $building))->assertOk()->assertSee($floor->label)->assertSee($unit->code);
        $this->get(route('admin.units.show', $unit))->assertOk()->assertSee('Dnevni boravak');
    }
}
