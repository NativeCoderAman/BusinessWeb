<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\Api\BankDetailController;
use App\Http\Controllers\Api\ShareMenuController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\OfferController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\WebsiteController;
use App\Models\Offer;

// Route::post('/bank-details', [BankDetailController::class, 'store']);





Route::post('/bank-details', [BankDetailController::class, 'store']);

Route::post('/save-fcm-token', [NotificationController::class, 'saveFcmToken']);
Route::post('/get-notifications', [NotificationController::class, 'getNotifications']);
Route::get('/all-notifications', [NotificationController::class, 'getAllNotifications']);


Route::post('/mark-as-read', [NotificationController::class, 'markAsRead']);
Route::post('/property/create',[PropertyController::class, 'create']);
Route::post('/property/update/{id}',[PropertyController::class, 'update']);
Route::get('/property',[PropertyController::class,'GetAllProperty']);
Route::get('/property/{id}',[PropertyController::class,'GetPropertyId']);

Route::get('/rooms', [RoomController::class, 'index']);
Route::get('/rooms/{id}', [RoomController::class, 'show']);
Route::post('/roomcreate',[RoomController::class,'store']);
Route::post('/room/update/{id}', [RoomController::class, 'update']);
Route::get('/property-rooms/{propertyId}', [RoomController::class, 'getRoomsByProperty']);

Route::get('/share-menus', [ShareMenuController::class, 'index']);
Route::put('/share-menus/{id}', [ShareMenuController::class, 'update']);
Route::post('/share-menus', [ShareMenuController::class, 'store']);


Route::post('/create-website', [WebsiteController::class, 'store']);
Route::get('/offers', [OfferController::class, 'index']);
Route::post('/offers', [OfferController::class, 'store']);











// Route::get('bank-details', [BankDetailController::class, 'index']);
// Route::post('bank-details', [BankDetailController::class, 'store']);
// Route::put('bank-details/{id}', [BankDetailController::class, 'update']);
// Route::delete('bank-details/{id}', [BankDetailController::class, 'destroy']);


Route::get('/subscriptions', [SubscriptionController::class, 'index']);

