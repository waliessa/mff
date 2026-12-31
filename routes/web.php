<?php

use App\Filament\Pages\ManageDatabaseBackups;
use App\Http\Controllers\AcademicCalendarController;
use App\Http\Controllers\AccreditationController;
use App\Http\Controllers\AchievementAwardController;
use App\Http\Controllers\AlumniController;
use App\Http\Controllers\AnnualReportController;
use App\Http\Controllers\CareerController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CustomPageController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\DownloadController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\ImpactController;
use App\Http\Controllers\LatestUpdateController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\OrganogramController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\SchoolFacilityController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\TrainingController;
use App\Http\Controllers\VideoGalleryController;
use App\Http\Controllers\VolunteerController;
use App\Models\AboutPillar;
use App\Models\Accreditation;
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
use App\Models\ProgramCategory;
use App\Models\Slider;
use App\Services\DatabaseBackupService;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $sliders = rescue(
        fn () => Slider::query()->active()->ordered()->get(),
        collect(),
        false
    );

    $programCategories = rescue(
        fn () => ProgramCategory::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->with([
                'programs' => fn ($query) => $query->where('is_active', true)
                    ->orderBy('sort_order')
                    ->with([
                        'category',
                        'details' => fn ($q) => $q->where('is_active', true)->orderBy('display_order'),
                    ]),
            ])
            ->get(),
        collect(),
        false
    );

    $programs = rescue(
        fn () => Program::query()
            ->with(['category', 'details' => fn ($q) => $q->where('is_active', true)->orderBy('display_order')])
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get(),
        collect(),
        false
    );

    // If any active programs are not grouped under an active category, attach them to a fallback category
    $categorizedProgramIds = $programCategories->flatMap(fn ($cat) => $cat->programs->pluck('id'))->all();
    $orphanPrograms = $programs->whereNotIn('id', $categorizedProgramIds);

    if ($orphanPrograms->isNotEmpty()) {
        $extraCategory = new ProgramCategory([
            'name' => 'Educational Programs',
            'slug' => 'educational-programs',
            'description' => 'Comprehensive learning and developmental programs tailored for students.',
            'is_active' => true,
            'sort_order' => 999,
        ]);
        $extraCategory->id = 999999;
        $extraCategory->setRelation('programs', $orphanPrograms->values());
        $programCategories->push($extraCategory);
    }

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

    return view('welcome', compact('sliders', 'programCategories', 'programs', 'impactMetrics', 'impactStories', 'involvementOpportunities', 'latestInsights', 'latestUpdates', 'partners'));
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
Route::get('/our-team/category/{teamCategory:slug}', [TeamController::class, 'category'])->name('team.category');
Route::get('/our-team/{teamMember:slug}', [TeamController::class, 'show'])->name('team.show');
Route::redirect('/team', '/our-team');
Route::redirect('/about/team', '/our-team');
Route::redirect('/about/our-team', '/our-team');

Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
Route::get('/messages/{message:slug}', [MessageController::class, 'show'])->name('messages.show');
Route::redirect('/about/messages', '/messages');
Route::redirect('/leadership-messages', '/messages');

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
Route::get('/annual-reports', [AnnualReportController::class, 'index'])->name('reports.index');
Route::redirect('/reports', '/annual-reports');
Route::redirect('/annual-report', '/annual-reports');
Route::redirect('/documents', '/downloads');
Route::redirect('/resources/downloads', '/downloads');

Route::get('/donate', [DonationController::class, 'index'])->name('donate');
Route::post('/donate/feedback', [DonationController::class, 'storeFeedback'])->name('donate.feedback');
Route::redirect('/donations', '/donate');
Route::redirect('/donation', '/donate');
Route::redirect('/give', '/donate');

Route::get('/impact', [ImpactController::class, 'index'])->name('impact');
Route::redirect('/our-impact', '/impact');

Route::get('/achievements-and-awards', [AchievementAwardController::class, 'index'])->name('achievements.index');
Route::redirect('/achievements', '/achievements-and-awards');
Route::redirect('/awards', '/achievements-and-awards');

Route::get('/facilities', [SchoolFacilityController::class, 'index'])->name('facilities.index');
Route::get('/facilities/{facility:slug}', [SchoolFacilityController::class, 'show'])->name('facilities.show');
Route::redirect('/school-facilities', '/facilities');
Route::redirect('/about/facilities', '/facilities');
Route::redirect('/about/school-facilities', '/facilities');

Route::get('/trainings', [TrainingController::class, 'index'])->name('trainings.index');
Route::redirect('/training', '/trainings');
Route::redirect('/professional-development', '/trainings');
Route::redirect('/trainings-and-professional-development', '/trainings');
Route::redirect('/about/trainings', '/trainings');
Route::redirect('/programs/trainings', '/trainings');

Route::get('/programs', [ProgramController::class, 'index'])->name('programs.index');
Route::get('/programs/category/{category:slug}', [ProgramController::class, 'category'])->name('programs.category');
Route::get('/programs/{program:slug}', [ProgramController::class, 'show'])->name('programs.show');
Route::redirect('/category/{category:slug}', '/programs/category/{category:slug}');
Route::redirect('/categories/{category:slug}', '/programs/category/{category:slug}');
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

Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');
Route::redirect('/image-gallery', '/gallery');
Route::redirect('/photos', '/gallery');
Route::redirect('/media/gallery', '/gallery');

Route::get('/video-gallery', [VideoGalleryController::class, 'index'])->name('videos.index');
Route::redirect('/videos', '/video-gallery');
Route::redirect('/media/videos', '/video-gallery');
Route::redirect('/media/video-gallery', '/video-gallery');

Route::get('/alumni', [AlumniController::class, 'index'])->name('alumni.index');
Route::get('/alumni/register', [AlumniController::class, 'register'])->name('alumni.register');
Route::post('/alumni/register', [AlumniController::class, 'storeRegistration'])->name('alumni.register.submit');
Route::redirect('/alumni-registration', '/alumni/register');
Route::redirect('/alumni-reg', '/alumni/register');
Route::redirect('/alumnis', '/alumni');
Route::redirect('/alumni-stories', '/alumni');
Route::redirect('/our-alumni', '/alumni');

Route::get('/careers', [CareerController::class, 'index'])->name('careers.index');
Route::get('/careers/{job:slug}', [CareerController::class, 'show'])->name('careers.show');
Route::post('/careers/{job:slug}/apply', [CareerController::class, 'apply'])->name('careers.apply');
Route::redirect('/jobs', '/careers');
Route::redirect('/career', '/careers');
Route::redirect('/vacancies', '/careers');
Route::redirect('/careers-archive', '/careers?tab=archived');

Route::get('/reports/{annualReport}/download', [AnnualReportController::class, 'download'])->name('reports.download');
Route::get('/reports/{annualReport}/view', [AnnualReportController::class, 'view'])->name('reports.view');

// Admin Database Backup Secure Download
Route::middleware(['auth'])->get('/cms_admin_access/database-backups/{filename}/download', function (string $filename, DatabaseBackupService $service) {
    if (! ManageDatabaseBackups::canAccess()) {
        abort(403, 'Unauthorized access to database backups.');
    }

    return $service->downloadBackup($filename);
})->name('admin.database-backups.download');

Route::get('/bootstrap-demo', function () {
    return view('bootstrap-demo');
})->name('bootstrap.demo');
