<?php

namespace Tests\Feature;

use App\Livewire\Admin\Units\Form as UnitForm;
use App\Models\Building;
use App\Models\Floor;
use App\Models\Room;
use App\Models\Unit;
use App\Models\User;
use App\Support\UnitSheet;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class UnitSheetTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
    }

    protected function makeUnit(array $attributes = []): Unit
    {
        $building = Building::factory()->create(['name' => 'Plješevička 11']);

        return Unit::factory()->for($building)->create(array_merge(['code' => '2A', 'area_m2' => 97.46], $attributes));
    }

    public function test_visitor_opens_the_unit_presentation_as_pdf_in_the_browser(): void
    {
        $unit = $this->makeUnit();

        $response = $this->get(route('units.sheet', $unit))
            ->assertOk()
            ->assertHeader('content-disposition', 'inline; filename=pljesevicka-11-stan-2a.pdf');

        $this->assertStringStartsWith('%PDF', $response->getContent());
    }

    public function test_presentation_of_an_unknown_unit_is_not_found(): void
    {
        $this->get('/stanovi/999/prezentacija.pdf')->assertNotFound();
    }

    public function test_sheet_lists_rooms_totals_and_highlighted_images(): void
    {
        $facade = UploadedFile::fake()->image('facade.png', 400, 400)->store('buildings/facades', 'public');
        $plan = UploadedFile::fake()->image('plan.png', 300, 700)->store('units/plans', 'public');

        $unit = $this->makeUnit(['floor_plan_image' => $plan, 'yard_area_m2' => 36.06]);
        $unit->building->update(['facade_image' => $facade]);
        $floor = Floor::factory()->for($unit->building)->create(['polygon' => [[0, 0], [100, 0], [100, 50]]]);
        $unit->update(['floor_id' => $floor->id]);

        Room::factory()->for($unit)->create(['name' => 'Hodnik', 'area_m2' => 9.94, 'is_outdoor' => false]);
        Room::factory()->for($unit)->create(['name' => 'Terasa T1 (natkriveno)', 'area_m2' => 17.73, 'is_outdoor' => true]);

        $data = (new UnitSheet($unit->fresh()))->data();

        $this->assertSame([
            ['number' => '01', 'name' => 'Hodnik', 'area' => 9.94],
            ['number' => 'T1', 'name' => 'Terasa (natkriveno)', 'area' => 17.73],
        ], $data['rows']);
        $this->assertSame(17.73, $data['exterior']);
        $this->assertSame(115.19, $data['total']);
        $this->assertSame(36.06, $data['yard']);

        foreach (['facade', 'yardFacade', 'site', 'plan'] as $image) {
            $this->assertStringStartsWith('data:image/jpeg;base64,', $data[$image]['src'], $image);
        }
    }

    public function test_sheet_names_both_facades_and_states_ceiling_height_and_disclaimer(): void
    {
        $facade = UploadedFile::fake()->image('facade.png', 400, 400)->store('buildings/facades', 'public');
        $unit = $this->makeUnit();
        $unit->building->update(['facade_image' => $facade]);

        $html = view('pdf.unit-sheet', (new UnitSheet($unit->fresh()))->data())->render();

        $this->assertStringContainsString('ulično pročelje', $html);
        $this->assertStringContainsString('dvorišno pročelje', $html);
        $this->assertStringContainsString('Svijetla visina svih prostorija iznosi 2,7 m.', $html);
        $this->assertStringContainsString('prije potpisivanja kupoprodajnog ugovora', $html);
        $this->assertStringNotContainsString('sjever desno', $html);
    }

    public function test_admin_can_save_the_yard_area(): void
    {
        $unit = $this->makeUnit();
        $this->actingAs(User::factory()->admin()->create());

        Livewire::test(UnitForm::class, ['unit' => $unit])
            ->set('yard_area_m2', '28.89')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertEquals(28.89, (float) $unit->fresh()->yard_area_m2);
    }
}
