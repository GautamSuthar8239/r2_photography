<?php

namespace App\Filament\Resources\ActivityLogs;

use App\Filament\Resources\ActivityLogs\Pages\ManageActivityLogs;
use App\Models\ActivityLog;
use Filament\Actions\ViewAction;
use Filament\Schemas\Components\Grid;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\ViewField;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Support\Icons\Heroicon;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;   

class ActivityLogResource extends Resource
{
    protected static ?string $model = ActivityLog::class;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedClock;

    protected static ?string $navigationLabel = 'Activity Logs';

    protected static string|\UnitEnum|null $navigationGroup = 'Admin';

    public static function canViewAny(): bool
    {
        return auth()->user()?->hasPermission('activity_logs.view') ?? false;
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->user()?->hasPermission('activity_logs.delete') ?? false;
    }

    public static function canDeleteAny(): bool
    {
        return auth()->user()?->hasPermission('activity_logs.delete') ?? false;
    }

    protected static ?string $pluralModelLabel = 'Activity Logs';

    protected static ?string $modelLabel = 'Activity';

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->label('User')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('gray')
                    ->icon(Heroicon::OutlinedUser)
                    ->formatStateUsing(fn ($state, $record) => $state ?? $record->user?->email ?? "User #{$record->user_id}" ?? '—'),
                TextColumn::make('modelLabel')
                    ->label('Module')
                    ->badge()
                    ->color('gray')
                    ->sortable(),
                TextColumn::make('action')
                    ->label('Action')
                    ->badge()
                    ->color(fn ($state) => match ($state) {
                        'created' => 'success',
                        'updated' => 'warning',
                        'deleted' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn ($state) => match ($state) {
                        'created' => '➕ Created',
                        'updated' => '✏️ Updated',
                        'deleted' => '🗑️ Deleted',
                        default => $state,
                    })
                    ->sortable(),
                TextColumn::make('model_id')
                    ->label('ID')
                    ->sortable()
                    ->alignment('center'),
                TextColumn::make('changes')
                    ->label('Changes')
                    ->formatStateUsing(function (?array $state, $record) {
                        if ($state) {
                            $keys = array_keys($state);
                            $keys = array_map(fn ($k) => str_starts_with($k, '_') ? '🔑 Password' : $k, $keys);
                            return implode(', ', $keys);
                        }
                        return match ($record->action) {
                            'created' => '📄 New',
                            'deleted' => '🗑️ Deleted',
                            default => '—',
                        };
                    })
                    ->badge()
                    ->color(fn (?array $state) => $state && count($state) > 0 ? 'warning' : 'gray'),
                TextColumn::make('created_at')
                    ->label('Time')
                    ->sortable()
                    ->since(),
            ])
            ->filters([
                SelectFilter::make('action')
                    ->label('Action')
                    ->options([
                        'created' => 'Created',
                        'updated' => 'Updated',
                        'deleted' => 'Deleted',
                    ]),
                SelectFilter::make('model_type')
                    ->label('Module')
                    ->options(fn () => ActivityLog::distinct()->pluck('model_type', 'model_type')
                        ->map(fn ($v) => class_basename($v))->toArray()),
                Filter::make('created_at')
                    ->form([
                        DatePicker::make('from'),
                        DatePicker::make('until'),
                    ])
                    ->query(fn (Builder $query, array $data) => $query
                        ->when($data['from'], fn ($q, $date) => $q->whereDate('created_at', '>=', $date))
                        ->when($data['until'], fn ($q, $date) => $q->whereDate('created_at', '<=', $date))),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                ViewAction::make()
                    ->modalHeading('Activity Details')
                    ->mutateRecordDataUsing(fn (ActivityLog $record): array => [
                        'user_name' => $record->user?->name ?? '—',
                        'user_id_display' => $record->user_id ? "#{$record->user_id}" : '—',
                        'module' => $record->modelLabel,
                        'action' => ucfirst($record->action),
                        'record_id' => (string) $record->model_id,
                        'time' => $record->created_at?->format('d M Y, h:i A') ?? '—',
                        'time_ago' => $record->created_at?->diffForHumans() ?? '—',
                        'has_changes' => ! empty($record->changes),
                        'changes_array' => $record->changes ?? [],
                        'action_type' => $record->action,
                    ])
                    ->form([
                        Grid::make(3)->schema([
                            TextInput::make('user_name')
                                ->label('User')
                                ->disabled()
                                ->prefixIcon('heroicon-o-user')
                                ->hint(fn ($get) => $get('user_id_display')),
                            TextInput::make('module')
                                ->label('Module')
                                ->disabled()
                                ->prefixIcon('heroicon-o-cube'),
                            TextInput::make('action')
                                ->label('Action')
                                ->disabled()
                                ->prefixIcon('heroicon-o-arrows-right-left'),
                            TextInput::make('record_id')
                                ->label('Record ID')
                                ->disabled()
                                ->prefixIcon('heroicon-o-numbered-list'),
                            TextInput::make('time')
                                ->label('Date & Time')
                                ->disabled()
                                ->prefixIcon('heroicon-o-clock'),
                            TextInput::make('time_ago')
                                ->label('')
                                ->disabled()
                                ->extraAttributes(['class' => 'text-gray-400 text-sm']),
                        ]),
                        ViewField::make('changes_array')
                            ->label('Changes')
                            ->view('components.activity-changes'),
                    ]),
            ])
            ->recordActions([
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
                Action::make('refresh')
                    ->icon('heroicon-o-arrow-path')
                    ->label('Refresh')
                    ->color('gray')
                    ->action(fn () => null),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageActivityLogs::route('/'),
        ];
    }
}
