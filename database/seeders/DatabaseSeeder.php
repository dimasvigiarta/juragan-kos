<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
        'name' => 'Dimas',
        'email' => 'indradimas57@gmail.com',
        'password' => 'Vigiarta27', 
        'role' => 'superadmin',
        'email_verified_at' => now(),
        'is_active' => 1,          
        'is_super_admin' => 1,      
        'status' => 'aktif',       
    ]);
    }
}
