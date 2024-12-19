<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StoreResource\Pages;
use App\Filament\Resources\StoreResource\RelationManagers;
use App\Models\Store;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class StoreResource extends Resource
{
    protected static ?string $model = Store::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('company_name')
                    ->required()
                    ->label('Name'),

                Forms\Components\DateTimePicker::make('start_working_date')
                    ->required()
                    ->label('Opening Time'),

                Forms\Components\DateTimePicker::make('end_working_date')
                    ->required()
                    ->label('Closing Time'),

                Forms\Components\TextInput::make('longitude')
                    ->required()
                    ->numeric()
                    ->label('Longitude'),

                Forms\Components\TextInput::make('latitude')
                    ->required()
                    ->numeric()
                    ->label('Latitude'),

                Forms\Components\TextInput::make('address_description')
                    ->required()
                    ->label('Address Description'),

                Forms\Components\TextInput::make('commission')
                    ->required()
                    ->numeric()
                    ->label('Commission'),

//                Forms\Components\Select::make('mainCategories')
//                    ->relationship('mainCategories', 'name')
//                    ->multiple()
//                    ->label('Main Categories')
//                    ->required(),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('company_name'),
                Tables\Columns\TextColumn::make('start_working_date'),
                Tables\Columns\TextColumn::make('end_working_date'),
                Tables\Columns\TextColumn::make('longitude'),
                Tables\Columns\TextColumn::make('latitude'),
                Tables\Columns\TextColumn::make('address_description '),
                Tables\Columns\TextColumn::make('commission '),

            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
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
            'index' => Pages\ListStores::route('/'),
            'create' => Pages\CreateStore::route('/create'),
            'edit' => Pages\EditStore::route('/{record}/edit'),
        ];
    }
}
