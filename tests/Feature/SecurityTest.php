<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class SecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_security_headers_are_sent_even_on_error_pages(): void
    {
        foreach (['/' => 200, '/posts/999' => 404] as $uri => $status) {
            $response = $this->get($uri)->assertStatus($status)
                ->assertHeader('X-Content-Type-Options', 'nosniff')
                ->assertHeader('X-Frame-Options', 'DENY');

            $policy = (string) $response->headers->get('Content-Security-Policy');
            $this->assertStringContainsString("script-src 'self';", $policy);
            $this->assertStringNotContainsString('unsafe-inline', $policy);
        }
    }

    public function test_hsts_is_sent_only_over_https(): void
    {
        $this->get('http://localhost/')->assertHeaderMissing('Strict-Transport-Security');
        $this->get('https://localhost/')->assertHeader('Strict-Transport-Security');
    }

    public function test_production_server_error_keeps_csp_and_hides_details(): void
    {
        config(['app.debug' => false]);
        Route::get('/boom', fn () => throw new \RuntimeException('secret detail'));

        $this->get('/boom')->assertStatus(500)
            ->assertHeader('Content-Security-Policy')
            ->assertDontSee('secret detail');
    }

    public function test_user_input_is_escaped(): void
    {
        $payload = '<script>alert(1)</script>';
        $post = Post::factory()->create(['title' => $payload, 'body' => $payload]);
        $post->user->update(['name' => $payload]);
        $this->actingAs($post->user);

        foreach (['posts.index', 'posts.show', 'posts.edit'] as $name) {
            $this->get(route($name, $name === 'posts.index' ? [] : $post))
                ->assertOk()
                ->assertDontSee($payload, false);
        }
    }

    public function test_writes_are_rate_limited(): void
    {
        $this->actingAs(User::factory()->create());

        for ($i = 0; $i < 20; $i++) {
            $this->post(route('posts.store'), ['title' => 'タイトル', 'body' => '本文'])->assertRedirect();
        }

        $this->post(route('posts.store'), ['title' => 'タイトル', 'body' => '本文'])->assertTooManyRequests();
        $this->get(route('posts.index'))->assertOk();
        $this->assertDatabaseCount('posts', 20);
    }
}
