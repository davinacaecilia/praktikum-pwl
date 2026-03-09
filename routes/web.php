<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TodolistController;

Route::get('/', [TodolistController::class, 'index']) -> name('todolist.index');
