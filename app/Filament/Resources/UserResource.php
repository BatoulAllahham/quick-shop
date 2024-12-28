<?php

namespace App\Filament\Resources;


use App\Enums\Roles;
use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationGroup = "users";

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function getNavigationLabel(): string
    {
        return trans('sidebar.admins');
    }

    public static function getPluralLabel(): ?string
    {
        return trans('sidebar.admins');
    }

    public static function getModelLabel(): string
    {
        return trans('sidebar.admin');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('first_name')
                    ->label(trans('app.name'))
                    ->required()
                    ->maxLength(255),
                TextInput::make('phone')
                    ->label(trans('app.phone'))
                    ->tel()
                    ->unique(ignoreRecord: true)
                    ->required(),
                TextInput::make('email')
                    ->label(trans('app.email'))
                    ->email()
                    ->required()
                    ->unique(ignoreRecord: true),
                Forms\Components\DatePicker::make('birth_date')
                    ->label(trans('app.date_of_birth'))
                    ->required()
                    ->maxDate(now()),
                TextInput::make('password')
                    ->label(trans('app.password'))
                    ->password()
                    ->required(),
                FileUpload::make('image')
                    ->disk('public'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('first_name')
                    ->label(trans('app.name'))
                    ->searchable(),
                TextColumn::make('phone')
                    ->label(trans('app.phone'))
                    ->searchable(),
                TextColumn::make('email')
                    ->label(trans('app.email'))
                    ->searchable(),
                TextColumn::make('role')
                    ->label(trans('app.role'))
                    ->searchable(),
                TextColumn::make('birth_date')
                    ->date()
                    ->sortable()
                    ->label(trans('app.date_of_birth')),
                ImageColumn::make('image')
                    ->label(trans('app.image'))
                    ->disk('public')
                    ->circular(),
            ])
            ->filters([
                //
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

//    public static function getEloquentQuery(): Builder
//    {
//        return User::query()->where('role', Roles::ADMIN->value);
//    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
