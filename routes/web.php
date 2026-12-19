<?php

use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\ProfileController;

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
Route::get('/clear-cache', function () {
    try {
        Artisan::call('cache:clear');
        Artisan::call('route:clear');
        Artisan::call('config:clear');
        Artisan::call('view:clear');
        Artisan::call('clear-compiled');
        return 'Cache cleared successfully!';
    } catch (\Exception $e) {
        return 'Error: ' . $e->getMessage();
    }
});

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('getMail', 'EmailController@mail');



Route::get('/cong', function () {return view('frontend/congratulations');});
Route::get('/register2025', 'FrontController@forefront');
//Route::get('/register2025', 'FrontController@front2024');
Route::post('pre_register', 'FrontController@pre_register2024')->name('pre_register');

Route::get('registerold', function () {
    return view('frontend/index');
});

Route::get('congrats', function () {
    return view('congrats');
});

Route::get('/exhibition2026', function () {
    return view('frontend/exhibition2026');
});

Route::get('/banker', 'FrontController@bank');

Auth::routes();

Route::get('/home', 'HomeController@index')->name('home');
Route::get('/email', 'HomeController@email')->name('email');

Route::get('/create-symlink', function () {
    symlink(storage_path('public/storage'), public_path('storage'));
    echo "Symlink Created. Thanks";
});



Route::get('/page', function () {
    return view('layouts.page');
});
Route::get('social-share', 'SocialShareController@index');
Route::post('webhooks/stripe', 'StripePaymentController@webhook');
Route::get('stripesd', 'StripePaymentController@index');
Route::post('stripe', 'StripePaymentController@stripePost')->name('stripe.post');
Route::post('stripes', 'StripePaymentController@prestripePost')->name('stripepre');
Route::post('updateSpns', 'CodeController@updateSpns')->name('updateSpns');
Route::resource('/attendance', 'AttendanceController');

Route::get('searchscan', 'AttendanceController@storeajax')->name('scanajax');

// Route::resource('/project', 'ProjectController');
Route::resource('/profiles', 'ProfileController');
Route::resource('/attendance', 'AttendanceController');
Route::get('/general_attendance', 'AttendanceController@general');
Route::get('/plenary_attendance', 'AttendanceController@general2');
Route::get('events_attend', 'EventController@event_attend');
Route::resource('events', 'EventController');
Route::resource('code', 'CodeController');
Route::post('custom_update', 'CodeController@custom_update')->name('custom_update');
Route::get('code_others', 'CodeController@others');

Route::get('code_others2', ['uses' => 'CodeController@others2', 'as' => 'code.king']);
Route::post('privilege', 'CodeController@privilege')->name('privilege');
Route::post('codeAuth', 'CodeController@codeAuth')->name('codeAuth');
Route::post('codeAuth2', 'CodeController@codeAuth2')->name('codeAuth2');
Route::post('ngaCodeAuth', 'CodeController@ngaCodeAuth')->name('ngaCodeAuth');
Route::get('codeCheck', 'CodeController@codeCheck');
Route::get('codeCheck2', 'CodeController@codeCheck2');
Route::post('codeIn', 'CodeController@codeIn')->name('codeIn');
Route::post('ihaveacode', 'CodeController@ihaveacode')->name('ihaveacode');
Route::post('save_final', 'CodeController@save_final')->name('save_final');
Route::post('certify', 'PrintController@certify')->name('certify');
Route::post('sponsor_save', 'CodeController@sponsor_save_final')->name('sponsor_save_final');
Route::get('catalogue', 'CodeController@catalogue');
Route::post('cat', 'CodeController@catalogue_create')->name('cat');
// Route::get('/tranzaxtns', 'FinanceController@pyments');

Route::get('/project_dashboard', 'DashboardController@preindex');
Route::get('/dashboard_staff', 'DashboardController@staff');
Route::get('/realtime', 'DashboardController@realtime')->name('realtime');
// getting data for realtime view
Route::get('viplive', 'DashboardController@realtimeAjax')->name('viplive');
Route::get('vipalive', 'DashboardController@realtimeAttendance')->name('vipalive');
Route::get('realtimetable', 'DashboardController@realTimeAjaxTable')->name('realtimetable');

// Route::get('/profiles_trash', 'ProfileController@trash');
Route::POST('/getProfile', 'AttendanceController@getProfileData');
Route::get('/printBadge/{profile}', 'ProfileController@printBadge')->name('printBadge');
Route::get('/certificate/{profile}', 'ProfileController@printCertificate');
Route::get('/printBulk/{profile}', 'PrintController@printBulk');


