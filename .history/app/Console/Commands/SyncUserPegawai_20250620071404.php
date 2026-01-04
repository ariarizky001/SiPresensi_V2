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
    protected $signature = 'sync:user-pegawai {--fix : Fix inconsistencies}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Synchronize data between users and pegawai tables';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting synchronization between users and pegawai tables...');

        if ($this->option('fix')) {
            $this->fixInconsistencies();
        } else {
            $this->showInconsistencies();
        }

        $this->info('Synchronization completed!');
    }

    private function showInconsistencies()
    {
        $this->info('Checking for inconsistencies...');

        // Check users without corresponding pegawai
        $usersWithoutPegawai = User::whereDoesntHave('pegawai')->get();
        if ($usersWithoutPegawai->count() > 0) {
            $this->warn("Found {$usersWithoutPegawai->count()} users without corresponding pegawai:");
            foreach ($usersWithoutPegawai as $user) {
                $this->line("- User ID: {$user->id}, Name: {$user->name}, Email: {$user->email}, NIK: {$user->nik}");
            }
        }

        // Check pegawai without corresponding users
        $pegawaiWithoutUser = Pegawai::whereDoesntHave('user')->get();
        if ($pegawaiWithoutUser->count() > 0) {
            $this->warn("Found {$pegawaiWithoutUser->count()} pegawai without corresponding users:");
            foreach ($pegawaiWithoutUser as $pegawai) {
                $this->line("- Pegawai ID: {$pegawai->id}, Name: {$pegawai->nama}, NIK: {$pegawai->nik}, Email: {$pegawai->email}");
            }
        }

        // Check name inconsistencies
        $inconsistencies = DB::table('users')
            ->join('pegawais', 'users.nik', '=', 'pegawais.nik')
            ->where('users.name', '!=', 'pegawais.nama')
            ->select('users.id as user_id', 'users.name as user_name', 'users.nik', 'pegawais.id as pegawai_id', 'pegawais.nama as pegawai_name')
            ->get();

        if ($inconsistencies->count() > 0) {
            $this->warn("Found {$inconsistencies->count()} name inconsistencies:");
            foreach ($inconsistencies as $inconsistency) {
                $this->line("- NIK: {$inconsistency->nik}");
                $this->line("  User: {$inconsistency->user_name}");
                $this->line("  Pegawai: {$inconsistency->pegawai_name}");
                $this->line("");
            }
        }

        if ($usersWithoutPegawai->count() == 0 && $pegawaiWithoutUser->count() == 0 && $inconsistencies->count() == 0) {
            $this->info('No inconsistencies found!');
        }
    }

    private function fixInconsistencies()
    {
        $this->info('Fixing inconsistencies...');

        // Fix name inconsistencies by updating users to match pegawai
        $updated = DB::table('users')
            ->join('pegawais', 'users.nik', '=', 'pegawais.nik')
            ->where('users.name', '!=', 'pegawais.nama')
            ->update(['users.name' => DB::raw('pegawais.nama')]);

        if ($updated > 0) {
            $this->info("Updated {$updated} user names to match pegawai names.");
        }

        // Update NIK in users table based on pegawai data
        $usersWithoutNik = User::whereNull('nik')->get();
        foreach ($usersWithoutNik as $user) {
            $pegawai = Pegawai::where('email', $user->email)->first();
            if ($pegawai) {
                $user->update(['nik' => $pegawai->nik]);
                $this->info("Updated NIK for user {$user->name} to {$pegawai->nik}");
            }
        }

        // Update email in users table based on pegawai data
        $usersWithDifferentEmail = DB::table('users')
            ->join('pegawais', 'users.nik', '=', 'pegawais.nik')
            ->where('users.email', '!=', 'pegawais.email')
            ->select('users.id', 'users.email as user_email', 'pegawais.email as pegawai_email')
            ->get();

        foreach ($usersWithDifferentEmail as $user) {
            User::where('id', $user->id)->update(['email' => $user->pegawai_email]);
            $this->info("Updated email for user ID {$user->id} from {$user->user_email} to {$user->pegawai_email}");
        }

        $this->info('Inconsistencies fixed!');
    }
}
