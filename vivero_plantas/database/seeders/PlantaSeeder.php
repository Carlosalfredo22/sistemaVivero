<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Planta;

class PlantaSeeder extends Seeder
{
    public function run()
    {
        $plantas = [
            [
                'nombre' => 'Borraja',
                'parte_usada' => 'Hojas, flores',
                'uso_medicinal' => 'Antiinflamatoria, diurética',
                'uso_comestible' => 'Sopas, ensaladas, infusiones',
                'tipo_id' => 1,  // Planta medicinal
            ],
            [
                'nombre' => 'Moringa',
                'parte_usada' => 'Hojas, semillas',
                'uso_medicinal' => 'Multivitamínica, antioxidante, reguladora del azúcar',
                'uso_comestible' => 'Ensaladas, jugos, sopas',
                'tipo_id' => 1,
            ],
            [
                'nombre' => 'Achiote (Bixa orellana)',
                'parte_usada' => 'Semillas, hojas',
                'uso_medicinal' => 'Antibacteriano, antiinflamatorio',
                'uso_comestible' => 'Colorante natural, condimento',
                'tipo_id' => 2, // Planta comestible
            ],
            [
                'nombre' => 'Epazote',
                'parte_usada' => 'Hojas',
                'uso_medicinal' => 'Antiparasitario, digestivo',
                'uso_comestible' => 'Condimento para frijoles y platos mexicanos',
                'tipo_id' => 2,
            ],
            [
                'nombre' => 'Hierba luisa (cedrón)',
                'parte_usada' => 'Hojas',
                'uso_medicinal' => 'Calmante, digestiva, relajante',
                'uso_comestible' => 'Infusiones, aromatizante de postres y bebidas',
                'tipo_id' => 1,
            ],
            [
                'nombre' => 'Cilantro (culantro)',
                'parte_usada' => 'Hojas, semillas',
                'uso_medicinal' => 'Digestivo, depurativo',
                'uso_comestible' => 'Condimento en guisos, salsas, ensaladas',
                'tipo_id' => 2,
            ],
            [
                'nombre' => 'Perejil',
                'parte_usada' => 'Hojas, raíz',
                'uso_medicinal' => 'Diurético, antioxidante',
                'uso_comestible' => 'Condimento universal, jugos verdes',
                'tipo_id' => 2,
            ],
            [
                'nombre' => 'Eneldo',
                'parte_usada' => 'Hojas, semillas',
                'uso_medicinal' => 'Carminativo, digestivo',
                'uso_comestible' => 'Ensaladas, pescados, salsas',
                'tipo_id' => 2,
            ],
            [
                'nombre' => 'Hoja santa (acuyo)',
                'parte_usada' => 'Hojas',
                'uso_medicinal' => 'Antiinflamatoria, digestiva',
                'uso_comestible' => 'Envoltura de tamales, sopas, guisos',
                'tipo_id' => 2,
            ],
            [
                'nombre' => 'Ruda',
                'parte_usada' => 'Hojas (en bajas dosis)',
                'uso_medicinal' => 'Antiespasmódica, emenagoga',
                'uso_comestible' => 'Usada en infusiones muy controladas (con precaución)',
                'tipo_id' => 1,
            ],

            // Plantas silvestres
            [
                'nombre' => 'Verdolaga',
                'parte_usada' => 'Tallos, hojas',
                'uso_medicinal' => 'Rica en omega-3, antiinflamatoria',
                'uso_comestible' => 'Ensaladas, guisos, sopas',
                'tipo_id' => 3,
            ],
            [
                'nombre' => 'Amaranto',
                'parte_usada' => 'Hojas, semillas',
                'uso_medicinal' => 'Nutritiva, fuente de proteínas y minerales',
                'uso_comestible' => 'Granos cocidos, hojas en guisos o sopas',
                'tipo_id' => 3,
            ],
            [
                'nombre' => 'Quinua silvestre',
                'parte_usada' => 'Semillas, hojas jóvenes',
                'uso_medicinal' => 'Nutritiva, energética',
                'uso_comestible' => 'Como cereal, hojas en sopas',
                'tipo_id' => 3,
            ],
            [
                'nombre' => 'Malvavisco (Althaea)',
                'parte_usada' => 'Raíz, hojas',
                'uso_medicinal' => 'Emoliente, calmante de mucosas',
                'uso_comestible' => 'Infusión, antiguamente base para los marshmallows',
                'tipo_id' => 3,
            ],
            [
                'nombre' => 'Capuchina (Tropaeolum)',
                'parte_usada' => 'Hojas, flores, semillas',
                'uso_medicinal' => 'Antibiótica natural, diurética',
                'uso_comestible' => 'Ensaladas, decoraciones comestibles, encurtidos',
                'tipo_id' => 3,
            ],
            [
                'nombre' => 'Cardo mariano',
                'parte_usada' => 'Semillas, hojas jóvenes',
                'uso_medicinal' => 'Protector hepático, antioxidante',
                'uso_comestible' => 'Tallo cocido como verdura (como espárrago silvestre)',
                'tipo_id' => 3,
            ],
            [
                'nombre' => 'Raíz de regaliz',
                'parte_usada' => 'Raíz',
                'uso_medicinal' => 'Antiinflamatoria, expectorante',
                'uso_comestible' => 'Infusiones, golosinas naturales',
                'tipo_id' => 3,
            ],
        ];

        foreach ($plantas as $planta) {
            Planta::create($planta);
        }
    }
}
