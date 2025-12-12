<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\News;
use App\Models\Comment;
use Laravel\Passport\Passport;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('passport:client', ['--personal' => true, '--name' => 'Test Client'])
            ->expectsQuestion('Which user provider should this client use to retrieve users?', 'users');
    }

    public function test_user_can_register()
    {
        $response = $this->postJson('/api/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'confirm_password' => 'password',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure(['success', 'message', 'data' => ['token', 'name']]);
    }

    public function test_user_can_login()
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'test@example.com',
            'password' => 'password',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure(['success', 'message', 'data' => ['token', 'name']]);
    }

    public function test_create_news_and_comment()
    {
        Storage::fake('public');
        $user = User::factory()->create();
        Passport::actingAs($user);

        $file = UploadedFile::fake()->image('news.jpg');

        $response = $this->postJson('/api/news', [
            'title' => 'Test News',
            'content' => 'Content',
            'image' => $file,
        ]);

        $response->assertStatus(201)
            ->assertJson(['success' => true]);

        $newsId = $response->json('data.id');

        // Test Comment
        $commentResponse = $this->postJson('/api/comments', [
            'news_id' => $newsId,
            'content' => 'Nice news!',
        ]);

        $commentResponse->assertStatus(201)
            ->assertJson(['success' => true]);
    }
}
