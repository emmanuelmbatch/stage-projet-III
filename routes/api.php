<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ImportExportController;


// ping de test
Route::get('/ping', fn() => response()->json(['ok' => true]));

// (temporairement sans auth pour valider l’endpoint)
Route::post('/assets/intake', [ImportExportController::class, 'intakeAssets']);


// Ingestion JSON d'actifs (webhook)
// Authentifie via Sanctum, token ou autre middleware selon ton choix
Route::middleware(['auth:sanctum'])->group(function () {
    Route::post('/assets/intake', [ImportExportController::class, 'intakeAssets'])
        ->name('api.assets.intake');
});
