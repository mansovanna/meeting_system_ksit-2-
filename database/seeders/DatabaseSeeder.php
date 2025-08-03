<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Hash;
use Illuminate\Database\Seeder;
use Illuminate\Testing\Fluent\Concerns\Has;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Jonh Daravong',
            'email' => 'admin123@gmail.com',
            'password' => Hash::make('admin@123')
         ]);


         $this->call([
            MemberSeed::class,
            LocalSeed::class,
         ]);
    }
}
