<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use App\Models\Etiqueta;

class EtiquetaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $etiquetas = [
            'Urgent',
            'Per revisar',
            'Per comprar aviat',
            
        ];

        foreach ($etiquetas as $nom) {
            Etiqueta::create([
                'etiqueta_producte' => $nom,
            ]);
        }
    }
}
