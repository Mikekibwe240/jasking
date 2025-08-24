<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class TestLogin extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:test-login';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $user = \App\Models\User::first();
        if ($user) {
            $this->info("User found: {$user->name} ({$user->email})");
            
            // Test if we can access the controller
            try {
                \Illuminate\Support\Facades\Auth::login($user);
                $this->info("User logged in successfully");
                
                $controller = new \App\Http\Controllers\MessageController();
                $result = $controller->index();
                $this->info("Controller response: " . get_class($result));
                
            } catch (\Exception $e) {
                $this->error("Error: " . $e->getMessage());
            }
        } else {
            $this->error("No users found");
        }
    }
}
