<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ContactsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('contacts')->insert([
            'nome' => 'João da Silva',
            'email' => 'joao@exemplo.com ',
            'telefone' => '(00) 123456789',
            'data_nascimento' => '1990-01-01',
        ]);
    }
}