<?php

use App\Mail\ComicSaved;
use App\Models\Category;
use App\Models\Comic;
use App\Models\User;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Mail;

beforeEach(function () {
    config(['mail.admin_address' => 'admin@example.com']);
    Mail::fake();

    $this->category = Category::factory()->create(['name' => 'Saga']);
    $this->comicForm = [
        'title' => 'Fresh comic',
        'description' => 'A brand new comic',
        'author' => 'Someone',
        'release_date' => '2026-01-01',
        'category_id' => $this->category->id,
    ];
});

test('posting a comic emails the admin', function () {
    $this->actingAs(User::factory()->create())
        ->post(route('comics.store'), $this->comicForm)
        ->assertRedirect(route('comics.index'));

    Mail::assertSent(ComicSaved::class, fn (ComicSaved $mail): bool => $mail->hasTo('admin@example.com')
        && $mail->comic->title === 'Fresh comic'
        && ! $mail->wasUpdated);
});

test('an admin adding a comic emails the admin', function () {
    $this->actingAs(User::factory()->create(['is_admin' => true]))
        ->post(route('admin.comics.store'), $this->comicForm)
        ->assertRedirect(route('admin.comics.index'));

    Mail::assertSent(ComicSaved::class, fn (ComicSaved $mail): bool => $mail->hasTo('admin@example.com')
        && $mail->comic->title === 'Fresh comic'
        && ! $mail->wasUpdated);
});

test('editing a comic emails the admin', function () {
    $admin = User::factory()->create(['is_admin' => true]);
    $comic = Comic::factory()->create(['user_id' => $admin->id, 'category_id' => $this->category->id]);

    $this->actingAs($admin)
        ->put(route('admin.comics.update', $comic->id), [...$this->comicForm, 'title' => 'Edited title'])
        ->assertRedirect(route('admin.comics.index'));

    Mail::assertSent(ComicSaved::class, fn (ComicSaved $mail): bool => $mail->hasTo('admin@example.com')
        && $mail->comic->title === 'Edited title'
        && $mail->wasUpdated);
});

test('a comic is still saved when the notification mail cannot be sent', function () {
    Exceptions::fake();
    Mail::shouldReceive('to')->andThrow(new RuntimeException('SMTP server unreachable'));

    $this->actingAs(User::factory()->create())
        ->post(route('comics.store'), $this->comicForm)
        ->assertRedirect(route('comics.index'));

    $this->assertDatabaseHas('comics', ['title' => 'Fresh comic']);
    Exceptions::assertReported(RuntimeException::class);
});

test('the notification mail shows the comic details', function () {
    $comic = Comic::factory()->create([
        'title' => 'Detailed comic',
        'author' => 'Ada',
        'user_id' => User::factory(['name' => 'Jane']),
        'category_id' => $this->category->id,
    ]);

    (new ComicSaved($comic))
        ->assertHasSubject('New comic: Detailed comic')
        ->assertSeeInHtml('Posted by:')
        ->assertSeeInHtml('Ada')
        ->assertSeeInHtml('Jane')
        ->assertSeeInHtml('Saga')
        ->assertSeeInHtml(route('comics.show', $comic->id));

    (new ComicSaved($comic, wasUpdated: true))
        ->assertHasSubject('Comic updated: Detailed comic')
        ->assertSeeInHtml('Updated by:');
});
