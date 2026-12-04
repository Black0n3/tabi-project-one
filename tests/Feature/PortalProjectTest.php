<?php

namespace Tests\Feature;

use App\Livewire\InquiryForm;
use App\Models\Inquiry;
use App\Models\Unit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Tests\TestCase;

class PortalProjectTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['project.portal.url' => 'https://portal.test', 'project.portal.project' => 'pljesevicka']);
        Http::preventStrayRequests();
    }

    /**
     * Odgovor javnog API-ja portala sa samo jednim stanom.
     *
     * @return array<string, mixed>
     */
    protected function portalResponse(string $status = 'rezervirano', ?float $price = 189000): array
    {
        return ['data' => ['buildings' => [[
            'id' => 7,
            'name' => 'Plješevička 11',
            'facade_image' => 'https://portal.test/storage/facade.webp',
            'floors' => [['id' => 3, 'label' => '1. kat', 'order' => 1, 'polygon' => [[0, 0], [100, 0], [100, 50]]]],
            'units' => [[
                'id' => 42, 'code' => '2A', 'floor_id' => 3, 'room_count' => 4, 'room_label' => 'Četverosobni',
                'area_m2' => 97.46, 'outdoor_area_m2' => 17.73, 'yard_area_m2' => 36.06, 'price' => $price, 'status' => $status,
                'description' => 'Stan s portala.', 'plan_image' => 'https://portal.test/storage/plan.webp?v=1',
                'presentation_url' => 'https://portal.test/api/v1/projects/pljesevicka/units/42/presentation.pdf',
                'rooms' => [
                    ['name' => 'Hodnik', 'area_m2' => 9.94, 'is_outdoor' => false],
                    ['name' => 'Terasa T1', 'area_m2' => 17.73, 'is_outdoor' => true],
                ],
            ]],
        ]]]];
    }

    public function test_page_shows_units_status_and_price_from_the_portal(): void
    {
        Http::fake(['portal.test/api/v1/projects/pljesevicka' => Http::response($this->portalResponse())]);

        $this->get('/')
            ->assertOk()
            ->assertViewHas('units', function ($units) {
                $unit = $units->sole();

                return $unit['code'] === '2A' && $unit['status'] === 'rezervirano' && $unit['price'] === 189000.0
                    && $unit['interior']->count() === 1 && $unit['exterior']->count() === 1
                    && count($unit['interiors']) === 26;
            })
            ->assertViewHas('facades', fn ($facades) => $facades->sole()['floors']->sole()['units']->all() === ['2A'])
            ->assertViewHas('counts', fn ($counts) => $counts['rezervirano'] === 1);
    }

    public function test_last_answer_is_kept_while_the_portal_is_down(): void
    {
        Http::fakeSequence('portal.test/*')
            ->push($this->portalResponse('prodano'))
            ->pushStatus(500);

        $this->get('/')->assertOk();
        $this->travel(2)->minutes();

        $this->get('/')->assertOk()->assertViewHas('units', fn ($units) => $units->sole()['status'] === 'prodano');
        Http::assertSentCount(2);
    }

    public function test_own_database_is_used_when_the_portal_has_never_answered(): void
    {
        Http::fake(['portal.test/*' => Http::failedConnection()]);
        Cache::flush();
        $this->seed();

        $this->get('/')->assertOk()->assertViewHas('units', fn ($units) => $units->count() === 6);
    }

    public function test_inquiry_is_delivered_to_the_portal(): void
    {
        Http::fake([
            'portal.test/api/v1/projects/pljesevicka' => Http::response($this->portalResponse('dostupno')),
            'portal.test/api/v1/projects/pljesevicka/inquiries' => Http::response(['status' => 'received'], 201),
        ]);

        Livewire::test(InquiryForm::class)
            ->set('name', 'Ana Anić')
            ->set('email', 'ana@primjer.hr')
            ->set('unitCode', '2A')
            ->set('consent', true)
            ->call('submit')
            ->assertHasNoErrors()
            ->assertSet('sent', true);

        Http::assertSent(fn (Request $request) => $request->method() === 'POST'
            && $request['unit_code'] === '2A' && $request['email'] === 'ana@primjer.hr' && $request['consent'] === true);
        $this->assertSame(0, Inquiry::count());
    }

    public function test_inquiry_is_kept_locally_when_the_portal_does_not_accept_it(): void
    {
        Http::fake([
            'portal.test/api/v1/projects/pljesevicka' => Http::response($this->portalResponse('dostupno')),
            'portal.test/api/v1/projects/pljesevicka/inquiries' => Http::response([], 500),
        ]);

        Livewire::test(InquiryForm::class)
            ->set('name', 'Ana Anić')
            ->set('email', 'ana@primjer.hr')
            ->set('consent', true)
            ->call('submit')
            ->assertSet('sent', true);

        $this->assertSame('ana@primjer.hr', Inquiry::sole()->email);
    }

    public function test_earlier_presentation_links_lead_to_the_portal_document(): void
    {
        Http::fake(['portal.test/*' => Http::response($this->portalResponse())]);
        $unit = Unit::factory()->create(['code' => '2A']);

        $this->get(route('units.sheet', $unit))
            ->assertRedirect('https://portal.test/api/v1/projects/pljesevicka/units/42/presentation.pdf');
    }
}
