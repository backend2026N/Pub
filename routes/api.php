<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\api\DrinkController;
use App\Http\Controllers\api\PackageController;
use App\Http\Controllers\api\TypeController;
use App\Http\Controllers\api\RegisterController;

//User
Route::post( "/register", [ RegisterController::class, "register" ]);

// Italok
Route::get( "/drinks", [ DrinkController::class, "getDrinks" ]);
Route::get( "/drinks/{drink}", [ DrinkController::class, "getDrink" ]);
Route::post( "/drinks", [ DrinkController::class, "createDrink" ]);
Route::put( "/drinks/{drink}", [ DrinkController::class, "updateDrink" ]);
Route::delete( "/drinks/{drink}", [ DrinkController::class, "deleteDrink" ]);

// Kiszerelések
Route::get( "/packages", [ PackageController::class, "getPackages" ]);

// Típusok
Route::get( "/types", [ TypeController::class, "getTypes" ]);