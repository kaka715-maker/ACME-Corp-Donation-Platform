<?php

namespace App\Console\Commands;

use App\Models\Campaign;
use Illuminate\Console\Command;

class UpdateCompletedCampaigns extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'campaigns:update-completed';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update status of campaigns that have reached their goal to completed';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking for campaigns that have reached their goal...');

        $completedCampaigns = Campaign::where('status', 'active')
            ->whereRaw('current_amount >= target_amount')
            ->get();

        if ($completedCampaigns->isEmpty()) {
            $this->info('No campaigns need status updates.');
            return;
        }

        $this->info("Found {$completedCampaigns->count()} campaign(s) that have reached their goal:");

        foreach ($completedCampaigns as $campaign) {
            $this->line("- {$campaign->title} (ID: {$campaign->id})");
            $this->line("  Current: \${$campaign->current_amount}, Goal: \${$campaign->target_amount}");
            
            $campaign->update(['status' => 'completed']);
            $this->info("  ✓ Status updated to 'completed'");
        }

        $this->info('All completed campaigns have been updated successfully!');
    }
}
