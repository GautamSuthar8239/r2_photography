<?php

namespace App\Filament\Resources\LoginLogs;

use App\Filament\Resources\LoginLogs\Pages\ManageLoginLogs;
use App\Models\LoginLog;
use BackedEnum;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Filters\Filter;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class LoginLogResource extends Resource
{
    protected static ?string $model = LoginLog::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static ?string $navigationLabel = 'Login Logs';

    protected static string|\UnitEnum|null $navigationGroup = 'Admin';

    public static function canViewAny(): bool
    {
        return auth()->user()?->isSuperAdmin() ?? false;
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->user()?->isSuperAdmin() ?? false;
    }

    public static function canDeleteAny(): bool
    {
        return auth()->user()?->isSuperAdmin() ?? false;
    }

    protected static ?string $pluralModelLabel = 'Login Logs';

    protected static ?string $modelLabel = 'Login';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('ip_address')->label('IP Address'),
                TextInput::make('browser')->label('Browser'),
                TextInput::make('os')->label('OS'),
                TextInput::make('device_type')->label('Device Type'),
                Textarea::make('user_agent')->label('Raw User Agent')->rows(4),
                DateTimePicker::make('login_at')->label('Login Time'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->label('Admin')
                    ->searchable()
                    ->sortable()
                    ->icon(Heroicon::OutlinedUser)
                    ->badge()
                    ->color('primary'),
                TextColumn::make('ip_address')
                    ->label('IP Address')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->copyMessage('IP copied'),
                TextColumn::make('browser')
                    ->label('Device')
                    ->formatStateUsing(fn ($record) => \App\Helpers\UserAgentParser::formatDevice($record->user_agent))
                    ->sortable(),
                TextColumn::make('os')
                    ->label('OS')
                    ->sortable()
                    ->visibleFrom('md'),
                TextColumn::make('device_type')
                    ->label('Device Type')
                    ->badge()
                    ->color(fn ($state) => match ($state) {
                        'mobile' => 'warning',
                        'tablet' => 'info',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn ($state) => match ($state) {
                        'mobile' => '📱 Mobile',
                        'tablet' => '📟 Tablet',
                        default => '💻 Desktop',
                    })
                    ->visibleFrom('md'),
                TextColumn::make('login_at')
                    ->label('Login Time')
                    ->dateTime('d M Y h:i A')
                    ->sortable()
                    ->since(),
            ])
            ->filters([
                SelectFilter::make('device_type')
                    ->label('Device Type')
                    ->options([
                        'desktop' => 'Desktop',
                        'mobile' => 'Mobile',
                        'tablet' => 'Tablet',
                    ]),
                Filter::make('login_at')
                    ->form([
                        \Filament\Forms\Components\DatePicker::make('from'),
                        \Filament\Forms\Components\DatePicker::make('until'),
                    ])
                    ->query(fn (Builder $query, array $data) => $query
                        ->when($data['from'], fn ($q, $date) => $q->whereDate('login_at', '>=', $date))
                        ->when($data['until'], fn ($q, $date) => $q->whereDate('login_at', '<=', $date))),
            ])
            ->defaultSort('login_at', 'desc')
            ->recordActions([
                DeleteAction::make(),
            ])
            ->toolbarActions([
                Action::make('refresh')
                    ->icon('heroicon-o-arrow-path')
                    ->label('Refresh')
                    ->color('gray')
                    ->action(fn () => null),
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageLoginLogs::route('/'),
        ];
    }
}
