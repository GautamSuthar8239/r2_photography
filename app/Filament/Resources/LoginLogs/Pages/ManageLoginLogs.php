<?php

namespace App\Filament\Resources\LoginLogs\Pages;

use App\Filament\Resources\LoginLogs\LoginLogResource;
use Filament\Resources\Pages\ManageRecords;

class ManageLoginLogs extends ManageRecords
{
    protected static string $resource = LoginLogResource::class;
}
