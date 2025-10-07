<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentExportController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/export/students-mockup', [StudentExportController::class, 'downloadMockupExcel']);
