<?php

use App\DataTables\HospitalDataTable;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\Backend\BlogcategoryController;
use App\Http\Controllers\Backend\BlogController;
use App\Http\Controllers\Backend\BlogtagController;
use App\Http\Controllers\Backend\BranchController;
use App\Http\Controllers\Backend\DoctorController;
use App\Http\Controllers\Backend\DoctorEducationController;
use App\Http\Controllers\Backend\DoctorVideoController;
use App\Http\Controllers\Backend\DoctorWorkExperienceController;
use App\Http\Controllers\Backend\FacilityController;
use App\Http\Controllers\Backend\HospitalController;
use App\Http\Controllers\Backend\HospitalVideoController;
use App\Http\Controllers\Backend\ImagePresetsController;
use App\Http\Controllers\Backend\LocationController;
use App\Http\Controllers\Backend\MegaMenuController;
use App\Http\Controllers\Backend\MenuController;
use App\Http\Controllers\Backend\MenugroupController;
use App\Http\Controllers\Backend\ModuleController;
use App\Http\Controllers\Backend\PageController;
use App\Http\Controllers\Backend\RoleController;
use App\Http\Controllers\Backend\ServiceController;
use App\Http\Controllers\Backend\SettingController;
use App\Http\Controllers\Backend\SpecialtyController;
use App\Http\Controllers\Backend\UserRoleController;
use App\Http\Controllers\Backend\VideoController;
use App\Http\Middleware\RedirectIfAuthenticated;
use Illuminate\Support\Facades\Route;

