<?php

use App\Models\DonationSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('public donation page returns 200 and renders hero banner and breadcrumbs', function () {
    $setting = DonationSetting::factory()->create([
        'hero_title' => 'Your Giving Makes a Difference.',
        'hero_breadcrumb_label' => 'Donate',
        'breadcrumb_detail_text' => 'Empowering every learner with dignity and quality education.',
    ]);

    $response = $this->get(route('donate'));

    $response->assertSuccessful()
        ->assertSee('Home')
        ->assertSee('Get Involved')
        ->assertSee('Donate')
        ->assertSee('Your Giving Makes a Difference.')
        ->assertSee('Empowering every learner with dignity and quality education.');
});

test('public donation page aliases redirect to canonical donate route', function () {
    $this->get('/donations')->assertRedirect(route('donate'));
    $this->get('/donation')->assertRedirect(route('donate'));
    $this->get('/give')->assertRedirect(route('donate'));
});

test('public donation page renders active bank accounts and copy targets', function () {
    $setting = DonationSetting::factory()->create([
        'bank_name' => 'Soneri Bank Limited',
        'account_title' => 'Mehnaz Fatima Foundation (MFF)',
        'account_number' => '20006717811',
        'iban' => 'PK79SONE0001020006717811',
        'swift_code' => 'SONEPKKAGLH',
    ]);

    $response = $this->get(route('donate'));

    $response->assertSuccessful()
        ->assertSee('Mehnaz Fatima Foundation (MFF)')
        ->assertSee('20006717811')
        ->assertSee('PK79SONE0001020006717811')
        ->assertSee('SONEPKKAGLH')
        ->assertSee('Copy Number')
        ->assertSee('Copy All Bank Details');
});

test('public donation page renders QR code element when qr_code_image is present', function () {
    DonationSetting::factory()->create([
        'bank_name' => 'Soneri Bank with QR',
        'account_number' => '20006717811',
        'qr_code_image' => 'images/donations/donation-qr-code.png',
    ]);

    $response = $this->get(route('donate'));

    $response->assertSuccessful()
        ->assertSee('Click to Zoom')
        ->assertSee('alt="Scan to Donate QR Code"', false);
});

test('public donation page does not render removed tax exemption section, secondary accounts, or whatsapp receipt links', function () {
    DonationSetting::factory()->create([
        'tax_exemption_title' => '100% Tax Deductible Status',
        'receipt_whatsapp' => '+923455184284',
    ]);

    $response = $this->get(route('donate'));

    $response->assertSuccessful()
        ->assertDontSee('Send Receipt via WhatsApp')
        ->assertDontSee('View Other Local Accounts & Raast')
        ->assertDontSee('TRANSPARENCY & AUDITED EXCELLENCE')
        ->assertDontSee('100% Tax Deductible Status')
        ->assertDontSee('wa.me/923455184284', false);
});
