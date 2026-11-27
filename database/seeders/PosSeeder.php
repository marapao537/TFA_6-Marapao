<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Customer;
use App\Models\User;

class PosSeeder extends Seeder
{
    public function run(): void
    {
        Customer::create([
            'full_name' => 'Dong Hun Nam',
            'email' => 'dong44@gmail.com',
            'phone' => '09xxxxxxxxx',
        ]);

        Customer::create([
            'full_name' => 'Garbkamol Limangkul',
            'email' => 'polo@gmail.com',
            'phone' => '09xxxxxxxxx',
        ]);

        Customer::create([
            'full_name' => 'Pedro Flores',
            'email' => 'flores@gmail.com',
            'phone' => '09xxxxxxxxx',
        ]);

        Customer::create([
            'full_name' => 'Thomas Rajan',
            'email' => 'thrajan@gmail.com',
            'phone' => '09xxxxxxxxx',
        ]);

        Customer::create([
            'full_name' => 'Sora Uchihashi',
            'email' => 'sorajt@gmail.com',
            'phone' => '09xxxxxxxxx',
        ]);

        User::create([
            'username' => 'aldrin',
            'full_name' => 'Aldrin Brylle Marapao',
        ]);

        User::create([
            'username' => 'hunter',
            'full_name' => 'Hunter Feuerstein',
        ]);

        User::create([
            'username' => 'kohei',
            'full_name' => 'Kohei Nishimura',
        ]);

        User::create([
            'username' => 'mir',
            'full_name' => 'Mir Kim',
        ]);

        User::create([
            'username' => 'jakub',
            'full_name' => 'Jakub Dolejs',
        ]);
    }
}