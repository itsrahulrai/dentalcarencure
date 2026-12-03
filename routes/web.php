<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DoctorController;
use App\Http\Controllers\Admin\InquiryController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PatientSpeakController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\FrontendController;
use Illuminate\Support\Facades\Route;

// Admin Authentication
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.post');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

// Admin Dashboard Routes
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/clear-cache', [DashboardController::class, 'clearCache'])->name('cache.clear');

    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');

    Route::get('/change-password', [AuthController::class, 'showChangePassword'])->name('password.edit');
    Route::put('/change-password', [AuthController::class, 'updatePassword'])->name('password.update');

    Route::resource('pages', PageController::class)->except(['show']);
    Route::patch('/pages/{page}/toggle-status', [PageController::class, 'toggleStatus'])->name('pages.toggle');
    Route::resource('blogs', BlogController::class)->except(['show']);
    Route::patch('/blogs/{blog}/toggle-status', [BlogController::class, 'toggleStatus'])->name('blogs.toggle');

    Route::get('/patient-speaks', [PatientSpeakController::class, 'index'])->name('patient-speaks.index');
    Route::post('/patient-speaks', [PatientSpeakController::class, 'store'])->name('patient-speaks.store');
    Route::put('/patient-speaks/{patientSpeak}', [PatientSpeakController::class, 'update'])->name('patient-speaks.update');
    Route::patch('/patient-speaks/{patientSpeak}/toggle', [PatientSpeakController::class, 'toggle'])->name('patient-speaks.toggle');
    Route::delete('/patient-speaks/{patientSpeak}', [PatientSpeakController::class, 'destroy'])->name('patient-speaks.destroy');

    Route::get('/doctors', [DoctorController::class, 'index'])->name('doctors.index');
    Route::post('/doctors', [DoctorController::class, 'store'])->name('doctors.store');
    Route::put('/doctors/{doctor}', [DoctorController::class, 'update'])->name('doctors.update');
    Route::patch('/doctors/{doctor}/toggle', [DoctorController::class, 'toggle'])->name('doctors.toggle');
    Route::delete('/doctors/{doctor}', [DoctorController::class, 'destroy'])->name('doctors.destroy');

    Route::get('/inquiries', [InquiryController::class, 'index'])->name('inquiries.index');
    Route::patch('/inquiries/{inquiry}/toggle', [InquiryController::class, 'markRead'])->name('inquiries.toggle');
    Route::delete('/inquiries/{inquiry}', [InquiryController::class, 'destroy'])->name('inquiries.destroy');
});

// Dynamic SEO Sitemap
Route::get('/sitemap.xml', [FrontendController::class, 'sitemap'])->name('sitemap');

// Form / Appointment Endpoints (matches developer/js/sendmails.js)
Route::post('/WebService.asmx/BookAppontment', [FrontendController::class, 'bookAppointment']);
Route::post('/WebService.asmx/SendQuickContact', [FrontendController::class, 'quickContact']);
Route::post('/book-appointment', [FrontendController::class, 'bookAppointment'])->name('appointment.book');
Route::post('/quick-contact', [FrontendController::class, 'quickContact'])->name('contact.send');

// Frontend Routes (100% SEO & URL parity)
Route::get('/', [FrontendController::class, 'home'])->name('home');
Route::get('/blog', [FrontendController::class, 'blogIndex'])->name('blog.index');
Route::get('/thanks', [FrontendController::class, 'thanks'])->name('thanks');
Route::get('/{slug}', [FrontendController::class, 'show'])
    ->where('slug', '[a-zA-Z0-9_\-\.]+')
    ->name('page.show');
