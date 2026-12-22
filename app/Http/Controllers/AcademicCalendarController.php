<?php

namespace App\Http\Controllers;

use App\Models\AcademicEvent;
use App\Models\SiteSetting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class AcademicCalendarController extends Controller
{
    /**
     * Display the public dynamic Academic Calendar page.
     */
    public function index(Request $request): View
    {
        $siteSettings = rescue(fn () => SiteSetting::current(), null, false);

        $allEvents = AcademicEvent::query()
            ->active()
            ->ordered()
            ->get();

        $milestones = $allEvents->where('is_highlighted', true)->values();

        $today = Carbon::today();
        $upcomingEvents = $allEvents->filter(function (AcademicEvent $event) use ($today) {
            $end = $event->end_date ?? $event->start_date;

            return $end->greaterThanOrEqualTo($today);
        })->take(6)->values();

        $categories = AcademicEvent::categories();
        $categoryCounts = $allEvents->groupBy('category')->map->count();

        // Prepare JSON serializable event payload for Alpine.js calendar
        $eventsPayload = $allEvents->map(function (AcademicEvent $event) {
            return [
                'id' => $event->id,
                'title' => $event->title,
                'slug' => $event->slug,
                'category' => $event->category,
                'category_label' => $event->category_label,
                'badge_label' => $event->badge_label ?: $event->category_label,
                'color' => $event->effective_color,
                'start_date' => $event->start_date->format('Y-m-d'),
                'end_date' => $event->end_date ? $event->end_date->format('Y-m-d') : null,
                'is_multi_day' => $event->is_multi_day,
                'formatted_date_range' => $event->formatted_date_range,
                'formatted_timing' => $event->formatted_timing,
                'is_all_day' => $event->is_all_day,
                'location' => $event->location,
                'target_audience' => $event->target_audience,
                'description' => $event->description,
                'is_highlighted' => $event->is_highlighted,
                'has_attachment' => $event->has_attachment,
                'attachment_url' => $event->attachment_url,
            ];
        });

        // Group events by academic terms for term overview section
        $termOverview = [
            [
                'term' => 'Fall Term 2026',
                'badge' => 'Term 1',
                'dates' => 'Aug 17 – Dec 24, 2026',
                'description' => 'Regular academic classes, initial neurodiversity baseline assessments, and Mid-Term examinations.',
                'focal_points' => ['Montessori foundational learning', 'IEP assessments', 'Mid-Term Examinations'],
                'color' => '#EF7F2E',
            ],
            [
                'term' => 'Winter Vacation',
                'badge' => 'Break',
                'dates' => 'Dec 25, 2026 – Jan 10, 2027',
                'description' => 'Regional seasonal break for students and faculty. Administrative offices open on Jan 05 for spring admissions.',
                'focal_points' => ['Teacher training & curriculum review', 'Admissions queries open'],
                'color' => '#2AAC59',
            ],
            [
                'term' => 'Spring Term 2027',
                'badge' => 'Term 2',
                'dates' => 'Jan 11 – Jun 14, 2027',
                'description' => 'Robotics & STEM expo, continuous therapy evaluations, and final promotion board assessments.',
                'focal_points' => ['Inclusive Sports & Gala', 'Final Examinations', 'Graduation Ceremony'],
                'color' => '#2563EB',
            ],
            [
                'term' => 'Summer Vacation',
                'badge' => 'Summer Break',
                'dates' => 'Jun 15 – Jul 31, 2027',
                'description' => 'Summer holiday period with specialized rehabilitation clinics running on reduced hours.',
                'focal_points' => ['Inclusive summer camps', 'Annual campus renovations'],
                'color' => '#D97706',
            ],
        ];

        return view('academic-calendar.index', compact(
            'siteSettings',
            'allEvents',
            'milestones',
            'upcomingEvents',
            'categories',
            'categoryCounts',
            'eventsPayload',
            'termOverview'
        ));
    }
}
