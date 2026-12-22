<?php

namespace App\Http\Controllers;

use App\Models\DonationAccount;
use App\Models\DonationSetting;
use Illuminate\Contracts\View\View;

class DonationController extends Controller
{
    /**
     * Display the public donation page.
     */
    public function index(): View
    {
        $settings = DonationSetting::current();

        $accounts = DonationAccount::query()
            ->active()
            ->ordered()
            ->get();

        return view('donate', compact('settings', 'accounts'));
    }
}
