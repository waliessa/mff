<?php

namespace App\Filament\Widgets;

use App\Models\ContactMessage;
use App\Models\VolunteerApplication;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class InquiriesTrendsChart extends ChartWidget
{
    protected ?string $heading = 'Engagement Trends (Last 6 Months)';

    protected ?string $description = 'Monthly incoming contact inquiries and volunteer applications';

    protected static ?int $sort = 4;

    protected int|string|array $columnSpan = [
        'default' => 'full',
        'lg' => 1,
    ];

    protected function getData(): array
    {
        $months = collect(range(5, 0))->map(fn (int $i) => Carbon::now()->subMonths($i));
        $labels = $months->map(fn (Carbon $date) => $date->format('M Y'))->toArray();

        $messagesData = [];
        $volunteersData = [];

        foreach ($months as $monthDate) {
            $start = $monthDate->copy()->startOfMonth();
            $end = $monthDate->copy()->endOfMonth();

            $messagesData[] = rescue(
                fn () => ContactMessage::whereBetween('created_at', [$start, $end])->count(),
                0
            );

            $volunteersData[] = rescue(
                fn () => VolunteerApplication::whereBetween('created_at', [$start, $end])->count(),
                0
            );
        }

        return [
            'datasets' => [
                [
                    'label' => 'Contact Inquiries',
                    'data' => $messagesData,
                    'borderColor' => '#EF7F2E',
                    'backgroundColor' => 'rgba(239, 127, 46, 0.14)',
                    'borderWidth' => 2.5,
                    'pointRadius' => 4,
                    'pointHoverRadius' => 6,
                    'pointBackgroundColor' => '#EF7F2E',
                    'fill' => true,
                    'tension' => 0.4,
                ],
                [
                    'label' => 'Volunteer Signups',
                    'data' => $volunteersData,
                    'borderColor' => '#2AAC59',
                    'backgroundColor' => 'rgba(42, 172, 89, 0.14)',
                    'borderWidth' => 2.5,
                    'pointRadius' => 4,
                    'pointHoverRadius' => 6,
                    'pointBackgroundColor' => '#2AAC59',
                    'fill' => true,
                    'tension' => 0.4,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'position' => 'bottom',
                    'labels' => [
                        'usePointStyle' => true,
                        'pointStyle' => 'circle',
                        'padding' => 16,
                        'boxWidth' => 8,
                        'boxHeight' => 8,
                    ],
                ],
            ],
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'ticks' => [
                        'precision' => 0,
                    ],
                ],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
