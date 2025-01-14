<?php

namespace App\Filament\Resources\CustomerResource\Pages;

use App\Enums\Roles;
use App\Filament\Resources\CustomerResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateCustomer extends CreateRecord
{
    protected static string $resource = CustomerResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function handleRecordCreation(array $data): Model
    {
        $data['role'] = Roles::CUSTOMER->value;
        return static::getModel()::create($data);
    }
}
