<?php

namespace App\Http\Controllers;

use App\Models\AnnualReport;
use App\Models\SiteSetting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AnnualReportController extends Controller
{
    /**
     * Display the public annual reports & governance page.
     */
    public function index(Request $request): View
    {
        $siteSettings = rescue(fn () => SiteSetting::current(), null, false);

        $reports = AnnualReport::query()
            ->active()
            ->ordered()
            ->get();

        $years = $reports->pluck('year')->filter()->unique()->values()->all();

        return view('reports.index', compact('reports', 'years', 'siteSettings'));
    }

    /**
     * Download an official annual report document.
     */
    public function download(AnnualReport $annualReport): StreamedResponse|RedirectResponse
    {
        if (filled($annualReport->file) && Storage::disk('public')->exists($annualReport->file)) {
            $extension = pathinfo($annualReport->file, PATHINFO_EXTENSION) ?: 'pdf';
            $filename = 'Annual-Report-'.Str::slug($annualReport->year.'-'.$annualReport->title).'.'.$extension;

            return Storage::disk('public')->download($annualReport->file, $filename);
        }

        if (filled($annualReport->external_url)) {
            return redirect()->away($annualReport->external_url);
        }

        abort(404, 'Report document not available.');
    }

    /**
     * View an annual report directly in browser.
     */
    public function view(AnnualReport $annualReport): BinaryFileResponse|RedirectResponse
    {
        if (filled($annualReport->file) && Storage::disk('public')->exists($annualReport->file)) {
            return response()->file(Storage::disk('public')->path($annualReport->file));
        }

        if (filled($annualReport->external_url)) {
            return redirect()->away($annualReport->external_url);
        }

        abort(404, 'Report document not available.');
    }
}
