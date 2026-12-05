<?php

use App\Models\Category;
use App\Models\Comic;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Comic::factory()->create([
        'image_path' => null,
        'user_id' => User::factory(),
        'category_id' => Category::factory(['name' => 'Saga']),
    ]);
});

test('pages load the logo from the public storage', function (string $page) {
    $this->get($page)
        ->assertOk()
        ->assertSee(asset('storage/logo.png'), false)
        ->assertDontSee('"/logo.png"', false);
})->with(['welcome page' => '/', 'site layout' => '/comics', 'guest layout' => '/login']);

test('comics without a cover show the dummy image from the public storage', function () {
    $this->get(route('comics.index'))
        ->assertOk()
        ->assertSee(asset('storage/dummy-image.jpg'), false);
});

test('the shared images exist on the public disk', function (string $file) {
    expect(Storage::disk('public')->exists($file))->toBeTrue();
})->with(['logo.png', 'dummy-image.jpg']);
