<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use App\Models\Admin;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // \App\Models\User::factory(10)->create();
        // Create a default administrator (if the admins table exists)
        $username = 'kakooza peter';
        $passwordPlain = 'peter@2025';
        $email = 'peterkakooza968@gmail.com';

        try {
            if (Schema::hasTable('admins')) {
                Admin::firstOrCreate(
                    ['username' => $username],
                    ['email' => $email, 'password' => Hash::make($passwordPlain)]
                );
            }
        } catch (\Exception $e) {
            // migrations may not have been run yet; ignore
        }

        // Also write to storage/app/admins.json for legacy JSON fallback (allows login without DB)
        try {
            $adminsPath = storage_path('app/admins.json');
            $admins = [];
            if (file_exists($adminsPath)) {
                $admins = json_decode(file_get_contents($adminsPath), true) ?? [];
            }

            // avoid duplicating the same username entry
            $exists = false;
            foreach ($admins as $a) {
                if (isset($a['username']) && $a['username'] === $username) {
                    $exists = true; break;
                }
            }

            if (! $exists) {
                $admins[] = [
                    'username' => $username,
                    'email' => $email,
                    // store hashed password to match Hash::make used elsewhere
                    'password' => Hash::make($passwordPlain),
                    'photo' => null,
                ];
                file_put_contents($adminsPath, json_encode($admins, JSON_PRETTY_PRINT));
            }
        } catch (\Exception $e) {
            // ignore write errors
        }
    }
}
