<?php

namespace App\Filament\Resources\Portfolios;

use App\Filament\Resources\Portfolios\Pages\ManagePortfolios;
use App\Models\Portfolio;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\Action;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Group;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Support\Icons\Heroicon;

class PortfolioResource extends Resource
{
    protected static ?string $model = Portfolio::class;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $navigationLabel = 'Portfolio';

    protected static ?string $pluralLabel = 'Portfolio';

    protected static string|\UnitEnum|null $navigationGroup = 'Content';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')->required()->maxLength(255),
                TextInput::make('slug')->required()->maxLength(255)->unique(ignoreRecord: true),
                Select::make('category')
                    ->required()
                    ->options(Portfolio::$categories),
                TextInput::make('sort_order')->integer()->default(0),
                FileUpload::make('image_path')
                    ->image()
                    ->disk('public')
                    ->directory('portfolio')
                    ->imageEditor()
                    ->imagePreviewHeight(300)
                    ->downloadable()
                    ->getUploadedFileNameForStorageUsing(fn($file) => $file->hashName()),
                Group::make()->schema([
                    Textarea::make('description')->rows(3),
                    Toggle::make('is_published')->default(true),
                ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->searchable()->sortable(),
                TextColumn::make('category')->badge()->sortable(),
                ImageColumn::make('image_path')
                    ->disk('public')
                    ->circular()
                    ->size(60),
                ToggleColumn::make('is_published'),
                TextColumn::make('sort_order')->sortable(),
                TextColumn::make('created_at')->date()->sortable(),
            ])
            ->filters([
                SelectFilter::make('category')
                    ->options(Portfolio::$categories),
            ])
            ->defaultSort('sort_order')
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
            'index' => ManagePortfolios::route('/'),
        ];
    }
}
