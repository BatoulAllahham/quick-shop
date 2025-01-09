<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CategoryResource\Pages;
use App\Models\Category;
use App\Models\Store;
use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CategoryResource extends Resource
{
    protected static ?string $model = Category::class;
    protected static ?string $navigationGroup = "products";

    protected static ?int $navigationSort = 3;

    public static function getNavigationLabel(): string
    {
        return trans('sidebar.categories');
    }

    public static function getPluralLabel(): ?string
    {
        return trans('sidebar.categories');
    }

    public static function getModelLabel(): string
    {
        return trans('sidebar.category');
    }

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('category')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->translatable(true, null, [
                                'en' => ['required', 'string', 'max:255'],
                                'ar' => ['nullable', 'string', 'max:255'],
                            ])
                            ->label(trans('app.name')),
                        Forms\Components\Select::make('store_id')
                            ->label(trans('app.store'))
                            ->required()
                            ->searchable()
                            ->options(Store::query()->get()->pluck('company_name', 'id')->toArray())
                    ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('store.company_name')
                    ->label(trans("app.company_name"))
                    ->searchable(),
                TextColumn::make('name')
                    ->label(trans("app.category_name"))
                    ->searchable(),
            ])
            ->filters([

            ])
            ->actions([
                Tables\Actions\DeleteAction::make()
                    ->label(''),
                Tables\Actions\EditAction::make()
                    ->label(''),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCategories::route('/'),
            'create' => Pages\CreateCategory::route('/create'),
            'edit' => Pages\EditCategory::route('/{record}/edit'),
        ];
    }
}
