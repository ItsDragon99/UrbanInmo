<?php

namespace Tests\Feature\Api\V1;

use App\Models\Message;
use App\Models\RealEstate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class MessageTest extends TestCase
{
    use RefreshDatabase;

    public function test_visitors_can_contact_the_owner_of_a_property(): void
    {
        $realEstate = RealEstate::factory()->create();

        $this->postJson("/api/v1/real-estates/{$realEstate->id}/messages", [
            'name' => 'Ana',
            'email' => 'ana@example.com',
            'phone' => '5512345678',
            'message' => '¿Sigue disponible?',
            'user_id' => User::factory()->create()->id,
        ])->assertCreated();

        $this->assertDatabaseHas('messages', [
            'user_id' => $realEstate->user_id,
            'real_estate_id' => $realEstate->id,
        ]);
    }

    public function test_inbox_only_shows_own_messages(): void
    {
        $owner = User::factory()->create();
        Message::factory()->count(2)->for($owner, 'recipient')->create();
        Message::factory()->create();
        Sanctum::actingAs($owner);

        $this->getJson('/api/v1/me/messages')->assertOk()->assertJsonCount(2, 'data');
    }

    public function test_users_cannot_delete_messages_sent_to_others(): void
    {
        $message = Message::factory()->create();
        Sanctum::actingAs(User::factory()->create());

        $this->deleteJson("/api/v1/messages/{$message->id}")->assertForbidden();

        Sanctum::actingAs($message->recipient);
        $this->deleteJson("/api/v1/messages/{$message->id}")->assertNoContent();
    }
}
