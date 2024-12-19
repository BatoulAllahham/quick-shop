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
            'name' => 'admin',
            'phone' => '+963959948896',
            'email' => 'admin@gmail.com',
            'birth_date'=>'2003-05-15 11:00:00',
            'password' => bcrypt('admin'),
            'image'=>'',
            'role'=>"admin",
            'fcm_token'=>'',


        ]);
    }
}
