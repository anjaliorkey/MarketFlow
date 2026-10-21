<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

// Using the Eloquent Model (Laravel 10+)
use App\Models\User;

//Using Hash::make() (Recommended for DB::table())
        //use Illuminate\Support\Facades\DB;
        //use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{ 
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Using the Eloquent Model (Laravel 10+)
       
        User::create([
             'name' => 'Admin',
             'email' => 'admin@gmail.com',
             'mobile' => 9567898874,
             'password' => 'admin@123', // Automatically hashed by the User model
             'role'  => 'admin',
             'vendor_status'  => null
        ]);

        //Using Hash::make() (Recommended for DB::table())

            //  DB::table('users')->insert([
            //     'name' => 'Admin',
            //     'email' => 'admin@gmail.com',
            //     'password' => Hash::make('admin@123'),
            //     'role'  => 'admin',
            //     'vendor_status'  => 'null'
            // ]);

        

    }
}
