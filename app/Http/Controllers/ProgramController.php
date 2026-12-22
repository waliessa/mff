<?php

namespace App\Http\Controllers;

use App\Models\Program;
use App\Models\ProgramCategory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ProgramController extends Controller
{
    /**
     * Display all academic categories and programs.
     */
    public function index(Request $request): View
    {
        $categories = ProgramCategory::query()
            ->where('is_active', true)
            ->with([
                'programs' => fn ($query) => $query->where('is_active', true)
                    ->orderBy('sort_order')
                    ->with([
                        'category',
                        'details' => fn ($q) => $q->where('is_active', true)->orderBy('display_order'),
                    ]),
            ])
            ->orderBy('sort_order')
            ->get();

        $allPrograms = Program::query()
            ->with(['category', 'details' => fn ($q) => $q->where('is_active', true)->orderBy('display_order')])
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('programs.index', [
            'categories' => $categories,
            'allPrograms' => $allPrograms,
        ]);
    }

    /**
     * Display programs belonging to a specific category.
     */
    public function category(ProgramCategory $category): View
    {
        abort_unless($category->is_active, 404);

        $category->load([
            'programs' => fn ($query) => $query->where('is_active', true)
                ->orderBy('sort_order')
                ->with([
                    'category',
                    'details' => fn ($q) => $q->where('is_active', true)->orderBy('display_order'),
                ]),
        ]);

        $allCategories = ProgramCategory::query()
            ->where('is_active', true)
            ->withCount(['programs' => fn ($q) => $q->where('is_active', true)])
            ->orderBy('sort_order')
            ->get();

        return view('programs.category', [
            'category' => $category,
            'programs' => $category->programs,
            'allCategories' => $allCategories,
        ]);
    }

    /**
     * Display the specified program details page.
     */
    public function show(Program $program): View
    {
        abort_unless($program->is_active, 404);

        $program->load([
            'category',
            'details' => fn ($query) => $query->where('is_active', true)->orderBy('display_order'),
        ]);

        $relatedPrograms = Program::query()
            ->with(['category'])
            ->where('is_active', true)
            ->where('id', '!=', $program->id)
            ->when($program->program_category_id, fn ($q) => $q->where('program_category_id', $program->program_category_id))
            ->orderBy('sort_order')
            ->take(4)
            ->get();

        if ($relatedPrograms->count() < 4) {
            $otherPrograms = Program::query()
                ->with(['category'])
                ->where('is_active', true)
                ->where('id', '!=', $program->id)
                ->whereNotIn('id', $relatedPrograms->pluck('id'))
                ->orderBy('sort_order')
                ->take(4 - $relatedPrograms->count())
                ->get();

            $relatedPrograms = $relatedPrograms->merge($otherPrograms);
        }

        return view('programs.show', [
            'program' => $program,
            'relatedPrograms' => $relatedPrograms,
        ]);
    }
}
