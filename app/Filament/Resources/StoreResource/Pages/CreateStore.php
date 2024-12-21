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

//
//    protected function handleRecordCreation(array $data): Model
//    {
//        $userData['name'] = $data['name'];
//        $userData['phone'] = $data['phone'];
//        $userData['email'] = $data['email'];
//        $userData['password'] = $data['password'];
//        $userData['role'] = Roles::STORE->value;
//        $user = User::create($userData);
//        unset($userData['name'], $userData['phone'], $userData['email'], $userData['password']);
//        $data['user_id'] = $user->id;
//        $model = static::getModel()::create($data);
//        return $model;
//    }
}
