
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReportsExportController;

Route::get('/admin/reports/export-pdf', [ReportsExportController::class, 'download'])
    ->middleware('auth')
    ->name('reports.export-pdf');
