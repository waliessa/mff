<?php

namespace App\View\Composers;

use App\Models\Menu;
use App\Models\SiteSetting;
use Illuminate\View\View;

class NavigationComposer
{
    /**
     * Bind navigation menus to the view.
     */
    public function compose(View $view): void
    {
        $view->with([
            'siteSettings' => rescue(fn () => SiteSetting::current(), null, false),
            'topbarMenu' => rescue(fn () => Menu::getTree('topbar'), null, false),
            'mainMenu' => rescue(fn () => Menu::getTree('main'), null, false),
            'footerProgramsMenu' => rescue(fn () => Menu::getTree('footer_programs'), null, false),
            'footerAboutMenu' => rescue(fn () => Menu::getTree('footer_about'), null, false),
            'footerLegalMenu' => rescue(fn () => Menu::getTree('footer_legal'), null, false),
        ]);
    }
}