// Route::get('/', 'SearchController@index');
Route::get('/searchs', 'SearchController@searchs');

Route::get('/eventAttend/{event}', 'EventController@eventAttend');
Route::get('onsite', 'PrintController@index');
Route::get('onsitebadge', 'PrintController@qrprintbadge');

Route::get('print/{profile}', 'PrintController@printBadge');
Route::get('settings', 'ProfileController@settings');
// Route::get('settings2', 'ProfileController@settings2');

Route::POST('followup', 'FileuploadController@invoice_verify')->name('followup.post');
Route::POST('successup', 'FileuploadController@index');
Route::post('move', 'ProfileController@move')->name('move');
Route::post('pricing', 'TransaxtnsController@price_store')->name('pricing');
Route::get('search', function () {
    return view('search');
});


//Scan to Print
Route::get('/badgescan', function () {
    return view('onsitebadge');
});

Route::group(['prefix' => 'vip', 'as' => 'vip.', 'middleware' => ['auth']], function () {
    // ── Accessible to all VIP-authenticated users ───────────────────────────
    Route::get('/', 'VipWorkflowController@dashboard')->name('index');
    Route::get('/dashboard', 'VipWorkflowController@dashboard')->name('dashboard');
    Route::get('/notifications', 'VipWorkflowController@notifications')->name('notifications');
    Route::get('/movement-timeline', 'VipWorkflowController@movementTimeline')->name('movement-timeline');

    // ── Guest management ────────────────────────────────────────────────────
    Route::get('/guests', 'VipWorkflowController@guests')->name('guests');
    Route::post('/guests', 'VipWorkflowController@storeGuest')->name('guests.store');

    // ── Hotel management (Hotel Officer, Concierge, Concierge Lead, Admin, Director) ─
    Route::get('/hotels', 'VipWorkflowController@hotels')
        ->middleware('role:Admin|Director|Hotel Officer|Concierge|Concierge Lead')
        ->name('hotels');

    // ── Flight management (Protocol Officer, Protocol Lead, Admin, Director) ──
    Route::get('/flights', 'VipWorkflowController@flights')
        ->middleware('role:Admin|Director|Protocol Officer|Protocol Lead')
        ->name('flights');

    // ── Protocol assignment (Protocol Officer, Protocol Lead, Admin, Director) ─
    Route::get('/protocol', 'VipWorkflowController@protocol')
        ->middleware('role:Admin|Director|Protocol Officer|Protocol Lead')
        ->name('protocol');

    // ── Concierge assignment (Concierge Lead, Admin, Director) ──────────────
    Route::get('/concierge', 'VipWorkflowController@concierge')
        ->middleware('role:Admin|Director|Concierge Lead')
        ->name('concierge');

    // ── Settings (Admin, Director only) ──────────────────────────────────────
    Route::get('/settings', 'VipWorkflowController@settings')
        ->middleware('role:Admin|Director')
        ->name('settings');
    Route::post('/settings', 'VipWorkflowController@updateSettings')
        ->middleware('role:Admin|Director')
        ->name('settings.update');
    Route::post('/settings/concierge-users', 'VipWorkflowController@storeConciergeUser')
        ->middleware('role:Admin|Director')
        ->name('settings.concierge-users.store');
    Route::post('/settings/team-members/{user}', 'VipWorkflowController@updateTeamMemberAccess')
        ->middleware('role:Admin|Director')
        ->name('settings.team-members.update');

    // ── Workflow detail & actions (wildcard MUST be last) ────────────────────
    Route::get('/{workflow}', 'VipWorkflowController@show')->name('show');
    Route::post('/{workflow}/guest', 'VipWorkflowController@updateGuest')->name('guest.update');
    Route::post('/{workflow}/status', 'VipWorkflowController@updateStatus')->name('status.update');
    Route::post('/{workflow}/approve', 'VipWorkflowController@approve')
        ->middleware('role:Admin|Director')
        ->name('approve');
    Route::post('/{workflow}/hotel', 'VipWorkflowController@storeHotel')
        ->middleware('role:Admin|Director|Hotel Officer|Concierge|Concierge Lead')
        ->name('hotel.store');
    Route::post('/{workflow}/flight', 'VipWorkflowController@storeFlight')
        ->middleware('role:Admin|Director|Protocol Officer|Protocol Lead')
        ->name('flight.store');
    Route::post('/{workflow}/protocol', 'VipWorkflowController@assignProtocol')
        ->middleware('role:Admin|Director|Protocol Officer|Protocol Lead')
        ->name('protocol.assign');
    Route::post('/{workflow}/concierge', 'VipWorkflowController@assignConcierge')
        ->middleware('role:Admin|Director|Concierge Lead')
        ->name('concierge.assign');
});

