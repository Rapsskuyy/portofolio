<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class ResetAdminUser extends Command
{
    protected $signature = 'admin:reset {--username=} {--email=admin@raffanm17.my.id} {--password=}';

    protected $description = 'Reset all user accounts and provision one administrator account.';

    public function handle(): int
    {
        $username = $this->option('username') ?: $this->ask('Admin username');
        $email = $this->option('email') ?: $this->ask('Admin email', 'admin@raffanm17.my.id');
        $password = $this->option('password') ?: $this->secret('Admin password (minimum 12 characters)');

        if (! is_string($username) || trim($username) === '') {
            $this->error('Admin username is required.');

            return self::FAILURE;
        }

        if (! is_string($email) || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('A valid admin email is required.');

            return self::FAILURE;
        }

        if (! is_string($password) || strlen($password) < 12) {
            $this->error('Admin password must contain at least 12 characters.');

            return self::FAILURE;
        }

        $cleanUsername = trim($username);
        $cleanEmail = strtolower(trim($email));

        DB::transaction(function () use ($cleanUsername, $cleanEmail, $password): void {
            User::query()->delete();

            if (Schema::hasTable('sessions')) {
                DB::table('sessions')->delete();
            }

            User::create([
                'name' => $cleanUsername,
                'username' => $cleanUsername,
                'email' => $cleanEmail,
                'password' => Hash::make($password),
                'is_admin' => true,
            ]);
        });

        $this->info("Administrator account reset completed for [{$cleanUsername}].");

        return self::SUCCESS;
    }
}
