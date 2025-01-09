<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use App\Services\Concerns\IncomingProductRepository;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;
    static ?string $navigationGroup = "products";
    protected static ?int $navigationSort = 3;
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function getNavigationLabel(): string
    {
        return trans('sidebar.products');
    }

    public static function getPluralLabel(): ?string
    {
        return trans('sidebar.products');
    }

    public static function getModelLabel(): string
    {
        return trans('sidebar.product');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('product')
                    ->label(trans('app.products'))
                    ->columns(2)
                    ->schema([
                        Select::make('store_id')
                            ->label(trans('app.store'))
                            ->required()
                            ->searchable()
                            ->options(Store::query()->get()->pluck('company_name', 'id')->toArray())
                            ->reactive()
                            ->afterStateUpdated(function (callable $set) {
                                $set('category_id', null);
                            }),
                        Select::make('category_id')
                            ->label(trans('app.category'))
                            ->required()
                            ->searchable()
                            ->options(function (callable $get) {
                                $storeId = $get('store_id');
                                if ($storeId) {
                                    return Category::query()->where('store_id', $storeId)->get()->pluck('name', 'id')->toArray();
                                }
                                return [];
                            }),
                        TextInput::make('name')
                            ->translatable(true, null, [
                                'en' => ['required', 'string', 'max:255'],
                                'ar' => ['nullable', 'string', 'max:255'],
                            ])
                            ->label(trans('app.name')),
                        TextInput::make('description')
                            ->translatable(true, null, [
                                'en' => ['required', 'string', 'max:255'],
                                'ar' => ['nullable', 'string', 'max:255'],
                            ])
                            ->label(trans('app.name')),
                        FileUpload::make('image')
                            ->disk('public')
                            ->label(trans('app.image')),
                        Toggle::make('is_show')
                            ->default(true)
                            ->label(trans('app.is_show'))
                            ->onColor('success')
                            ->offColor('danger'),

                        Repeater::make('options')
                            ->relationship('options')
                            ->required()
                            ->schema([
                                TextInput::make('name')
                                    ->translatable(true, null, [
                                        'en' => ['required', 'string', 'max:255'],
                                        'ar' => ['nullable', 'string', 'max:255'],
                                    ])
                                    ->label(trans('app.name')),
                                TextInput::make('quantity')
                                    ->label(trans('app.quantity')),
                                TextInput::make('price')
                                    ->label(trans('app.price')),
                            ])
                            ->grid()
                            ->columns(2)
                            ->columnSpanFull()
                            ->minItems(1)
                            ->disableItemDeletion(function ($get) {
                                return count($get('options')) <= 1;
                            })
                    ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns(components: [
                TextColumn::make('store.company_name')
                    ->label(trans('app.store'))
                    ->searchable(),
                TextColumn::make('category.name')
                    ->label(trans('app.category'))
                    ->searchable(),
                TextColumn::make('name')
                    ->label(trans('app.product'))
                    ->searchable(),
                TextColumn::make('description')
                    ->label(trans('app.description'))
                    ->searchable(),
                Tables\Columns\ImageColumn::make('image')
                    ->disk('public')
                    ->circular()
                    ->label(trans('app.image')),
                Tables\Columns\ToggleColumn::make('is_show')
                    ->label(trans('app.is_show'))
                    ->onColor('success')
                    ->offColor('danger'),
            ])
            ->filters(filters: [
                Tables\Filters\SelectFilter::make('store_id')
                    ->label(trans('app.store'))
                    ->searchable()
                    ->options(Store::query()->get()->pluck('company_name', 'id')->toArray()),
                Tables\Filters\SelectFilter::make('category_id')
                    ->label(trans('app.category'))
                    ->searchable()
                    ->options(Category::query()->get()->pluck('name', 'id')->toArray()),
            ])
            ->actions([
                Tables\Actions\EditAction::make()->label(''),
                Tables\Actions\DeleteAction::make()->label(''),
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
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