Route::post('certifybadge', 'PrintController@certifybadge')->name('certifybadge');

// ─── Virtual Attendance — Virtual Attendee Admin Panel ────────────────────────
Route::group(['prefix' => 'virtual-attendance', 'as' => 'va.', 'middleware' => ['auth']], function () {
    Route::get('/',           'VaDelegateController@dashboard')->name('dashboard');
    Route::get('/dashboard',  'VaDelegateController@dashboard');

    // Attendees
    Route::get('/attendees',                       'VaDelegateController@index')->name('index');
    Route::get('/attendees/add',                   'VaDelegateController@addProfiles')->name('attendees.add');
    Route::post('/attendees/add',                  'VaDelegateController@storeProfiles')->name('attendees.store');
    Route::get('/attendees/{delegate}',            'VaDelegateController@show')->name('show');
    Route::post('/attendees/{delegate}/status',    'VaDelegateController@updateStatus')->name('status');
    Route::post('/attendees/{delegate}/verify',    'VaDelegateController@verify')->name('verify');
    Route::post('/attendees/{delegate}/certificate', 'VaDelegateController@issueCertificate')->name('issue-certificate');

    // Keep old bookmarked URLs working.
    Route::redirect('/delegates', '/virtual-attendance/attendees');
    Route::get('/delegates/{delegate}', 'VaDelegateController@legacyShow');

    // Events
    Route::get('/events',              'VaDelegateController@events')->name('events');
    Route::post('/events',             'VaDelegateController@storeEvent')->name('events.store');
    Route::post('/events/{event}',     'VaDelegateController@updateEvent')->name('events.update');

    // Sessions
    Route::get('/sessions',             'VaDelegateController@sessions')->name('sessions');
    Route::post('/sessions',            'VaDelegateController@storeSession')->name('sessions.store');
    Route::post('/sessions/{session}',  'VaDelegateController@updateSession')->name('sessions.update');

    // Q&A
    Route::get('/questions',                    'VaDelegateController@questions')->name('questions');
    Route::post('/questions/{question}/answer', 'VaDelegateController@markAnswered')->name('questions.answer');

    // Polls
    Route::get('/polls',              'VaDelegateController@polls')->name('polls');
    Route::post('/polls',             'VaDelegateController@storePoll')->name('polls.store');
    Route::post('/polls/{poll}/toggle', 'VaDelegateController@togglePoll')->name('polls.toggle');

    // Certificates
    Route::get('/certificates', 'VaDelegateController@certificates')->name('certificates');

    // Settings
    Route::get('/settings', 'VaDelegateController@settings')->name('settings');
    Route::post('/settings', 'VaDelegateController@updateSettings')->name('settings.update');
});



Route::get('site-register', 'SiteAuthController@siteRegister');
Route::post('site-register', 'SiteAuthController@siteRegisterPost');



Route::post('payment', 'PayPalController@payment')->name('payment');
Route::get('cancel', 'PayPalController@cancel')->name('payment.cancel');
Route::get('payment/success', 'PayPalController@success')->name('payment.success');



// Route::delete('users/{user}', 'UserController@destroy');
//File Upload
//Route::get('/images', 'ImageController@getImages')->name('images');
//Route::post('/upload', 'ImageController@postUpload')->name('uploadfile');

//Route::get('/getexhibit/{blockid}', 'SmsController@getdata')->name('getexhibit');

// Route::resource('/space', 'SpaceController');

Route::get('attendance', ['uses' => 'AttendanceController@index', 'as' => 'attnd.index']);
Route::get('hmspr', 'AttendanceController@hmspr');
Route::get('badge_activity', ['uses' => 'BadgeController@index', 'as' => 'btch.index']);
Route::get('onsite', ['uses' => 'PrintController@index', 'as' => 'us.index']);
Route::get('bulk_print', ['uses' => 'PrintController@bulk_print', 'as' => 'bulk.print']);
Route::get('assign_event', ['uses' => 'EventController@aindex', 'as' => 'assign.index']);
Route::get('profile', ['uses' => 'ProfileController@index', 'as' => 'profile.index']);
Route::get('pregistration', ['uses' => 'ProfileController@pregistration', 'as' => 'profile.pregistration']);
Route::get('profiles_approve', ['uses' => 'ProfileController@pendingProfiles', 'as' => 'pending']);
Route::get('pdfview', array('as' => 'pdfview', 'uses' => 'AttendanceController@pdfview'));
Route::resource('exhibitions', 'ExhibitionController');
Route::get('exhibitbook/{}', 'ExhibitionController@exhibitbook');
Route::get('buyform/{}/buyform', 'ExhibitionController@buyform');
Route::get('prebuyform/{id}/', 'ExhibitionController@prebuy')->name('preform');
Route::get('updateblockform/{id}', 'ExhibitionController@updateblockform');
Route::post('/updateblocks', 'ExhibitionController@updateExhibitStore')->name('updateStoreExhibit');
Route::post('approveExhibition', 'ExhibitionController@updateApproval');
Route::post('uploadexhibition', 'ExhibitionController@updateexhibitor')->name('uploadexhibit');


