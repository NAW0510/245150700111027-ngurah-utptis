<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ItemController;

Route::get('/', function () {
    return response()->json([
        'success' => true,
        'message' => 'Selamat datang di Ecommerce API UTP TIS',
        'author'  => 'I Gusti Ngurah Anantawijaya Mahardika (245150700111027)',
        'endpoints' => [
            'GET    /api/items'        => 'Menampilkan semua item',
            'GET    /api/items/{id}'   => 'Menampilkan item berdasarkan ID',
            'POST   /api/items'        => 'Membuat item baru',
            'PUT    /api/items/{id}'   => 'Mengedit seluruh data item',
            'PATCH  /api/items/{id}'   => 'Mengedit sebagian data item',
            'DELETE /api/items/{id}'   => 'Menghapus item',
        ],
        'docs' => '/api/documentation',
    ]);
});

Route::get('/items', [ItemController::class, 'index']);
Route::get('/items/{id}', [ItemController::class, 'show']);
Route::post('/items', [ItemController::class, 'store']);
Route::put('/items/{id}', [ItemController::class, 'update']);
Route::patch('/items/{id}', [ItemController::class, 'patch']);
Route::delete('/items/{id}', [ItemController::class, 'destroy']);
