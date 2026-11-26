<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // AdminSeeder
        \App\Models\User::create([
            'name' => 'Admin AromaLoka',
            'email' => 'admin@aromaloka.test',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
        ]);
    }
}
