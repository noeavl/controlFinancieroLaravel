<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Services\FinancialService;

class GastoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $financialService = new FinancialService();
        
        $gastos = [
            ['fecha' => '2025-08-14', 'quincena_id' => 1, 'concepto' => 'Gorditas', 'distribucion' => '50%', 'monto' => 45.00, 'tipo' => 'Variable'],
            ['fecha' => '2025-08-14', 'quincena_id' => 1, 'concepto' => 'Gorditas', 'distribucion' => '50%', 'monto' => 50.00, 'tipo' => 'Variable'],
            ['fecha' => '2025-08-14', 'quincena_id' => 1, 'concepto' => 'Camiones', 'distribucion' => '50%', 'monto' => 520.00, 'tipo' => 'Fijo'],
            ['fecha' => '2025-08-14', 'quincena_id' => 1, 'concepto' => 'Taxi', 'distribucion' => '50%', 'monto' => 30.00, 'tipo' => 'Variable'],
            ['fecha' => '2025-08-14', 'quincena_id' => 1, 'concepto' => 'Flores', 'distribucion' => '50%', 'monto' => 130.00, 'tipo' => 'Variable'],
            ['fecha' => '2025-08-14', 'quincena_id' => 1, 'concepto' => 'Apple Music', 'distribucion' => '30%', 'monto' => 129.00, 'tipo' => 'Fijo'],
            ['fecha' => '2025-08-14', 'quincena_id' => 1, 'concepto' => 'Chicle', 'distribucion' => '30%', 'monto' => 5.00, 'tipo' => 'Variable'],
            ['fecha' => '2025-08-14', 'quincena_id' => 1, 'concepto' => 'Dante', 'distribucion' => '30%', 'monto' => 5.00, 'tipo' => 'Variable'],
            ['fecha' => '2025-08-25', 'quincena_id' => 1, 'concepto' => 'Paleta', 'distribucion' => '30%', 'monto' => 5.00, 'tipo' => 'Variable'],
            ['fecha' => '2025-02-22', 'quincena_id' => 1, 'concepto' => 'Papitas con salsa', 'distribucion' => '30%', 'monto' => 7.00, 'tipo' => 'Variable'],
            ['fecha' => '2025-08-23', 'quincena_id' => 1, 'concepto' => 'Taxi', 'distribucion' => '50%', 'monto' => 29.00, 'tipo' => 'Variable'],
            ['fecha' => '2025-09-01', 'quincena_id' => 2, 'concepto' => 'Camiones', 'distribucion' => '50%', 'monto' => 520.00, 'tipo' => 'Fijo'],
            ['fecha' => '2025-08-28', 'quincena_id' => 1, 'concepto' => 'Chicle', 'distribucion' => '30%', 'monto' => 4.00, 'tipo' => 'Variable'],
            ['fecha' => '2025-08-29', 'quincena_id' => 2, 'concepto' => 'Pago prestamo tobi', 'distribucion' => '50%', 'monto' => 900.00, 'tipo' => 'Variable'],
            ['fecha' => '2025-08-29', 'quincena_id' => 2, 'concepto' => 'Pago prestamo erick', 'distribucion' => '50%', 'monto' => 500.00, 'tipo' => 'Variable'],
        ];

        foreach ($gastos as $gastoData) {
            $gasto = $financialService->crearGastoConActualizacion($gastoData);
            
            if ($gasto) {
                $this->command->info("Gasto creado: {$gasto->fecha->format('d/m/Y')} - {$gasto->concepto} - $" . number_format((float)$gasto->monto, 2));
            } else {
                $this->command->error("Error al crear gasto: {$gastoData['concepto']} - $" . number_format($gastoData['monto'], 2));
            }
        }
        
        $this->command->info("Total de gastos procesados: " . count($gastos));
    }
}
