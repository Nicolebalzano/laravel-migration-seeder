<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Train;
use Carbon\Carbon;
class TrainSeeder extends Seeder
{
     public function run(): void
    {
        $treni = [
            [
                'azienda' => 'Trenitalia',
                'stazione_di_partenza' => 'Roma Termini',
                'stazione_di_arrivo' => 'Milano Centrale',
                'data_di_partenza' => Carbon::today()->addDays(1),
                'orario_di_partenza' => '08:30:00',
                'orario_di_arrivo' => '12:45:00',
                'codice_treno' => 1001,
                'totale_carrozze' => 9,
                'in_orario' => true,
                'cancellato' => false,
            ],
            [
                'azienda' => 'Italo',
                'stazione_di_partenza' => 'Napoli Centrale',
                'stazione_di_arrivo' => 'Torino Porta Nuova',
                'data_di_partenza' => Carbon::today()->addDays(2),
                'orario_di_partenza' => '07:15:00',
                'orario_di_arrivo' => '13:30:00',
                'codice_treno' => 2002,
                'totale_carrozze' => 11,
                'in_orario' => false,
                'cancellato' => false,
            ],
            [
                'azienda' => 'Trenitalia',
                'stazione_di_partenza' => 'Firenze SMN',
                'stazione_di_arrivo' => 'Venezia Santa Lucia',
                'data_di_partenza' => Carbon::today()->addDays(3),
                'orario_di_partenza' => '10:00:00',
                'orario_di_arrivo' => '12:30:00',
                'codice_treno' => 3003,
                'totale_carrozze' => 7,
                'in_orario' => true,
                'cancellato' => false,
            ],
            [
                'azienda' => 'Italo',
                'stazione_di_partenza' => 'Milano Centrale',
                'stazione_di_arrivo' => 'Roma Termini',
                'data_di_partenza' => Carbon::today()->addDays(1),
                'orario_di_partenza' => '17:45:00',
                'orario_di_arrivo' => '21:00:00',
                'codice_treno' => 4004,
                'totale_carrozze' => 10,
                'in_orario' => false,
                'cancellato' => true,
            ],
        ];

        foreach ($treni as $treno) {
            Train::create($treno);
        }
    }
}
