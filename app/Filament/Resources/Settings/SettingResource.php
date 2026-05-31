<?php

namespace App\Filament\Resources\Settings;

use App\Filament\Resources\Settings\Pages\ManageSettings;
use App\Models\Setting;
use Filament\Actions\BulkActionGroup;
use Illuminate\Database\Eloquent\Model;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\Action;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Group;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Support\Icons\Heroicon;

class SettingResource extends Resource
{
    protected static ?string $model = Setting::class;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static ?string $navigationLabel = 'Settings';

    protected static string|\UnitEnum|null $navigationGroup = 'Admin';

    public static function canViewAny(): bool
    {
        return auth()->user()?->hasPermission('settings.view') ?? false;
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->user()?->hasPermission('settings.delete') ?? false;
    }

    public static function canDeleteAny(): bool
    {
        return auth()->user()?->hasPermission('settings.delete') ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('type')
                    ->options([
                        'text' => 'Text',
                        'textarea' => 'Textarea',
                        'number' => 'Number',
                        'email' => 'Email',
                        'url' => 'URL',
                        'image' => 'Image',
                    ])
                    ->default('text')
                    ->live()
                    ->disabled(fn (string $operation): bool => $operation === 'update')
                    ->dehydrated(fn (string $operation): bool => $operation === 'create'),
                TextInput::make('key')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true)
                    ->disabled(fn (string $operation): bool => $operation === 'update')
                    ->dehydrated(fn (string $operation): bool => $operation === 'create'),

                Group::make()
                    ->key('value')
                    ->schema(fn ($get): array => match ($get('type')) {
                        'textarea' => [
                            Textarea::make('value')->rows(4),
                        ],
                        'image' => [
                            FileUpload::make('value')
                                ->image()
                                ->disk('public')
                                ->directory('settings')
                                ->imagePreviewHeight(200),
                        ],
                        default => [
                            TextInput::make('value')->required(),
                        ],
                    }),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('key')->searchable()->sortable(),
                TextColumn::make('type')->badge(),
                TextColumn::make('value')
                    ->label('Value')
                    ->limit(60)
                    ->searchable()
                    ->formatStateUsing(function ($state, Setting $record) {
                        if ($record->type === 'image') {
                            return '🖼️ ' . basename($state);
                        }
                        return $state;
                    }),
                TextColumn::make('updated_at')->since(),
            ])
            ->defaultSort('key')
            ->recordActions([
                EditAction::make(),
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
            'index' => ManageSettings::route('/'),
        ];
    }
}
