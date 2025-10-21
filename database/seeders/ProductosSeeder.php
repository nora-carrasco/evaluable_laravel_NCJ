<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Producto_NCJ;

class ProductosSeeder extends Seeder
{
    public function run(): void
    {
        Producto_NCJ::create(['nombre' => 'Producto 1', 'descripcion' => 'Desc 1', 'precio' => 10.99, 'stock' => 50]);
        Producto_NCJ::create(['nombre' => 'Producto 2', 'descripcion' => 'Desc 2', 'precio' => 20.99, 'stock' => 100]);
    }
}
