<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;

class CreateStoreAdmin extends Command
{
    protected $signature = 'store:admin:create
                            {email : Admin email address}
                            {--name= : Admin display name}';

    protected $description = 'Create or update a store administrator account';

    public function handle(): int
    {
        $email = mb_strtolower(trim((string) $this->argument('email')));

        $validator = Validator::make(['email' => $email], [
            'email' => ['required', 'email', 'max:190'],
        ]);

        if ($validator->fails()) {
            $this->error($validator->errors()->first('email'));
            return self::FAILURE;
        }

        $existing = User::query()->where('email', $email)->first();
        if ($existing && !$this->confirm(
            "An account with {$email} already exists. Replace its password and grant admin access?"
        )) {
            $this->warn('No changes were made.');
            return self::SUCCESS;
        }

        $name = trim((string) ($this->option('name') ?: $this->ask('Admin display name')));
        if ($name === '') {
            $this->error('Admin display name is required.');
            return self::FAILURE;
        }

        $password = $this->secret('Set admin password (minimum 12 characters)');
        $confirmation = $this->secret('Confirm admin password');

        if (!is_string($password) || strlen($password) < 12 || !hash_equals($password, (string) $confirmation)) {
            $this->error('Passwords must match and contain at least 12 characters. No changes were made.');
            return self::FAILURE;
        }

        $this->allowlistEmail($email);

        $user = $existing ?? new User();
        $user->forceFill([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'email_verified_at' => $user->email_verified_at ?? now(),
        ])->save();

        // The allow-list is read from config; clear any cached old value.
        $this->callSilent('config:clear');

        $this->newLine();
        $this->info('Admin account is ready.');
        $this->line('Login URL: '.url('/login'));
        $this->line('Admin panel: '.url('/admin'));
        $this->line('Email: '.$email);
        $this->comment('The password is not displayed or written to the console output.');

        return self::SUCCESS;
    }

    private function allowlistEmail(string $email): void
    {
        $envPath = base_path('.env');
        if (!File::exists($envPath)) {
            throw new \RuntimeException('.env file not found. Create it from .env.example first.');
        }

        $contents = File::get($envPath);
        $line = collect(preg_split('/\r\n|\r|\n/', $contents))
            ->first(fn (string $entry): bool => str_starts_with(trim($entry), 'STORE_ADMIN_EMAILS='));

        $emails = [];
        if ($line !== null) {
            $value = trim(substr(trim($line), strlen('STORE_ADMIN_EMAILS=')));
            $value = trim($value, " \t\n\r\0\x0B\"'");
            $emails = array_filter(array_map(
                static fn (string $item): string => mb_strtolower(trim($item)),
                explode(',', $value)
            ));
        }

        if (!in_array($email, $emails, true)) {
            $emails[] = $email;
        }

        $newLine = 'STORE_ADMIN_EMAILS='.implode(',', $emails);
        if ($line !== null) {
            $contents = preg_replace(
                '/^STORE_ADMIN_EMAILS=.*$/m',
                $newLine,
                $contents,
                1
            );
        } else {
            $contents = rtrim($contents).PHP_EOL.$newLine.PHP_EOL;
        }

        File::put($envPath, $contents);
    }
}
