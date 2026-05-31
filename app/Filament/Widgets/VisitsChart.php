<?php

namespace App\Filament\Widgets;

use App\Models\PageView;
use Filament\Widgets\ChartWidget;

class VisitsChart extends ChartWidget
{
    protected ?string $heading = 'Visits';

    protected int|string|array $columnSpan = 'full';

    protected static ?int $sort = 2;

    protected ?string $maxHeight = '400px';

    protected function getFilters(): ?array
    {
        $months = PageView::selectRaw("strftime('%Y-%m', visited_at) as ym")
            ->whereNotNull('visited_at')
            ->groupBy('ym')
            ->orderBy('ym', 'desc')
            ->pluck('ym', 'ym')
            ->mapWithKeys(fn ($ym) => [$ym => \Carbon\Carbon::createFromFormat('Y-m', $ym)->format('F Y')])
            ->toArray();

        return $months ?: null;
    }

    protected function getData(): array
    {
        $filter = $this->filter;

        if (!$filter || !str_contains($filter, '-')) {
            $first = PageView::selectRaw("strftime('%Y-%m', visited_at) as ym")
                ->whereNotNull('visited_at')
                ->orderBy('ym')
                ->first();
            $filter = $first?->ym ?? now()->format('Y-m');
        }

        [$year, $month] = explode('-', $filter);
        $daysInMonth = now()->setYear((int) $year)->setMonth((int) $month)->daysInMonth;

        $data = collect();
        for ($day = 1; $day <= $daysInMonth; $day++) {
            $date = now()->setYear((int) $year)->setMonth((int) $month)->setDay($day);
            $data->push([
                'date' => $date->format('M d'),
                'count' => PageView::whereDate('visited_at', $date)->sum('visits'),
            ]);
        }

        return [
            'datasets' => [
                [
                    'label' => 'Visits',
                    'data' => $data->pluck('count')->toArray(),
                    'borderColor' => '#D4AF37',
                    'backgroundColor' => 'rgba(212, 175, 55, 0.1)',
                    'fill' => true,
                    'tension' => 0.3,
                ],
            ],
            'labels' => $data->pluck('date')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
