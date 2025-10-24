<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DentesRefSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $dentes = [];

        //aqui temos do 18 a 28
        for ($i = 11; $i <= 18; $i++) {
            $dentes[] = [
                'numero' => $i,
                'arcada' => 'SUPERIOR',
                'quadrante' => 1,
                'tipo' => $this->tipoPorNumero($i),
            ];
        }

        for ($i = 21; $i <= 28; $i++) {
            $dentes[] = [
                'numero' => $i,
                'arcada' => 'SUPERIOR',
                'quadrante' => 2,
                'tipo' => $this->tipoPorNumero($i),
            ];
        }

        for ($i = 31; $i <= 38; $i++) {
            $dentes[] = [
                'numero' => $i,
                'arcada' => 'INFERIOR',
                'quadrante' => 3,
                'tipo' => $this->tipoPorNumero($i),
            ];
        }

        for ($i = 41; $i <= 48; $i++) {
            $dentes[] = [
                'numero' => $i,
                'arcada' => 'INFERIOR',
                'quadrante' => 4,
                'tipo' => $this->tipoPorNumero($i),
            ];
        }
        DB::table('dentes_ref')->insert($dentes);
    }

    private function tipoPorNumero(int $n): string
    {
        $mapa = [
            'INCISIVO CENTRAL' => [11, 21, 31, 41],
            'INCISIVO LATERAL' => [12, 22, 32, 42],
            'CANINO'           => [13, 23, 33, 43],
            'PRÉ-MOLAR'        => [14, 15, 24, 25, 34, 35, 44, 45],
            'MOLAR'            => [16, 17, 18, 26, 27, 28, 36, 37, 38, 46, 47, 48],
        ];
        foreach ($mapa as $tipo => $nums) {
            if (in_array($n, $nums)) return $tipo;
        }
        return 'DESCONHECIDO';
    }
    
}
