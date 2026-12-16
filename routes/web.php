<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function () {
    $users = [
        ['name' => 'Massimo', 'email' => 'massimo@example.com'],
        ['name' => 'John', 'email' => 'john@example.com'],
        ['name' => 'Jane', 'email' => 'jane@example.com']
    ];

    return view('home', compact('users'));
});


Route::get('/profile', function (Request $request) {
	$email = $request->query('email');

	return view('profile', [
		'email' => $email,
	]);
})->name('profile.show');