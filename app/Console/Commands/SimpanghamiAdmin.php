<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class SimpanghamiAdmin extends Command
{
    protected $signature = 'simpanghami:admin {email}';

    protected $description = 'Beri hak admin pada akun lokal yang sudah didaftarkan';

    public function handle(): int
    {
        if (! app()->environment('local')) {
            $this->error('Perintah ini khusus untuk pengembangan lokal.');

            return self::FAILURE;
        }

        $user = User::where('email', $this->argument('email'))->first();
        if (! $user) {
            $this->error('Daftarkan akun tersebut terlebih dahulu.');

            return self::FAILURE;
        }
        if (! $this->confirm("Jadikan {$user->email} sebagai admin?")) {
            return self::SUCCESS;
        }
        $user->role = 'admin';
        $user->save();
        $this->info('Hak admin tersimpan. Buka /dashboard untuk melihat hasilnya.');

        return self::SUCCESS;
    }
}
