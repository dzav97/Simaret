<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;


class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        // Membuat user admin
        User::create([
            'name' => 'Admin SIMARET',
            'email' => 'admin@simaret.com',
            'password' => bcrypt('password'),
            'role' => 'admin',  // Menetapkan peran sebagai admin
        ]);

        // Membuat user waspang
        User::create([
            'name' => 'Waspang SIMARET',
            'email' => 'waspang@simaret.com',
            'password' => bcrypt('password'),
            'role' => 'waspang',  // Menetapkan peran sebagai waspang
        ]);
    }
}
