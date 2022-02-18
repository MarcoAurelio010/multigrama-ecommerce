<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            AtributosSeeder::class,
            AtributosValuesSeeder::class,
            BannersSeeder::class,
            CategoriaSeeder::class,
            EnderecosSeeder::class,
            ImagensSeeder::class,
            PedidosSeeder::class,
            PagamentoSeeder::class,
            PostsSeeder::class,
            ProdutosAtributosSeeder::class,
            ProdutosCategoriasSeeder::class,
            ProdutosCombinadosSeeder::class,
            ProdutosPedidosSeeder::class,
            ProdutosSeeder::class,
            UsersSeeder::class,
            ProdutosRelacionadosSeeder::class,
            ProdutoCombinadoValorSeeder::class,
        ]);
    }
}
