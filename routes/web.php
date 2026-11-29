<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('welcome'));

Route::post('/login', function (Request $request) {
    $credentials = [
        'admin@demo.test' => ['name' => 'Demo Admin', 'role' => 'Admin'],
        'user@demo.test' => ['name' => 'Demo User', 'role' => 'User'],
    ];
    $email = strtolower(trim((string) $request->input('email')));

    if (($request->input('password') !== 'demo123') || ! isset($credentials[$email])) {
        return back()->withErrors(['email' => 'Use one of the demo accounts shown below.'])->withInput($request->only('email'));
    }

    $request->session()->regenerate();
    $request->session()->put('demo_user', $credentials[$email]);
    $request->session()->put('scanner_items', []);

    return redirect('/')->with('status', 'Signed in to the portfolio demo.');
})->name('login');

Route::post('/logout', function (Request $request) {
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/')->with('status', 'You have been signed out.');
})->name('logout');

Route::post('/demo/scan', function (Request $request) {
    abort_unless($request->session()->has('demo_user'), 403);
    $validated = $request->validate([
        'target' => ['required', 'string', 'max:120'],
        'type' => ['required', 'in:URL,File,IP address'],
    ]);

    $items = $request->session()->get('scanner_items', []);
    array_unshift($items, [
        'target' => $validated['target'],
        'type' => $validated['type'],
        'time' => now()->format('M j, g:i a'),
        'scanner' => ['WebGuard', 'FileShield', 'NetProbe'][array_rand(['WebGuard', 'FileShield', 'NetProbe'])],
        'result' => ['Clean', 'Review', 'Threat'][random_int(0, 2)],
    ]);
    $request->session()->put('scanner_items', array_slice($items, 0, 20));

    return redirect('/')->with('status', 'Random demo result generated. This is not a real scan.');
})->name('demo.scan');

Route::post('/demo/reset', function (Request $request) {
    abort_unless($request->session()->has('demo_user'), 403);
    $request->session()->forget('scanner_items');

    return redirect('/')->with('status', 'Your session scan records have been cleared.');
})->name('demo.reset');
