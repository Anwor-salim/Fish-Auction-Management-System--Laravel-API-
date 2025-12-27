<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FishController;
//use App\Http\Controllers\OrderController;

use App\Http\Controllers\AuthController;

// تسجيل مستخدم جديد
Route::post('register', [AuthController::class, 'register']);

// تسجيل الدخول
Route::post('login', [AuthController::class, 'login']);

// كل المسارات التي تحتاج توثيق
Route::middleware('auth:sanctum')->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);
    Route::get('me', [AuthController::class, 'me']);
});

// Route::middleware('auth:sanctum')->group(function () {
//     Route::apiResource('profiles', ProfileController::class);
//     Route::apiResource('fishes', FishController::class)->except(['show']);
//     Route::get('fishes/available', [FishController::class, 'showAvailable']); // لكل المشترين
//     Route::apiResource('orders', OrderController::class)->only(['index', 'store']);
//     Route::post('orders/{id}/status', [OrderController::class, 'updateStatus']);
// });





// Route::middleware('auth:sanctum')->group(function(){
//     // Route::apiResource('fishes', FishController::class);
//     // Route::get('fishes/available', [FishController::class,'showAvailable']); // كل الإعلانات للمشترين
//     Route::middleware('auth:sanctum')->apiResource('fishes', FishController::class);

// });

use App\Http\Controllers\FishPostController;
use App\Http\Controllers\OrderController;

use App\Http\Controllers\FishPostControlle;

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('fish-posts', FishPostController::class);

    Route::get('fish-posts-available', [FishPostController::class, 'available']);
});



Route::middleware('auth:sanctum')->group(function () {
    // إنشاء طلب
    Route::post('/orders', [OrderController::class, 'store']);

    // عرض الطلبات الخاصة بالمستخدم
    Route::get('/orders/my', [OrderController::class, 'myOrders']);

    // عرض كل الطلبات (للمسؤول)
    Route::get('/orders', [OrderController::class, 'index']);

    // عرض طلب محدد
    Route::get('/orders/{id}', [OrderController::class, 'show']);

    // تحديث حالة الطلب
    Route::patch('/orders/{id}/status', [OrderController::class, 'updateStatus']);

    // حذف طلب
    Route::delete('/orders/{id}', [OrderController::class, 'destroy']);
});



// use App\Http\Controllers\OrderController;

// Route::middleware('auth:sanctum')->group(function(){
//     Route::get('/orders',[OrderController::class,'index']); // طلباتك كمشتري
//     Route::get('/orders/sales',[OrderController::class,'sales']); // طلبات على إعلاناتك
//     Route::post('/orders',[OrderController::class,'store']); // إنشاء طلب
//     Route::put('/orders/{id}/status',[OrderController::class,'updateStatus']); // تعديل الحالة
// });