Route::post('/pay', 'PaymentController@redirectToGateway')->name('pay');
Route::get('/payment/callback', 'PaymentController@handleGatewayCallback');
Route::post('/payme', 'OmnipayController@pay')->name('payme');
Route::get('success', 'OmnipayController@success');
Route::get('error', 'OmnipayController@error');



Route::post('profile_front', 'FrontController@profile_create')->name('profile_front');
Route::post('pre_reg', 'FrontController@pre_reg')->name('pre_reg');
Route::get('visitors', 'FrontController@visitors')->name('visitors');
Route::get('v_code', 'FrontController@v_code')->name('v_code');
Route::post('summary/{$summ}', 'FrontController@summary');
Route::get('register_pay', 'FrontController@pay');
Route::get('congratulations', 'FrontController@congrats');

Route::get('share', 'SocialShareController@banner');
   ///////////////////////////////////////////////////////////////////////////////////////
  //  Route::get('/', function () {return view('frontend/register2023');});            //
 //    Route::get('/', 'FrontController@forefront');                                  // 
/////////////////////////////////////////////////////////////////////////////////////// 
// Front page: the HCDC 2027 landing page (resources/views/landing.blade.php,
// assets in public/assets). The previous home view is kept for reference.
Route::view('/', 'landing');

// Public site pages built on resources/views/site/layout.blade.php.
// Speaker applications: the public form, reviewed on the host admin's Speakers page.
Route::get('/speaker-registration', [\App\Http\Controllers\SpeakerApplicationController::class, 'show'])->name('speaker.registration');
Route::post('/speaker-registration', [\App\Http\Controllers\SpeakerApplicationController::class, 'store'])->name('speaker.registration.store')->middleware('throttle:10,1');
// Exhibition page: floor plan (allocated stands come from the host admin), stand sizes and the
// stand request form. It lives at /exhibit because the legacy media bundle has a public/exhibition/
// folder (exhibitor logos), which the web server would serve instead of this route.
Route::get('/exhibit', function () {
    return view('site.exhibition', ['allocated' => \App\Support\Exhibition::publicAllocations()]);
})->name('exhibition');
// Logos and photos of claimed booths, shown on the exhibition page's floor plan.
Route::get('/exhibit/booths/{stand}/{file}', [\App\Http\Controllers\ExhibitionBoothController::class, 'media'])
    ->where(['stand' => '[A-Ba-b][0-9]{2}', 'file' => '[A-Za-z0-9._-]+'])->name('exhibition.booth.media');
