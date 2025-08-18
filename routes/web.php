<?php
use Carbon\Carbon;
use App\Models\Train;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
  $oggi = Carbon::today();

    $trains = Train::where('data_di_partenza', '>=', $oggi)
                  ->orderBy('data_di_partenza')
                  ->orderBy('orario_di_partenza')
                  ->get();

    return view('index', compact('trains'));
});
