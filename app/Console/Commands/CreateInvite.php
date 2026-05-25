<?php

namespace App\Console\Commands;

use App\Models\Invite;
use App\Models\User;
use Illuminate\Console\Command;

class CreateInvite extends Command
{
    protected $signature = 'invite:create {email} {--expires=7}';

    protected $description = 'Create an invite link for an email address';

    public function handle(): int
    {
        $expiresInDays = max((int) $this->option('expires'), 1);

        $creator = User::query()->first();

        if (! $creator) {
            $creator = User::query()->create([
                'name' => 'System Inviter',
                'email' => 'system-inviter@localhost.test',
                'password' => 'password',
            ]);
        }

        $invite = Invite::query()->create([
            'email' => strtolower((string) $this->argument('email')),
            'token' => Invite::generateToken(),
            'expires_at' => now()->addDays($expiresInDays),
            'created_by' => $creator->id,
        ]);

        $this->info(url('/invite/'.$invite->token));

        return self::SUCCESS;
    }
}
