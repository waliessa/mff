<?php

namespace App\View\Composers;

use App\Models\Menu;
use App\Models\Program;
use App\Models\SiteSetting;
use Illuminate\View\View;

class NavigationComposer
{
    /**
     * Bind navigation menus to the view.
     */
    public function compose(View $view): void
    {
        $footerProgramsMenu = rescue(fn () => Menu::getTree('footer_programs'), null, false);

        $footerFallbackPrograms = ($footerProgramsMenu === null || ($footerProgramsMenu->is_active && $footerProgramsMenu->rootItems->isEmpty()))
            ? rescue(
                fn () => Program::query()
                    ->where('is_active', true)
                    ->orderBy('sort_order')
                    ->limit(6)
                    ->get(['id', 'title', 'slug']),
                collect(),
                false
            )
            : collect();

        $view->with([
            'siteSettings' => rescue(fn () => SiteSetting::current(), null, false),
            'topbarMenu' => rescue(fn () => Menu::getTree('topbar'), null, false),
            'mainMenu' => rescue(fn () => Menu::getTree('main'), null, false),
            'footerProgramsMenu' => $footerProgramsMenu,
            'footerFallbackPrograms' => $footerFallbackPrograms,
            'footerAboutMenu' => rescue(fn () => Menu::getTree('footer_about'), null, false),
            'footerLegalMenu' => rescue(fn () => Menu::getTree('footer_legal'), null, false),
        ]);
    }
}
