<?php

use App\Models\Permission;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // $this->call(UsersTableSeeder::class);

        $admin = User::where('name', 'admin')->first();
        if($admin){
            return false;
        }

        $admin = User::create([
            'active'        => 1,
            'account_type'  => 'admin',
            'name'          => 'admin',
            'email'         => 'admin@admin.com',
            'phone'         => '123456',
            'password'      => bcrypt('123123'),
        ]);

        $permissionName =
            [
                'Read Dashboard',
                'Create Categories', 'Read Categories', 'Update Categories', 'Delete Categories',
                'Create Advertisements', 'Read Advertisements', 'Update Advertisements', 'Delete Advertisements',
                'Create Stories', 'Read Stories', 'Update Stories', 'Delete Stories',
                'Create Governments', 'Read Governments', 'Update Governments', 'Delete Governments',
                'Create Cities', 'Read Cities', 'Update Cities', 'Delete Cities',
                'Create Areas', 'Read Areas', 'Update Areas', 'Delete Areas',
                'Create Banners', 'Read Banners', 'Update Banners', 'Delete Banners',
                'Create Welcomes', 'Read Welcomes', 'Update Welcomes', 'Delete Welcomes',
                'Create Settings', 'Read Settings', 'Update Settings', 'Delete Settings',
                'Create Notifications', 'Read Notifications', 'Update Notifications', 'Delete Notifications',
                'Create Users', 'Read Users', 'Update Users', 'Delete Users',
                'Create Admins', 'Read Admins', 'Update Admins', 'Delete Admins',
                'Read Reports'
            ];
        $permissionSlug =
            [
                'read_dashboard',
                'create_categories', 'read_categories', 'update_categories', 'delete_categories',
                'create_advertisements', 'read_advertisements', 'update_advertisements', 'delete_advertisements',
                'create_stories', 'read_stories', 'update_stories', 'delete_stories',
                'create_governments', 'read_governments', 'update_governments', 'delete_governments',
                'create_cities', 'read_cities', 'update_cities', 'delete_cities',
                'create_areas', 'read_areas', 'update_areas', 'delete_areas',
                'create_banners', 'read_banners', 'update_banners', 'delete_banners',
                'create_welcomes', 'read_welcomes', 'update_welcomes', 'delete_welcomes',
                'create_settings', 'read_settings', 'update_settings', 'delete_settings',
                'create_notifications', 'read_notifications', 'update_notifications', 'delete_notifications',
                'create_users', 'read_users', 'update_users', 'delete_users',
                'create_admins', 'read_admins', 'update_admins', 'delete_admins',
                'read_reports',
            ];

        for ($i=0; $i<count($permissionName); $i++){
            $permissions = Permission::create([
                'name'       => $permissionName[$i],
                'slug'       => $permissionSlug[$i],
            ]);

            $admin->permissions()->attach($permissions);
        }
    }
}
