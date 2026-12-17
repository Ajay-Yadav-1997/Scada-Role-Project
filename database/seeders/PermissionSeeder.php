<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions=[
            [
            'name'=>'View Users',
            'slug'=>'users.view',
            'description'=>'View All Registered Users'
            ],
            [
                'name' => 'Create Users',
                'slug' => 'users.create',
                'description' => 'Create new users.',
            ],
            [
                'name' => 'Edit Users',
                'slug' => 'users.edit',
                'description' => 'Edit existing users.',
            ],
            [
                'name' => 'Delete Users',
                'slug' => 'users.delete',
                'description' => 'Delete users.',
            ],
            [
                'name' => 'View Reports',
                'slug' => 'reports.view',
                'description' => 'View SCADA reports.',
            ],
            [
                'name' => 'Manage Devices',
                'slug' => 'devices.manage',
                'description' => 'Manage SCADA devices.',
            ],
        ];

        foreach($permissions as $permission){
            Permission::createOrFirst(
                ['slug'=>$permission['slug']],

                [
                    'name'=>$permission['name'],
                    'description'=>$permission['description']
                ],
                
            );
        }

        $this->command->info('Permission Seeded Successfully');
    }
}
