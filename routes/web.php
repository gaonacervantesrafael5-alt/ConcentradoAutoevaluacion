<?php

use App\Http\Controllers\ConcentradoAutoevaluacionController;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::get('/', function () {
    return redirect()->route('concentrado.index');
});

Route::resource('concentrado', ConcentradoAutoevaluacionController::class);

require __DIR__.'/auth.php';
