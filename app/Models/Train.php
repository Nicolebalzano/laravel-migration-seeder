<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Train extends Model
{
   protected $fillable = [
    'azienda',
    'stazione_di_partenza',
    'stazione_di_arrivo',
    'orario_di_partenza',
    'orario_di_arrivo',
    'data_di_partenza',
    'codice_treno',
    'totale_carrozze',
    'in_orario',
    'cancellato'
];

}
