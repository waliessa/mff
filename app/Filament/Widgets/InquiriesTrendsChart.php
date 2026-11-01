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
                    'backgroundColor' => 'rgba(239, 127, 46, 0.12)',
                    'fill' => true,
                    'tension' => 0.4,
                ],
                [
                    'label' => 'Volunteer Signups',
                    'data' => $volunteersData,
                    'borderColor' => '#2AAC59',
                    'backgroundColor' => 'rgba(42, 172, 89, 0.12)',
                    'fill' => true,
                    'tension' => 0.4,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
