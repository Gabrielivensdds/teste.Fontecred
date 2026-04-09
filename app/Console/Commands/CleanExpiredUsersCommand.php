<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class CleanExpiredUsersCommand extends Command
{
    protected $signature = 'users:clean-expired';

    protected $description = 'Remove usuários com acesso expirado há mais de 6 meses';

    public function handle(): int
    {
        $cutoff = now()->subMonths(6)->toDateString();

        $count = User::where('access_expires_at', '<', $cutoff)->delete();

        $this->info("Removidos {$count} usuário(s) expirado(s).");

        return Command::SUCCESS;
    }
}
