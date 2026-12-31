<?php

use App\Filament\Resources\DonorFeedbacks\Pages\EditDonorFeedback;
use App\Filament\Resources\DonorFeedbacks\Pages\ListDonorFeedbacks;
use App\Models\DonationSetting;
use App\Models\DonorFeedback;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('public donation page renders the donor feedback form and live preview', function () {
    DonationSetting::factory()->create();

    $response = $this->get(route('donate'));

    $response->assertSuccessful()
        ->assertSee('Your Note for the Donor Scroll')
        ->assertSee("Write a public note about why you're choosing to give!", false)
        ->assertSee('Post my donation amount')
        ->assertSee('Post my name')
        ->assertSee('Honor or remember someone with your gift?')
        ->assertSee('Whom do you want to recognize?')
        ->assertSee('Your relationship to them:')
        ->assertSee('Live Scroll Preview');
});

test('visitor can submit donor feedback with honor tribute', function () {
    DonationSetting::factory()->create();

    $response = $this->post(route('donate.feedback'), [
        'donor_name' => 'Ayesha Karim',
        'donor_email' => 'AYESHA@example.com',
        'donation_amount' => '15000',
        'currency' => 'PKR',
        'note' => 'Happy to support inclusive education for children in Gilgit-Baltistan!',
        'post_amount' => '1',
        'post_name' => '1',
        'tribute_type' => 'honor',
        'honoree_name' => 'Muhammad Ali',
        'honoree_relationship' => 'Father',
    ]);

    $response->assertRedirect(route('donate').'#donor-feedback')
        ->assertSessionHas('feedback_success');

    $this->assertDatabaseHas('donor_feedback', [
        'donor_name' => 'Ayesha Karim',
        'donor_email' => 'ayesha@example.com',
        'donation_amount' => 15000.00,
        'currency' => 'PKR',
        'note' => 'Happy to support inclusive education for children in Gilgit-Baltistan!',
        'post_amount' => true,
        'post_name' => true,
        'tribute_type' => 'honor',
        'honoree_name' => 'Muhammad Ali',
        'honoree_relationship' => 'Father',
        'is_approved' => false,
        'is_read' => false,
    ]);
});

test('visitor can submit anonymous donor feedback without tribute', function () {
    DonationSetting::factory()->create();

    $response = $this->post(route('donate.feedback'), [
        'donor_name' => 'Secret Supporter',
        'donation_amount' => '250',
        'currency' => 'USD',
        'note' => 'Keep up the wonderful work!',
        'post_amount' => '0',
        'post_name' => '0',
        'tribute_type' => '',
        'honoree_name' => 'Ignored Name',
        'honoree_relationship' => 'Ignored Relation',
    ]);

    $response->assertRedirect(route('donate').'#donor-feedback')
        ->assertSessionHas('feedback_success');

    $this->assertDatabaseHas('donor_feedback', [
        'donor_name' => 'Secret Supporter',
        'currency' => 'USD',
        'note' => 'Keep up the wonderful work!',
        'post_amount' => false,
        'post_name' => false,
        'tribute_type' => null,
        'honoree_name' => null,
        'honoree_relationship' => null,
        'is_approved' => false,
    ]);
});

test('donor feedback requires a note within 150 characters', function () {
    $this->post(route('donate.feedback'), [
        'note' => '',
    ])
        ->assertRedirect(route('donate').'#donor-feedback')
        ->assertSessionHasErrors([
            'note' => 'Please write a public note for the Donor Scroll.',
        ]);

    $this->post(route('donate.feedback'), [
        'note' => str_repeat('a', 151),
    ])
        ->assertRedirect(route('donate').'#donor-feedback')
        ->assertSessionHasErrors([
            'note' => 'Your note for the Donor Scroll may not exceed 150 characters.',
        ]);
});

test('donor feedback requires honoree name when honor or remember is selected', function (string $tributeType) {
    $this->post(route('donate.feedback'), [
        'note' => 'Supporting a great cause.',
        'tribute_type' => $tributeType,
        'honoree_name' => '',
    ])
        ->assertRedirect(route('donate').'#donor-feedback')
        ->assertSessionHasErrors([
            'honoree_name' => 'Please enter whom you want to recognize.',
        ]);
})->with(['honor', 'remember']);

test('donor feedback rejects invalid tribute type and invalid email', function () {
    $this->post(route('donate.feedback'), [
        'note' => 'Supporting MFF.',
        'donor_email' => 'not-an-email',
        'tribute_type' => 'celebrate',
    ])
        ->assertRedirect(route('donate').'#donor-feedback')
        ->assertSessionHasErrors([
            'donor_email' => 'Please enter a valid email address.',
            'tribute_type' => 'Please choose Honor or Remember for your tribute.',
        ]);
});

test('public donor scroll displays only approved notes and respects privacy flags', function () {
    DonationSetting::factory()->create();

    DonorFeedback::factory()->approved()->inHonorOf('Dr. Mehnaz', 'Mentor')->create([
        'donor_name' => 'Zainab Ali',
        'donor_email' => 'private-zainab@example.com',
        'donation_amount' => 12500,
        'currency' => 'PKR',
        'note' => 'Inspiring mission for every child!',
        'post_name' => true,
        'post_amount' => true,
    ]);

    DonorFeedback::factory()->approved()->create([
        'donor_name' => 'Hidden Donor Name',
        'donor_email' => 'hidden@example.com',
        'donation_amount' => 99999,
        'currency' => 'PKR',
        'note' => 'Quietly cheering for all the students.',
        'post_name' => false,
        'post_amount' => false,
    ]);

    DonorFeedback::factory()->create([
        'donor_name' => 'Pending Moderator User',
        'note' => 'This note is awaiting moderation approval.',
        'is_approved' => false,
    ]);

    $response = $this->get(route('donate'));

    $response->assertSuccessful()
        ->assertSee('Zainab Ali')
        ->assertSee('PKR 12,500')
        ->assertSee('In Honor of')
        ->assertSee('Dr. Mehnaz')
        ->assertSee('Mentor')
        ->assertSee('Inspiring mission for every child!')
        ->assertSee('Anonymous Supporter')
        ->assertSee('Quietly cheering for all the students.')
        ->assertDontSee('private-zainab@example.com')
        ->assertDontSee('Hidden Donor Name')
        ->assertDontSee('99,999')
        ->assertDontSee('Pending Moderator User')
        ->assertDontSee('This note is awaiting moderation approval.');
});

test('admin can list and approve donor feedback in filament', function () {
    $this->artisan('db:seed', ['--class' => RolesAndPermissionsSeeder::class]);
    $admin = User::where('email', 'admin@example.com')->first();

    $feedback = DonorFeedback::factory()->inMemoryOf('Haji Karim', 'Father')->create([
        'donor_name' => 'Salman Shah',
        'note' => 'In loving memory of my father.',
        'is_approved' => false,
        'is_read' => false,
    ]);

    $this->actingAs($admin);

    Livewire::test(ListDonorFeedbacks::class)
        ->assertSuccessful()
        ->assertCanSeeTableRecords([$feedback]);

    Livewire::test(EditDonorFeedback::class, ['record' => $feedback->getRouteKey()])
        ->assertSuccessful()
        ->fillForm([
            'is_approved' => true,
            'admin_notes' => 'Verified and approved for public scroll.',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('donor_feedback', [
        'id' => $feedback->id,
        'is_approved' => true,
        'is_read' => true,
        'admin_notes' => 'Verified and approved for public scroll.',
    ]);
});
