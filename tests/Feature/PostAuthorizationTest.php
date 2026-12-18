<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PostAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_read_but_must_log_in_to_write(): void
    {
        $post = Post::factory()->create(['title' => '元のタイトル']);

        $this->get(route('posts.index'))->assertOk()->assertSee($post->user->name);
        $this->get(route('posts.show', $post))->assertOk()->assertDontSee(route('posts.edit', $post));

        $this->get(route('posts.create'))->assertRedirect(route('login'));
        $this->get(route('posts.edit', $post))->assertRedirect(route('login'));
        $this->post(route('posts.store'), ['title' => 'タイトル', 'body' => '本文'])->assertRedirect(route('login'));
        $this->patch(route('posts.update', $post), ['title' => 'タイトル', 'body' => '本文'])->assertRedirect(route('login'));
        $this->delete(route('posts.destroy', $post))->assertRedirect(route('login'));

        $this->assertSame(['元のタイトル'], Post::pluck('title')->all());
    }

    public function test_user_cannot_edit_or_delete_posts_of_others_or_posts_without_an_owner(): void
    {
        $this->actingAs(User::factory()->create());

        foreach ([Post::factory()->create(), Post::factory()->create(['user_id' => null])] as $post) {
            $this->get(route('posts.show', $post))->assertOk()
                ->assertDontSee(route('posts.edit', $post))
                ->assertDontSee('delete-modal');
            $this->get(route('posts.edit', $post))->assertForbidden();
            $this->patch(route('posts.update', $post), ['title' => '書き換え', 'body' => '本文'])->assertForbidden();
            $this->delete(route('posts.destroy', $post))->assertForbidden();
            $this->assertSame($post->title, $post->fresh()->title);
        }
    }

    public function test_owner_sees_actions_and_cannot_hand_the_post_to_someone_else(): void
    {
        $post = Post::factory()->create();
        $other = User::factory()->create();
        $this->actingAs($post->user);

        $this->get(route('posts.show', $post))->assertSee(route('posts.edit', $post))->assertSee('delete-modal');
        $this->patch(route('posts.update', $post), ['title' => 'タイトル', 'body' => '本文', 'user_id' => $other->id])
            ->assertRedirect(route('posts.show', $post));
        $this->post(route('posts.store'), ['title' => 'なりすまし', 'body' => '本文', 'user_id' => $other->id]);

        $this->assertDatabaseMissing('posts', ['user_id' => $other->id]);
    }
}
