<?php

namespace App\Console\Commands;

use App\Models\Role;
use App\Models\User;
use Database\Seeders\CoreAccessSeeder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class CreateAdmin extends Command
{
    protected $signature = 'app:create-admin';

    protected $description = 'Create the first administrator using interactive secure prompts';

    public function handle(): int
    {
        $name = trim($this->ask('Administrator name'));
        $email = trim($this->ask('Administrator email'));
        $password = $this->secret('Administrator password (minimum 14 characters)');
        $confirmation = $this->secret('Confirm administrator password');

        $validator = Validator::make(
            ['name' => $name, 'email' => $email, 'password' => $password],
            [
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', 'max:255', 'unique:users,email'],
                'password' => ['required', 'string', 'min:14'],
            ]
        );

        if ($validator->fails()) {
            $this->error($validator->errors()->first());
            return self::FAILURE;
        }

        if (!hash_equals((string) $password, (string) $confirmation)) {
            $this->error('The password confirmation does not match.');
            return self::FAILURE;
        }

        app(CoreAccessSeeder::class)->run();

        DB::transaction(function () use ($name, $email, $password): void {
            $user = User::create([
                'name' => $name,
                'email' => $email,
                'password' => Hash::make($password),
                'email_verified_at' => now(),
                'is_active' => true,
            ]);

            $user->roles()->attach(Role::where('slug', 'super_admin')->value('id'));
        });

        $this->info('Administrator account created.');

        return self::SUCCESS;
    }
}