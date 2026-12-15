<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\DestinationController;
use App\Http\Controllers\Api\LeadController;
use App\Http\Controllers\FlyerProjectController;
// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::post('/leads', [LeadController::class, 'store']);
Route::post('/leads/{lead}/assign', [LeadController::class, 'assignLead']);
Route::post('/destinationlist.php', [DestinationController::class, 'index'])
    ->name('api.destination-list');

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('flyer-projects', FlyerProjectController::class);
});
