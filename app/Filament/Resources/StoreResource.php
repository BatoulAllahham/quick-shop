<?php

namespace App\Filament\Resources;

use App\Enums\Roles;
use App\Filament\Resources\StoreResource\Pages;
use App\Models\MainCategory;
use App\Models\Store;
use Filament\Forms;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Ysfkaya\FilamentPhoneInput\Forms\PhoneInput;

class StoreResource extends Resource
{
    protected static ?string $model = Store::class;

    protected static ?string $navigationGroup = "users";

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function getNavigationLabel(): string
    {
        return trans('sidebar.stores');
    }

    public static function getPluralLabel(): ?string
    {
        return trans('sidebar.stores');
    }

    public static function getModelLabel(): string
    {
        return trans('sidebar.store');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('')
                    ->columns(2)
                    ->schema([
                        Section::make()
                            ->relationship('user')
                            ->columns(2)
                            ->schema([
                                TextInput::make('name')
                                    ->label(trans('app.name'))
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('phone')
                                    ->label(trans('app.phone'))
                                    ->tel()
                                    ->unique(table: "users", ignoreRecord: true)
                                    ->required(),
                                TextInput::make('email')
                                    ->label(trans('app.email'))
                                    ->email()
                                    ->required()
                                    ->unique(table: "users", ignoreRecord: true),
                                TextInput::make('password')
                                    ->label(trans('app.password'))
                                    ->password()
                                    ->required(),
                                Forms\Components\FileUpload::make('image')
                                    ->required()
                                    ->disk('public')
                            ])->mutateRelationshipDataBeforeCreateUsing(function (array $data): array {
                                $data['role'] = Roles::STORE->value;
                                return $data;
                            }),
                        TextInput::make('company_name')
                            ->translatable(true, null, [
                                'en' => ['required', 'string', 'max:255'],
                                'ar' => ['nullable', 'string', 'max:255'],
                            ])
                            ->label(trans('app.name')),
                        TimePicker::make('start_working_date')
                            ->required()
                            ->label(trans('app.start_working_date')),
                        TimePicker::make('end_working_date')
                            ->required()
                            ->label(trans('app.end_working_date')),
                        Forms\Components\TextInput::make('latitude')
                            ->required()
                            ->label(trans('app.latitude')),
                        Forms\Components\TextInput::make('longitude')
                            ->required()
                            ->label(trans('app.longitude')),
                        Forms\Components\TextInput::make('address_description')
                            ->required()
                            ->label(trans('app.address_description')),
                        Forms\Components\TextInput::make('commission')
                            ->required()
                            ->label(trans('app.commission')),
                        Forms\Components\Select::make('main_category')
                            ->relationship('mainCategories')
                            ->options(MainCategory::query()->get()->pluck('name', 'id')->toArray())
                            ->searchable()
                            ->multiple(),
                    ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('company_name')
                    ->label(trans("app.name"))
                    ->searchable(),
                Tables\Columns\TextColumn::make('start_working_date')
                    ->label(trans("app.start_working_date"))
                    ->searchable(),
                Tables\Columns\TextColumn::make('end_working_date')
                    ->label(trans("app.end_working_date"))
                    ->searchable(),
//                Tables\Columns\TextColumn::make('latitude'),
//                Tables\Columns\TextColumn::make('longitude'),
                Tables\Columns\TextColumn::make('address_description')
                    ->label(trans("app.address_description"))
                    ->searchable(),
                Tables\Columns\TextColumn::make('commission')
                    ->label(trans("app.commission"))
                    ->sortable(),

            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->label(''),
                Tables\Actions\DeleteAction::make()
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
            'index' => Pages\ListStores::route('/'),
            'create' => Pages\CreateStore::route('/create'),
            'edit' => Pages\EditStore::route('/{record}/edit'),
        ];
    }
}
