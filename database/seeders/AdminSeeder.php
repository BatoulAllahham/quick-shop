<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'first_name' => 'admin',
            'last_name' => 'admin',
            'phone' => '+963959948896',
            'email' => 'admin@admin.com',
            'birth_date'=>'2003-05-15 11:00:00',
            'password' => 'password',
            'image'=>'',
            'role'=>"admin",
            'fcm_token'=>'',
        ]);
    }
}
