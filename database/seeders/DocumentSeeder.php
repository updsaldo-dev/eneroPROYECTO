<?php

namespace Database\Seeders;

use App\Models\Document;
use Illuminate\Database\Seeder;

class DocumentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $documents = [
            [
                'code' => 'ISO-27001-2022',
                'name' => 'ISO/IEC 27001:2022 - Gestión de la Seguridad de la Información',
                'description' => 'Especificación para un sistema de gestión de la seguridad de la información',
                'category' => 'Seguridad Información',
                'price' => 89.99,
                'version' => '2022',
            ],
            [
                'code' => 'ISO-9001-2015',
                'name' => 'ISO 9001:2015 - Sistemas de Gestión de Calidad',
                'description' => 'Requisitos para sistemas de gestión de la calidad',
                'category' => 'Gestión Calidad',
                'price' => 79.99,
                'version' => '2015',
            ],
            [
                'code' => 'ISO-14001-2015',
                'name' => 'ISO 14001:2015 - Gestión Ambiental',
                'description' => 'Especificación para sistemas de gestión ambiental',
                'category' => 'Medioambiente',
                'price' => 84.99,
                'version' => '2015',
            ],
            [
                'code' => 'ISO-45001-2018',
                'name' => 'ISO 45001:2018 - Seguridad y Salud en el Trabajo',
                'description' => 'Sistemas de gestión de seguridad y salud ocupacional',
                'category' => 'Seguridad Ocupacional',
                'price' => 94.99,
                'version' => '2018',
            ],
            [
                'code' => 'ISO-50001-2018',
                'name' => 'ISO 50001:2018 - Gestión de la Energía',
                'description' => 'Requisitos para sistemas de gestión de la energía',
                'category' => 'Energía',
                'price' => 89.99,
                'version' => '2018',
            ],
            [
                'code' => 'ISA-EXAMPLE-2026',
                'name' => 'ISA - Ejemplo de Documento (ISA Characteristics)',
                'description' => 'Documento de ejemplo con características ISA para pruebas (placeholder).',
                'category' => 'ISA Ejemplo',
                'price' => 0.00,
                'version' => '2026',
                'file_path' => 'documents/isa-example.pdf',
            ],
        ];

        foreach ($documents as $doc) {
            // Usar firstOrCreate para evitar duplicados si el seeder se ejecuta múltiples veces
            Document::firstOrCreate(
                ['code' => $doc['code']], // Buscar por código (es unique)
                $doc // Si no existe, crear con todos estos datos
            );
        }
    }
}
