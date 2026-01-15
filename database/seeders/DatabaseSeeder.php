<?php

namespace Database\Seeders;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $tenantId = 'demo';
        $domain = $tenantId . '.' . config('tenancy.central_domains')[1]; // localhost
        $email = 'admin@demo.com';
        $password = 'password';

        // Check if tenant exists to avoid errors on re-seed
        $tenant = Tenant::find($tenantId);

        if (!$tenant) {
            $tenant = Tenant::create(['id' => $tenantId]);
            $tenant->domains()->create(['domain' => $domain]);
            $this->command->info("Tenant '{$tenantId}' created with domain '{$domain}'");
        } else {
            $this->command->info("Tenant '{$tenantId}' already exists.");
        }

        // Initialize tenancy to create user inside tenant DB
        $tenant->run(function () use ($email, $password) {
            if (!User::where('email', $email)->exists()) {
                User::create([
                    'name' => 'Demo Admin',
                    'email' => $email,
                    'password' => $password,
                ]);
                echo "User '{$email}' created in tenant 'demo'.\n";
            } else {
                echo "User '{$email}' already exists in tenant 'demo'.\n";
            }
        });
    }
}
