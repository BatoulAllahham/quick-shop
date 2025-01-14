<?php

namespace App\Filament\Resources;


use App\Enums\Roles;
use App\Filament\Resources\CustomerResource\Pages\CreateCustomer;
use App\Filament\Resources\CustomerResource\Pages\EditCustomer;
use App\Filament\Resources\CustomerResource\Pages\ListCustomers;
use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CustomerResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationGroup = "users";

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function getNavigationLabel(): string
    {
        return trans('sidebar.users');
    }

    public static function getPluralLabel(): ?string
    {
        return trans('sidebar.users');
    }

    public static function getModelLabel(): string
    {
        return trans('sidebar.user');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns(components: [
                Tables\Columns\TextColumn::make('first_name')
                    ->label(trans("app.first_name"))
                    ->searchable(),
                Tables\Columns\TextColumn::make('last_name')
                    ->label(trans("app.last_name"))
                    ->searchable(),
                Tables\Columns\TextColumn::make('email')
                    ->label(trans("app.email")),
                Tables\Columns\TextColumn::make('phone')
                    ->label(trans("app.phone")),
                Tables\Columns\TextColumn::make('birth_date')
                    ->label(trans("app.birth_date"))
                    ->sortable(),
                Tables\Columns\ImageColumn::make('profile_image')
                    ->label(trans("app.image"))
                    ->disk('public')
                    ->circular(),
            ])
            ->filters([
                Tables\Filters\Filter::make('user_id')
                ->label('app.name')
                ->query(function (Builder $query){
                    $query->where('role','customer');
                })

            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\EditAction::make()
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

    public static function getEloquentQuery(): Builder
    {
        return User::query()->where('role', Roles::CUSTOMER->value);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCustomers::route('/'),
            'create' => CreateCustomer::route('/create'),
            'edit' => EditCustomer::route('/{record}/edit'),
        ];
    }
}
