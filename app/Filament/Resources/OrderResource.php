<?php

namespace App\Filament\Resources;

use App\Enums\Roles;
use App\Enums\Statuses\OrderStatus;
use App\Filament\Resources\OrderResource\Pages;
use App\Filament\Resources\OrderResource\RelationManagers;
use App\Models\Order;
use Couchbase\Role;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $navigationGroup = "orders";

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';

    public static function getNavigationLabel(): string
    {
        return trans('sidebar.orders');
    }

    public static function getPluralLabel(): ?string
    {
        return trans('sidebar.orders');
    }

    public static function getModelLabel(): string
    {
        return trans('sidebar.order');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label(trans("app.id"))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('user.name')
                    ->label(trans("app.user"))
                    ->searchable()
                    ->visible(fn(Order $order) => !auth()->user()->role == Roles::CUSTOMER->value),
                TextColumn::make('address.note')
                    ->label(trans("app.address"))
                    ->searchable(),
                TextColumn::make('store.company_name')
                    ->label(trans("app.company_name"))
                    ->searchable(),
                TextColumn::make('status.name')
                    ->label(trans("app.status"))
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color(color: fn($record): string => match ($record->status->name) {
                        "pending" => 'warning',
                        "canceled" => 'info',
                        "accepted" => 'primary',
                        "being-prepared" => 'primary',
                        "out-to-delivery" => 'danger',
                        "delivered" => 'success',
                        default => 'secondary',
                    }),
                TextColumn::make('total')
                    ->label(trans("app.total"))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('commission')
                    ->label(trans("app.commission"))
                    ->searchable()
                    ->sortable(),

            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
//                    Tables\Actions\DeleteBulkAction::make(),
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
        $query = Order::query()
            ->with(['store', 'address', 'status', 'orderProducts.product', 'orderProducts.option']);
        if (auth()->user()->role == Roles::CUSTOMER->value)
            $query->where('user_id', auth()->id());
        return $query->orderByDesc('id');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
            'create' => Pages\CreateOrder::route('/create'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
        ];
    }
}
