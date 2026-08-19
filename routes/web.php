<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        $user = auth()->user();
        if ($user->hasRole(['super_admin', 'admin'])) return redirect('/admin');
        if ($user->hasRole('teacher')) return redirect('/teacher');
        if ($user->hasRole('student')) return redirect('/student');
        if ($user->hasRole('parent')) return redirect('/parent');
    }
    
    return redirect('/admin/login');
});

Route::post('/midtrans/webhook', [\App\Http\Controllers\MidtransWebhookController::class, 'handle']);
