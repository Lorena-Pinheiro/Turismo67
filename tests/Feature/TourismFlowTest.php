<?php

use App\Enums\UserRole;
use App\Models\Category;
use App\Models\TourismEvent;
use App\Models\User;

beforeEach(function () {
    Category::create(['name' => 'Música', 'active' => true]);
});

test('organizer can create event and curator can moderate it', function () {
    $organizer = User::factory()->create(['role' => UserRole::Organizer]);
    $curator = User::factory()->create(['role' => UserRole::Curator]);

    $response = $this->actingAs($organizer)->post(route('events.store'), [
        'name' => 'Show no parque',
        'description' => 'Apresentação cultural aberta ao público.',
        'category' => 'Música',
        'date' => now()->addWeek()->toDateString(),
        'startTime' => '18:00',
        'endTime' => '21:00',
        'venue' => 'Parque das Nações',
        'address' => 'Avenida Afonso Pena',
        'ticketType' => 'Gratuito',
        'price' => 0,
        'image' => 'https://example.com/show.jpg',
    ]);

    $response->assertRedirect();

    $event = TourismEvent::where('name', 'Show no parque')->firstOrFail();
    expect($event->status)->toBe('pending');

    $this->actingAs($curator)->post(route('events.approve', $event))
        ->assertRedirect();

    expect($event->fresh()->status)->toBe('approved');
    expect($event->fresh()->reviewed_by)->toBe($curator->id);
});

test('curator can reject event with a reason', function () {
    $organizer = User::factory()->create(['role' => UserRole::Organizer]);
    $curator = User::factory()->create(['role' => UserRole::Curator]);
    $category = Category::firstOrFail();

    $event = TourismEvent::create([
        'organizer_id' => $organizer->id,
        'category_id' => $category->id,
        'name' => 'Evento incompleto',
        'description' => 'Descrição inicial.',
        'date' => now()->addDays(5)->toDateString(),
        'start_time' => '18:00',
        'end_time' => '20:00',
        'venue' => 'Praça Central',
        'address' => 'Rua Principal',
        'image' => 'https://example.com/event.jpg',
        'ticket_type' => 'free',
        'price' => 0,
        'status' => 'pending',
    ]);

    $this->actingAs($curator)->post(route('events.reject', $event), [
        'reason' => 'Informe a estrutura de acessibilidade disponível no local.',
    ])->assertRedirect();

    $event->refresh();
    expect($event->status)->toBe('rejected');
    expect($event->rejection_reason)->not->toBeNull();
});

test('only admin can manage curators and categories', function () {
    $organizer = User::factory()->create(['role' => UserRole::Organizer]);
    $admin = User::factory()->create(['role' => UserRole::Admin]);

    $this->actingAs($organizer)->post(route('admin.categories.store'), ['name' => 'Cinema'])
        ->assertForbidden();

    $this->actingAs($admin)->post(route('admin.categories.store'), ['name' => 'Cinema'])
        ->assertRedirect();

    expect(Category::where('name', 'Cinema')->exists())->toBeTrue();
});

test('only organizers can create events', function () {
    $curator = User::factory()->create(['role' => UserRole::Curator]);
    $category = Category::firstOrFail();

    $this->actingAs($curator)->post(route('events.store'), [
        'name' => 'Evento bloqueado',
        'description' => 'Este envio deve ser proibido.',
        'category' => $category->name,
        'date' => now()->addWeek()->toDateString(),
        'startTime' => '18:00',
        'endTime' => '21:00',
        'venue' => 'Centro',
        'address' => 'Rua Principal',
        'ticketType' => 'Gratuito',
        'price' => 0,
        'image' => 'https://example.com/event.jpg',
    ])->assertForbidden();
});

test('event image url is validated', function () {
    $organizer = User::factory()->create(['role' => UserRole::Organizer]);

    $this->actingAs($organizer)->post(route('events.store'), [
        'name' => 'Evento inválido',
        'description' => 'A imagem informada é inválida.',
        'category' => Category::firstOrFail()->name,
        'date' => now()->addWeek()->toDateString(),
        'startTime' => '18:00',
        'endTime' => '21:00',
        'venue' => 'Centro',
        'address' => 'Rua Principal',
        'ticketType' => 'Gratuito',
        'price' => 0,
        'image' => 'not-a-url',
    ])->assertSessionHasErrors('image');
});

test('public agenda does not expose curator emails', function () {
    User::factory()->create([
        'name' => 'Curadora Pública',
        'email' => 'private-curator@example.test',
        'role' => UserRole::Curator,
        'active' => true,
    ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('welcome')
            ->missing('curators.0.email'),
        );
});

test('public agenda filters approved future events', function () {
    $organizer = User::factory()->create(['role' => UserRole::Organizer]);
    $category = Category::firstOrFail();

    TourismEvent::create([
        'organizer_id' => $organizer->id,
        'category_id' => $category->id,
        'name' => 'Festival Público',
        'description' => 'Evento aprovado.',
        'date' => now()->addDays(10)->toDateString(),
        'start_time' => '10:00',
        'end_time' => '12:00',
        'venue' => 'Praça do Rádio',
        'address' => 'Centro',
        'image' => 'https://example.com/festival.jpg',
        'ticket_type' => 'free',
        'price' => 0,
        'status' => 'approved',
    ]);

    $this->get(route('home', ['search' => 'Festival Público']))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->has('events'));
});

test('event moderation creates an organizer database notification', function () {
    $organizer = User::factory()->create(['role' => UserRole::Organizer]);
    $curator = User::factory()->create(['role' => UserRole::Curator]);
    $category = Category::firstOrFail();

    $event = TourismEvent::factory()->create([
        'organizer_id' => $organizer->id,
        'category_id' => $category->id,
    ]);

    $this->actingAs($curator)
        ->post(route('events.approve', $event))
        ->assertRedirect();

    expect($organizer->fresh()->notifications)->toHaveCount(1);
});

test('admin can feature an approved event', function () {
    $organizer = User::factory()->create(['role' => UserRole::Organizer]);
    $admin = User::factory()->create(['role' => UserRole::Admin]);
    $category = Category::firstOrFail();

    $event = TourismEvent::factory()->create([
        'organizer_id' => $organizer->id,
        'category_id' => $category->id,
        'status' => 'approved',
    ]);

    $this->actingAs($admin)
        ->patch(route('admin.events.featured', $event))
        ->assertRedirect();

    expect($event->fresh()->featured)->toBeTrue();
});

test('organizer can delete an owned event', function () {
    $organizer = User::factory()->create(['role' => UserRole::Organizer]);
    $category = Category::firstOrFail();
    $event = TourismEvent::factory()->create([
        'organizer_id' => $organizer->id,
        'category_id' => $category->id,
    ]);

    $this->actingAs($organizer)
        ->delete(route('events.destroy', $event))
        ->assertRedirect();

    expect(TourismEvent::find($event->id))->toBeNull();
});
