<?php

namespace Tests\Feature;

use App\Livewire\InquiryForm;
use App\Models\Inquiry;
use App\Models\Unit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Http\UploadedFile;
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

    public function test_texts_gallery_and_interiors_edited_on_the_portal_replace_the_built_in_ones(): void
    {
        $response = $this->portalResponse();
        $response['data'] = [
            ...$response['data'],
            'name' => 'Nova Drava', 'address' => 'Dravska 1, Osijek', 'map_query' => null, 'description' => 'Opis s portala.',
            'contact' => ['phone' => '031 111 222', 'email' => null],
            'cover_image' => 'https://portal.test/storage/cover.webp?v=2',
            'gallery' => [],
            'page' => [
                'brand' => ['name' => 'Drava', 'mark' => '1'],
                'meta_title' => 'Naslov s portala',
                'hero' => ['eyebrow' => 'Osijek', 'title' => 'Kuće uz rijeku.', 'accent' => 'Dvije.', 'lead' => 'Uvod s portala.'],
                'levels' => ['title' => 'Etaže', 'accent' => '', 'text' => '', 'items' => [['order' => 1, 'text' => 'Opis prvog kata.', 'image' => null]]],
                'story' => ['title' => 'Priča s portala', 'paragraphs' => ['Odlomak s portala.'], 'image' => null, 'image_caption' => ''],
                'facts' => [['value' => '9', 'label' => 'brojka s portala']],
                'gallery_intro' => ['title' => '', 'accent' => '', 'text' => ''],
                'construction' => ['title' => 'Opis gradnje', 'intro' => ''],
                'specs' => [],
                'location' => ['title' => 'Dravska', 'text' => '', 'points' => [['label' => 'Do rijeke', 'value' => '50 m']]],
                'contact_intro' => ['title' => 'Javite', 'accent' => 'se.', 'text' => ''],
                'footer' => ['tagline' => 'Podnožje s portala.', 'disclaimer' => ''],
                'investor' => ['name' => 'Investitor s portala', 'city' => '', 'url' => ''],
                'architect' => ['name' => 'Ured s portala', 'city' => '', 'url' => ''],
            ],
        ];
        $response['data']['buildings'][0]['units'][0]['interiors'] = [
            ['url' => 'https://portal.test/storage/db.webp', 'thumb' => 'https://portal.test/storage/thumbs/db.webp', 'caption' => 'Dnevni boravak'],
        ];
        Http::fake(['portal.test/*' => Http::response($response)]);

        $this->get('/')
            ->assertOk()
            ->assertSee(['Naslov s portala', 'Kuće uz rijeku.', 'Opis prvog kata.', 'Odlomak s portala.', 'Do rijeke', '031 111 222', 'Podnožje s portala.', 'Investira', 'Investitor s portala', 'Ured s portala', 'https://portal.test/storage/cover.webp?v=2'])
            // Prazna galerija i tehnički opis nemaju ni odjeljak ni stavku u izborniku.
            ->assertDontSee(['href="#galerija"', 'id="gradnja"', 'Dvije zgrade, 6 stanova, 4 vrta.'], false)
            ->assertViewHas('units', fn ($units) => $units->sole()['interiors'] === [
                ['src' => 'https://portal.test/storage/db.webp', 'thumb' => 'https://portal.test/storage/thumbs/db.webp', 'caption' => 'Dnevni boravak'],
            ]);
    }

    public function test_levels_and_story_without_a_title_are_left_out_and_the_rest_is_renumbered(): void
    {
        $response = $this->portalResponse();
        $response['data'] = [
            ...$response['data'],
            'name' => 'Drava', 'address' => 'Dravska 1', 'map_query' => null, 'description' => '',
            'contact' => ['phone' => null, 'email' => null], 'gallery' => [],
            'page' => [
                ...config('project'),
                'levels' => ['title' => '', 'accent' => '', 'text' => '', 'items' => []],
                'story' => ['title' => '', 'paragraphs' => ['Skriveni odlomak.'], 'image' => null, 'image_caption' => ''],
            ],
        ];
        Http::fake(['portal.test/*' => Http::response($response)]);

        $this->get('/')
            ->assertOk()
            ->assertSee('01 — Stanovi')
            ->assertDontSee(['— Etaže', '— Projekt', 'Skriveni odlomak.'])
            ->assertDontSee('href="#projekt"', false);
    }

    public function test_unit_carries_the_3d_view_entered_on_the_portal(): void
    {
        $withTour = $this->portalResponse();
        $withTour['data']['buildings'][0]['units'][0]['tour_url'] = 'https://kuula.co/share/collection/7dgHQ?fs=1';
        Http::fakeSequence('portal.test/*')->push($this->portalResponse())->push($withTour);

        $this->get('/')->assertOk()->assertViewHas('units', fn ($units) => $units->sole()['tour'] === null);
        $this->travel(2)->minutes();

        $this->get('/')->assertOk()->assertViewHas('units', fn ($units) => $units->sole()['tour'] === 'https://kuula.co/share/collection/7dgHQ?fs=1');
    }

    public function test_link_preview_is_made_from_the_portal_render_or_leads_to_it(): void
    {
        $response = $this->portalResponse();
        $response['data'] = [...$response['data'], 'name' => 'Drava', 'address' => 'Dravska 1', 'map_query' => null, 'description' => '', 'contact' => ['phone' => null, 'email' => null], 'gallery' => [], 'page' => config('project')];
        $response['data']['buildings'][0]['units'][0]['interiors'] = [
            ['url' => 'https://portal.test/storage/db.webp', 'thumb' => 'https://portal.test/storage/thumbs/db.webp', 'caption' => 'Dnevni boravak'],
        ];
        Http::fake([
            'portal.test/api/*' => Http::response($response),
            'portal.test/storage/db.webp' => Http::sequence()
                ->push(UploadedFile::fake()->image('db.png', 800, 800)->getContent())
                ->pushStatus(500),
        ]);

        $this->get('/stanovi/2A/pregled.jpg')->assertOk()->assertHeader('Content-Type', 'image/jpeg');
        $this->get('/stanovi/2A/pregled.jpg')->assertRedirect('https://portal.test/storage/db.webp');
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
