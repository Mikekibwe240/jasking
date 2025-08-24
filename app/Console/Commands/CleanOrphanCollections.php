<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Collection;

class CleanOrphanCollections extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'collections:clean-orphans {--dry-run : Show what would be deleted without actually deleting}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clean up collections that have no associated waste reports';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $orphanCollections = Collection::whereDoesntHave('wasteReport')->get();
        
        if ($orphanCollections->isEmpty()) {
            $this->info('No orphan collections found.');
            return 0;
        }
        
        $this->info("Found {$orphanCollections->count()} orphan collections:");
        
        foreach ($orphanCollections as $collection) {
            $collectorName = $collection->collector ? $collection->collector->name : 'N/A';
            $this->line("- Collection #{$collection->id} (assigned to: {$collectorName})");
        }
        
        if ($this->option('dry-run')) {
            $this->warn('This is a dry run. Use without --dry-run to actually delete these collections.');
            return 0;
        }
        
        if ($this->confirm('Do you want to delete these orphan collections?')) {
            $deleted = Collection::whereDoesntHave('wasteReport')->delete();
            $this->info("Deleted {$deleted} orphan collections.");
        } else {
            $this->info('Operation cancelled.');
        }
        
        return 0;
    }
}
