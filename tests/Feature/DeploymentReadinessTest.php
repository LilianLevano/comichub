<?php

use App\Mail\ContactAsked;
use App\Mail\FaqAsked;
use App\Models\Category;
use App\Models\Comic;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

test('the welcome page works before any comic is published', function () {
    $this->get(route('welcome'))
        ->assertOk()
        ->assertSee('No comics have been published yet.');
});

test('the welcome page shows the latest comic', function () {
    Comic::factory()->create([
        'title' => 'Latest comic',
        'user_id' => User::factory(),
        'category_id' => Category::factory(['name' => 'Saga']),
    ]);

    $this->get(route('welcome'))
        ->assertOk()
        ->assertSee('Latest comic')
        ->assertDontSee('No comics have been published yet.');
});

test('contact questions are mailed to the admin address', function () {
    config(['mail.admin_address' => 'admin@example.com']);
    Mail::fake();

    $this->post(route('contact.store'), ['question' => 'When is the next release?'])->assertRedirect();

    Mail::assertSent(ContactAsked::class, fn (ContactAsked $mail): bool => $mail->hasTo('admin@example.com'));
});

test('faq questions are mailed to the admin address', function () {
    config(['mail.admin_address' => 'admin@example.com']);
    Mail::fake();
    $category = Category::factory()->create(['name' => 'Saga']);

    $this->actingAs(User::factory()->create())
        ->post(route('faqs.store'), ['question' => 'Who drew this cover?', 'category_id' => $category->id])
        ->assertRedirect(route('faqs.index'));

    Mail::assertSent(FaqAsked::class, fn (FaqAsked $mail): bool => $mail->hasTo('admin@example.com'));
});

test('the admin address falls back to the from address when docker leaves it empty', function () {
    $previous = ['server' => $_SERVER['MAIL_ADMIN_ADDRESS'] ?? null, 'env' => $_ENV['MAIL_ADMIN_ADDRESS'] ?? null];
    $_SERVER['MAIL_ADMIN_ADDRESS'] = $_ENV['MAIL_ADMIN_ADDRESS'] = '';

    try {
        $mailConfig = require config_path('mail.php');
    } finally {
        foreach (['server' => '_SERVER', 'env' => '_ENV'] as $key => $global) {
            if ($previous[$key] === null) {
                unset($GLOBALS[$global]['MAIL_ADMIN_ADDRESS']);
            } else {
                $GLOBALS[$global]['MAIL_ADMIN_ADDRESS'] = $previous[$key];
            }
        }
    }

    expect($mailConfig['admin_address'])
        ->not->toBeEmpty()
        ->toBe(env('MAIL_FROM_ADDRESS', 'hello@example.com'));
});

test('the seeder keeps the demo passwords locally', function () {
    $this->seed();

    expect(Hash::check('hey', User::firstWhere('email', 'lilian@levano.com')->password))->toBeTrue();
});

test('the seeder creates a read-only test admin', function () {
    $this->seed();

    $testAdmin = User::firstWhere('email', 'testadmin@test.com');

    expect($testAdmin->is_admin)->toBeTruthy()
        ->and($testAdmin->is_read_only)->toBeTrue()
        ->and(Hash::check('Password1234', $testAdmin->password))->toBeTrue();
});

test('the seeder never gives demo accounts a known password in production', function () {
    app()['env'] = 'production';

    $this->artisan('db:seed', ['--force' => true])->assertSuccessful();

    $usersWithFactoryPassword = User::all()->filter(fn (User $user): bool => Hash::check('password', $user->password));

    expect(Hash::check('hey', User::firstWhere('email', 'lilian@levano.com')->password))->toBeFalse()
        ->and(Hash::check('test', User::firstWhere('email', 'test@test.com')->password))->toBeFalse()
        ->and(Hash::check('Password!321', User::firstWhere('email', 'admin@ehb.be')->password))->toBeFalse()
        ->and(Hash::check('Password1234', User::firstWhere('email', 'testadmin@test.com')->password))->toBeFalse()
        ->and($usersWithFactoryPassword)->toBeEmpty();
});
