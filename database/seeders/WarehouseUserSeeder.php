<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class WarehouseUserSeeder extends Seeder
{
    /**
     * Membuat akun demo Staf Gudang. Aman dijalankan berulang kali:
     * php artisan db:seed --class=WarehouseUserSeeder
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'gudang@cargotrace.test'],
            [
                'name' => 'Dewi Anggraini',
                'password' => 'password',
                'role' => 'warehouse',
                'phone' => '0819-1212-3434',
                'is_active' => true,
            ]
        );
    }
}
