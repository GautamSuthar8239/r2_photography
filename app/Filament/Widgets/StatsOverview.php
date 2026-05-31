<?php

namespace App\Filament\Widgets;

use App\Models\Inquiry;
use App\Models\PageView;
use App\Models\Portfolio;
use App\Models\Review;
use App\Models\Testimonial;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected array|int|null $columns = 5;

    protected function getStats(): array
    {
        $uniqueVisitors = PageView::distinct('ip')->count('ip');
        $visitsToday = PageView::today()->sum('visits');
        $visitsWeek = PageView::whereBetween('visited_at', [now()->subDays(7), now()])
            ->selectRaw('DATE(visited_at) as date, SUM(visits) as count')
            ->groupBy('date')
            ->pluck('count')
            ->toArray();

        return [
            Stat::make('Total Visits', PageView::sum('visits'))
                ->description("$visitsToday today · $uniqueVisitors unique")
                ->descriptionIcon(Heroicon::OutlinedArrowUp)
                ->chart($visitsWeek ?: [0])
                ->color('info')
                ->icon(Heroicon::OutlinedEye),

            Stat::make('Portfolio', Portfolio::count())
                ->description('Total photos')
                ->icon(Heroicon::OutlinedPhoto)
                ->color('primary'),

            Stat::make('Testimonials', Testimonial::count())
                ->description('Client stories')
                ->icon(Heroicon::OutlinedChatBubbleLeftRight)
                ->color('success'),

            Stat::make('Reviews', Review::count())
                ->description(Review::where('is_approved', false)->count() . ' pending')
                ->descriptionIcon(Heroicon::OutlinedExclamationTriangle)
                ->icon(Heroicon::OutlinedStar)
                ->color('warning'),

            Stat::make('Inquiries', Inquiry::count())
                ->description(Inquiry::unread()->count() . ' unread')
                ->descriptionIcon(Heroicon::OutlinedEnvelope)
                ->icon(Heroicon::OutlinedEnvelope)
                ->color(Inquiry::unread()->count() > 0 ? 'danger' : 'gray'),
        ];
    }
}
