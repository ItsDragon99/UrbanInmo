<?php

namespace Tests\Feature\Api\V1;

use App\Enums\Role;
use App\Models\RealEstate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class UserTest extends TestCase
{
    use RefreshDatabase;

    public function test_regular_users_cannot_list_users(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->getJson('/api/v1/users')->assertForbidden();
    }

    public function test_staff_can_list_and_search_users(): void
    {
        User::factory()->create(['name' => 'Evelio Álvarez']);
        User::factory()->count(2)->create();
        Sanctum::actingAs(User::factory()->mod()->create());

        $this->getJson('/api/v1/users')->assertOk()->assertJsonCount(4, 'data');
        $this->getJson('/api/v1/users?search=evelio')->assertJsonCount(1, 'data');
        $this->getJson('/api/v1/users?role=mod')->assertJsonCount(1, 'data');
    }

    public function test_private_fields_are_hidden_from_other_users(): void
    {
        $other = User::factory()->create();
        Sanctum::actingAs(User::factory()->create());

        $this->getJson("/api/v1/users/{$other->id}")->assertForbidden();
    }

    public function test_users_can_update_their_profile_but_not_their_role(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $this->patchJson("/api/v1/users/{$user->id}", [
            'name' => 'Nombre Nuevo',
            'photo' => UploadedFile::fake()->image('yo.jpg'),
        ])->assertOk()->assertJsonPath('data.name', 'Nombre Nuevo');

        Storage::disk('public')->assertExists('photos/'.$user->fresh()->photo);

        $this->patchJson("/api/v1/users/{$user->id}", ['role' => 'admin'])->assertForbidden();
        $this->assertSame(Role::User, $user->fresh()->role);
    }

    public function test_moderators_cannot_edit_administrators(): void
    {
        $admin = User::factory()->admin()->create();
        Sanctum::actingAs(User::factory()->mod()->create());

        $this->patchJson("/api/v1/users/{$admin->id}", ['name' => 'Hackeado'])->assertForbidden();
    }

    public function test_admin_can_change_roles_except_their_own(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create();
        Sanctum::actingAs($admin);

        $this->patchJson("/api/v1/users/{$user->id}", ['role' => 'mod'])
            ->assertOk()
            ->assertJsonPath('data.role', 'mod');

        $this->patchJson("/api/v1/users/{$admin->id}", ['role' => 'user'])->assertForbidden();
    }

    public function test_only_admins_delete_users_and_never_themselves(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create();

        Sanctum::actingAs(User::factory()->mod()->create());
        $this->deleteJson("/api/v1/users/{$user->id}")->assertForbidden();

        Sanctum::actingAs($admin);
        $this->deleteJson("/api/v1/users/{$admin->id}")->assertForbidden();
        Storage::fake('public');
        Storage::disk('public')->put('photos/casa.jpg', 'x');
        RealEstate::factory()->for($user)->create()->photos()->create(['photo' => 'casa.jpg']);

        $this->deleteJson("/api/v1/users/{$user->id}")->assertNoContent();
        $this->assertModelMissing($user);
        $this->assertDatabaseCount('real_estates', 0);
        Storage::disk('public')->assertMissing('photos/casa.jpg');
    }
}
