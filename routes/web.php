<?php

use App\Http\Controllers\Admin\AboutUsController;
use App\Http\Controllers\Admin\AcademyMenuController;
use App\Http\Controllers\Admin\AdmissionMenuController;
use App\Http\Controllers\Admin\BestStudentController;
use App\Http\Controllers\Admin\ContectUsController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\NoticeBoardController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\DownloadMediaController;
use App\Http\Controllers\Admin\FactController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\GalleryImageController;
use App\Http\Controllers\Admin\GeneralSettingController;
use App\Http\Controllers\Admin\HomePageIntroController;
use App\Http\Controllers\Admin\ImageSliderController;
use App\Http\Controllers\Admin\MandatoryDisclouserController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SiteHighlightController;
use App\Http\Controllers\Admin\AdministrationController;
use App\Http\Controllers\Admin\TestimonialController;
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


Route::get('/', [WebsiteController::class, 'index'])->name('index');

Route::get('/about-us', [WebsiteController::class, 'about'])->name('about');
Route::get('/chairman-desk', [WebsiteController::class, 'chairmanDesk'])->name('chairman-desk');
Route::get('/director-desk', [WebsiteController::class, 'directorDesk'])->name('director-desk');
Route::get('/principal-desk', [WebsiteController::class, 'principalDesk'])->name('principal-desk');

Route::get('/academy-rules', [WebsiteController::class, 'academy_rule'])->name('academy-rules');
Route::get('/academy-calender', [WebsiteController::class, 'academyCalender'])->name('academy-calender');
Route::get('/faculty', [WebsiteController::class, 'faculty'])->name('faculty');
Route::get('/facility', [WebsiteController::class, 'facility'])->name('facility');

Route::get('/admission-process', [WebsiteController::class, 'admissionProcess'])->name('admission-process');
Route::get('/fee-structure', [WebsiteController::class, 'feeStructure'])->name('fee-structure');
Route::get('/student-instruction', [WebsiteController::class, 'studentInstruction'])->name('student-instruction');


Route::get('/contact', [WebsiteController::class, 'contactUs'])->name('contact');
Route::post('/contact', [WebsiteController::class, 'contactUsStore'])->name('contact');

Route::get('/events', [WebsiteController::class, 'events'])->name('events');
Route::get('/events/{event:slug}', [WebsiteController::class, 'eventsShow'])->name('events.show');


Route::get('/gallery/{gallery:slug}', [WebsiteController::class, 'gallery'])->name('gallery.show');

Route::get('/notice-board', [WebsiteController::class, 'noticeBoard'])->name('notice-board');
Route::get('/notice-board/{notice:slug}', [WebsiteController::class, 'noticeBoardShow'])->name('notice-board.show');

Route::get('/mandatory-disclosures', [WebsiteController::class, 'mandatoryDisclosures'])->name('mandatory-disclosures');
Route::get('/mandatory-disclosures/{disclosure:name}', [WebsiteController::class, 'mandatoryDisclosuresShow'])->name('mandatory-disclosures.show');

Route::get('admission/registration', [WebsiteController::class, 'registrationCreate'])->name('admission.registration');
Route::post('admission/registration', [WebsiteController::class, 'registrationStore'])->name('admission.registration');
Route::get('admission/registration/pay', [WebsiteController::class, 'pay'])->name('admission.registration.pay');




Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => ['auth']], function () {

    Route::view('/', 'dashboard')->name('dashboard');
    Route::view('/dashboard', 'dashboard')->name('dashboard');

    // route for about us 
    Route::get('/about-us', [AboutUsController::class, "edit"])->name('about-us.edit');
    Route::put('/about-us', [AboutUsController::class, "update"])->name('about-us.edit');

    // route for academy menus (calendar, faculty, rules, facility)
    Route::get('/academy/calendar', [AcademyMenuController::class, 'editAcademyCalendarSection'])->name('academy.calendar.edit');
    Route::put('/academy/calendar', [AcademyMenuController::class, 'updateAcademyCalendarSection'])->name('academy.calendar.edit');
    Route::get('/academy/faculty', [AcademyMenuController::class, 'editFacultySection'])->name('academy.faculty.edit');
    Route::put('/academy/faculty', [AcademyMenuController::class, 'updateFacultySection'])->name('academy.faculty.edit');
    Route::get('/academy/rule', [AcademyMenuController::class, 'editAcademyRuleSection'])->name('academy.rule.edit');
    Route::put('/academy/rule', [AcademyMenuController::class, 'updateAcademyRuleSection'])->name('academy.rule.edit');
    Route::get('/academy/facility', [AcademyMenuController::class, 'editFacilitySection'])->name('academy.facility.edit');
    Route::put('/academy/facility', [AcademyMenuController::class, 'updateFacilitySection'])->name('academy.facility.edit');

    // route for best student
    Route::resource('/best-student', BestStudentController::class);

    // route for contact us query
    Route::get('query', [ContectUsController::class, 'index'])->name('query');
    Route::get('query/{query}', [ContectUsController::class, 'show'])->name('query.show');

    // route for event
    Route::put('/event/restore', [EventController::class, 'restore'])->name('event.restore');
    Route::delete('/event/{event}/media', [EventController::class, 'destroy_media'])->name('event.destroy.media');
    Route::resource('/event', EventController::class);

    // route for fact
    Route::resource('/facts', FactController::class);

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

    // route for site highlights (why choose us / mission / vision)
    Route::get('/site-highlights', [SiteHighlightController::class, 'edit'])->name('site-highlights.edit');
    Route::put('/site-highlights', [SiteHighlightController::class, 'update'])->name('site-highlights.edit');

    // route for image slider
    Route::post('/image-slider/update-order', [ImageSliderController::class, 'updateOrder'])->name('image-slider.update-order');
    Route::resource('/image-slider', ImageSliderController::class);

    // media route
    Route::get('/media/{mediaItem}/downloads', [DownloadMediaController::class, '__invoke'])->name('media.download');

    // route for notice
    Route::resource('/notice', NoticeBoardController::class);

    // route for mandatory disclosures
    Route::resource('/mandatory-disclosures', MandatoryDisclouserController::class);

    Route::get('setting', [SettingController::class, 'edit'])->name('setting.edit');
    Route::put('setting', [SettingController::class, 'update'])->name('setting.update');

    #route for student registration 
    Route::resource('/registration', StudentRegistrationController::class);

    // route for permission,role and user
    Route::resource('/roles', RoleController::class);
    Route::resource('/permission', PermissionController::class)->only(['index']);

    // route for administration
    Route::get('/administration/chairman', [AdministrationController::class, 'editChairman'])->name('administration.chairman.edit');
    Route::put('/administration/chairman', [AdministrationController::class, 'updateChairman'])->name('administration.chairman.edit');
    Route::get('/administration/director', [AdministrationController::class, 'editDirector'])->name('administration.director.edit');
    Route::put('/administration/director', [AdministrationController::class, 'updateDirector'])->name('administration.director.edit');
    Route::get('/administration/principal', [AdministrationController::class, 'editPrincipal'])->name('administration.principal.edit');
    Route::put('/administration/principal', [AdministrationController::class, 'updatePrincipal'])->name('administration.principal.edit');

    // route for testimonial
    Route::resource('/testimonial', TestimonialController::class);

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
