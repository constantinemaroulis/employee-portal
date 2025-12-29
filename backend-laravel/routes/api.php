<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\MicrosoftController;
use App\Http\Controllers\PaystubController;

Route::get('/auth/microsoft/redirect', [MicrosoftController::class, 'redirect']);
Route::get('/auth/microsoft/callback', [MicrosoftController::class, 'callback']);

// Add a simple auth route for approvals for tests (uses default auth guard)
Route::middleware('auth')->post('/approvals/{id}/action', [App\Http\Controllers\ApprovalController::class, 'action']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', function (Request $request) { return $request->user(); });

    // Paystubs
    Route::get('/paystubs', [PaystubController::class, 'index']);
    Route::get('/paystubs/{id}', [PaystubController::class, 'show']);

    // Approvals
    Route::get('/approvals', [App\Http\Controllers\ApprovalController::class, 'index']);
    Route::post('/approvals', [App\Http\Controllers\ApprovalController::class, 'store']);
    Route::patch('/approvals/{id}', [App\Http\Controllers\ApprovalController::class, 'update']);
    Route::post('/approvals/{id}/action', [App\Http\Controllers\ApprovalController::class, 'action']);

    // Loans
    Route::get('/loans', [App\Http\Controllers\LoanController::class, 'index']);
    Route::post('/loans', [App\Http\Controllers\LoanController::class, 'store']);

    // Retirement allocations
    Route::get('/retirement-allocations', [App\Http\Controllers\RetirementAllocationController::class, 'index']);
    Route::post('/retirement-allocations', [App\Http\Controllers\RetirementAllocationController::class, 'store']);

    // Uploads
    Route::post('/uploads/paystubs', [App\Http\Controllers\UploadController::class, 'uploadPaystubs']);

    // Vacation requests
    Route::get('/vacation-requests', [App\Http\Controllers\VacationRequestController::class, 'index']);
    Route::post('/vacation-requests', [App\Http\Controllers\VacationRequestController::class, 'store']);
    Route::get('/vacation-requests/{id}', [App\Http\Controllers\VacationRequestController::class, 'show']);
});
