<?php

namespace App\Http\Controllers;

use App\Models\OrganogramNode;
use App\Models\SiteSetting;
use Illuminate\Contracts\View\View;

class OrganogramController extends Controller
{
    public function index(): View
    {
        $siteSettings = rescue(fn () => SiteSetting::current(), null, false);

        $organogramNodes = rescue(
            fn () => OrganogramNode::query()->active()->ordered()->get(),
            collect(),
            false
        );

        return view('organogram', compact('siteSettings', 'organogramNodes'));
    }
}
