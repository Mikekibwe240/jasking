<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Spatie\Permission\Models\Role;

class AssignAdminRole extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'user:assign-admin {user_id=1}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Assign admin role to a user';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $userId = $this->argument('user_id');
        $user = User::find($userId);
        
        if (!$user) {
            $this->error("User with ID {$userId} not found.");
            return 1;
        }
        
        // S'assurer que le rôle admin existe
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        
        // Assigner le rôle
        $user->assignRole('admin');
        
        $this->info("Admin role assigned to user: {$user->name} (ID: {$user->id})");
        $this->info("User roles: " . $user->roles->pluck('name')->implode(', '));
        
        return 0;
    }
}
