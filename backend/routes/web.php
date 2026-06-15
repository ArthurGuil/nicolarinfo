<?php

use Illuminate\Support\Facades\Route;

// Ce projet est une API pure ; le frontend est géré par VueJS séparément.
Route::get('/', fn () => response()->json(['message' => 'NicolarInfo API — v1.0']));
