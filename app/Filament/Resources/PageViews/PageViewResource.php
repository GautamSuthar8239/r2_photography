<?php

namespace App\Filament\Resources\PageViews;

use App\Filament\Resources\PageViews\Pages\ManagePageViews;
use App\Models\PageView;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\DateTimePicker;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class PageViewResource extends Resource
{
    protected static ?string $model = PageView::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedEye;

    protected static ?string $navigationLabel = 'Visitors';

    protected static string|\UnitEnum|null $navigationGroup = 'Admin';

    public static function canViewAny(): bool
    {
        return auth()->user()?->hasPermission('visitors.view') ?? false;
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->user()?->hasPermission('visitors.delete') ?? false;
    }

    public static function canDeleteAny(): bool
    {
        return auth()->user()?->hasPermission('visitors.delete') ?? false;
    }

    protected static ?string $pluralModelLabel = 'Visitors';

    protected static ?string $modelLabel = 'Visit';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('ip')->label('IP Address'),
                TextInput::make('user_name')->label('Logged-in User'),
                TextInput::make('url')->label('Page'),
                TextInput::make('full_url')->label('Full URL'),
                TextInput::make('browser')->label('Browser'),
                TextInput::make('browser_version')->label('Browser Version'),
                TextInput::make('os')->label('OS'),
                TextInput::make('os_version')->label('OS Version'),
                TextInput::make('device_type')->label('Device Type'),
                Textarea::make('user_agent')->label('User Agent')->rows(3),
                TextInput::make('referrer')->label('Referrer'),
                DateTimePicker::make('visited_at')->label('Visited At'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('ip')
                    ->label('Visitor')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->copyMessage('IP copied')
                    ->formatStateUsing(fn ($record) => $record->ip . ($record->user_name ? ' · ' . $record->user_name : ''))
                    ->icon(fn ($record) => $record->user_name ? Heroicon::OutlinedUser : Heroicon::OutlinedComputerDesktop)
                    ->badge()
                    ->color(fn ($record) => $record->user_name ? 'primary' : (match (true) {
                        ($record->visits ?? 1) > 20 => 'danger',
                        ($record->visits ?? 1) > 10 => 'warning',
                        ($record->visits ?? 1) > 5 => 'info',
                        default => 'gray',
                    })),
                TextColumn::make('visits')
                    ->label('Visits')
                    ->sortable()
                    ->alignment('center')
                    ->badge()
                    ->color(fn ($state) => match (true) {
                        $state > 20 => 'danger',
                        $state > 10 => 'warning',
                        $state > 5 => 'info',
                        default => 'gray',
                    }),
                TextColumn::make('device_type')
                    ->label('Device')
                    ->formatStateUsing(fn ($record) => match ($record->device_type) {
                        'mobile' => '📱 ',
                        'tablet' => '📟 ',
                        default => '💻 ',
                    } . ($record->browser ?? '?') . ' · ' . ($record->os ?? '?'))
                    ->sortable()
                    ->searchable(query: fn (Builder $q, string $search) => $q->where('browser', 'like', "%{$search}%")->orWhere('os', 'like', "%{$search}%")),
                TextColumn::make('url')
                    ->label('Page')
                    ->searchable()
                    ->sortable()
                    ->limit(25)
                    ->icon(Heroicon::OutlinedLink),
                TextColumn::make('referrer')
                    ->label('From')
                    ->formatStateUsing(fn (?string $state) => \App\Helpers\UserAgentParser::formatReferrer($state))
                    ->visibleFrom('md'),
                TextColumn::make('visited_at')
                    ->label('Last Visit')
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
                SelectFilter::make('browser')
                    ->label('Browser')
                    ->options(fn () => PageView::whereNotNull('browser')->distinct()->pluck('browser', 'browser')->toArray()),
                Filter::make('today')
                    ->label('Today')
                    ->query(fn (Builder $query) => $query->whereDate('visited_at', today())),
                Filter::make('visited_at')
                    ->form([
                        \Filament\Forms\Components\DatePicker::make('from'),
                        \Filament\Forms\Components\DatePicker::make('until'),
                    ])
                    ->query(fn (Builder $query, array $data) => $query
                        ->when($data['from'], fn ($q, $date) => $q->whereDate('visited_at', '>=', $date))
                        ->when($data['until'], fn ($q, $date) => $q->whereDate('visited_at', '<=', $date))),
            ])
            ->defaultSort('visited_at', 'desc')
            ->recordActions([
                ViewAction::make()
                    ->form([
                        Section::make()->columns(3)->schema([
                            TextInput::make('ip')->label('IP Address'),
                            TextInput::make('user_name')->label('User'),
                            TextInput::make('device_type')->label('Device Type'),
                            TextInput::make('browser')->label('Browser'),
                            TextInput::make('browser_version')->label('Browser Version'),
                            TextInput::make('os')->label('OS'),
                            TextInput::make('os_version')->label('OS Version'),
                            TextInput::make('url')->label('Page'),
                            TextInput::make('full_url')->label('Full URL')
                                ->columnSpan(2),
                            TextInput::make('referrer')->label('Referrer')
                                ->columnSpan(2),
                            Textarea::make('user_agent')->label('Raw User Agent')
                                ->rows(3)->columnSpanFull(),
                            DateTimePicker::make('visited_at')->label('Visited At'),
                        ]),
                    ]),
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
            'index' => ManagePageViews::route('/'),
        ];
    }
}
