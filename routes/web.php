<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\RiskController;
use App\Http\Controllers\ControlController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\IncidentController;
use App\Http\Controllers\TreatmentController;

Route::get('/', fn () => redirect()->route('dash.overview'));

// Dashboards
Route::get('/dash/overview',   [DashboardController::class, 'overview'])->name('dash.overview');
Route::get('/dash/compliance', [DashboardController::class, 'compliance'])->name('dash.compliance');

// Compat anciens liens
Route::redirect('/dash/risks',     '/risks',     301);
Route::redirect('/dash/incidents', '/incidents', 301);

// Assets
Route::get('/assets',            [AssetController::class, 'index'])->name('assets.index');
Route::post('/assets',           [AssetController::class, 'store'])->name('assets.store');
Route::delete('/assets/{asset}', [AssetController::class, 'destroy'])->name('assets.destroy');

// Risks
Route::get('/risks',             [RiskController::class, 'index'])->name('risks.index');
Route::get('/risks/create',      [RiskController::class, 'create'])->name('risks.create');
Route::post('/risks',            [RiskController::class, 'store'])->name('risks.store');
Route::get('/risks/{risk}/edit', [RiskController::class, 'edit'])->name('risks.edit');
Route::put('/risks/{risk}',      [RiskController::class, 'update'])->name('risks.update');

// Controls
Route::get('/controls',                [ControlController::class, 'index'])->name('controls.index');
Route::get('/controls/create',         [ControlController::class, 'create'])->name('controls.create');
Route::post('/controls',               [ControlController::class, 'store'])->name('controls.store');
Route::get('/controls/{control}/edit', [ControlController::class, 'edit'])->name('controls.edit');
Route::put('/controls/{control}',      [ControlController::class, 'update'])->name('controls.update');
Route::delete('/controls/{control}',   [ControlController::class, 'destroy'])->name('controls.destroy');

// Settings (seuils)
Route::get('/settings/thresholds',  [SettingController::class, 'thresholds'])->name('settings.thresholds');
Route::post('/settings/thresholds', [SettingController::class, 'thresholdsUpdate'])->name('settings.thresholds.update');

// Incidents
Route::get('/incidents',           [IncidentController::class, 'index'])->name('incidents.index');
Route::get('/incidents/chart-data',[IncidentController::class, 'chartData'])->name('incidents.chart-data');
Route::get('/incidents/create',    [IncidentController::class, 'create'])->name('incidents.create');
Route::post('/incidents',          [IncidentController::class, 'store'])->name('incidents.store');
Route::post('/incidents/simulate', [IncidentController::class, 'simulate'])->name('incidents.simulate');
Route::get('/incidents/export',    [IncidentController::class, 'exportCsv'])->name('incidents.export');

// Treatments
Route::get('/treatments',                 [TreatmentController::class, 'index'])->name('treatments.index');
Route::get('/treatments/create',          [TreatmentController::class, 'create'])->name('treatments.create');
Route::post('/treatments',                [TreatmentController::class, 'store'])->name('treatments.store');
Route::get('/treatments/{treatment}/edit',[TreatmentController::class, 'edit'])->name('treatments.edit');
Route::put('/treatments/{treatment}',     [TreatmentController::class, 'update'])->name('treatments.update');
Route::delete('/treatments/{treatment}',  [TreatmentController::class, 'destroy'])->name('treatments.destroy');
