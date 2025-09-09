<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tipo;

class TipoSeeder extends Seeder
{
    public function run()
    {
        $tipos = [
            ['nombre' => 'Planta medicinal'],
            ['nombre' => 'Planta comestible'],
            ['nombre' => 'Planta silvestre'],
        ];

        foreach ($tipos as $tipo) {
            Tipo::create($tipo);
        }
    }
}
