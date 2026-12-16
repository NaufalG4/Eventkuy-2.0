<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\OrganizerController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public & Customer Routes
|--------------------------------------------------------------------------
*/
Route::get('/', fn () => redirect()->route('customer.dashboard'))->name('home');

Route::get('/Dashboardcus', [CustomerController::class, 'dashboard'])->name('customer.dashboard');
Route::get('/AllEvent', [CustomerController::class, 'allEvents'])->name('events.index');
Route::get('/CardClick/{event?}', [CustomerController::class, 'showEvent'])->name('events.show');

Route::view('/syarat-ketentuan', 'Pages.terms')->name('pages.terms');
Route::view('/kebijakan-privasi', 'Pages.privacy')->name('pages.privacy');
Route::view('/pusat-bantuan', 'Pages.help')->name('pages.help');

Route::middleware('auth')->group(function () {
    Route::get('/Profil', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/Profil', [ProfileController::class, 'update'])->name('profile.update');
});

Route::middleware(['auth', 'role:Customer'])->group(function () {
    Route::get('/Pembayaran', [CustomerController::class, 'checkoutForm'])->name('customer.checkout');
    Route::post('/Pembayaran', [CustomerController::class, 'processCheckout'])->name('customer.checkout.store');
    Route::get('/CekPromo', [CustomerController::class, 'checkPromo'])->name('customer.promo.check');

    Route::get('/Bayar/{order?}', [CustomerController::class, 'showPayment'])->name('customer.pay');
    Route::post('/Bayar/{order}', [CustomerController::class, 'confirmPayment'])->name('customer.pay.confirm');
    Route::get('/Bayar/{order}/status', [CustomerController::class, 'paymentStatus'])->name('customer.pay.status');
    Route::delete('/Bayar/{order}/cancel', [CustomerController::class, 'cancelOrder'])->name('customer.order.cancel');
    Route::post('/HistoryUser/{order}/refund', [CustomerController::class, 'requestRefund'])->name('customer.order.refund');

    Route::get('/TampilanTiket/{order?}', [CustomerController::class, 'showTicket'])->name('customer.ticket');
    Route::get('/HistoryUser', [CustomerController::class, 'history'])->name('customer.history');
    Route::get('/Pesanan', fn () => redirect()->route('customer.history'))->name('customer.orders');

    Route::get('/AjukanOrganizer', [CustomerController::class, 'organizerRequestForm'])->name('customer.organizer.request');
    Route::post('/AjukanOrganizer', [CustomerController::class, 'submitOrganizerRequest'])->name('customer.organizer.request.store');
});

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::view('/SignIn', 'Auth.sign-in')->name('signin');
    Route::post('/SignIn', [AuthController::class, 'signIn'])->name('signin.post');

    Route::view('/SignUp', 'Auth.sign-up')->name('signup');
    Route::post('/SignUp', [AuthController::class, 'signUp'])->name('signup.post');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Organizer Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:Organizer'])->group(function () {
    Route::get('/Dashboard', [OrganizerController::class, 'dashboard'])->name('organizer.dashboard');

    Route::get('/KelolaEvent', [OrganizerController::class, 'events'])->name('organizer.events');
    Route::get('/TambahEvent', [OrganizerController::class, 'createEvent'])->name('organizer.events.create');
    Route::post('/TambahEvent', [OrganizerController::class, 'storeEvent'])->name('organizer.events.store');
    Route::get('/EditEvent/{event?}', [OrganizerController::class, 'editEvent'])->name('organizer.events.edit');
    Route::put('/EditEvent/{event}', [OrganizerController::class, 'updateEvent'])->name('organizer.events.update');
    Route::delete('/HapusEvent/{event}', [OrganizerController::class, 'deleteEvent'])->name('organizer.events.destroy');

    Route::get('/KelolaKategori', [OrganizerController::class, 'categories'])->name('organizer.categories');
    Route::get('/TambahKategori', [OrganizerController::class, 'createCategory'])->name('organizer.categories.create');
    Route::post('/TambahKategori', [OrganizerController::class, 'storeCategory'])->name('organizer.categories.store');
    Route::put('/EditKategori/{category}', [OrganizerController::class, 'updateCategory'])->name('organizer.categories.update');
    Route::delete('/HapusKategori/{category}', [OrganizerController::class, 'deleteCategory'])->name('organizer.categories.destroy');
    Route::get('/LihatKuota', [OrganizerController::class, 'quotas'])->name('organizer.quotas');

    Route::get('/Moderasi', [OrganizerController::class, 'moderation'])->name('organizer.moderation');
    Route::get('/DaftarPeserta', [OrganizerController::class, 'participants'])->name('organizer.participants');
    Route::get('/DaftarPeserta/export', [OrganizerController::class, 'exportParticipants'])->name('organizer.participants.export');
    Route::get('/Penjualan', [OrganizerController::class, 'sales'])->name('organizer.sales');
    Route::get('/PenjualanEvent/{event?}', [OrganizerController::class, 'salesDetail'])->name('organizer.sales.detail');

    Route::get('/ValidasiTiket', [OrganizerController::class, 'validateTicketForm'])->name('organizer.tickets.validate');
    Route::post('/ValidasiTiket', [OrganizerController::class, 'validateTicket'])->name('organizer.tickets.check');
    Route::get('/HasilValidasi', fn () => redirect()->route('organizer.tickets.validate'))->name('organizer.tickets.result');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:Admin'])->group(function () {
    Route::get('/DashboardAdmin', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    Route::get('/ModerasiEvent', [AdminController::class, 'moderation'])->name('admin.moderation');
    Route::post('/ModerasiEvent/{event}/approve', [AdminController::class, 'approveEvent'])->name('admin.moderation.approve');
    Route::post('/ModerasiEvent/{event}/reject', [AdminController::class, 'rejectEvent'])->name('admin.moderation.reject');

    Route::get('/KelolaPenggunaAdmin', [AdminController::class, 'users'])->name('admin.users');
    Route::post('/KelolaPenggunaAdmin/{user}/approve-organizer', [AdminController::class, 'approveOrganizer'])->name('admin.users.approve-organizer');
    Route::post('/KelolaPenggunaAdmin/{user}/reject-organizer', [AdminController::class, 'rejectOrganizer'])->name('admin.users.reject-organizer');
    Route::get('/TambahPenggunaAdmin', [AdminController::class, 'createUser'])->name('admin.users.create');
    Route::post('/TambahPenggunaAdmin', [AdminController::class, 'storeUser'])->name('admin.users.store');
    Route::get('/EditPengguna/{user?}', [AdminController::class, 'editUser'])->name('admin.users.edit');
    Route::put('/EditPengguna/{user}', [AdminController::class, 'updateUser'])->name('admin.users.update');
    Route::delete('/HapusPengguna/{user}', [AdminController::class, 'deleteUser'])->name('admin.users.destroy');

    Route::get('/PantauTransaksiAdmin', [AdminController::class, 'transactions'])->name('admin.transactions');
    Route::post('/PantauTransaksiAdmin/{order}/confirm-payment', [AdminController::class, 'confirmPayment'])->name('admin.transactions.confirm-payment');
    Route::post('/PantauTransaksiAdmin/{order}/reject-payment', [AdminController::class, 'rejectPayment'])->name('admin.transactions.reject-payment');
    Route::post('/PantauTransaksiAdmin/{order}/approve-refund', [AdminController::class, 'approveRefund'])->name('admin.transactions.approve-refund');
    Route::post('/PantauTransaksiAdmin/{order}/reject-refund', [AdminController::class, 'rejectRefund'])->name('admin.transactions.reject-refund');

    Route::get('/KelolaPromoAdmin', [AdminController::class, 'promos'])->name('admin.promos');
    Route::post('/KelolaPromoAdmin', [AdminController::class, 'storePromo'])->name('admin.promos.store');
    Route::post('/KelolaPromoAdmin/{promo}/toggle', [AdminController::class, 'togglePromo'])->name('admin.promos.toggle');
    Route::delete('/KelolaPromoAdmin/{promo}', [AdminController::class, 'deletePromo'])->name('admin.promos.destroy');
});
