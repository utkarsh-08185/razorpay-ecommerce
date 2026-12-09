<?php

namespace App\Console\Commands;

use App\Models\OtpChallenge;
use App\Models\PendingRegistration;
use Illuminate\Console\Command;

class CleanupExpiredOtpChallenges extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'otp:cleanup {--days=7 : Retention days for expired challenges}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Prune abandoned pending registrations and stale expired OTP challenges';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $days = (int) $this->option('days');
        $cutoff = now()->subDays($days);

        // 1. Prune abandoned pending registrations whose expiration has passed
        $deletedPending = PendingRegistration::where('expires_at', '<', now())->delete();

        // 2. Prune unconsumed expired challenges older than retention cutoff
        $deletedStaleChallenges = OtpChallenge::where('expires_at', '<', $cutoff)
            ->whereNull('consumed_at')
            ->delete();

        // 3. Prune old consumed challenges older than 30 days while preserving recent audit trail
        $deletedOldAudit = OtpChallenge::whereNotNull('consumed_at')
            ->where('consumed_at', '<', now()->subDays(30))
            ->delete();

        $this->info("OTP Cleanup completed:");
        $this->line("- Abandoned pending registrations deleted: {$deletedPending}");
        $this->line("- Stale unconsumed challenges deleted: {$deletedStaleChallenges}");
        $this->line("- Archived verification challenges pruned: {$deletedOldAudit}");

        return Command::SUCCESS;
    }
}
