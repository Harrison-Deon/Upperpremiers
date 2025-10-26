<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/services', function () {
    return view('services');
})->name('services');


Route::get('/method', function () {
    return view('method');
})->name('method');


Route::get('/examhelp', function () {
    return view('examhelp');
})->name('examhelp');

Route::get('/proctoringexams', function () {
    return view('proctoringexams');
})->name('proctoringexams');

Route::get('/academicsupport', function () {
    return view('academicsupport');
})->name('academicsupport');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/reach', function () {
    return view('reach');
})->name('reach');

Route::get('/onpaper', function () {
    return view('onpaper');
})->name('onpaper');


Route::get('/admin', function () {
    return view('admin');
})->name('admin');


use App\Http\Controllers\AiInquiryController;

Route::post('/ai/inquiries', [AiInquiryController::class, 'store'])->name('ai.inquiries.store');


use App\Http\Controllers\AdminController;
use App\Http\Middleware\AdminAuth;

Route::get('/admin', [AdminController::class, 'show'])->name('admin');
Route::post('/admin/create', [AdminController::class, 'store'])->name('admin.create');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login');
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

use App\Models\Subscription;

// attach middleware by class (no Kernel change required)
Route::get('/dashboard', function () {
    // keep the session/auth check you were using
    if (! session()->has('admin_id')) {
        return redirect()->route('admin');
    }

    // load all subscriptions (newest first)
    $subscriptions = Subscription::orderBy('created_at', 'desc')->get();

    return view('dashboard', compact('subscriptions'));
})->name('dashboard')->middleware(\App\Http\Middleware\AdminAuth::class);



Route::get('/phone', function () {
    // keep the session/auth check you were using
    if (! session()->has('admin_id')) {
        return redirect()->route('admin');
    }

    // load only subscriptions with phone numbers (newest first)
    $phones = Subscription::whereNotNull('phone')->orderBy('created_at', 'desc')->get();

    return view('phone', compact('phones'));
})->name('phone')->middleware(\App\Http\Middleware\AdminAuth::class);


use App\Models\AiInquiry;

Route::get('/clients', function () {
    // keep the same session/auth check you were using
    if (! session()->has('admin_id')) {
        return redirect()->route('admin');
    }

    // get all ai_inquiries, newest first
    $inquiries = AiInquiry::orderBy('created_at', 'desc')->get();

    return view('clients', compact('inquiries'));
})->name('clients')->middleware(\App\Http\Middleware\AdminAuth::class);


use App\Http\Controllers\SubscriptionController;

Route::post('/subscribe', [SubscriptionController::class, 'store'])->name('subscribe');


use App\Http\Controllers\SubscriptionControllerp;

Route::post('/subscribe-phone', [SubscriptionControllerp::class, 'storePhone'])->name('subscribe.phone');








Route::get('/v', function () {
    // The middleware will still run (AIp). If you also want a session check, add it here.
    // Collect emails
    $subEmails = Subscription::query()
        ->whereNotNull('email')
        ->pluck('email')
        ->map(fn($e) => trim($e))
        ->filter()
        ->unique()
        ->values();

    $inquiryEmails = AiInquiry::query()
        ->where('contact_method', 'email')
        ->whereNotNull('contact_value')
        ->pluck('contact_value')
        ->map(fn($e) => trim($e))
        ->filter()
        ->unique()
        ->values();

    // Merge and unique
    $emails = $subEmails->merge($inquiryEmails)->unique()->values();

    // Collect phones
    $subPhones = Subscription::query()
        ->whereNotNull('phone')
        ->pluck('phone')
        ->map(fn($p) => trim($p))
        ->filter()
        ->unique()
        ->values();

    $inquiryPhones = AiInquiry::query()
        ->where('contact_method', 'phone')
        ->whereNotNull('contact_value')
        ->pluck('contact_value')
        ->map(fn($p) => trim($p))
        ->filter()
        ->unique()
        ->values();

    $phones = $subPhones->merge($inquiryPhones)->unique()->values();

    // Optional: sort alphabetically/numerically
    $emails = $emails->sort()->values();
    $phones = $phones->sort()->values();

    return view('v', compact('emails', 'phones'));
})->middleware(\App\Http\Middleware\AIp::class);
