<?php

namespace Tests\Feature;

use App\Models\Friendship;
use App\Models\God;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Passport\Passport;
use Tests\TestCase;

class RestApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_requires_oauth_token(): void
    {
        $this->getJson('/api/gods')->assertUnauthorized();
        $this->getJson('/api/comments')->assertUnauthorized();
    }

    public function test_api_returns_gods_with_friend_flag_for_token_owner(): void
    {
        $viewer = User::factory()->create();
        $friend = User::factory()->create();
        $god = $this->makeGod($friend);
        Friendship::create(['user_id' => $viewer->id, 'friend_id' => $friend->id]);

        Passport::actingAs($viewer);

        $this->getJson('/api/gods')
            ->assertOk()
            ->assertJsonPath('data.0.id', $god->id)
            ->assertJsonPath('data.0.is_friend', true)
            ->assertJsonPath('data.0.owner.id', $friend->id);

        $this->getJson('/api/gods/'.$god->id)
            ->assertOk()
            ->assertJsonPath('data.is_friend', true);
    }

    public function test_api_marks_strangers_and_own_gods_as_not_friends(): void
    {
        $viewer = User::factory()->create();
        $this->makeGod($viewer);

        Passport::actingAs($viewer);

        $this->getJson('/api/gods')->assertOk()
            ->assertJsonPath('data.0.is_friend', false);
    }

    public function test_api_creates_god_for_current_token_owner(): void
    {
        $user = User::factory()->create();
        Passport::actingAs($user);

        $this->postJson('/api/gods', [
            'name' => 'Посейдон',
            'badge' => 'Божество',
            'sphere' => 'Море',
            'description' => 'Бог моря',
            'user_id' => 999,
        ])->assertCreated()
            ->assertJsonPath('data.owner.id', $user->id);

        $this->assertDatabaseHas('gods', [
            'name' => 'Посейдон',
            'user_id' => $user->id,
        ]);
    }

    public function test_api_owner_can_update_god_and_stranger_cannot(): void
    {
        $owner = User::factory()->create();
        $stranger = User::factory()->create();
        $god = $this->makeGod($owner);

        Passport::actingAs($stranger);
        $this->putJson('/api/gods/'.$god->id, ['name' => 'Чужое имя'])
            ->assertForbidden();

        Passport::actingAs($owner);
        $this->putJson('/api/gods/'.$god->id, ['name' => 'Афина'])
            ->assertOk()
            ->assertJsonPath('data.name', 'Афина');
    }

    public function test_api_comment_contains_god_and_friend_flags(): void
    {
        $viewer = User::factory()->create();
        $friend = User::factory()->create();
        $god = $this->makeGod($friend);
        Friendship::create(['user_id' => $viewer->id, 'friend_id' => $friend->id]);
        $comment = $god->comments()->create([
            'user_id' => $friend->id,
            'body' => 'Комментарий друга',
        ]);

        Passport::actingAs($viewer);
        $this->getJson('/api/comments/'.$comment->id)
            ->assertOk()
            ->assertJsonPath('data.body', 'Комментарий друга')
            ->assertJsonPath('data.is_friend', true)
            ->assertJsonPath('data.god.id', $god->id)
            ->assertJsonPath('data.god.is_friend', true);

        $this->getJson('/api/comments')->assertOk()
            ->assertJsonPath('data.0.god.name', 'Зевс');
    }

    public function test_api_creates_comment_with_current_user_as_author(): void
    {
        $owner = User::factory()->create();
        $reader = User::factory()->create();
        $god = $this->makeGod($owner);

        Passport::actingAs($reader);
        $this->postJson('/api/comments', [
            'god_id' => $god->id,
            'body' => 'Новый комментарий',
            'user_id' => $owner->id,
        ])->assertCreated()
            ->assertJsonPath('data.author.id', $reader->id)
            ->assertJsonPath('data.god.id', $god->id);
    }

    public function test_api_author_can_update_comment_but_stranger_cannot(): void
    {
        $owner = User::factory()->create();
        $stranger = User::factory()->create();
        $god = $this->makeGod($owner);
        $comment = $god->comments()->create([
            'user_id' => $owner->id,
            'body' => 'Старый текст',
        ]);

        Passport::actingAs($stranger);
        $this->putJson('/api/comments/'.$comment->id, ['body' => 'Чужая правка'])
            ->assertForbidden();

        Passport::actingAs($owner);
        $this->putJson('/api/comments/'.$comment->id, ['body' => 'Новый текст'])
            ->assertOk()
            ->assertJsonPath('data.body', 'Новый текст');
    }

    public function test_api_rejects_invalid_data_and_deleted_god_comments(): void
    {
        $owner = User::factory()->create();
        $god = $this->makeGod($owner);

        Passport::actingAs($owner);
        $this->postJson('/api/gods', ['name' => 'Недостаточно данных'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['badge', 'sphere', 'description']);

        $god->delete();
        $this->postJson('/api/comments', [
            'god_id' => $god->id,
            'body' => 'Комментарий',
        ])->assertUnprocessable()->assertJsonValidationErrors('god_id');
    }

    public function test_profile_only_shows_token_controls_for_owner(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $this->actingAs($owner)
            ->get(route('users.show', $owner))
            ->assertOk()
            ->assertSee('Создать API-токен');

        $this->get(route('users.show', $other))
            ->assertOk()
            ->assertDontSee('Создать API-токен');
    }

    private function makeGod(User $user): God
    {
        return $user->gods()->create([
            'name' => 'Зевс',
            'badge' => 'Божество',
            'sphere' => 'Небо',
            'description' => 'Бог неба',
        ]);
    }
}
