<?php

namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsersTableSeeder extends Seeder
{
    public function run(){
        $users = [
            [
                'account_type'             => "admin",
                'name'           => 'Admin',
                'email'          => 'admin@topskillsltd.com',
                'password'       => Hash::make('secret'),
                'remember_token' => null,
            ],
        ];

        User::insert($users);
    }
}
