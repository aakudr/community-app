<?php

namespace App\Console\Commands;

use App\Models\Invite;
use Illuminate\Console\Command;

class CleanExpiredInvites extends Command
{
    protected $signature = 'invites:clean';

    protected $description = 'Delete expired or stale invites';

    public function handle(): int
    {
        $deleted = Invite::query()
            ->where('expires_at', '<', now())
            ->delete();

        $this->info("Deleted {$deleted} expired invites.");

        return self::SUCCESS;
    }
}
