<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('users')->delete();
        DB::table('users')->insert([
            [
                'id' => 1,
                'tipo' => 1,
                'nome' => 'Admin',
                'email' => 'admin@peexell.com.br',
                'email_verified_at' => null,
                'password' =>  bcrypt('P33x3ll123'),
                'telefone' => null,
                'cpf' => null,
                'nascimento' => null,
                'id_facebook' => null,
                'id_google' => null,
                'id_apple' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'tipo' => 1,
                'nome' => 'Flávio Lopes',
                'email' => 'flavio.lopes@vibryt.com.br',
                'email_verified_at' => null,
                'password' =>  bcrypt('123456789'),
                'telefone' => '11952254795',
                'cpf' => '31136541916',
                'nascimento' => Carbon::now()->subYears(33),
                'id_facebook' => null,
                'id_google' => null,
                'id_apple' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'tipo' => 2, 
                'nome' => 'User', 
                'email' => 'user@peexell.com.br',
                'email_verified_at' => null,
                'password' =>  bcrypt('P33x3ll123'),
                'telefone' => '11912345678',
                'cpf' => '00000000000',
                'nascimento' => now(),
                'id_facebook' => null,
                'id_google' => null,
                'id_apple' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
