<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'ui.index')->name('ui.index');
Route::view('/ui', 'ui.index')->name('ui.data');
