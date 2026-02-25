<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::middleware('auth')->get('/services/{service}/fields', function (\App\Models\Service $service) {
    $user = auth()->user();

    // Usage check
    $usage = \App\Models\UserSubscriptionUsage::where('user_id', $user->id)
        ->where('period_end', '>', now())
        ->first();

    if (!$usage || $usage->requests_used >= $usage->requests_limit) {
        return response()->json(['error' => 'Request limit reached or no active subscription.'], 403);
    }

    $template = $service->formTemplate;
    if (!$template) return response()->json([]);
    return $template->fields()->with('options')->get();
});
