<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Quincena;
use App\Services\FinancialService;

class QuincenaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $financialService = new FinancialService();
        
        $quincenas = [
            [
                'fecha' => '2025-08-15',
                'sueldo' => 1394.00,
            ],
            [
                'fecha' => '2025-08-29',
                'sueldo' => 4182.00,
            ]
        ];

        foreach ($quincenas as $quincenaData) {
            $quincenaData['gastado'] = 0.00;
            $quincenaData['restante'] = $quincenaData['sueldo'];
            
            $quincena = Quincena::create($quincenaData);
            
            // Crear distribuciones automáticas usando el servicio
            $financialService->crearDistribucionesAutomaticas($quincena);
            
            $this->command->info("Quincena creada: {$quincena->fecha->format('d/m/Y')} - $" . number_format((float)$quincena->sueldo, 2));
        }
    }
}
