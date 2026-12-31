<?php

use App\Models\Training;
use App\Models\TrainingSetting;
use Database\Seeders\TrainingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('public trainings page renders all five seeded sections from the foundation document', function () {
    $this->seed(TrainingSeeder::class);

    $response = $this->get(route('trainings.index'));

    $response->assertOk()
        ->assertSee('Trainings &amp; Professional Development', false)
        ->assertSee('images/default-breadcrum.jpg', false)
        ->assertDontSee('Investing in the continuous professional growth of our teachers, rehabilitation team, management, and parents since our earliest years.')
        ->assertDontSee('sticky top-14 sm:top-20 z-20', false)
        ->assertSee('Recent Sessions at MFF')
        ->assertSee('Supporting Children with Speech and Hearing Challenges')
        ->assertSee('Miss Karishma, Speech Pathologist')
        ->assertSee('Launch of Project-Based Learning (PBL)')
        ->assertSee('Pakistan Sign Language (two-day visit)')
        ->assertSee('Training Outside Gilgit (Past Years)')
        ->assertSee('Ms. Fozia Khwaja')
        ->assertSee('Amin Maktab, Lahore')
        ->assertSee('Whole School Improvement Programme')
        ->assertSee('PDCN')
        ->assertSee("Teachers' Experiences: Internships at ISOI")
        ->assertSee('Ms. Jamila Akhter')
        ->assertSee('Ms. Shahida Sultan')
        ->assertSee('Early Training and Workshops in Gilgit')
        ->assertSee('Ms. Zulaikha, Ms. Shaista')
        ->assertSee('March to June 2009')
        ->assertSee('September to December 2009')
        ->assertSee('Online Trainings &amp; Sessions', false)
        ->assertSee('Details to be added.');
});

test('public trainings page excludes inactive training records and displays online sessions when published', function () {
    Training::factory()->recentMff()->create([
        'title' => 'Active Campus Workshop',
        'is_active' => true,
    ]);

    Training::factory()->recentMff()->inactive()->create([
        'title' => 'Hidden Draft Session',
    ]);

    Training::factory()->onlineSession()->create([
        'title' => 'Virtual Inclusive Pedagogy Webinar',
        'facilitator' => 'Dr. Amina Karim',
        'external_url' => 'https://example.org/webinar',
        'is_active' => true,
    ]);

    $response = $this->get(route('trainings.index'));

    $response->assertOk()
        ->assertSee('Active Campus Workshop')
        ->assertDontSee('Hidden Draft Session')
        ->assertSee('Virtual Inclusive Pedagogy Webinar')
        ->assertSee('Open Session Link')
        ->assertDontSee('Details to be added.');
});

test('public trainings page returns not found when disabled in settings', function () {
    TrainingSetting::current()->update(['is_active' => false]);

    $this->get(route('trainings.index'))
        ->assertNotFound();
});

test('training alias routes redirect to /trainings', function (string $aliasPath) {
    $this->get($aliasPath)->assertRedirect('/trainings');
})->with([
    '/training',
    '/professional-development',
    '/trainings-and-professional-development',
    '/about/trainings',
    '/programs/trainings',
]);
