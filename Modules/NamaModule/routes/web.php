<?php

use Illuminate\Support\Facades\Route;
use Modules\NamaModule\Http\Controllers\NamaModuleController;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('namamodules', NamaModuleController::class)->names('namamodule');
});
