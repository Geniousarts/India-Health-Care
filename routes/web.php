<?php

use App\Http\Controllers\CodeGeneratorController;
use App\Http\Controllers\Frontend\AppointmentController;
use App\Http\Controllers\Frontend\FrontendController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Frontend Routes
Route::get('/', [FrontendController::class, 'index'])->name('home');
Route::get('/page/{slug}', [FrontendController::class, 'pages']);
Route::get('/hospitals', [FrontendController::class, 'hospitals'])->name('front.hospitals.index');
Route::get('/hospitals/{slug}', [FrontendController::class, 'hospitalShow'])->name('front.hospitals.show');
Route::post('/enquiry', [FrontendController::class, 'enquirysend'])->name('front.enquiry.send');

Route::get('/doctors', [FrontendController::class, 'doctors'])->name('front.doctors.index');
Route::get('/doctors/specialty/{slug}', [FrontendController::class, 'doctorsBySpecialty'])->name('front.doctors.specialty');
Route::get('/doctors/{slug}', [FrontendController::class, 'doctorShow'])->name('front.doctors.show');
Route::get('/services', [FrontendController::class, 'services'])->name('front.services.index');
Route::get('/locations', [FrontendController::class, 'locations'])->name('front.locations.index');

// Blog Routes
Route::get('/blog', [FrontendController::class, 'blogs'])->name('blogs.index');
Route::get('/blog/{slug}', [FrontendController::class, 'blogShow'])->name('blogs.show');

// Specialties & Contact Routes
Route::get('/specialties', [FrontendController::class, 'specialties'])->name('front.specialties');
Route::get('/contact-us', [FrontendController::class, 'contact'])->name('front.contact');
Route::post('/contact', [FrontendController::class, 'contactsend'])->name('front.contact.send');

// Search Route
Route::get('/search', [FrontendController::class, 'search'])->name('search');

// Appointment Routes
Route::get('/book/{slug}', [AppointmentController::class, 'create'])->name('appointments.create');
Route::post('/book', [AppointmentController::class, 'store'])->name('appointments.store');
Route::get('/appointment/success/{id}', [AppointmentController::class, 'success'])->name('appointments.success');

// Thankyou Routes
Route::get('/thankyou', [FrontendController::class, 'thankyou'])->name('front.thankyou');
// // Code Generator Routes
// Route::get('/code-generator', [CodeGeneratorController::class, 'showForm'])->name('code-generator.show');
// Route::post('/code-generator', [CodeGeneratorController::class, 'generate'])->name('code-generator.generate');

Route::get('/sitemap.xml', [SitemapController::class, 'index']);
Route::get('/sitemap_doctor.xml', [SitemapController::class, 'doctorIndex']);
Route::get('/sitemap_hospital.xml', [SitemapController::class, 'hospitalIndex']);
Route::get('/sitemap_specialty.xml', [SitemapController::class, 'specialtyIndex']);
Route::get('/sitemap_blog.xml', [SitemapController::class, 'blogIndex']);

// Route::get('/test', function () {
//     $data = DB::select('DESCRIBE site_settings');
//   // $data =DB::statement('alter table site_settings add body_script varchar(100) after script');
//    // dd($data);
//    $columns = collect($data)->pluck('Field')->toArray();
//    dd($columns);
// });

require __DIR__.'/admin.php';

// require __DIR__ . '/auth.php';
