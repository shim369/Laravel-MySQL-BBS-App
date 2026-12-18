<?php

namespace Tests\Feature;

use App\Http\Requests\PostRequest;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PostTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_lists_posts_newest_first(): void
    {
        Post::factory()->create(['title' => '古い投稿', 'created_at' => now()->subDay()]);
        Post::factory()->create(['title' => '新しい投稿']);

        $this->get(route('posts.index'))->assertOk()->assertSeeInOrder(['2 posts', '新しい投稿', '古い投稿']);
    }

    public function test_empty_index_create_show_and_edit_pages_are_displayed(): void
    {
        $this->get(route('posts.index'))->assertOk()->assertSee('No posts yet');
        $post = Post::factory()->create(['title' => '表示する投稿']);
        $this->actingAs($post->user);
        $this->get(route('posts.create'))->assertOk();
        $this->get(route('posts.show', $post))->assertOk()->assertSee('表示する投稿');
        $this->get(route('posts.edit', $post))->assertOk()->assertSee('表示する投稿');
    }

    public function test_post_can_be_created_updated_and_deleted(): void
    {
        $this->actingAs($user = User::factory()->create());

        $this->post(route('posts.store'), ['title' => 'はじめまして', 'body' => "1行目\r\n2行目"])
            ->assertRedirect(route('posts.index'))
            ->assertSessionHas('status', '投稿しました');
        $this->assertDatabaseHas('posts', ['title' => 'はじめまして', 'body' => "1行目\n2行目"]);

        $post = Post::sole();
        $this->assertTrue($post->user->is($user));

        $this->patch(route('posts.update', $post), ['title' => '更新しました', 'body' => '本文'])
            ->assertRedirect(route('posts.show', $post))
            ->assertSessionHas('status', '投稿を更新しました');
        $this->assertDatabaseHas('posts', ['title' => '更新しました', 'body' => '本文']);

        $this->delete(route('posts.destroy', $post))
            ->assertRedirect(route('posts.index'))
            ->assertSessionHas('status', '投稿を削除しました');
        $this->assertModelMissing($post);
    }

    /**
     * @param  array<string, mixed>  $input
     */
    #[DataProvider('invalidInputs')]
    public function test_invalid_input_is_rejected(array $input, string $field, string $message): void
    {
        $this->actingAs(User::factory()->create());

        $this->from(route('posts.create'))
            ->followingRedirects()
            ->post(route('posts.store'), $input + ['title' => 'タイトル', 'body' => '本文'])
            ->assertOk()
            ->assertSee($message);

        $this->from(route('posts.create'))
            ->post(route('posts.store'), $input + ['title' => 'タイトル', 'body' => '本文'])
            ->assertSessionHasErrors([$field => $message]);

        $this->assertDatabaseEmpty('posts');
    }

    /**
     * @return array<string, array{array<string, mixed>, string, string}>
     */
    public static function invalidInputs(): array
    {
        return [
            'タイトルなし' => [['title' => ''], 'title', 'タイトルは必須です'],
            'タイトルが短い' => [['title' => 'あい'], 'title', '3 文字以上入力してください'],
            'タイトルが長い' => [['title' => str_repeat('あ', PostRequest::TITLE_MAX + 1)], 'title', '255 文字以内で入力してください'],
            'タイトルが配列' => [['title' => ['a', 'b', 'c']], 'title', 'タイトルは必須です'],
            '本文なし' => [['body' => ''], 'body', '本文は必須です'],
            '本文が長い' => [['body' => str_repeat('あ', PostRequest::BODY_MAX + 1)], 'body', '10000 文字以内で入力してください'],
            '本文が配列' => [['body' => ['x']], 'body', '本文は必須です'],
        ];
    }
}
