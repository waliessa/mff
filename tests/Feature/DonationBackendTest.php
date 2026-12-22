<?php

use App\Filament\Pages\ManageDonationPage;
use App\Models\DonationSetting;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->artisan('db:seed', ['--class' => RolesAndPermissionsSeeder::class]);
    $this->admin = User::where('email', 'admin@example.com')->first();
});

test('admin can access donation page settings in filament', function () {
    $this->actingAs($this->admin);

    Livewire::test(ManageDonationPage::class)
        ->assertSuccessful()
        ->assertSee('Hero & Breadcrumb')
        ->assertSee('Main Story & Appeal')
        ->assertSee('Donations within Pakistan')
        ->assertSee('Donations outside of Pakistan')
        ->assertDontSee('Receipt & Tax Exemption')
        ->assertDontSee('Giving Cards & FAQs');
});

test('admin can view and save donation page settings in filament', function () {
    $this->actingAs($this->admin);

    $settings = DonationSetting::current();

    Livewire::test(ManageDonationPage::class)
        ->assertSuccessful()
        ->fillForm([
            'hero_title' => 'Transforming Young Lives Through Quality Giving',
            'intro_heading' => 'Your Giving Makes a Real Difference',
            'breadcrumb_detail_text' => 'Direct support for inclusive schooling and therapy in GB.',
            'kicker' => 'GIVE WITH CONFIDENCE',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('donation_settings', [
        'id' => $settings->id,
        'hero_title' => 'Transforming Young Lives Through Quality Giving',
        'intro_heading' => 'Your Giving Makes a Real Difference',
        'breadcrumb_detail_text' => 'Direct support for inclusive schooling and therapy in GB.',
        'kicker' => 'GIVE WITH CONFIDENCE',
    ]);
});

test('admin can update bank details directly from donation page settings and syncs with account', function () {
    $this->actingAs($this->admin);

    $settings = DonationSetting::current();

    Livewire::test(ManageDonationPage::class)
        ->assertSuccessful()
        ->fillForm([
            'bank_name' => 'Soneri Bank Custom',
            'account_title' => 'MFF Special Account',
            'account_number' => '998877665544',
            'iban' => 'PK79SONE9988776655443322',
            'swift_code' => 'SONECUSTOM',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('donation_settings', [
        'id' => $settings->id,
        'bank_name' => 'Soneri Bank Custom',
        'account_title' => 'MFF Special Account',
        'account_number' => '998877665544',
        'iban' => 'PK79SONE9988776655443322',
        'swift_code' => 'SONECUSTOM',
    ]);

    $this->assertDatabaseHas('donation_accounts', [
        'bank_name' => 'Soneri Bank Custom',
        'account_number' => '998877665544',
    ]);
});
