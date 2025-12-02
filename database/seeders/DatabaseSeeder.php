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
        // User::factory(10)->create();

        User::create([
            'nama'     => 'Samuel',
            'email'    => 'Samuel@gmail.com',
            'divisi'   => 'HRD',
            'Jabatan'  => 'Admin',
            'password' => Hash::make('Samuel123'),
        ]);

        User::create([
            'nama'     => 'Samuel2',
            'email'    => 'Samuel@gmail.com',
            'divisi'   => 'HRD',
            'Jabatan'  => 'Admin',
            'password' => Hash::make('123456789'),
        ]);

        // User::factory(10)->create();

    }
}
