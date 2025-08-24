<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer les rôles
        $adminRole = Role::create(['name' => 'admin']);
        $collectorRole = Role::create(['name' => 'collector']);
        $userRole = Role::create(['name' => 'user']);

        // Créer les permissions
        $permissions = [
            // Permissions utilisateur
            'create-waste-report',
            'view-own-waste-reports',
            'update-own-profile',
            'send-message',
            'view-own-messages',

            // Permissions collecteur
            'view-assigned-collections',
            'accept-collection',
            'start-collection',
            'complete-collection',
            'view-collector-dashboard',

            // Permissions admin
            'view-all-waste-reports',
            'manage-waste-reports',
            'view-all-users',
            'manage-users',
            'assign-collections',
            'view-admin-dashboard',
            'manage-collectors',
            'view-statistics'
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Assigner les permissions aux rôles
        $userRole->givePermissionTo([
            'create-waste-report',
            'view-own-waste-reports',
            'update-own-profile',
            'send-message',
            'view-own-messages'
        ]);

        $collectorRole->givePermissionTo([
            'view-assigned-collections',
            'accept-collection',
            'start-collection',
            'complete-collection',
            'view-collector-dashboard',
            'send-message',
            'view-own-messages'
        ]);

        $adminRole->givePermissionTo(Permission::all());

        // Créer un utilisateur admin par défaut
        $admin = User::create([
            'name' => 'Administrateur',
            'email' => 'admin@jasking.com',
            'password' => bcrypt('password123'),
            'is_active' => true
        ]);
        $admin->assignRole('admin');

        // Créer un collecteur de test
        $collector = User::create([
            'name' => 'Collecteur Test',
            'email' => 'collector@jasking.com',
            'password' => bcrypt('password123'),
            'is_active' => true
        ]);
        $collector->assignRole('collector');

        // Créer un utilisateur de test
        $user = User::create([
            'name' => 'Utilisateur Test',
            'email' => 'user@jasking.com',
            'password' => bcrypt('password123'),
            'is_active' => true
        ]);
        $user->assignRole('user');
    }
}
