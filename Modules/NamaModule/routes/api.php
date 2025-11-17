<?php

use Illuminate\Support\Facades\Route;
use Modules\NamaModule\Http\Controllers\NamaModuleController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('namamodules', NamaModuleController::class)->names('namamodule');
});
