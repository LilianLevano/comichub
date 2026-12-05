<?php

use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Route::get('/_test/client', fn (Request $request): array => [
        'ip' => $request->ip(),
        'secure' => $request->isSecure(),
        'host' => $request->getHost(),
    ]);
});

afterEach(function () {
    Request::setTrustedHosts([]);
});

test('web responses carry the security headers', function () {
    $this->get('/login')
        ->assertOk()
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
        ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
        ->assertHeader('Cross-Origin-Opener-Policy', 'same-origin')
        ->assertHeaderMissing('Strict-Transport-Security');
});

test('the content security policy allows the CDNs the layouts load from', function () {
    $policy = $this->get('/login')->headers->get('Content-Security-Policy');

    expect($policy)
        ->toContain("script-src 'self' 'unsafe-inline' 'unsafe-eval' https://cdn.jsdelivr.net")
        ->toContain("style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://fonts.bunny.net")
        ->toContain("frame-ancestors 'self'")
        ->toContain("object-src 'none'")
        ->not->toContain('upgrade-insecure-requests');
});

test('https responses in production enable HSTS and upgrade insecure requests', function () {
    app()['env'] = 'production';

    $response = $this->get('https://localhost/login')
        ->assertOk()
        ->assertHeader('Strict-Transport-Security', 'max-age=31536000');

    expect($response->headers->get('Content-Security-Policy'))->toContain('upgrade-insecure-requests');
});

test('forwarded headers are trusted from cloudflare and the docker network', function (string $proxyIp) {
    $this->withServerVariables(['REMOTE_ADDR' => $proxyIp])
        ->withHeaders(['X-Forwarded-For' => '198.51.100.7', 'X-Forwarded-Proto' => 'https'])
        ->getJson('/_test/client')
        ->assertExactJson(['ip' => '198.51.100.7', 'secure' => true, 'host' => 'localhost']);
})->with([
    'cloudflared container' => '172.18.0.3',
    'reverse proxy on the server' => '127.0.0.1',
    'cloudflare edge' => '104.16.0.10',
    'cloudflare edge over ipv6' => '2606:4700::1',
]);

test('forwarded headers from any other address are ignored', function () {
    $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.9'])
        ->withHeaders(['X-Forwarded-For' => '198.51.100.7', 'X-Forwarded-Proto' => 'https'])
        ->getJson('/_test/client')
        ->assertExactJson(['ip' => '203.0.113.9', 'secure' => false, 'host' => 'localhost']);
});

test('a trusted proxy cannot change the host through X-Forwarded-Host', function () {
    $this->withServerVariables(['REMOTE_ADDR' => '172.18.0.3'])
        ->withHeaders(['X-Forwarded-Host' => 'evil.example'])
        ->getJson('/_test/client')
        ->assertJsonPath('host', 'localhost');
});

test('requests for a host other than the app url are rejected in production', function () {
    app()['env'] = 'production';
    config(['app.url' => 'https://comichub.example.com']);

    $this->get('https://comichub.example.com/login')->assertOk();
    $this->get('https://evil.example/login')->assertBadRequest();
});

test('form submissions that write data or send mail are throttled', function (string $uri) {
    $route = Route::getRoutes()->match(Request::create($uri, 'POST'));

    expect($route->gatherMiddleware())->toContain('throttle:forms');
})->with([
    'contact' => '/contact',
    'faq question' => '/faqs',
    'new comic' => '/comics',
    'comment' => '/comics/1/comments',
    'register' => '/register',
    'forgot password' => '/forgot-password',
]);

test('a visitor cannot flood the contact form', function () {
    config(['mail.admin_address' => 'admin@example.com']);
    Mail::fake();

    foreach (range(1, 10) as $attempt) {
        $this->post(route('contact.store'), ['question' => 'Is this comic available?'])->assertRedirect();
    }

    $this->post(route('contact.store'), ['question' => 'Is this comic available?'])->assertTooManyRequests();
});

test('guests cannot submit a comic or upload a cover', function () {
    Storage::fake('public');

    $this->post('/comics', [
        'title' => 'Guest comic',
        'description' => 'Uploaded without an account',
        'author' => 'Anonymous',
        'release_date' => '2026-01-01',
        'category_id' => Category::factory()->create(['name' => 'Saga'])->id,
        'image' => UploadedFile::fake()->create('cover.jpg', 100, 'image/jpeg'),
    ])->assertRedirect(route('login'));

    expect(Storage::disk('public')->allFiles())->toBeEmpty();
    $this->assertDatabaseMissing('comics', ['title' => 'Guest comic']);
});

test('logged in users can still submit a comic', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->post('/comics', [
        'title' => 'My comic',
        'description' => 'A comic about comics',
        'author' => 'Me',
        'release_date' => '2026-01-01',
        'category_id' => Category::factory()->create(['name' => 'Saga'])->id,
    ])->assertRedirect(route('comics.index'));

    $this->assertDatabaseHas('comics', ['title' => 'My comic', 'user_id' => $user->id]);
});
