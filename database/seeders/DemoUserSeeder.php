<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class DemoUserSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local')) {
            return;
        }

        $password = $this->command->secret(
            'Enter a password for local demo accounts'
        );

        if (strlen($password ?? '') < 8) {
            throw new RuntimeException(
                'Password must be at least 8 characters.'
            );
        }

        $users = [
            [
                'name' => 'Administrator',
                'email' => 'admin@example.test',
                'role' => 'admin',
            ],
            [
                'name' => 'Household User',
                'email' => 'household@example.test',
                'role' => 'household',
            ],
            [
                'name' => 'Scrap Collector',
                'email' => 'collector@example.test',
                'role' => 'collector',
            ],
        ];

        foreach ($users as $data) {
            $user = User::firstOrNew([
                'email' => $data['email'],
            ]);

            if (! $user->exists) {
                $user->name = $data['name'];
                $user->role = $data['role'];
                $user->password = Hash::make($password);
                $user->save();
            }
        }
    }
}