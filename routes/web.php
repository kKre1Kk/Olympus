<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GodController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\FriendController;
use App\Http\Controllers\FriendRequestController;
use App\Http\Controllers\FeedController;
use App\Http\Controllers\ApiTokenController;

Route::get('/', function () {
    return redirect()->route('gods.index');
});

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        return redirect()->route('gods.index');
    })->name('dashboard');

    Route::resource('gods', GodController::class)
        ->withTrashed(['show']);

    Route::get('/feed', [FeedController::class, 'index'])
        ->name('feed.index');

    Route::post('/gods/{god}/comments', [CommentController::class, 'store'])
        ->name('comments.store');

    Route::get('/friends/requests', [FriendRequestController::class, 'index'])
        ->name('friend-requests.index');

    Route::post('/friends/requests/{friendRequest}/accept', [FriendRequestController::class, 'accept'])
        ->name('friend-requests.accept');

    Route::delete('/friends/requests/{friendRequest}', [FriendRequestController::class, 'destroy'])
        ->name('friend-requests.destroy');

    Route::post('/users/{user}/friends', [FriendController::class, 'store'])
        ->name('friends.store');

    Route::delete('/users/{user}/friends', [FriendController::class, 'destroy'])
        ->name('friends.destroy');

    Route::get('/users', [UserController::class, 'index'])
        ->name('users.index');

    Route::get('/users/{user}', [UserController::class, 'show'])
        ->name('users.show');

    Route::post('/profile/api-tokens', [ApiTokenController::class, 'store'])
        ->name('api-tokens.store');

    Route::delete('/profile/api-tokens/{token}', [ApiTokenController::class, 'destroy'])
        ->name('api-tokens.destroy');

    Route::get('/admin/gods/trashed', [GodController::class, 'trashed'])
        ->middleware('can:admin')
        ->name('gods.trashed');

    Route::post('/gods/{god}/restore', [GodController::class, 'restore'])
        ->withTrashed()
        ->middleware('can:restore-god,god')
        ->name('gods.restore');

    Route::delete('/gods/{god}/force', [GodController::class, 'forceDelete'])
        ->withTrashed()
        ->middleware('can:force-delete-god,god')
        ->name('gods.forceDelete');
});

require __DIR__.'/auth.php';
