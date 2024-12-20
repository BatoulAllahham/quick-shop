<?php

namespace App\Filament\Resources\StoreResource\Pages;

use App\Enums\Roles;
use App\Filament\Resources\StoreResource;
use App\Models\User;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateStore extends CreateRecord
{
    protected static string $resource = StoreResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }


    protected function handleRecordCreation(array $data): Model
    {
        $data['user'][0]['role'] = Roles::STORE->value;
        $user = User::create($data['user'][0]);
        $data['user_id'] = $user->id;
        unset($data['user']);
        $model = static::getModel()::create($data);
        return $model;
    }
}