// Terms and Conditions, Data Protection and Cookie policies on one page.
Route::view('/policies', 'site.policies')->name('policies');
Route::post('/exhibit/stand-request', [\App\Http\Controllers\StandRequestController::class, 'store'])->name('exhibition.request')->middleware('throttle:10,1');
// Exhibitor portal: sign in with email + access code, or claim a stand with its claim code (?tab=claim).
Route::get('/exhibitor-portal', [\App\Http\Controllers\ExhibitorPortalController::class, 'show'])->name('exhibitor.portal');
Route::middleware('throttle:30,1')->group(function () {
    Route::post('/exhibitor-portal/claim/check', [\App\Http\Controllers\ExhibitorPortalController::class, 'check'])->name('exhibitor.claim.check');
    Route::post('/exhibitor-portal/claim', [\App\Http\Controllers\ExhibitorPortalController::class, 'claim'])->name('exhibitor.claim');
    Route::post('/exhibitor-portal/login', [\App\Http\Controllers\ExhibitorPortalController::class, 'login'])->name('exhibitor.login');
});
Route::post('/exhibitor-portal/logout', [\App\Http\Controllers\ExhibitorPortalController::class, 'logout'])->name('exhibitor.logout');
// Exhibitor app (PWA) for a signed-in exhibitor: home, visitors, badge scanning, booth profile, account.
// The manifest and service worker sit under /exhibitor-portal so the worker's scope covers it all.
Route::prefix('exhibitor-portal')->name('exhibitor.app.')->group(function () {
    $c = \App\Http\Controllers\ExhibitorAppController::class;
    Route::get('/manifest.webmanifest', [$c, 'manifest'])->name('manifest');
    Route::get('/sw.js', [$c, 'worker'])->name('worker');
    Route::get('/home', [$c, 'home'])->name('home');
    Route::get('/visitors', [$c, 'visitors'])->name('visitors');
    Route::get('/visitors/export', [$c, 'export'])->name('export');
    Route::get('/visitors/{scan}', [$c, 'visitor'])->name('visitor');
    Route::post('/visitors/{scan}/note', [$c, 'note'])->name('note');
    Route::get('/visitors/{scan}/contact.vcf', [$c, 'contact'])->name('contact');
    Route::get('/scan', [$c, 'scanner'])->name('scan');
    Route::post('/scans', [$c, 'storeScan'])->name('scans.store')->middleware('throttle:120,1');
    Route::get('/booth', [$c, 'booth'])->name('booth');
    Route::get('/booth/edit', [$c, 'editBooth'])->name('booth.edit');
    Route::post('/booth', [$c, 'updateBooth'])->name('booth.update');
    Route::post('/booth/photos', [$c, 'addPhoto'])->name('booth.photos.store');
    Route::delete('/booth/photos/{index}', [$c, 'removePhoto'])->whereNumber('index')->name('booth.photos.destroy');
    Route::get('/booth/media/{file}', [$c, 'media'])->name('booth.media');
    Route::get('/account', [$c, 'account'])->name('account');
    Route::get('/install', [$c, 'install'])->name('install');
    Route::get('/session', [$c, 'session'])->name('session');
});

// Host admin: invitations and the exhibition for the conference secretariat. Same staff accounts
// as bcommz; Invitations needs the invite-manage permission, Stands and Stand requests need
// exhibition-manage, Speakers needs speaker-manage (all granted to Admin).
Route::prefix('host')->name('host.')->group(function () {
    Route::redirect('/', '/host/login');
    Route::get('/login', [\App\Http\Controllers\Host\AuthController::class, 'show'])->name('login');
    Route::post('/login', [\App\Http\Controllers\Host\AuthController::class, 'login'])->name('login.submit')->middleware('throttle:20,1');
    Route::post('/logout', [\App\Http\Controllers\Host\AuthController::class, 'logout'])->name('logout');

    Route::get('/invitations', [\App\Http\Controllers\Host\InvitationController::class, 'index'])->name('invites');
    Route::post('/invitations', [\App\Http\Controllers\Host\InvitationController::class, 'store'])->name('invites.store');
    Route::post('/invitations/{invite}/send', [\App\Http\Controllers\Host\InvitationController::class, 'send'])->name('invites.send');
    Route::post('/invitations/import/check', [\App\Http\Controllers\Host\InvitationController::class, 'check'])->name('invites.check');
    Route::post('/invitations/import', [\App\Http\Controllers\Host\InvitationController::class, 'import'])->name('invites.import');

    Route::get('/stands', [\App\Http\Controllers\Host\ExhibitionController::class, 'stands'])->name('stands');
    Route::post('/stands/{stand}/allocate', [\App\Http\Controllers\Host\ExhibitionController::class, 'allocate'])->name('stands.allocate');
    Route::post('/stands/{stand}/resend', [\App\Http\Controllers\Host\ExhibitionController::class, 'resend'])->name('stands.resend');
    Route::delete('/stands/{stand}', [\App\Http\Controllers\Host\ExhibitionController::class, 'release'])->name('stands.release');
    Route::get('/stand-requests', [\App\Http\Controllers\Host\ExhibitionController::class, 'requests'])->name('requests');

    Route::get('/speakers', [\App\Http\Controllers\Host\SpeakerController::class, 'index'])->name('speakers');
    Route::get('/speakers/export', [\App\Http\Controllers\Host\SpeakerController::class, 'export'])->name('speakers.export');
    Route::get('/speakers/{application}', [\App\Http\Controllers\Host\SpeakerController::class, 'show'])->name('speakers.show');
    Route::get('/speakers/{application}/photo', [\App\Http\Controllers\Host\SpeakerController::class, 'photo'])->name('speakers.photo');
    Route::post('/stand-requests/{standRequest}/decline', [\App\Http\Controllers\Host\ExhibitionController::class, 'decline'])->name('requests.decline');
    Route::post('/stand-requests/{standRequest}/reopen', [\App\Http\Controllers\Host\ExhibitionController::class, 'reopen'])->name('requests.reopen');
});
// Registration with the code from an invitation (/registration?code=...): confirm the prefilled
// details, then a profile is created and the confirmation email with the QR code is sent.
Route::get('/registration', [\App\Http\Controllers\RegistrationController::class, 'show'])->name('registration')->middleware('throttle:30,1');
Route::post('/registration/code', [\App\Http\Controllers\RegistrationController::class, 'check'])->name('registration.code')->middleware('throttle:10,1');
Route::post('/registration', [\App\Http\Controllers\RegistrationController::class, 'store'])->name('registration.store')->middleware('throttle:20,1');

