<?php

namespace Tests\Feature\Api\V1;

use App\Models\Comment;
use App\Models\Rental;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ReviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_tenant_reviews_a_finished_rental_once(): void
    {
        $rental = Rental::factory()->create();
        Sanctum::actingAs($rental->user);

        $this->postJson("/api/v1/rentals/{$rental->id}/review", ['comment' => 'Excelente lugar', 'rating' => 5])
            ->assertCreated()
            ->assertJsonPath('data.author.id', $rental->user_id);

        $this->postJson("/api/v1/rentals/{$rental->id}/review", ['comment' => 'Otra vez', 'rating' => 1])
            ->assertForbidden();
    }

    public function test_active_rentals_cannot_be_reviewed(): void
    {
        $rental = Rental::factory()->active()->create();
        Sanctum::actingAs($rental->user);

        $this->postJson("/api/v1/rentals/{$rental->id}/review", ['comment' => 'Muy bien', 'rating' => 4])
            ->assertForbidden();
    }

    public function test_only_the_tenant_can_review(): void
    {
        $rental = Rental::factory()->create();
        Sanctum::actingAs(User::factory()->create());

        $this->postJson("/api/v1/rentals/{$rental->id}/review", ['comment' => 'Reseña falsa', 'rating' => 1])
            ->assertForbidden();
    }

    public function test_rating_must_be_between_one_and_five(): void
    {
        $rental = Rental::factory()->create();
        Sanctum::actingAs($rental->user);

        $this->postJson("/api/v1/rentals/{$rental->id}/review", ['comment' => 'Muy bueno', 'rating' => 9])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('rating');
    }

    public function test_reviews_are_public_and_include_the_average(): void
    {
        $rental = Rental::factory()->create();
        Comment::factory()->for($rental)->create(['rating' => 4]);
        $second = Rental::factory()->create(['real_estate_id' => $rental->real_estate_id]);
        Comment::factory()->for($second)->create(['rating' => 5]);

        $this->getJson("/api/v1/real-estates/{$rental->real_estate_id}/reviews")
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('meta.average_rating', 4.5);
    }

    public function test_staff_can_moderate_but_other_users_cannot_delete_reviews(): void
    {
        $comment = Comment::factory()->create();

        Sanctum::actingAs(User::factory()->create());
        $this->deleteJson("/api/v1/comments/{$comment->id}")->assertForbidden();

        Sanctum::actingAs(User::factory()->mod()->create());
        $this->deleteJson("/api/v1/comments/{$comment->id}")->assertNoContent();
    }
}
