<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Laravel\Sanctum\PersonalAccessToken;
use Carbon\Carbon;

class CleanupTokens extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tokens:cleanup 
                            {--days=30 : Number of days to keep tokens}
                            {--unused-only : Only remove unused tokens}
                            {--force : Force cleanup without confirmation}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Cleanup old or unused personal access tokens';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $days = $this->option('days');
        $unusedOnly = $this->option('unused-only');
        $force = $this->option('force');

        $this->info("Starting token cleanup...");
        $this->info("Days threshold: {$days}");
        $this->info("Unused only: " . ($unusedOnly ? 'Yes' : 'No'));

        // Get tokens to delete
        $query = PersonalAccessToken::query();

        if ($unusedOnly) {
            // Only unused tokens (never used)
            $query->whereNull('last_used_at');
        } else {
            // All tokens older than specified days
            $query->where('created_at', '<', Carbon::now()->subDays($days));
        }

        $tokensToDelete = $query->get();

        if ($tokensToDelete->isEmpty()) {
            $this->info("No tokens found to cleanup.");
            return 0;
        }

        $this->info("Found {$tokensToDelete->count()} tokens to delete.");

        // Show summary
        $this->table(
            ['User ID', 'Token Name', 'Created At', 'Last Used', 'Status'],
            $tokensToDelete->map(function ($token) {
                return [
                    $token->tokenable_id,
                    $token->name,
                    $token->created_at->format('Y-m-d H:i:s'),
                    $token->last_used_at ? $token->last_used_at->format('Y-m-d H:i:s') : 'Never',
                    $token->last_used_at ? 'Used' : 'Unused'
                ];
            })
        );

        // Confirm deletion
        if (!$force && !$this->confirm("Do you want to delete these tokens?")) {
            $this->info("Cleanup cancelled.");
            return 0;
        }

        // Delete tokens
        $deletedCount = 0;
        foreach ($tokensToDelete as $token) {
            $token->delete();
            $deletedCount++;
        }

        $this->info("Successfully deleted {$deletedCount} tokens.");

        // Show remaining tokens count
        $remainingCount = PersonalAccessToken::count();
        $this->info("Remaining tokens: {$remainingCount}");

        return 0;
    }
}