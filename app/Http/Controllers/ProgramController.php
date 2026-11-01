<?php

namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\Contracts\View\View;

class ProgramController extends Controller
{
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
            ->orderBy('sort_order')
            ->take(4)
            ->get();

        return view('programs.show', [
            'program' => $program,
            'relatedPrograms' => $relatedPrograms,
        ]);
    }
}
