<?php

namespace Tests\Feature;

use App\Enums\UnitStatus;
use App\Livewire\Admin\DashboardPage;
use App\Livewire\Admin\InquiriesPage;
use App\Livewire\InquiryForm;
use App\Models\Building;
use App\Models\Floor;
use App\Models\Inquiry;
use App\Models\Room;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ProjectPageTest extends TestCase
{
    use RefreshDatabase;

    protected function makeUnit(array $attributes = []): Unit
    {
        $building = Building::factory()->create(['name' => 'Plješevička 11', 'facade_image' => 'buildings/facades/x.webp']);
        $floor = Floor::factory()->for($building)->create(['label' => '1. kat', 'order' => 1, 'polygon' => [[0, 0], [100, 0], [100, 50]]]);

        return Unit::factory()->for($building)->create(array_merge([
            'floor_id' => $floor->id,
            'code' => '2A',
            'area_m2' => 97.46,
            'room_count' => 4,
            'status' => UnitStatus::Dostupno,
        ], $attributes));
    }

    public function test_home_page_renders_project_story_and_units(): void
    {
        $unit = $this->makeUnit();
        Room::factory()->for($unit)->create(['name' => 'Terasa T1', 'area_m2' => 17.73, 'is_outdoor' => true]);

        $this->get('/')
            ->assertOk()
            ->assertSee(config('project.name'))
            ->assertSee('Odaberite stan')
            ->assertSee('Tehnički opis')
            ->assertViewHas('units', function ($units) {
                $unit = $units->firstWhere('code', '2A');

                return $unit['roomLabel'] === 'Četverosobni'
                    && $unit['outdoor'] === 17.73
                    && $unit['exterior']->count() === 1
                    && $unit['status'] === 'dostupno';
            });
    }

    public function test_unit_deep_link_redirects_to_the_explorer(): void
    {
        $this->get('/stanovi/2A')->assertRedirect('/?stan=2A#stanovi');
    }

    public function test_sitemap_lists_the_project_page(): void
    {
        $this->get('/sitemap.xml')->assertOk()->assertSee(route('home'));

        $this->makeUnit();
        $this->get('/sitemap.xml')->assertOk()->assertSee('<lastmod>', false);
    }

    public function test_visitor_can_send_an_inquiry_for_a_unit(): void
    {
        $unit = $this->makeUnit();

        Livewire::test(InquiryForm::class)
            ->call('selectUnit', '2A')
            ->set('name', 'Ana Anić')
            ->set('email', 'ana@primjer.hr')
            ->set('phone', '091 000 0000')
            ->set('message', 'Zanima me cijena.')
            ->set('consent', true)
            ->call('submit')
            ->assertHasNoErrors()
            ->assertSet('sent', true);

        $inquiry = Inquiry::firstOrFail();
        $this->assertSame($unit->id, $inquiry->unit_id);
        $this->assertSame('ana@primjer.hr', $inquiry->email);
        $this->assertNull($inquiry->read_at);
    }

    public function test_inquiry_requires_name_email_and_consent(): void
    {
        Livewire::test(InquiryForm::class)
            ->call('submit')
            ->assertHasErrors(['name', 'email', 'consent']);

        $this->assertSame(0, Inquiry::count());
    }

    public function test_honeypot_silently_drops_bot_inquiries(): void
    {
        Livewire::test(InquiryForm::class)
            ->set('name', 'Bot')
            ->set('email', 'bot@primjer.hr')
            ->set('consent', true)
            ->set('website', 'http://spam.example')
            ->call('submit')
            ->assertSet('sent', true);

        $this->assertSame(0, Inquiry::count());
    }

    public function test_admin_sees_inquiries_and_can_mark_them_read(): void
    {
        $unit = $this->makeUnit();
        $inquiry = Inquiry::create(['unit_id' => $unit->id, 'name' => 'Ana Anić', 'email' => 'ana@primjer.hr', 'message' => 'Javite se.']);

        $this->actingAs(User::factory()->admin()->create());

        $this->get(route('admin.inquiries.index'))->assertOk()->assertSee('Ana Anić')->assertSee('2A');

        Livewire::test(InquiriesPage::class)->call('toggleRead', $inquiry->id);
        $this->assertNotNull($inquiry->fresh()->read_at);
    }

    public function test_admin_can_change_status_and_price_from_the_sales_table(): void
    {
        $unit = $this->makeUnit();
        $this->actingAs(User::factory()->admin()->create());

        Livewire::test(DashboardPage::class)
            ->call('setStatus', $unit->id, UnitStatus::Rezervirano->value)
            ->call('setPrice', $unit->id, '245.000');

        $unit->refresh();
        $this->assertSame(UnitStatus::Rezervirano, $unit->status);
        $this->assertEquals(245000, (float) $unit->price);

        Livewire::test(DashboardPage::class)->call('setPrice', $unit->id, '');
        $this->assertNull($unit->fresh()->price);
    }

    public function test_sales_table_rejects_an_unknown_status(): void
    {
        $unit = $this->makeUnit();
        $this->actingAs(User::factory()->admin()->create());

        Livewire::test(DashboardPage::class)
            ->call('setStatus', $unit->id, 'nepostojeci')
            ->assertHasErrors('status');

        $this->assertSame(UnitStatus::Dostupno, $unit->fresh()->status);
    }
}
