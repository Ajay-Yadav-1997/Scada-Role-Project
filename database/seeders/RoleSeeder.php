<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles=[
            [
                'name'=>'Admin',
                'slug'=>'admin'
            ],

            [
                'name' => 'Inspector',
                'slug' => 'inspector',
            ],

            [
                'name' => 'Operator',
                'slug' => 'operator',
            ],
        ];


        foreach($roles as $role){
            Role::firstOrCreate(
                 ['slug' => $role['slug']],
                ['name' => $role['name']]
            );
        }
    
        
         $this->command->info('Three roles inserted successfully!');
        //
    }
}

/* Step 7: Insert default roles using a Seeder
We don't want to manually insert roles through phpMyAdmin every time. */