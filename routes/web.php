<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get("/cardapio",[\App\Http\Controllers\CardapioController::class,'index'])->name("cardapio.index");
Route::get("/cardapio/create",[\App\Http\Controllers\CardapioController::class,'create'])->name("cardapio.create");
Route::post("/cardapio/store",[\App\Http\Controllers\CardapioController::class,'store'])->name("cardapio.store");
Route::get("/cardapio/{id}/edit",[\App\Http\Controllers\CardapioController::class,'edit'])->name("cardapio.edit");
Route::put("/cardapio/{id}/update",[\App\Http\Controllers\CardapioController::class,'update'])->name("cardapio.update");
Route::get("/cardapio/{id}/delete",[\App\Http\Controllers\CardapioController::class,'delete'])->name("cardapio.delete");
Route::get("/cardapio/{id}/show",[\App\Http\Controllers\CardapioController::class,'show'])->name("cardapio.show");
