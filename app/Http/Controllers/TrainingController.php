<?php

namespace App\Http\Controllers;

use App\Enums\TrainingSection;
use App\Models\CallToAction;
use App\Models\Training;
use App\Models\TrainingSetting;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrainingController extends Controller
{
    public function index(Request $request): View
    {
        $setting = TrainingSetting::current();

        abort_unless($setting->is_active, 404);

        $search = trim((string) $request->query('search', ''));

        $trainings = Training::query()
            ->active()
            ->ordered()
            ->get();

        $grouped = $trainings->groupBy(fn (Training $training): string => $training->section->value);

        $recentMff = $grouped->get(TrainingSection::RecentMff->value, collect());
        $recentPartner = $grouped->get(TrainingSection::RecentPartner->value, collect());
        $longProgrammes = $grouped->get(TrainingSection::LongProgramme->value, collect());
        $isoiInternships = $grouped->get(TrainingSection::IsoiInternship->value, collect());
        $earlyWorkshops = $grouped->get(TrainingSection::EarlyWorkshop->value, collect());
        $onlineSessions = $grouped->get(TrainingSection::OnlineSession->value, collect());

        $cta = rescue(
            fn () => CallToAction::query()->active()->forPage('trainings')->ordered()->first()
                ?? CallToAction::query()->active()->forPage('about')->ordered()->first(),
            null,
            false
        );

        return view('trainings.index', compact(
            'setting',
            'search',
            'recentMff',
            'recentPartner',
            'longProgrammes',
            'isoiInternships',
            'earlyWorkshops',
            'onlineSessions',
            'cta',
        ));
    }
}
