<?php

Route::get('/', function () {
    return view('welcome');
});

Route::post('/calculate', 'CalculatorController@calculate');

Route::get('/admin', 'AdminController@index');
Route::get('/export', 'AdminController@export');