<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DummyUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $userData = [
            // [
            //     'name' => 'Margareth',
            //     'email' => 'mmargarethmh355@gmail.com',
            //     'role' => 'superAdmin',
            //     'password'  => Hash::make('inipassword'),
            // ],
            // [
            //     'name' => 'Hihola',
            //     'email' => 'hihola@gmail.com',
            //     'role' => 'admin',
            //     'password'  => Hash::make('admin123'),
            // ],
            // [
            //     'name' => 'Massie',
            //     'email' => 'massie@gmail.com',
            //     'role' => 'host',
            //     'password'  => Hash::make('host123'),
            // ],
            [
                'name' => 'Maharani',
                'email' => 'margareth@gmail.com',
                'role' => 'superAdmin',
                'password'  => Hash::make('sa123'),
            ],
        ];

        foreach($userData as $key => $val){
            User::create($val);
        }
    }
}
