<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roleId  = DB::table('roles')->where('nome', 'admin')->value('id');

        $adminId = DB::table('users')->insertGetId([
            'name' => 'Layla dos Santos',
            'cpf' => '03942620502',
            'cro_uf' => null,
            'email' => 'admin@clinica.com',
            'telefone' => '(71) 99999-0000',
            'email_verified_at' => now(),
            'password' => Hash::make('aaa123456*'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        if ($roleId) {
            DB::table('role_user')->insert([
                'role_id' => $roleId,
                'user_id' => $adminId,
            ]);
        }
    }
}
