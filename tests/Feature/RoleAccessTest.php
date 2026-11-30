<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_admin_panel(): void
    {
        $this->get('/admin/dashboard')->assertRedirect(route('login'));
        $this->get('/admin/upiti')->assertRedirect(route('login'));
    }

    public function test_admin_can_access_admin_dashboard(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('Nadzorna ploča');
    }

    public function test_dashboard_shortcut_redirects_to_admin(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->get('/dashboard')
            ->assertRedirect('/admin/dashboard');
    }

    public function test_investor_and_project_panels_no_longer_exist(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        $this->get('/investitor/dashboard')->assertNotFound();
        $this->get('/admin/investitori')->assertNotFound();
        $this->get('/projekti')->assertNotFound();
    }

    public function test_registration_route_is_disabled(): void
    {
        $this->get('/register')->assertNotFound();
    }
}
