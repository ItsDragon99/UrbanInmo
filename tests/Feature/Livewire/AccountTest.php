<?php

namespace Tests\Feature\Livewire;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Jetstream\Http\Livewire\UpdateProfileInformationForm;
use Livewire\Livewire;
use Tests\TestCase;

class AccountTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_updates_phone_and_photo_from_account_tab(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        Livewire::actingAs($user)->test(UpdateProfileInformationForm::class)
            ->set('state.phone', '5511223344')
            ->set('photo', UploadedFile::fake()->image('yo.jpg'))
            ->call('updateProfileInformation')
            ->assertHasNoErrors();

        $user->refresh();
        $this->assertSame('5511223344', $user->phone);
        Storage::disk('public')->assertExists('photos/'.$user->photo);
    }

    public function test_phone_must_be_unique(): void
    {
        User::factory()->create(['phone' => '5511223344']);

        Livewire::actingAs(User::factory()->create())->test(UpdateProfileInformationForm::class)
            ->set('state.phone', '5511223344')
            ->call('updateProfileInformation')
            ->assertHasErrors(['phone']);
    }

    public function test_photo_can_be_removed(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('photos/vieja.jpg', 'x');
        $user = User::factory()->create(['photo' => 'vieja.jpg']);

        Livewire::actingAs($user)->test(UpdateProfileInformationForm::class)->call('deleteProfilePhoto');

        $this->assertNull($user->fresh()->photo);
        Storage::disk('public')->assertMissing('photos/vieja.jpg');
    }
}
