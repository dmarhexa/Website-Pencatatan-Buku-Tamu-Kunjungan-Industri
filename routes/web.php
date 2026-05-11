<?php

use App\Http\Controllers\PengunjungController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Seluruh rute diarahkan ke fungsi-fungsi spesifik di dalam Controller
| sesuai pola desain MVC — tidak ada logika di dalam file route ini.
*/

Route::get('/', function () {
    return redirect()->route('pengunjung.index');
});

Route::resource('pengunjung', PengunjungController::class);