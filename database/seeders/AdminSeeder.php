<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;

class AdminSeeder extends Seeder
{
    /**
     * Membuat akun admin awal.
     *
     * Password TIDAK disimpan di kode. Gunakan ADMIN_SEED_PASSWORD di .env.
     * Jika kosong, password acak dibuat dan ditampilkan sekali di konsol.
     */
    public function run(): void
    {
        $password = env('ADMIN_SEED_PASSWORD');
        $generated = false;

        if (empty($password)) {
            $password = Str::random(20);
            $generated = true;
        }

        $admin = User::firstOrCreate(
            ['email' => env('ADMIN_SEED_EMAIL', 'admin@sipedok.test')],
            [
                'name'      => 'Administrator',
                'password'  => Hash::make($password),
                'role'      => 'admin',
                'is_active' => true,
            ]
        );

        if ($generated && $admin->wasRecentlyCreated && $this->command) {
            $this->command->warn('ADMIN_SEED_PASSWORD belum diatur. Password admin awal: ' . $password);
            $this->command->warn('Segera ganti password ini setelah login.');
        }

        if (method_exists($admin, 'assignRole')) {
            $admin->assignRole('admin');
        }
    }
}
