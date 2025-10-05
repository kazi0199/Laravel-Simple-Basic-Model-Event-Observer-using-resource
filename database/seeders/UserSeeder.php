<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = collect([
            [
                'name' => 'Yahoo',
                'email' => 'yahoo@gmailcom'
            ],
            [
                'name' => 'salman',
                'email' => 'salman@gmailcom'
            ],
            [
                'name' => 'fatema',
                'email' => 'fatema@gmailcom'
            ],
            [
                'name' => 'mim',
                'email' => 'mim@gmailcom'
            ],
        ]);

        $users->each(function($user){
            User::create($user);
        });
    }
}
