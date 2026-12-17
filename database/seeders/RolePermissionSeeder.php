<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin=Role::where('slug','admin')->firstOrFail();
        $inspector=Role::where('slug','inspector')->firstOrFail();
        $operator=Role::where('slug','operator')->firstOrFail();

        $admin->permission()->sync(
            Permission::pluck('id')->all()
        );

        $inspector->permission()->sync(
            Permission::whereIn('slug',[
                'users.view',
                'reports.view'
            ])->pluck('id')->all()
        );

        $operator->permission()->sync(
            Permission::whereIn('slug',[
                 'reports.view',
                'devices.manage',
            ])->pluck('id')->all()
        );
        
        $this->command->info('Role Permission Assigned Successfylly');

    }
}
