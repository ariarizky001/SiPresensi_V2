<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\Pegawai;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class SyncUserPegawai extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sync:user-pegawai {--fix : Fix inconsistencies between users and pegawai tables}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Find and fix inconsistencies where pegawai.nik matches user.username';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting synchronization check...');

        $inconsistencies = DB::table('users')
            ->join('pegawais', 'users.username', '=', 'pegawais.nik')
            ->where(function ($query) {
                $query->where('users.name', '!=', 'pegawais.nama')
                      ->orWhere('users.email', '!=', 'pegawais.email');
            })
            ->select('users.username as nik', 'users.name as user_name', 'users.email as user_email', 'pegawais.nama as pegawai_name', 'pegawais.email as pegawai_email')
            ->get();

        if ($inconsistencies->isEmpty()) {
            $this->info('No inconsistencies found. Data is synchronized!');
            return;
        }

        $this->warn("Found {$inconsistencies->count()} inconsistencies:");
        $this->table(
            ['NIK / Username', 'User Name', 'Pegawai Name', 'User Email', 'Pegawai Email'],
            $inconsistencies->map(fn ($item) => [
                $item->nik,
                $this->formatDifference($item->user_name, $item->pegawai_name),
                $item->pegawai_name,
                $this->formatDifference($item->user_email, $item->pegawai_email),
                $item->pegawai_email,
            ])
        );

        if ($this->option('fix')) {
            if ($this->confirm('Do you want to fix these inconsistencies? (User data will be updated to match Pegawai data)')) {
                $this->fixInconsistencies($inconsistencies);
            }
        } else {
            $this->info("Run the command with the --fix option to resolve these issues.");
        }
    }

    private function fixInconsistencies($inconsistencies)
    {
        $progressBar = $this->output->createProgressBar($inconsistencies->count());
        $progressBar->start();

        $count = 0;
        foreach ($inconsistencies as $inconsistency) {
            User::where('username', $inconsistency->nik)->update([
                'name' => $inconsistency->pegawai_name,
                'email' => $inconsistency->pegawai_email,
            ]);
            $count++;
            $progressBar->advance();
        }

        $progressBar->finish();
        $this->info("\nSuccessfully synchronized {$count} records.");
    }

    private function formatDifference($userValue, $pegawaiValue)
    {
        return $userValue !== $pegawaiValue ? "<fg=red>{$userValue}</>" : $userValue;
    }
}
