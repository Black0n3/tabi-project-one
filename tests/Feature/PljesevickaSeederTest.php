<?php

namespace Tests\Feature;

use App\Models\Building;
use App\Models\Floor;
use App\Models\Room;
use App\Models\Unit;
use App\Models\User;
use App\Support\UnitSheet;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PljesevickaSeederTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->seed();
    }

    public function test_seeds_only_an_admin_and_the_two_buildings(): void
    {
        $this->assertSame(['admin@tabi.hr'], User::pluck('email')->all());

        $this->assertSame(['Plješevička 11', 'Plješevička 13'], Building::orderBy('name')->pluck('name')->all());
        $this->assertSame(6, Floor::count());
        $this->assertSame(6, Unit::count());
        $this->assertEqualsCanonicalizing(['1A', '2A', '3A', '1B', '2B', '3B'], Unit::pluck('code')->all());
    }

    public function test_unit_areas_and_rooms_match_the_design_documents(): void
    {
        $this->assertEqualsWithDelta(64.39, (float) Unit::where('code', '1A')->value('area_m2'), 0.001);
        $this->assertEqualsWithDelta(97.46, (float) Unit::where('code', '2B')->value('area_m2'), 0.001);
        $this->assertEqualsWithDelta(87.22, (float) Unit::where('code', '3A')->value('area_m2'), 0.001);

        // Neto površina stana je zbroj unutarnjih prostorija; terase su vanjski prostor.
        foreach (Unit::with('rooms')->get() as $unit) {
            $sum = $unit->rooms->where('is_outdoor', false)->sum(fn (Room $r) => (float) $r->area_m2);
            $this->assertEqualsWithDelta((float) $unit->area_m2, $sum, 0.011, "Zbroj prostorija stana {$unit->code}");
        }

        $this->assertEqualsWithDelta(27.32, Unit::with('rooms')->where('code', '1A')->first()->outdoorArea(), 0.001);
        $this->assertEqualsWithDelta(48.91, Unit::with('rooms')->where('code', '2A')->first()->outdoorArea(), 0.001);
        $this->assertEqualsWithDelta(29.51, Unit::with('rooms')->where('code', '3B')->first()->outdoorArea(), 0.001);
    }

    public function test_every_zone_is_drawn_on_its_image(): void
    {
        foreach (Building::all() as $building) {
            Storage::disk('public')->assertExists($building->facade_image);
        }

        foreach (Floor::all() as $floor) {
            $this->assertGreaterThanOrEqual(3, count($floor->polygon), "Kat {$floor->label} nema poligon na fasadi");
            Storage::disk('public')->assertExists($floor->floor_plan_image);
        }

        foreach (Unit::with('rooms')->get() as $unit) {
            $this->assertGreaterThanOrEqual(3, count($unit->polygon), "Stan {$unit->code} nema poligon na tlocrtu kata");
            Storage::disk('public')->assertExists($unit->floor_plan_image);

            $drawn = $unit->rooms->filter(fn (Room $r) => ! empty($r->polygon));
            $this->assertGreaterThanOrEqual(6, $drawn->count(), "Stan {$unit->code} nema ucrtane prostorije");
        }
    }

    public function test_every_unit_presentation_has_its_images_and_yard(): void
    {
        $this->assertSame(
            ['1A' => '28.89', '1B' => '28.89', '2A' => '36.06', '2B' => '36.06', '3A' => null, '3B' => null],
            Unit::orderBy('code')->pluck('yard_area_m2', 'code')->all()
        );

        foreach (Unit::all() as $unit) {
            $data = (new UnitSheet($unit))->data();

            foreach (['facade', 'yardFacade', 'site', 'plan'] as $image) {
                $this->assertNotNull($data[$image], "Stan {$unit->code}: nedostaje slika {$image}");
            }
        }
    }

    public function test_gallery_images_from_config_exist(): void
    {
        $this->assertFileExists(public_path(config('project.hero.image')));

        foreach (config('project.hero.slides') as $slide) {
            $this->assertFileExists(public_path($slide));
        }

        foreach (config('project.gallery') as $item) {
            $this->assertFileExists(public_path($item['file']));
        }
    }

    public function test_interior_views_are_offered_only_for_units_that_have_them(): void
    {
        $this->get('/')->assertViewHas('units', function ($units) {
            $views = $units->keyBy('code')->map(fn (array $unit) => $unit['interiors']);

            foreach ($views->flatten(1) as $view) {
                $this->assertFileExists(public_path(parse_url($view['src'], PHP_URL_PATH)));
                $this->assertFileExists(public_path(parse_url($view['thumb'], PHP_URL_PATH)));
            }

            $this->assertSame(['1A' => 14, '1B' => 0, '2A' => 26, '2B' => 0, '3A' => 24, '3B' => 0], $views->map(fn (array $list) => count($list))->sortKeys()->all());
            $this->assertSame('Dnevni boravak', $views['2A'][0]['caption']);
            $this->assertSame('Terasa', $views['2A'][25]['caption']);

            return true;
        });
    }

    public function test_plan_addresses_change_when_the_image_is_replaced(): void
    {
        $this->get('/')->assertViewHas('units', function ($units) {
            $path = Unit::where('code', '1A')->value('floor_plan_image');

            return str_ends_with($units->firstWhere('code', '1A')['plan'], '?v='.Storage::disk('public')->lastModified($path));
        });
    }

    public function test_project_page_shows_all_six_units(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Galerija')
            ->assertSee('Dvije zgrade, 6 stanova, 4 vrta.')
            ->assertSee('Potpisuje arhitektonski ured')
            ->assertViewHas('units', fn ($units) => $units->pluck('code')->sort()->values()->all() === ['1A', '1B', '2A', '2B', '3A', '3B'])
            ->assertViewHas('facades', fn ($facades) => $facades->count() === 2 && $facades->every(fn ($f) => count($f['floors']) === 3));
    }
}
