<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get("/", [HomeController::class, "index"]);
Route::get("/create", [HomeController::class, "create"]);
Route::post("/create", [HomeController::class, "store"]);
Route::post("/{id}/delete",[HomeController::class, "destroy"] );

Route::get("/{id}/edit",[HomeController::class, "edit"] );
Route::post("/{id}/edit",[HomeController::class, "update"] );