// bcommz → Invitations: personal invitations with a registration code, printed or emailed.
// The older bulk access codes (code_others) work alongside these.
Route::middleware(['auth'])->group(function () {
    // Bulk upload: before the resource so 'import' isn't read as an invite id.
    Route::get('invites/import', [\App\Http\Controllers\InviteImportController::class, 'create'])->name('invites.import');
    Route::get('invites/import/template', [\App\Http\Controllers\InviteImportController::class, 'template'])->name('invites.import.template');
    Route::post('invites/import', [\App\Http\Controllers\InviteImportController::class, 'store'])->name('invites.import.store');
    Route::resource('invites', 'InviteController');
    Route::get('invites/{invite}/letter', [\App\Http\Controllers\InviteController::class, 'letter'])->name('invites.letter');
    Route::get('invites/{invite}/preview', [\App\Http\Controllers\InviteController::class, 'preview'])->name('invites.preview');
    Route::post('invites/{invite}/send', [\App\Http\Controllers\InviteController::class, 'send'])->name('invites.send');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/manage-landing', [\App\Http\Controllers\LandingController::class, 'index'])->name('managelanding');

    Route::post('/speaker-landing',   [\App\Http\Controllers\LandingController::class, 'speaker_landing_store'])->name('storespeaker');
    Route::put('/speaker-landing',    [\App\Http\Controllers\LandingController::class, 'speaker_landing_update'])->name('updatespeaker');
    Route::delete('/speaker-landing', [\App\Http\Controllers\LandingController::class, 'speaker_landing_delete'])->name('deletespeaker');

    Route::post('/agenda-landing',    [\App\Http\Controllers\LandingController::class, 'agenda_landing_store'])->name('storeagenda');
    Route::put('/agenda-landing',     [\App\Http\Controllers\LandingController::class, 'agenda_landing_update'])->name('updateagenda');
    Route::delete('/agenda-landing',  [\App\Http\Controllers\LandingController::class, 'agenda_landing_delete'])->name('deleteagenda');
});
Route::post('finance_prices_update/{id}', 'TransaxtnsController@price_update')->name('price.update');
Route::get('finance_prices_delete/{id}', 'TransaxtnsController@price_destroy');



Route::get('/summ', function () {return view('frontend.summary2');});
Route::get('/front', function () {return view('layouts.front');});
Route::post('confirm_exhibition', function () {return view('codes.confirm_exhibition');});
Route::get('/confirmation', function () {return view('frontend.confirmed_invoice');});
Route::get('/sam', function () {return view('layouts.sam');});
Route::post('file-upload', 'FileuploadController@fileUpload')->name('file.upload');
Route::post('file-upload', 'FileuploadController@fileUploadPost')->name('file.upload.post');

//Route::resource('fileuploads', 'FileuploadController');
//Route::get('fileuploads', 'FileuploadController')->name('fileup');
//Route::post('/upload', 'ImageController@postUpload')->name('uploadfile');

Route::get('/preupload', function () {return view('frontend.track_id');});
Route::get('exhibition_done', function () {return view('frontend.exhibitor_success');});
Route::get('/register_event', function () {return view('frontend.register');});
// Route::get('/register_event', function () {return view('frontend.vip_register');});
Route::get('/register_event', 'FrontController@vip_front');
Route::get('/delegate_register', 'FrontController@delegate_front');
// Route::get('/delegate_register', function () {return view('frontend.delegate');});
Route::get('/speaker_register', function () {return view('frontend.speaker');});
Route::get('/media_register', function () {return view('frontend.media');});
// Route::get('/register_event', 'PostController@front');
Route::get('tab', function () {return view('tab');});
Route::get('/mail', 'HomeController@mail')->name('mail');
Route::get('speakers', 'FileuploadController@speakers');

