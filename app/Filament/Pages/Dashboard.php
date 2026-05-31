<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    public function getTitle(): string
    {
        return 'Dashboard';
    }

    public function getHeading(): string
    {
        return 'Welcome, ' . (auth()->user()?->name ?? 'Admin');
    }

    public function getHeaderWidgetsColumns(): int | array
    {
        return 1;
    }
}
