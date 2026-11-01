<?php

use App\Http\Controllers\AcademicCalendarController;
use App\Http\Controllers\AccreditationController;
use App\Http\Controllers\AchievementAwardController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CustomPageController;
use App\Http\Controllers\DownloadController;
use App\Http\Controllers\ImpactController;
use App\Http\Controllers\LatestUpdateController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\OrganogramController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\VolunteerController;
use App\Models\AboutPillar;
use App\Models\Accreditation;
use App\Models\AnnualReport;
use App\Models\CallToAction;
use App\Models\HistoryMilestone;
use App\Models\ImpactMetric;
use App\Models\ImpactStory;
use App\Models\InvolvementOpportunity;
use App\Models\LatestInsight;
use App\Models\LatestUpdate;
use App\Models\Partner;
use App\Models\Post;
use App\Models\Program;
use App\Models\Slider;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

Route::get('/', function () {
    $sliders = rescue(
        fn () => Slider::query()->active()->ordered()->get(),
        collect(),
        false
    );

    $programs = rescue(
        fn () => Program::query()
            ->with(['category'])
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get(),
        collect(),
        false
    );

    $impactMetrics = rescue(
        fn () => ImpactMetric::query()->active()->ordered()->get(),
        collect(),
        false
    );

    $impactStories = rescue(
        fn () => ImpactStory::query()->active()->ordered()->get(),
        collect(),
        false
    );

    $involvementOpportunities = rescue(
        fn () => InvolvementOpportunity::query()->active()->ordered()->get(),
        collect(),
        false
    );

    $latestInsights = rescue(
        fn () => LatestInsight::query()->active()->ordered()->get(),
        collect(),
        false
    );

    $latestUpdates = rescue(
        fn () => LatestUpdate::query()->active()->ordered()->take(6)->get(),
        collect(),
        false
    );

    $partners = rescue(
        fn () => Partner::query()->active()->ordered()->get(),
        collect(),
        false
    );

    return view('welcome', compact('sliders', 'programs', 'impactMetrics', 'impactStories', 'involvementOpportunities', 'latestInsights', 'latestUpdates', 'partners'));
});

Route::get('/about', function () {
    $milestones = rescue(
        fn () => HistoryMilestone::query()->active()->ordered()->get(),
        collect(),
        false
    );

    $pillars = rescue(
        fn () => AboutPillar::query()->active()->ordered()->get(),
        collect(),
        false
    );

    $accreditations = rescue(
        fn () => Accreditation::query()->active()->ordered()->get(),
        collect(),
        false
    );

    $cta = rescue(
        fn () => CallToAction::query()->active()->forPage('about')->ordered()->first(),
        null,
        false
    );

    return view('about', compact('milestones', 'pillars', 'accreditations', 'cta'));
})->name('about');
Route::redirect('/about-us', '/about');

Route::get('/our-team', [TeamController::class, 'index'])->name('team');
Route::redirect('/team', '/our-team');
Route::redirect('/about/team', '/our-team');
Route::redirect('/about/our-team', '/our-team');

Route::get('/academic-calendar', [AcademicCalendarController::class, 'index'])->name('academic-calendar');
Route::redirect('/calendar', '/academic-calendar');
Route::redirect('/academics/calendar', '/academic-calendar');
Route::redirect('/academics/academic-calendar', '/academic-calendar');

Route::get('/organogram', [OrganogramController::class, 'index'])->name('organogram');
Route::redirect('/organization-chart', '/organogram');
Route::redirect('/about/organogram', '/organogram');

Route::get('/accreditations-and-achievements', [AccreditationController::class, 'index'])->name('accreditations.index');
Route::redirect('/accreditations', '/accreditations-and-achievements');
Route::redirect('/achievements-and-accreditations', '/accreditations-and-achievements');
Route::redirect('/about/accreditations', '/accreditations-and-achievements');
Route::redirect('/about/accreditations-and-achievements', '/accreditations-and-achievements');
Route::redirect('/about/achievements-and-accreditations', '/accreditations-and-achievements');

