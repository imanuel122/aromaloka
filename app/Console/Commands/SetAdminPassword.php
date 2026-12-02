<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class SetAdminPassword extends Command
{
    protected $signature = 'admin:password {email : Email admin yang kata sandinya diganti}';

    protected $description = 'Mengganti kata sandi admin (input tersembunyi)';

    public function handle(): int
    {
        $user = User::where('email', $this->argument('email'))->first();

        if (! $user) {
            $this->error('Admin dengan email itu tidak ditemukan.');

            return self::FAILURE;
        }

        $password = (string) $this->secret('Kata sandi baru (minimal 8 karakter)');

        if (strlen($password) < 8) {
            $this->error('Kata sandi terlalu pendek. Tidak ada yang diubah.');

            return self::FAILURE;
        }

        if ($password !== (string) $this->secret('Ulangi kata sandi baru')) {
            $this->error('Kedua kata sandi tidak sama. Tidak ada yang diubah.');

            return self::FAILURE;
        }

        $user->update(['password' => Hash::make($password)]);

        $this->info('Kata sandi untuk ' . $user->email . ' berhasil diganti.');

        return self::SUCCESS;
    }
}
