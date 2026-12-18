<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TaskController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
});

// Category Route
Route::controller(CategoryController::class)->group(function () {
    Route::get("/categories", "index");
    Route::post("/categories", "store");
});

// Task Route
Route::controller(TaskController::class)->group(function () {
    Route::get("/tasks", "index");
    Route::post("/tasks", "store");
    Route::get("/tasks/{id}", "show");
    Route::put("/tasks/{id}", "update");
    Route::delete("/tasks/{id}", "destroy");
});