// Admin Group Middleware
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    // Admin Dashboard All Routes
    Route::controller(AdminController::class)->group(function () {
        Route::get('/dashboard', 'AdminDashboard')->name('admin.dashboard');
        // Admin User All Route
        Route::get('/all/admin', 'AllAdmin')->middleware('can:all.admin')->name('all.admin');
        Route::get('/user/ajax_load', 'Ajax_Load')->middleware('can:all.admin')->name('users.ajax_load');
       // Route::get('/all/users', 'AllUsers')->middleware('can:all.user')->name('all.users');
        Route::get('/add/admin', 'AddAdmin')->middleware('can:admin.create')->name('add.admin');
        Route::post('/store/admin', 'StoreAdmin')->middleware('can:admin.store')->name('store.admin');
        Route::get('/edit/admin/{id}', 'EditAdmin')->middleware('can:admin.edit')->name('edit.admin');
        Route::put('/update/admin/{id}', 'UpdateAdmin')->middleware('can:admin.update')->name('update.admin');
        Route::post('/delete/admin', 'DeleteAdmin')->middleware('can:admin.delete')->name('delete.admin');
    });
    // Menu All Routes
    Route::resource('menugroup', MenugroupController::class)->middleware('can:menugroup.index, menugroup.create, menugroup.update');
    Route::post('/menugroup/delete', [MenugroupController::class, 'Delete'])->middleware('can:menugroup.delete')->name('menugroup.delete');
    // Menu All Routes
    Route::resource('menus', MenuController::class)->middleware('can:menus.index, menus.create, menus.update');
    Route::post('/menus/status', [MenuController::class, 'StatusUpdate'])->middleware('can:menus.status')->name('menus.status');
    Route::post('/menus/delete', [MenuController::class, 'Delete'])->middleware('can:menus.delete')->name('menus.delete');

    // Mega Menu All Routes
    Route::resource('megamenu', MegaMenuController::class)->middleware('can:megamenu.index, megamenu.create, megamenu.update');
    Route::post('/megamenu/status', [MegaMenuController::class, 'StatusUpdate'])->middleware('can:megamenu.status')->name('megamenu.status');
    Route::post('/megamenu/delete', [MegaMenuController::class, 'Delete'])->middleware('can:megamenu.delete')->name('megamenu.delete');

    // Pages All Routes
    Route::resource('pages', PageController::class)->middleware('can:pages.index, pages.create, pages.update');
    Route::post('/pages/status', [PageController::class, 'StatusUpdate'])->middleware('can:pages.status')->name('pages.status');
    Route::post('/pages/delete', [PageController::class, 'DeletewithImage'])->middleware('can:pages.delete')->name('pages.delete');

    // Locations All Routes
    Route::resource('locations', LocationController::class)->middleware('can:locations.index, locations.create, locations.update');
    Route::post('/locations/status', [LocationController::class, 'StatusUpdate'])->middleware('can:locations.status')->name('locations.status');
    Route::post('/locations/delete', [LocationController::class, 'Delete'])->middleware('can:locations.delete')->name('locations.delete');

    // Videos All Routes
    Route::resource('videos', VideoController::class)->middleware('can:video.index, video.create, videos.update');
    Route::post('/videos/status', [VideoController::class, 'StatusUpdate'])->middleware('can:video.status')->name('video.status');
    Route::post('/videos/delete', [VideoController::class, 'Delete'])->middleware('can:video.delete')->name('video.delete');

    // Branchs All Routes
    Route::resource('branchs', BranchController::class)->middleware('can:branch.index, branch.create, branch.update');
    Route::post('/branchs/status', [BranchController::class, 'StatusUpdate'])->middleware('can:branch.status')->name('branch.status');
    Route::post('/branchs/delete', [BranchController::class, 'Delete'])->middleware('can:branch.delete')->name('branch.delete');

    // Facilities All Routes
    Route::resource('facility', FacilityController::class)->middleware('can:facility.index, facility.create, facility.update');
    Route::post('/facility/status', [FacilityController::class, 'StatusUpdate'])->middleware('can:facility.status')->name('facility.status');
    Route::post('/facility/delete', [FacilityController::class, 'DeletewithImage'])->middleware('can:facility.delete')->name('facility.delete');

    // Specialty All Routes
    Route::resource('specialty', SpecialtyController::class)->middleware('can:specialties.index, specialties.create, specialties.update');
    Route::post('/specialty/status', [SpecialtyController::class, 'StatusUpdate'])->middleware('can:specialties.status')->name('specialty.status');
    Route::post('/specialty/delete', [SpecialtyController::class, 'Delete'])->middleware('can:specialties.delete')->name('specialty.delete');

    // Doctors All Routes
    Route::resource('doctors', DoctorController::class)->middleware('can:doctors.index, doctors.create, doctors.update');
    Route::post('/doctors/status', [DoctorController::class, 'StatusUpdate'])->middleware('can:doctors.status')->name('doctors.status');
    Route::post('/doctors/delete', [DoctorController::class, 'DeletewithImage'])->middleware('can:doctors.delete')->name('doctors.delete');

    // Doctor-wise Education All Routes
    Route::resource('doctors.educations', DoctorEducationController::class)
        ->except(['show'])
        ->parameters(['educations' => 'education'])
        ->middleware('can:doctors.index, doctoreducations.create, doctoreducations.update');
    Route::post('doctors/{doctor}/educations/status', [DoctorEducationController::class, 'StatusUpdate'])->middleware('can:doctoreducations.status')->name('doctors.educations.status');
    Route::post('doctors/{doctor}/educations/delete', [DoctorEducationController::class, 'Delete'])->middleware('can:doctoreducations.delete')->name('doctors.educations.delete');

    // Doctor-wise Videos All Routes
    Route::resource('doctors.videos', DoctorVideoController::class)
        ->except(['show'])
        ->parameters(['videos' => 'video'])
        ->middleware('can:doctors.index, video.create, video.update');
    Route::post('doctors/{doctor}/videos/status', [DoctorVideoController::class, 'StatusUpdate'])->middleware('can:video.status')->name('doctors.videos.status');
    Route::post('doctors/{doctor}/videos/delete', [DoctorVideoController::class, 'Delete'])->middleware('can:video.delete')->name('doctors.videos.delete');

    // Doctor-wise Work Experience All Routes
    Route::resource('doctors.work-experiences', DoctorWorkExperienceController::class)
        ->except(['show'])
        ->parameters(['work-experiences' => 'workExperience'])
        ->middleware('can:doctors.index, doctoreducations.create, doctoreducations.update');
    Route::post('doctors/{doctor}/work-experiences/status', [DoctorWorkExperienceController::class, 'StatusUpdate'])->middleware('can:doctoreducations.status')->name('doctors.work-experiences.status');
    Route::post('doctors/{doctor}/work-experiences/delete', [DoctorWorkExperienceController::class, 'Delete'])->middleware('can:doctoreducations.delete')->name('doctors.work-experiences.delete');

    // Hospital All Routes
    Route::resource('hospitals', HospitalController::class)
        ->except(['index'])
        ->middleware('can:hospitals.create,hospitals.update,hospitals.destroy');
    // Custom DataTable route for index
    Route::get('/hospitals', function (HospitalDataTable $dataTable) {
        return $dataTable->render('backend.hospital.index');
    })->name('hospitals.index')
        ->middleware('can:hospitals.index');
    Route::post('/hospitals/status', [HospitalController::class, 'StatusUpdate'])->middleware('can:hospitals.status')->name('hospitals.status');
    Route::post('/hospitals/delete', [HospitalController::class, 'Delete'])->middleware('can:hospitals.delete')->name('hospitals.delete');

    // Hospital-wise Videos All Routes
    Route::resource('hospitals.videos', HospitalVideoController::class)
        ->except(['show'])
        ->parameters(['videos' => 'video'])
        ->middleware('can:hospitals.index, video.create, video.update');
    Route::post('hospitals/{hospital}/videos/status', [HospitalVideoController::class, 'StatusUpdate'])->middleware('can:video.status')->name('hospitals.videos.status');
    Route::post('hospitals/{hospital}/videos/delete', [HospitalVideoController::class, 'Delete'])->middleware('can:video.delete')->name('hospitals.videos.delete');

    // Services All Routes
    Route::resource('services', ServiceController::class)->middleware('can:services.index, services.create, services.update');
    Route::post('/services/status', [ServiceController::class, 'StatusUpdate'])->middleware('can:services.status')->name('services.status');
    Route::post('/services/delete', [ServiceController::class, 'Delete'])->middleware('can:services.delete')->name('services.delete');

    // Module All Routes
    Route::resource('modules', ModuleController::class)->middleware('can:module.index, module.create, module.update');
    Route::post('/modules/status', [ModuleController::class, 'StatusUpdate'])->middleware('can:module.status')->name('modules.status');
    Route::post('/modules/delete', [ModuleController::class, 'DeletewithImage'])->middleware('can:module.delete')->name('modules.delete');

    // Blog All Routes
    Route::resource('blog', BlogController::class)->middleware('can:blog.index, blog.create, blog.update');
    Route::post('/blog/status', [BlogController::class, 'StatusUpdate'])->middleware('can:blog.status')->name('blog.status');
    Route::post('/blog/delete', [BlogController::class, 'BlogDelete'])->middleware('can:blog.delete')->name('blog.delete');

    // Blog Categories All Routes
    Route::resource('post/blogcategory', BlogcategoryController::class)->middleware('can:blogcategory.index, blogcategory.create, blogcategory.update');
    Route::post('/blogcategory/status', [BlogcategoryController::class, 'StatusUpdate'])->middleware('can:blogcategory.status')->name('blogcategory.status');
    Route::post('post/blogcategory/delete', [BlogcategoryController::class, 'Delete'])->middleware('can:blogcategory.delete')->name('blogcategory.delete');
    Route::resource('post/tag', BlogtagController::class)->middleware('can:tag.index, tag.create, tag.update');
    Route::post('post/tag/status', [BlogtagController::class, 'StatusUpdate'])->name('tag.status');
    Route::post('post/tag/delete', [BlogtagController::class, 'Delete'])->middleware('can:tag.delete')->name('tag.delete');

    // Image Preset All Routes
    Route::resource('image_preset', ImagePresetsController::class)->middleware('can:image_preset.index, image_preset.create, image_preset.update');
    Route::post('/image_preset/status', [ImagePresetsController::class, 'StatusUpdate'])->middleware('can:image_preset.status')->name('image_preset.status');
    Route::post('/image_preset/delete', [ImagePresetsController::class, 'Delete'])->middleware('can:image_preset.delete')->name('image_preset.delete');

    // SMTP and Site Setting  All Route
    Route::controller(SettingController::class)->group(function () {
        Route::get('/site/setting', 'SiteSetting')->middleware('can:site.setting')->name('site.setting');
        Route::patch('/update/site/setting/{id}', 'UpdateSiteSetting')->name('update.site.setting');
        Route::get('/smtp/setting', 'SmtpSetting')->middleware('can:smtp.setting')->name('smtp.setting');
        Route::patch('/update/smpt/setting/{id}', 'UpdateSmtpSetting')->name('update.smpt.setting');
    });
    // Permission All Route
    Route::resource('permission', RoleController::class)->middleware('can:permission.index, permission.create, permission.update');
    Route::post('/permission/delete', [RoleController::class, 'Delete'])->middleware('permission.delete')->name('permission.delete');

    Route::resource('roles', UserRoleController::class)->middleware('can:role.index, role.create, role.update');
    Route::post('/roles/delete', [UserRoleController::class, 'Delete'])->middleware('can:role.delete')->name('roles.delete');

    Route::controller(RoleController::class)->group(function () {
        Route::get('/import/permission/ajax_load', 'Ajax_Data')->name('permission.ajax_load');
        Route::get('/import/permission', 'ImportPermission')->name('import.permission');
        Route::get('/export', 'Export')->name('export');
        Route::post('/import', 'Import')->name('import');
        Route::get('/add/roles/permission', 'AddRolesPermission')->middleware('can:role.create')->name('add.roles.permission');
        Route::post('/role/permission/store', 'RolePermissionStore')->middleware('can:role.create')->name('role.permission.store');
        Route::get('/all/roles/permission', 'AllRolesPermission')->middleware('can:role.index')->name('all.roles.permission');
        Route::get('/admin/edit/roles/{id}', 'AdminEditRoles')->middleware('can:role.edit')->name('admin.edit.roles');
        Route::patch('/admin/roles/update/{id}', 'AdminRolesUpdate')->middleware('can:role.edit')->name('admin.roles.update');
        Route::post('/admin/delete', 'AdminDeleteRoles')->middleware('can:role.delete')->name('admin.delete.roles');
    });
    // Route::controller(UserController::class)->group(function () {
    //     // User All Routes
    //     Route::get('/users', 'AllUsers')->name('admin.users');
    //     Route::get('/users/add', 'UserAdd')->name('admin.user_add');
    //     Route::post('/users/store', 'UserStore')->name('admin.user_store');
    //     Route::get('/users/edit/{id}', 'UserEdit')->name('admin.user_edit');
    //     Route::put('/users/update', 'UserUpdate')->name('admin.user_update');
    //     Route::put('/users/status', 'UserStatusUpdate')->name('admin.user_status');
    //     Route::delete('/users/delete/{id}', 'UserDelete')->name('admin.user_delete');
    // });
});

// Admin Group Middleware
Route::middleware(['auth'])->prefix('admin')->group(function () {

    Route::get('verify-email', EmailVerificationPromptController::class)
        ->name('verification.notice');

    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
        ->name('password.confirm');

    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

    Route::put('password', [PasswordController::class, 'update'])->name('password.update');
});
Route::get('/admin/login', [AdminController::class, 'AdminLogin'])->name('login')->middleware(RedirectIfAuthenticated::class);
Route::post('admin/login', [AuthenticatedSessionController::class, 'store']);
Route::get('/admin/logout', [AdminController::class, 'AdminLogout'])->name('admin.logout');
// End Group Admin Middleware

Route::resource('facilities', FacilityController::class);

Route::resource('videos', VideoController::class);

Route::resource('branches', BranchController::class);
