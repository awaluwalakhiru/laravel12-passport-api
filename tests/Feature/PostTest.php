<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Passport\Passport;
use Symfony\Component\HttpFoundation\Response as HttpResponse;
use Tests\TestCase;

class PostTest extends TestCase
{
    use RefreshDatabase;

    // public function test_index_returns_posts_for_authenticated_user()
    // {
    //     $user = User::factory()->create();
    //     Post::factory()->count(3)->create(['user_id' => $user->id]);

    //     Passport::actingAs($user);

    //     $response = $this->getJson('/api/posts');

    //     $response->assertStatus(HttpResponse::HTTP_FOUND);
    // }

    // public function test_unauthenticated_requests_to_posts_endpoints_are_blocked()
    // {
    //     $post = Post::factory()->create();

    //     $this->getJson('/api/posts')->assertStatus(HttpResponse::HTTP_UNAUTHORIZED);
    //     $this->postJson('/api/posts', [])->assertStatus(HttpResponse::HTTP_UNAUTHORIZED);
    //     $this->getJson('/api/posts/' . $post->id)->assertStatus(HttpResponse::HTTP_UNAUTHORIZED);
    //     $this->putJson('/api/posts/' . $post->id, [])->assertStatus(HttpResponse::HTTP_UNAUTHORIZED);
    //     $this->deleteJson('/api/posts/' . $post->id)->assertStatus(HttpResponse::HTTP_UNAUTHORIZED);
    // }

    // public function test_store_creates_post_and_returns_201()
    // {
    //     $user = User::factory()->create();
    //     Passport::actingAs($user);

    //     $payload = ['title' => 'New Post', 'body' => 'Post body content'];

    //     $response = $this->postJson('/api/posts', $payload);

    //     $response->assertStatus(HttpResponse::HTTP_CREATED)
    //         ->assertJsonFragment(['message' => 'Post created']);

    //     $this->assertDatabaseHas('posts', ['title' => 'New Post', 'user_id' => $user->id]);
    // }

    // public function test_show_returns_post()
    // {
    //     $user = User::factory()->create();
    //     $post = Post::factory()->create(['user_id' => $user->id]);
    //     Passport::actingAs($user);

    //     $response = $this->getJson('/api/posts/' . $post->id);

    //     $response->assertStatus(HttpResponse::HTTP_FOUND);
    // }

    // public function test_update_updates_post()
    // {
    //     $user = User::factory()->create();
    //     $post = Post::factory()->create(['user_id' => $user->id]);
    //     Passport::actingAs($user);

    //     $payload = ['title' => 'Updated Title', 'body' => 'Updated body'];

    //     $response = $this->putJson('/api/posts/' . $post->id, $payload);

    //     $response->assertStatus(HttpResponse::HTTP_OK)
    //         ->assertJsonFragment(['message' => 'Post updated']);

    //     $this->assertDatabaseHas('posts', ['id' => $post->id, 'title' => 'Updated Title']);
    // }

    // public function test_destroy_deletes_post()
    // {
    //     $user = User::factory()->create();
    //     $post = Post::factory()->create(['user_id' => $user->id]);
    //     Passport::actingAs($user);

    //     $response = $this->deleteJson('/api/posts/' . $post->id);

    //     $response->assertStatus(HttpResponse::HTTP_NO_CONTENT)
    //         ->assertJsonFragment(['message' => 'Post deleted']);

    //     $this->assertDatabaseMissing('posts', ['id' => $post->id]);
    // }
}