// Route::group(['middleware' => ['auth']], function () {
    Route::resource('roles', 'RoleController');
    Route::resource('users', 'UserController');
    Route::resource('products', 'ProductController');
    Route::resource('/dashboard', 'DashboardController');
    Route::get('/booth_summary', 'ExhibitionController@index');
    Route::resource('/project', 'ProjectController');
    Route::resource('/products', 'ProfileController');
    // Route::get('/temp',['uses' => 'TempprofileController@index', 'as' => 'temp.index']);
    Route::resource('/temp', 'TempprofileController');
    Route::resource('/sponsors', 'SponsorController');
    Route::resource('transactions', 'TransaxtnsController');
    Route::resource('/communicate/sms', 'SmsController');
    Route::resource('/users', 'UserController');
    Route::get('profiles_trash', ['uses' => 'ProfileController@trash', 'as' => 'trash.index']);
    Route::get('/sponsors_trash', 'SponsorController@trash');
    Route::delete('sponsors/{sponsor}', 'SponsorController@destroy');
    Route::delete('sponsorsDeleteAll', 'SponsorController@deleteAll');
    Route::get('profile_p/{id}', 'ProfileController@delete_p');
    Route::get('tprofile_p/{id}', 'ProfileController@pending_delete');
    Route::get('profiles_restore/{id}', 'ProfileController@restore');
    Route::get('profile_destroytrash/{id}', 'ProfileController@destroytrash');
    Route::resource('/bookings', 'BookingController');
    Route::get('export', 'ProfileController@export')->name('export');
    Route::get('activityexport', 'ProfileController@activityexport')->name('activityexport');
    Route::get('codesexport', 'ProfileController@codesexport')->name('codesexport');
    Route::get('financeexport', 'ProfileController@transaxtn')->name('transaxtn');
    Route::get('pexport', 'ProfileController@pendingexport')->name('pexport');
    Route::post('import', 'ProfileController@import')->name('import');
    Route::post('eimport', 'EventController@eimport')->name('eimport');
    Route::get('exportfinance', 'TransaxtnsController@export')->name('texport');
    Route::get('generate-pdf', 'PDFController@generatePDF');
    Route::get('/booking/hotel', 'BookingController@booking');
    Route::get('finance_approve', 'TransaxtnsController@approve');
    Route::get('/communicate/email', 'SmsController@email');
    Route::post('send_mail', 'SmsController@email_create')->name('send_mail');
    Route::get('finance_exchange', 'TransaxtnsController@exchange_rate');
    Route::post('finance_exchangecreate', 'TransaxtnsController@exchange_store')->name('finance_exchangecreate');
    Route::get('finance_coupon', 'TransaxtnsController@coupon');
    Route::get('finance_prices', 'TransaxtnsController@prices');
    Route::get('special_events', 'TransaxtnsController@paidevents');
    Route::post('coupons', 'TransaxtnsController@couponstore')->name('coupons');
    Route::resource('/sponsors', 'SponsorController');
    // Route::get('speakers', 'FileuploadController@speakers');
    Route::get('media', 'FileuploadController@media');

    Route::get('upload_invoice', ['uses' => 'FileuploadController@invoice', 'as' => 'upload.invoice']);
    // Route::get('upload_speaker', ['uses' => 'FileuploadController@speaker', 'as' => 'upload.speaker']);
    // Route::get('upload_media', ['uses' => 'FileuploadController@media', 'as' => 'upload.media']);
    Route::get('upload_exhibitor', ['uses' => 'FileuploadController@exhibitor', 'as' => 'upload.exhibitor']);
    Route::get('upload_others', ['uses' => 'FileuploadController@others', 'as' => 'upload.others']);
    Route::get('activity', ['uses' => 'ActivitylogController@index', 'as' => 'ative.index']);
    Route::get('sponsors', ['uses' => 'SponsorController@index', 'as' => 'spon.index']);
    Route::get('smsfetch', ['uses' => 'SmsController@get_sms', 'as' => 'smsfetch']);
    // Route::get('/communicate/email', function () {
    //     return view('communicate.email');
    // });
    Route::resource('finance_transactions', 'TransaxtnsController');
    
