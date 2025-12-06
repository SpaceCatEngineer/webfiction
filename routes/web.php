<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/create', function () {
    return view('create');
});

Route::get('/fictions', function () {
    $fictions = [
        ["name" => "Craftsman", "rating" => 5, "id" => "1"],
        ["name" => "Tree", "rating" => 4.8, "id" => "2"],
        ["name" => "Mage", "rating" => 4.5, "id" => "3"],
    ];
    return view('fictions', ["fictions" => $fictions]);
});

Route::get('/fictions/{id}', function ($id) {
    return view('fic', ["id" => $id]);
});













































