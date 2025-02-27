<?php

namespace Tests\Feature\Web;

use App\Models\RealEstate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_render(): void
    {
        $realEstate = RealEstate::factory()->create();

        $this->get('/')->assertOk();
        $this->get(route('rental.show', $realEstate))->assertOk()->assertSee($realEstate->title);
        $this->get(route('statistics', $realEstate))->assertOk();
    }

    public function test_api_documentation_is_served(): void
    {
        $this->get('/docs')->assertOk()->assertSee('swagger-ui', false);
        $this->get('/docs/openapi.yaml')->assertOk()->assertHeader('Content-Type', 'application/yaml');
    }

    public function test_missing_property_returns_404(): void
    {
        $this->get('/rental/999')->assertNotFound();
        $this->get('/no-existe')->assertNotFound();
    }

    public function test_dashboard_requires_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->actingAs(User::factory()->create())->get('/dashboard')->assertOk();
    }

    public function test_profile_and_admin_tabs_render(): void
    {
        $admin = User::factory()->admin()->create();
        RealEstate::factory()->for($admin)->create();

        foreach (['overview', 'properties', 'messages', 'rentals', 'account'] as $tab) {
            $this->actingAs($admin)->get('/dashboard?tab='.$tab)->assertOk();
        }
        foreach (['overview', 'users', 'properties', 'account'] as $tab) {
            $this->actingAs($admin)->get('/admin?tab='.$tab)->assertOk();
        }
    }

    public function test_account_settings_live_in_the_dashboard(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/user/profile')->assertRedirect('/dashboard?tab=account');
        $this->actingAs($user)->get('/dashboard?tab=account')->assertOk()->assertSee(__('Update Password'));
        $this->actingAs(User::factory()->admin()->create())->get('/admin?tab=account')->assertOk()->assertSee(__('Update Password'));
    }

    public function test_users_can_log_out(): void
    {
        $this->actingAs(User::factory()->create())->post('/logout')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_admin_panel_is_restricted_to_staff(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
        $this->actingAs(User::factory()->mod()->create())->get('/admin')->assertOk();
        $this->actingAs(User::factory()->admin()->create())->get('/admin')->assertOk();
    }
}
