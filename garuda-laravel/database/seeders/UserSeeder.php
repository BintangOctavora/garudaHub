<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['Admin Garuda',     'admin@garudahub.test',    'admin',     'admin123'],
            ['Raka Pratama',     'raka.pratama@mail.test',  'client',    'klien123'],
            ['Nadia Kusuma',     'nadia.kusuma@mail.test',  'client',    'klien123'],
            ['Dimas Saputra',    'dimas.saputra@mail.test', 'client',    'klien123'],
            ['Ayu Maharani',     'ayu.maharani@mail.test',  'developer', 'dev123'],
            ['Fajar Nugroho',    'fajar.nugroho@mail.test', 'developer', 'dev123'],
            ['Tari Wulandari',   'tari.wulandari@mail.test','developer', 'dev123'],
            ['Bagas Firmansyah', 'bagas.f@mail.test',       'developer', 'dev123'],
        ];
        
        foreach ($users as [$nama, $email, $role, $password]) {
            User::create([
                'name' => $nama,
                'email' => $email,
                'role' => $role,
                'password' => $password,
            ]);
        }
    }
}