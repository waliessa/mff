<?php

namespace App\Filament\Widgets;

use App\Models\AcademicEvent;
use Filament\Widgets\ChartWidget;

class AcademicEventsChart extends ChartWidget
{
    protected ?string $heading = 'Academic Events by Category';

    protected ?string $description = 'Distribution of scheduled calendar events across all academic tracks';

    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = [
        'default' => 'full',
        'lg' => 1,
    ];

    protected function getData(): array
    {
        $categories = AcademicEvent::categories();
        $counts = rescue(
            fn () => AcademicEvent::selectRaw('category, count(*) as total')
                ->groupBy('category')
                ->pluck('total', 'category')
                ->toArray(),
            []
        );

        $colorMap = [
            AcademicEvent::CATEGORY_ACADEMIC => '#EF7F2E',    // MFF Warm Orange
            AcademicEvent::CATEGORY_HOLIDAY => '#0EA5E9',     // Sky Blue
            AcademicEvent::CATEGORY_EXAM => '#E11D48',        // Rose
            AcademicEvent::CATEGORY_SPORTS => '#2AAC59',      // MFF Emerald Green
            AcademicEvent::CATEGORY_CELEBRATION => '#F59E0B', // Amber
            AcademicEvent::CATEGORY_MEETING => '#8B5CF6',     // Violet
            AcademicEvent::CATEGORY_ADMISSION => '#06B6D4',   // Cyan
        ];

        $labels = [];
        $data = [];
        $bgColors = [];

        foreach ($categories as $key => $name) {
            $count = $counts[$key] ?? 0;
            if ($count > 0 || empty($counts)) {
                $labels[] = $name;
                $data[] = $count;
                $bgColors[] = $colorMap[$key] ?? '#64748B';
            }
        }

        if (empty($labels)) {
            $labels = array_values($categories);
            $data = array_fill(0, count($labels), 0);
            $bgColors = array_values($colorMap);
        }

        return [
            'datasets' => [
                [
                    'label' => 'Events',
                    'data' => $data,
                    'backgroundColor' => $bgColors,
                    'borderWidth' => 3,
                    'borderColor' => '#ffffff',
                    'hoverOffset' => 6,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getOptions(): array
    {
        return [
            'cutout' => '68%',
            'plugins' => [
                'legend' => [
                    'position' => 'bottom',
                    'labels' => [
                        'usePointStyle' => true,
                        'pointStyle' => 'circle',
                        'padding' => 14,
                        'boxWidth' => 8,
                        'boxHeight' => 8,
                    ],
                ],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
