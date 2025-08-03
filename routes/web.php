<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\LocalMeetingController;
use App\Http\Controllers\MeetingController;
use App\Http\Controllers\MemberController;
use App\Models\Meeting;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/welcome', function () {
    return view('welcome');
});

Route::get('/', function (Request $request) {
    $meetings = Meeting::latest()->paginate($request->input('per_page', 10));
    return view('index', compact('meetings'));
})->name('index.info');



Route::prefix('admin')->name('admin.')->group(function () {

    Route::middleware('guest.check')->group(function () {
        Route::get('/login', [Admin::class, 'loginForm'])->name('loginForm');
        Route::post('/login', [Admin::class, 'login'])->name('login');
    });



    Route::middleware('auth.check')->group(function () {
        Route::post('/logout', [Admin::class, 'logout'])->name('logout');

        Route::get('/', [MeetingController::class, 'index'])->name('list');

        Route::prefix('meeting')->name('meeting.')->group(function () {
            Route::get('/create', [MeetingController::class, 'create'])->name('create');
            Route::post('/store', [MeetingController::class, 'store'])->name('store');
            Route::get('/edit/{id}', [MeetingController::class, 'edit'])->name('edit');
            Route::put('/update/{id}', [MeetingController::class, 'update'])->name('update');
            Route::put('/status/{id}', [MeetingController::class, 'status'])->name('status');
            Route::delete('/destroy/{id}', [MeetingController::class, 'destroy'])->name('destroy');
        });

        Route::prefix('local_meetings')->name('local_meetings.')->group(function () {
            Route::get('/', [LocalMeetingController::class, 'index'])->name('list');
            Route::get('/create', [LocalMeetingController::class, 'create'])->name('create');
            Route::post('/store', [LocalMeetingController::class, 'store'])->name('store');
            Route::get('/edit/{id}', [LocalMeetingController::class, 'edit'])->name('edit');
            Route::put('/update/{id}', [LocalMeetingController::class, 'update'])->name('update');
            Route::delete('/destroy/{id}', [LocalMeetingController::class, 'destroy'])->name('destroy');
        });

        Route::prefix('member')->name('member.')->group(function () {
            Route::get('/', [MemberController::class, 'index'])->name('list');
            Route::get('/create', [MemberController::class, 'create'])->name('create');
            Route::post('/store', [MemberController::class, 'store'])->name('store');
            Route::get('/edit/{id}', [MemberController::class, 'edit'])->name('edit');
            Route::put('/update/{id}', [MemberController::class, 'update'])->name('update');
            Route::delete('/destroy/{id}', [MemberController::class, 'destroy'])->name('destroy');
        });
    });
});
