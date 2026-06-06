<?php

use App\Http\Controllers\Admin\AboutUsController;
use App\Http\Controllers\Admin\AcademyRuleController;
use App\Http\Controllers\Admin\AdmissionMenuController;
use App\Http\Controllers\Admin\BestStudentController;
use App\Http\Controllers\Admin\ContectUsController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\NoticeBoardController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\DownloadMediaController;
use App\Http\Controllers\Admin\DeskMsgController;
use App\Http\Controllers\Admin\FacultyController;
use App\Http\Controllers\Admin\FectController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\GalleryImageController;
use App\Http\Controllers\Admin\GeneralSettingController;
use App\Http\Controllers\Admin\HomePageIntroController;
use App\Http\Controllers\Admin\ImageSliderController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\TestminialController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\StudentRegistrationController;
use App\Http\Controllers\WebsiteController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('storage-link', function () {
    Artisan::call('storage:link');
    echo "success";
});
Route::get('migrate', function () {
    Artisan::call('migrate:fresh --seed');
    echo "success";
});


Route::get('/', [WebsiteController::class, 'index'])->name('index');

Route::get('/about-us', [WebsiteController::class, 'about'])->name('about');
Route::get('/academy-rules', [WebsiteController::class, 'academy_rule'])->name('academy-rules');
Route::get('/academy-calender', [WebsiteController::class, 'academyCalender'])->name('academy-calender');
Route::get('/academy-tour', [WebsiteController::class, 'academyTour'])->name('academy-tour');

Route::get('/admission-process', [WebsiteController::class, 'admissionProcess'])->name('admission-process');
Route::get('/fee-structure', [WebsiteController::class, 'feeStructure'])->name('fee-structure');
Route::get('/student-instruction', [WebsiteController::class, 'studentInstruction'])->name('student-instruction');


Route::get('/contect', [WebsiteController::class, 'contectUs'])->name('contect');
Route::post('/contect', [WebsiteController::class, 'contectUsStore'])->name('contect');

Route::get('/desk/{desk:slug}/messege', [WebsiteController::class, 'desk'])->name('desk');

Route::get('/events', [WebsiteController::class, 'events'])->name('events');
Route::get('/events/{event:slug}', [WebsiteController::class, 'eventsShow'])->name('events.show');

Route::get('/faculty', [WebsiteController::class, 'faculty'])->name('faculty');
Route::get('/faculty/{faculty}', [WebsiteController::class, 'facultyShow'])->name('faculty.show');


Route::get('/gallery/{gallery:slug}', [WebsiteController::class, 'gallery'])->name('gallery.show');

Route::get('/notice-board', [WebsiteController::class, 'noticeBoard'])->name('notice-board');
Route::get('/notice-board/{notice:slug}', [WebsiteController::class, 'noticeBoardShow'])->name('notice-board.show');

Route::get('admission/registration', [WebsiteController::class, 'registrationCreate'])->name('admission.registration');
Route::post('admission/registration', [WebsiteController::class, 'registrationStore'])->name('admission.registration');
Route::get('admission/registration/pay', [WebsiteController::class, 'pay'])->name('admission.registration.pay');




Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => ['auth']], function () {

    Route::view('/', 'dashboard')->name('dashboard');
    Route::view('/dashboard', 'dashboard')->name('dashboard');

    // route for about us 
    Route::get('/about-us', [AboutUsController::class, "edit"])->name('about-us.edit');
    Route::put('/about-us', [AboutUsController::class, "update"])->name('about-us.edit');

    // route for academy rule
    Route::get('/academy-rules/edit', [AcademyRuleController::class, 'edit'])->name('academy-rule.edit');
    Route::put('/academy-rules/edit', [AcademyRuleController::class, 'update'])->name('academy-rule.edit');

    // route for best student
    Route::resource('/best-student', BestStudentController::class);

    // route for contact us query
    Route::get('query', [ContectUsController::class, 'index'])->name('query');
    Route::get('query/{query}', [ContectUsController::class, 'show'])->name('query.show');

    // route for best desk msg
    Route::resource('/desk', DeskMsgController::class);

    // route for event
    Route::put('/event/restore', [EventController::class, 'restore'])->name('event.restore');
    Route::delete('/event/{event}/media', [EventController::class, 'destroy_media'])->name('event.destroy.media');
    Route::resource('/event', EventController::class);

    // route for fect
    Route::resource('/fects', FectController::class);

    // route for fect
    Route::resource('/faculty', FacultyController::class);

    // route for gallery
    Route::resource('/gallery', GalleryController::class);
    Route::resource('/gallery-images', GalleryImageController::class);

    // route for admission menus
    Route::get('/admission/process', [AdmissionMenuController::class, 'editAdmissionProcessSection'])->name('admission.process.edit');
    Route::put('/admission/process', [AdmissionMenuController::class, 'updateAdmissionProcessSection'])->name('admission.process.edit');
    Route::get('/admission/student-instruction', [AdmissionMenuController::class, 'editStudentInstructionSection'])->name('admission.instruction.edit');
    Route::put('/admission/student-instruction', [AdmissionMenuController::class, 'updateStudentInstructionSection'])->name('admission.instruction.edit');

    // route for general setting
    Route::resource('/general-setting', GeneralSettingController::class);

    // route for homepage
    Route::get('/homepage-intro', [HomePageIntroController::class, "edit"])->name('homepage-intro.edit');
    Route::put('/homepage-intro', [HomePageIntroController::class, "update"])->name('homepage-intro.edit');

    // route for image slider
    Route::post('/image-slider/update-order', [ImageSliderController::class, 'updateOrder'])->name('image-slider.update-order');
    Route::resource('/image-slider', ImageSliderController::class);

    // media route
    Route::get('/media/{mediaItem}/downloads', [DownloadMediaController::class, '__invoke'])->name('media.download');

    // route for notice
    Route::resource('/notice', NoticeBoardController::class);

    Route::get('setting', [SettingController::class, 'edit'])->name('setting.edit');
    Route::put('setting', [SettingController::class, 'update'])->name('setting.update');

    #route for student registration 
    Route::resource('/registration', StudentRegistrationController::class);

    // route for permission,role and user
    Route::resource('/roles', RoleController::class);
    Route::resource('/permission', PermissionController::class)->only(['index']);

    // route for testmonial
    Route::resource('/testmonial', TestminialController::class);

    // route for user
    Route::put('/user/restore', [UserController::class, 'restore'])->name('user.restore');
    Route::resource('/user', UserController::class);
});



Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => ['auth']], function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
