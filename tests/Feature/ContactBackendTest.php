<?php

use App\Filament\Resources\ContactMessages\ContactMessageResource;
use App\Filament\Resources\ContactMessages\Pages\EditContactMessage;
use App\Filament\Resources\ContactMessages\Pages\ListContactMessages;
use App\Models\ContactMessage;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->artisan('db:seed', ['--class' => RolesAndPermissionsSeeder::class]);
    $this->admin = User::where('email', 'admin@example.com')->first();
});

test('admin can access contact messages list in filament', function () {
    $this->actingAs($this->admin);

    $message = ContactMessage::factory()->create([
        'name' => 'Sarah Ahmed',
        'email' => 'sarah@example.com',
        'subject' => 'General Inquiry',
    ]);

    Livewire::test(ListContactMessages::class)
        ->assertSuccessful()
        ->assertSee('Sarah Ahmed')
        ->assertSee('sarah@example.com')
        ->assertSee('General Inquiry');
});

test('admin can view and edit a contact message in filament', function () {
    $this->actingAs($this->admin);

    $message = ContactMessage::factory()->create([
        'name' => 'Zubair Ali',
        'email' => 'zubair@example.com',
        'subject' => 'Partnership Proposal',
        'message' => 'We would love to partner with Mehnaz Fatima Foundation.',
        'status' => 'new',
        'is_read' => false,
    ]);

    Livewire::test(EditContactMessage::class, ['record' => $message->getRouteKey()])
        ->assertSuccessful()
        ->assertFormSet([
            'name' => 'Zubair Ali',
            'email' => 'zubair@example.com',
            'subject' => 'Partnership Proposal',
        ])
        ->fillForm([
            'status' => 'in_review',
            'admin_notes' => 'Follow up scheduled for Monday.',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $message->refresh();
    expect($message->status)->toBe('in_review')
        ->and($message->admin_notes)->toBe('Follow up scheduled for Monday.')
        ->and($message->is_read)->toBeTrue();
});

test('filament navigation badge reflects unread contact inquiries count', function () {
    ContactMessage::factory()->count(3)->create(['is_read' => false]);
    ContactMessage::factory()->count(2)->read()->create();

    expect(ContactMessageResource::getNavigationBadge())->toBe('3');
});