// });
Route::get('/dashboard_speaker', 'DashboardController@speaker');
Route::get('speaker_profiles', ['uses' => 'ProfileController@speaker', 'as' => 'spk.profile']);
Route::get('speaker_code', 'CodeController@speakercode');
Route::get('/dashboard_media', 'DashboardController@media');
Route::get('media_profiles', ['uses' => 'ProfileController@media', 'as' => 'med.profile']);
Route::get('media_uploads', ['uses' => 'FileuploadController@mediaup', 'as' => 'media.upload']);
Route::get('media_approve', ['uses' => 'FileuploadController@media2', 'as' => 'upload.media']);
Route::get('media_code', 'CodeController@mediacode');
Route::get('/dashboard_sales', 'DashboardController@sales');
Route::get('profiles_sales', ['uses' => 'ProfileController@sales', 'as' => 'sls.profile']);
Route::get('coupon', 'TransaxtnsController@coupon_sales');
Route::get('sales_code', 'CodeController@salescode');
Route::get('sponsorcode', 'CodeController@sponsorcode');
Route::get('sponsorcsales', 'CodeController@sponsorsales');
Route::get('sponsorsell', ['uses' => 'SponsorController@sales', 'as' => 'sales.spons']);
Route::get('sponsor_create', 'SponsorController@salescreate');
Route::post('store2', 'SponsorController@store2')->name('store2');
Route::get('/dashboard_account', 'DashboardController@account');
Route::get('profiles_account', ['uses' => 'ProfileController@account', 'as' => 'acct.profile']);
Route::get('confirm', ['uses' => 'TransaxtnsController@account', 'as' => 'acct.confirm']);
Route::get('confirm_temp', ['uses' => 'TempprofileController@accounts', 'as' => 'acct.temp']);
Route::get('confirmAcc/{temp}', 'TempprofileController@acctShow');
Route::get('exchange', 'TransaxtnsController@exchange_acc');
Route::post('finance_exchangecreate', 'TransaxtnsController@exchange_store')->name('finance_exchangecreate');
Route::get('account_invoice', ['uses' => 'FileuploadController@invoice_account', 'as' => 'acct.inv']);
Route::get('/dashboard_floor', 'DashboardController@floor');
Route::get('profiles_floor', ['uses' => 'ProfileController@floor', 'as' => 'flr.profile']);
Route::get('floor_code', 'CodeController@floorcode');
Route::get('/booth', 'ExhibitionController@manager');


Route::post('approve/payment', 'TransaxtnsController@approvePayment')->name('approvePayment');

//Badge
//Route::get('printBadge/{id}', 'ProfileController@showBadges')->name('showBadges');;

//Ajax Route for Badge
Route::post('badge/update/profile', 'ProfileController@save_details')->name('save_details');

// -----------
// app views
// -----------

// CRUD events
Route::get('/app/event', 'API\EventController@showview');
Route::post('updateshowevent', 'API\EventController@updateEvents')->name('updateshowevent');
Route::post('appeventcreate', 'API\EventController@store')->name('appeventcreate');
Route::get('deletevent/{id}', 'API\EventController@destroy');
Route::get('editevent/{id}', 'API\EventController@show');
// CRUD agendas
Route::get('/app/agenda', 'AgendaController@showview');
// CRUD speakers
Route::get('/app/speaker', 'SpeakersController@showview');
Route::post('appspeakercreate', 'SpeakersController@store')->name('appspeakercreate');
Route::get('editspeaker/{id}', 'SpeakersController@show');
Route::get('deletespeaker/{id}', 'SpeakersController@destroy');
Route::post('updatespeakers', 'SpeakersController@updateSpeaker')->name('updatespeakers');
// CRUD app sponsors image
Route::post('appsponsorcreate', 'API\AppSponsorsController@store')->name('appsponsorcreate');
// Live Stream
Route::get('/app/stream', 'API\StreamController@showview');
Route::post('appstreamcreate', 'API\StreamController@store')->name('appstreamcreate');
Route::post('updatestream', 'API\StreamController@updateStream')->name('updatestream');
Route::get('deletestream/{id}', 'API\StreamController@destroy');
// sponsors
Route::post('appsponsorcreate', 'API\AppSponsorsController@store')->name('appsponsorcreate');
// news
Route::get('/app/news', 'API\NewsController@showview');
Route::get('newsedit/{id}', 'API\NewsController@show');
//Route::get('newsedit', ['uses' => 'API\NewsController@show', 'as' => 'news.edit']);
Route::post('appnewscreate', 'API\NewsController@store')->name('appnewscreate');
Route::post('updatenews', 'API\NewsController@update')->name('updatenews');
Route::get('deletenews/{id}', 'API\NewsController@destroy');
// push notification
Route::get('/app/notify', 'API\NotificationsController@showview');
Route::post('sendnotifyapp', 'API\NotificationsController@sendPushNotification')->name('sendnotifyapp');
