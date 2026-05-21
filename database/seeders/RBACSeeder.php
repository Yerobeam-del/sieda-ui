<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RBACSeeder extends Seeder
{
    public function run()
    {
        // Reset Cache
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Buat Permissions
        $permissions = ['manage users', 'edit posts', 'view posts', 'delete posts'];
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Buat Roles
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $editorRole = Role::firstOrCreate(['name' => 'editor']);
        $viewerRole = Role::firstOrCreate(['name' => 'viewer']);

        // Assign permissions ke roles
        $adminRole->syncPermissions($permissions);
        $editorRole->syncPermissions(['edit posts', 'view posts']);
        $viewerRole->syncPermissions(['view posts']);

        // Buat Users
        // Create or update admin user (search by email OR username to avoid unique constraint failures)
        $adminEmail = 'admin@simanobak.desa.id';
        $adminUsername = 'admin';
        $adminData = [
            'name' => 'Admin Desa Simanobak',
            'email' => $adminEmail,
            'username' => $adminUsername,
            'password' => Hash::make('KeyDesaku@2025NOBAK!!'),
        ];
        $admin = User::where('email', $adminEmail)
            ->orWhere('username', $adminUsername)
            ->first();
        if ($admin) {
            $admin->fill($adminData);
            $admin->save();
        } else {
            $admin = User::create($adminData);
        }
        $admin->assignRole($adminRole);

        // Create or update editor user
        $editorEmail = 'editor@simanobak.desa.id';
        $editorUsername = 'editor';
        $editorData = [
            'name' => 'Operator Desa Simanobak',
            'email' => $editorEmail,
            'username' => $editorUsername,
            'password' => Hash::make('KeyDesaku@2025NOBAK!!'),
        ];
        $editor = User::where('email', $editorEmail)
            ->orWhere('username', $editorUsername)
            ->first();
        if ($editor) {
            $editor->fill($editorData);
            $editor->save();
        } else {
            $editor = User::create($editorData);
        }
        $editor->assignRole($editorRole);

        // Create or update viewer user
        $viewerEmail = 'viewer@simanobak.desa.id';
        $viewerUsername = 'viewer';
        $viewerData = [
            'name' => 'Viewer User',
            'email' => $viewerEmail,
            'username' => $viewerUsername,
            'password' => Hash::make('KeyDesaku@2025NOBAK!!'),
        ];
        $viewer = User::where('email', $viewerEmail)
            ->orWhere('username', $viewerUsername)
            ->first();
        if ($viewer) {
            $viewer->fill($viewerData);
            $viewer->save();
        } else {
            $viewer = User::create($viewerData);
        }
        $viewer->assignRole($viewerRole);
    }
}
