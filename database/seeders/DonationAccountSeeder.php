<?php

namespace Database\Seeders;

use App\Models\DonationAccount;
use Illuminate\Database\Seeder;

class DonationAccountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $accounts = [
            [
                'bank_name' => 'Soneri Bank Limited',
                'account_title' => 'Mehnaz Fatima Foundation (MFF)',
                'account_number' => '20006717811',
                'iban' => 'PK79SONE0001020006717811',
                'swift_code' => 'SONEPKKAGLH',
                'branch_name' => 'Gilgit Branch',
                'branch_code' => '0001',
                'raast_id' => '03455184284',
                'category' => 'local_bank',
                'qr_code_image' => 'images/donations/donation-qr-code.png',
                'bank_logo' => null,
                'instructions' => 'For those in Pakistan, please use the bank information or QR code below to make contributions. You will need to go into your bank app first to scan the code.',
                'is_recommended' => true,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'bank_name' => 'Meezan Bank Limited',
                'account_title' => 'Mehnaz Fatima Foundation',
                'account_number' => '01010102648719',
                'iban' => 'PK36MEZN0001010102648719',
                'swift_code' => 'MEZNPKKA',
                'branch_name' => 'Gilgit Branch',
                'branch_code' => '0101',
                'raast_id' => '03455184284',
                'category' => 'local_bank',
                'qr_code_image' => null,
                'bank_logo' => null,
                'instructions' => 'Dedicated account for Zakat, Sadqah, and General Educational Sponsorships. Scan QR code or transfer via 1Link IBFT.',
                'is_recommended' => false,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'bank_name' => 'Raast Instant Payment (SBP)',
                'account_title' => 'Mehnaz Fatima Foundation (MFF)',
                'account_number' => '03455184284',
                'iban' => 'PK79SONE0001020006717811',
                'swift_code' => null,
                'branch_name' => 'State Bank of Pakistan - Raast Network',
                'branch_code' => null,
                'raast_id' => '03455184284',
                'category' => 'raast',
                'qr_code_image' => null,
                'bank_logo' => null,
                'instructions' => 'Instant zero-fee transfer using Raast ID from any Pakistani banking app (HBL, Meezan, Alfalah, UBL, etc.).',
                'is_recommended' => true,
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'bank_name' => 'EasyPaisa / JazzCash Mobile Wallet',
                'account_title' => 'Mehnaz Fatima Foundation (MFF)',
                'account_number' => '03455184284',
                'iban' => null,
                'swift_code' => null,
                'branch_name' => 'Mobile Digital Wallet',
                'branch_code' => null,
                'raast_id' => '03455184284',
                'category' => 'mobile_wallet',
                'qr_code_image' => null,
                'bank_logo' => null,
                'instructions' => 'Convenient mobile wallet transfer for monthly child support and Sadqah contributions.',
                'is_recommended' => false,
                'is_active' => true,
                'sort_order' => 4,
            ],
        ];

        foreach ($accounts as $data) {
            DonationAccount::updateOrCreate(
                ['account_number' => $data['account_number'], 'bank_name' => $data['bank_name']],
                $data
            );
        }
    }
}
