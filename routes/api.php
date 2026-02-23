<?php

use App\Services\SportFieldService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/sport-field', function (Request $request) {

    $result = SportFieldService::create($request->all());
    return response()->json($result->toToast());
});
