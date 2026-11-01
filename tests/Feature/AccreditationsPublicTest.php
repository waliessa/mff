<?php

use App\Models\Accreditation;
use App\Models\AchievementAward;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('public accreditations and achievements page returns 200 and renders sections', function () {
    Accreditation::factory()->create([
        'title' => 'Registered with SECP Pakistan',
        'badge' => 'Section 42 Non-Profit',
        'is_active' => true,
    ]);

    AchievementAward::factory()->create([
        'title' => 'National Inclusive Sports Gold Medal',
        'category' => 'Sports',
        'is_active' => true,
    ]);

    $response = $this->get(route('accreditations.index'));

    $response->assertSuccessful()
        ->assertSee('Home')
        ->assertSee('About Us')
        ->assertSee('Accreditations &amp; Achievements', false)
        ->assertSee('Institutional Accreditations &amp; Certifications', false)
        ->assertSee('Registered with SECP Pakistan')
        ->assertSee('Section 42 Non-Profit')
        ->assertSee('Major Achievements &amp; Awards', false)
        ->assertSee('National Inclusive Sports Gold Medal')
        ->assertSee('Governance, Audits &amp; Compliance Assurances', false)
        ->assertSee(route('achievements.index'));
});

test('inactive accreditations and achievements are excluded', function () {
    Accreditation::factory()->create([
        'title' => 'Secret Inactive Accreditation',
        'is_active' => false,
    ]);

    AchievementAward::factory()->create([
        'title' => 'Draft Inactive Achievement',
        'is_active' => false,
    ]);

    $response = $this->get(route('accreditations.index'));

    $response->assertSuccessful()
        ->assertDontSee('Secret Inactive Accreditation')
        ->assertDontSee('Draft Inactive Achievement');
});

test('alternate and legacy routes redirect to accreditations-and-achievements', function () {
    $this->get('/accreditations')->assertRedirect('/accreditations-and-achievements');
    $this->get('/achievements-and-accreditations')->assertRedirect('/accreditations-and-achievements');
    $this->get('/about/accreditations')->assertRedirect('/accreditations-and-achievements');
    $this->get('/about/accreditations-and-achievements')->assertRedirect('/accreditations-and-achievements');
});
