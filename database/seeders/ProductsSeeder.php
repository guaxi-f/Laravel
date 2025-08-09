<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('Products')->insert([
            'name' => 'mouse razer',
            'price' => 249.99,
            'description' => 'Muito bom mouse gamer, com RGB e 16.000 DPI',
            
        ]);

        DB::table('Products')->insert([
            'name' => 'Fone Samsung Galaxy',
            'price' => 349.99,
            'description' => 'fone com cancelamento de ruído ativo, som de alta qualidade',
        ]);

        DB::table('Products')->insert([
            'name' => 'notebool predator helios neo',
            'price' => 7699.99,
            'description' => 'notebook gamer com processador i7, 16GB de RAM, 1TB SSD e placa de vídeo RTX 4060',
        ]);
    }
}
