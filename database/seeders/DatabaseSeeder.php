<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Example regular user
        User::create([
            'name' => 'John Doe',
            'username' => 'johndoe',
            'email' => 'johndoe@example.com',
            'password' => Hash::make('12345678'),
            'role' => 'user', // normal user
            'profile' => 'user1.png', // example profile image in public/images
        ]);

        // Example creator user
        User::create([
            'name' => 'Hazel Nutt',
            'username' => 'hazel_nutt01',
            'email' => 'creator@gmail.com',
            'password' => Hash::make('12345678'),
            'role' => 'creator', // creator role
            'profile' => 'user2.png',
        ]);
 User::create([
            'name' => 'Jane Creator',
            'username' => 'janecreator01',
            'email' => 'creator2@gmail.com',
            'password' => Hash::make('12345678'),
            'role' => 'creator', // creator role
            'profile' => 'user1.png',
        ]);


    }
}
