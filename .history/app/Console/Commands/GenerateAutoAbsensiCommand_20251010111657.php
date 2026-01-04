<?php

namespace App\Console\Commands;

use App\Services\AutoAbsensiService;
use Illuminate\Console\Command;

class GenerateAutoAbsensiCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cuti:generate-absensi {--force : Force regenerate even if absensi already exists}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate automatic attendance records for all approved leave requests';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting auto absensi generation for approved cuti...');
        
        $autoAbsensiService = new AutoAbsensiService();
        
        if ($this->option('force')) {
            $this->warn('Force mode enabled - will regenerate absensi even if they already exist');
        }
        
        $generatedCount = $autoAbsensiService->generateAllApprovedCuti();
        
        $this->info("Successfully generated absensi for {$generatedCount} approved cuti requests.");
        
        if ($generatedCount === 0) {
            $this->comment('No approved cuti requests found or all already have absensi records.');
        }
        
        return Command::SUCCESS;
    }
}
