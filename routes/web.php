<?php

use App\Http\Controllers\HackathonController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HackathonController::class, 'index'])->name('hackathon.index');
Route::post('/register', [HackathonController::class, 'store'])->name('hackathon.store');
Route::get('/success', [HackathonController::class, 'success'])->name('hackathon.success');
Route::post('/set_session', [HackathonController::class, 'set_session']);
Route::get('/logoutuser', [HackathonController::class, 'destroy'])->name('session.destroy');

Route::get('/login', function() {
    return view('/adminview/login');
})->name('login');

Route::get('/dashboard', function() {
    return view('/adminview/dashboard');
});

Route::get('add-team', function() {
    return view('/adminview/addteam');
});

Route::get('/teams', function() {
    return view('/adminview/teams');
});

Route::get('edit-developer', function() {
    return view('/adminview/developeredit');
});

Route::get('masters', function() {
    return view('/adminview/masters');
});

Route::get('/userroles', function() {
    return view('adminview/userroles');
});

Route::get('/profile', function() {
    return view('/adminview/profile');
});

Route::get('/userrole', function() {
    return view('/adminview/userroles');
});