<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreateShortenUrlTest extends TestCase
{
    use RefreshDatabase;

    public function test_endpoints(): void
    {
        $payload = ['original_url' => 'https://google.com'];

        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class);

        $response = $this->postJson('/create', $payload);

        $response->assertStatus(200);

        $this->assertDatabaseHas('urls', [
            'original_url' => 'https://google.com',
        ]);

        $shortenUrl = $response->json('shorten_url');

        $response = $this->get('/' . $shortenUrl);

        $response->assertRedirect('https://google.com');
    }
}
