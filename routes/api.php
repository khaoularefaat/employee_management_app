<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// GET
Route::get('/posts', function () {
    return response()->json([
        'message' => "Get all posts"
    ]);
});

// POST
Route::post('/posts', function (Request $request) {
    return response()->json([
        'message' => "Create a new post",
        'data' => $request->all() // retourne les données envoyées
    ]);
});

//update
Route::put('/posts/{id}', function (Request $request, $id) {
    return response()->json([
        'message' => "Update post with ID $id",
        'data' => $request->all()
    ]);
});

// DELETE
// --------------------
Route::delete('/posts/{id}', function ($id) {
    return response()->json([
        'message' => "Delete post with ID $id"
    ]);
});