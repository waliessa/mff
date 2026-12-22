<?php

namespace Database\Factories;

use App\Models\DonationAccount;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DonationAccount>
 */
class DonationAccountFactory extends Factory
{
    protected $model = DonationAccount::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'bank_name' => fake()->randomElement(['Meezan Bank Limited', 'Habib Bank Limited (HBL)', 'Bank Alfalah', 'EasyPaisa', 'JazzCash']),
            'account_title' => 'Mehnaz Fatima Foundation',
            'account_number' => fake()->numerify('################'),
            'iban' => 'PK'.fake()->numerify('##').'MEZN'.fake()->numerify('################'),
            'swift_code' => 'MEZNPKKA',
            'branch_name' => 'Gilgit Main Branch',
            'branch_code' => '0101',
            'category' => fake()->randomElement(['local_bank', 'raast', 'mobile_wallet', 'international']),
            'qr_code_image' => null,
            'bank_logo' => null,
            'instructions' => 'For Zakat & general donations.',
            'is_recommended' => false,
            'is_active' => true,
            'sort_order' => 1,
        ];
    }
}