Route::get('/downloads', [DownloadController::class, 'index'])->name('downloads.index');
Route::get('/downloads/{download}/download', [DownloadController::class, 'download'])->name('downloads.download');
Route::get('/downloads/{download}/view', [DownloadController::class, 'view'])->name('downloads.view');
Route::redirect('/download', '/downloads');
Route::redirect('/reports', '/downloads');
Route::redirect('/documents', '/downloads');
Route::redirect('/resources/downloads', '/downloads');

Route::get('/impact', [ImpactController::class, 'index'])->name('impact');
Route::redirect('/our-impact', '/impact');

Route::get('/achievements-and-awards', [AchievementAwardController::class, 'index'])->name('achievements.index');
Route::redirect('/achievements', '/achievements-and-awards');
Route::redirect('/awards', '/achievements-and-awards');

Route::get('/programs/{program:slug}', [ProgramController::class, 'show'])->name('programs.show');
Route::get('/news-and-events', [LatestUpdateController::class, 'index'])->name('updates.index');
Route::get('/updates', [LatestUpdateController::class, 'index']);
Route::redirect('/news', '/news-and-events');
Route::redirect('/events', '/news-and-events');
Route::redirect('/latest-updates', '/news-and-events');
Route::get('/updates/{update:slug}', [LatestUpdateController::class, 'show'])->name('updates.show');
Route::get('/news-and-events/{update:slug}', [LatestUpdateController::class, 'show'])->name('news-and-events.show');

Route::get('/blogs', [PostController::class, 'index'])->name('blogs.index');
Route::get('/blogs/{post:slug}', [PostController::class, 'show'])->name('blogs.show');
Route::redirect('/blog', '/blogs');
Route::redirect('/articles', '/blogs');
Route::redirect('/posts', '/blogs');
Route::redirect('/our-blogs', '/blogs');
Route::redirect('/our-articles', '/blogs');
Route::get('/posts/{post:slug}', function (Post $post) {
    return redirect()->route('blogs.show', $post->slug);
});

// Dynamic Custom CMS Pages (Full Page, Left Sidebar, Right Sidebar + Appended Components)
Route::get('/pages/{page:slug}/download', [CustomPageController::class, 'download'])->name('pages.download');
Route::get('/pages/{page:slug}', [CustomPageController::class, 'show'])->name('pages.show');
Route::redirect('/page/{page:slug}', '/pages/{page:slug}');
Route::redirect('/p/{page:slug}', '/pages/{page:slug}');

Route::post('/newsletter/subscribe', [NewsletterController::class, 'subscribe'])->name('newsletter.subscribe');

Route::get('/volunteer', [VolunteerController::class, 'index'])->name('volunteer');
Route::post('/volunteer/apply', [VolunteerController::class, 'apply'])->name('volunteer.apply');
Route::redirect('/get-involved/volunteer', '/volunteer');
Route::redirect('/volunteer-with-us', '/volunteer');

Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');
Route::redirect('/contact-us', '/contact');

Route::get('/reports/{annualReport}/download', function (AnnualReport $annualReport) {
    if (filled($annualReport->file) && Storage::disk('public')->exists($annualReport->file)) {
        $extension = pathinfo($annualReport->file, PATHINFO_EXTENSION) ?: 'pdf';
        $filename = 'Annual-Report-'.Str::slug($annualReport->year.'-'.$annualReport->title).'.'.$extension;

        return Storage::disk('public')->download($annualReport->file, $filename);
    }

    if (filled($annualReport->external_url)) {
        return redirect()->away($annualReport->external_url);
    }

    abort(404, 'Report document not available.');
})->name('reports.download');

Route::get('/reports/{annualReport}/view', function (AnnualReport $annualReport) {
    if (filled($annualReport->file) && Storage::disk('public')->exists($annualReport->file)) {
        return response()->file(Storage::disk('public')->path($annualReport->file));
    }

    if (filled($annualReport->external_url)) {
        return redirect()->away($annualReport->external_url);
    }

    abort(404, 'Report document not available.');
})->name('reports.view');

Route::get('/bootstrap-demo', function () {
    return view('bootstrap-demo');
})->name('bootstrap.demo');
