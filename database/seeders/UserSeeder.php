<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
 
    public function run(): void
    {
        $adminRole=Role::where('slug','admin')->firstOrFail();
        User::firstOrCreate(
            [
                'email'=>'admin@gmail.com'
            ],
            [
                'name'=>'Admin',
                'password'=>Hash::make('admin@123'),
                'role_id' => $adminRole->getKey()
            ]
        );

        $this->command->info("admin user created successfully");
    }
}
