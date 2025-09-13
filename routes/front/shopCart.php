<?php

use App\Http\Controllers\Front\Order\ShopCartController;
use Illuminate\Support\Facades\Route;

Route::group(["middleware" => "info", "prefix" => "shopCart"], function () {
  Route::post("addCart", [ShopCartController::class, "addCart"]);
  Route::get("getCart", [ShopCartController::class, "getCart"]);
  Route::get("list", [ShopCartController::class, "list"]);
  Route::post("update", [ShopCartController::class, "update"]);
  Route::post("remove", [ShopCartController::class, "remove"]); 
});
