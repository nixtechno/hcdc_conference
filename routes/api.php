<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
// profile apis
Route::resource('profiles', 'API\ProfileController');
Route::get('singleprofile/{id}', 'API\ProfileController@singleProfile');
Route::get('singleprofilechat/{type}', 'API\ChatController@singleProfileChat');
Route::put('updateprofile/{id}', 'API\ProfileController@update');
Route::get('searchchatprofiles/{search}/{type}', 'API\ProfileController@searchchatprofiles');
Route::get('searchprofiles/{search}', 'API\ProfileController@searchprofiles');
// chat apis
Route::post('addchat', 'API\ChatController@store');
Route::get('deletechat/{id}', 'API\ChatController@destroy');
Route::get('fetchchat/{id}/{send}', 'API\ChatController@singleChats');
Route::get('mychats/{id}', 'API\ChatController@myChats');


Route::get('allspeakers', 'API\ChatController@allSpeakers');

// myevents apis
Route::get('myevents/{id}', 'API\MyEventsController@show');
Route::post('addmyevent', 'API\MyEventsController@store');
Route::get('deletemyevent/{id}', 'API\MyEventsController@destroy');
// my schedules apis
Route::post('createschedule', 'API\MySchedulesController@store');
Route::get('myschedules/{id}', 'API\MySchedulesController@myschedules');
Route::get('deletemyschedule/{id}', 'API\MySchedulesController@destroy');
// myevents apis
Route::get('events', 'API\EventController@index');
Route::get('todayevent', 'API\EventController@todayevents');
Route::get('otherevent', 'API\EventController@otherevents');
Route::get('tommorowevent', 'API\EventController@tommorowevents');
// add to mycontacts
Route::post('addcontact', 'API\MyContactsController@store');
Route::get('mycontacts/{id}', 'API\MyContactsController@myContacts');
Route::get('deletecontact/{id}', 'API\MyContactsController@destroy');
// upload profile picture
Route::post('uploadimage', 'API\FileUploadController@upload');

// store push token
Route::post('storetoken', 'API\NotificationsController@store');

// app sponsors
Route::post('createsponsors', 'API\AppSponsorsController@store');
Route::get('appsponsors', 'API\AppSponsorsController@index');
Route::get('appsponsortype/{type}', 'API\AppSponsorsController@getAppSponsorsByType');
// event speakers
Route::get('fetchspeakers/{id}', 'API\EventController@getEventSpeakers');
Route::get('fetchallspeakers', 'API\EventController@getAllSpeakers');
Route::get('onlyspeakers', 'API\EventController@getOnlySpeakers');

// stream apis
Route::resource('allstreams', 'API\StreamController');

Route::post('storestreamchat', 'API\StreamChatController@store');
Route::get('fetchstreamchat/{id}', 'API\StreamChatController@show');
// news 
Route::get('news', 'API\NewsController@index');
// push Notifications
Route::get('pushednotifications', 'API\NotificationsController@pushedNotification');


Route::post('profile_reg', 'API\ProfileApiController@create');
Route::post('/pay', 'PaymentController@redirectToGateway');
Route::post('/code_auth', 'API\CodeAuthApiController@codeAuthApi');
Route::post('/code_summary', 'API\CodeAuthApiController@ihaveacodeApi');
Route::post('/final_save', 'API\CodeAuthApiController@saveFinalApi');
Route::post('/sponsor_code', 'API\CodeAuthApiController@codeAuth2Api');
Route::post('/sponsor_reg', 'API\CodeAuthApiController@updateSponsor');
Route::get('/get-details', 'API\CodeAuthApiController@getSponsorDetails');

Route::post('/contact', 'API\CodeAuthApiController@send');

// ─── VIP Workflow App ──────────────────────────────────────────────────────────
Route::post('/vip/login', 'API\VipWorkflowApiController@login')->middleware('throttle:10,1');

Route::group(['prefix' => 'vip', 'middleware' => 'auth:sanctum'], function () {
    // ── Auth / identity ─────────────────────────────────────────────────────
    Route::post('/logout', 'API\VipWorkflowApiController@logout');
    Route::get('/me', 'API\VipWorkflowApiController@me');

    // ── Accessible to all authenticated app users ────────────────────────────
    Route::get('/dashboard', 'API\VipWorkflowApiController@dashboard');
    Route::get('/workflows', 'API\VipWorkflowApiController@index');
    Route::get('/workflows/{workflow}', 'API\VipWorkflowApiController@show');
    Route::post('/workflows/{workflow}/status', 'API\VipWorkflowApiController@updateStatus');
    Route::post('/push-token', 'API\VipWorkflowApiController@storePushToken');
    Route::get('/notifications', 'API\VipWorkflowApiController@notifications');
    Route::get('/movement-timeline', 'API\VipWorkflowApiController@movementTimeline');
    Route::get('/available-profiles', 'API\VipWorkflowApiController@availableProfiles');
    Route::get('/settings', 'API\VipWorkflowApiController@settings');

    // ── Guest creation / editing (Admin / Director) ──────────────────────────
    Route::post('/workflows', 'API\VipWorkflowApiController@storeGuest');
    Route::put('/workflows/{workflow}/guest', 'API\VipWorkflowApiController@updateGuest');

    // ── Director approval ────────────────────────────────────────────────────
    Route::post('/workflows/{workflow}/approve', 'API\VipWorkflowApiController@approve')
        ->middleware('permission:approve_guest');

    // ── Hotel management ─────────────────────────────────────────────────────
    Route::post('/workflows/{workflow}/hotel', 'API\VipWorkflowApiController@storeHotel')
        ->middleware('permission:manage_hotel');

    // ── Flight management ────────────────────────────────────────────────────
    Route::post('/workflows/{workflow}/flight', 'API\VipWorkflowApiController@storeFlight')
        ->middleware('permission:manage_flight');

    // ── Protocol assignment ──────────────────────────────────────────────────
    Route::post('/workflows/{workflow}/protocol', 'API\VipWorkflowApiController@assignProtocol')
        ->middleware('permission:manage_protocol');

    // ── Concierge assignment ─────────────────────────────────────────────────
    Route::post('/workflows/{workflow}/concierge', 'API\VipWorkflowApiController@assignConcierge')
        ->middleware('permission:assign_concierge');

    // ── Settings management (Admin / Director) ───────────────────────────────
    Route::put('/settings', 'API\VipWorkflowApiController@updateSettings')
        ->middleware('permission:manage_settings');
    Route::post('/settings/team-members', 'API\VipWorkflowApiController@storeTeamMember')
        ->middleware('permission:manage_settings');
    Route::put('/settings/team-members/{user}', 'API\VipWorkflowApiController@updateTeamMember')
        ->middleware('permission:manage_settings');
});

// ─── Virtual Attendance — Virtual Attendee App ────────────────────────────────

// Public (no auth)
Route::post('/virtual-attendance/register', 'API\VaDelegateApiController@registrationDisabled')->middleware('throttle:20,1');
Route::post('/virtual-attendance/verify-email', 'API\VaDelegateApiController@verifyEmail');
Route::post('/virtual-attendance/login', 'API\VaDelegateApiController@login')->middleware('throttle:10,1');

// Attendee-protected (Sanctum token issued to VaDelegate)
Route::group(['prefix' => 'virtual-attendance', 'middleware' => 'auth:sanctum'], function () {
    Route::post('/logout', 'API\VaDelegateApiController@logout');
    Route::get('/me', 'API\VaDelegateApiController@me');

    // Event & sessions
    Route::get('/event', 'API\VaDelegateApiController@event');
    Route::get('/sessions/{session}', 'API\VaDelegateApiController@session');

    // Attendance
    Route::post('/sessions/{session}/join', 'API\VaDelegateApiController@joinSession');
    Route::post('/sessions/{session}/leave', 'API\VaDelegateApiController@leaveSession');

    // Q&A
    Route::post('/sessions/{session}/questions', 'API\VaDelegateApiController@submitQuestion');
    Route::post('/questions/{question}/upvote', 'API\VaDelegateApiController@upvoteQuestion');

    // Polls
    Route::post('/polls/{poll}/vote', 'API\VaDelegateApiController@votePoll');

    // Payment
    Route::post('/payment/verify', 'API\VaDelegateApiController@verifyPayment');

    // Certificate
    Route::get('/certificate', 'API\VaDelegateApiController@myCertificate');
});

// Admin-only (bcommz users via Sanctum)
Route::group(['prefix' => 'virtual-attendance/admin', 'middleware' => 'auth:sanctum'], function () {
    Route::get('/dashboard', 'API\VaDelegateApiController@adminDashboard');
    Route::get('/attendees', 'API\VaDelegateApiController@adminDelegates');
    Route::get('/attendees/{delegate}', 'API\VaDelegateApiController@adminDelegate');
    Route::put('/attendees/{delegate}/status', 'API\VaDelegateApiController@adminUpdateDelegateStatus');
    Route::post('/attendees/{delegate}/certificate', 'API\VaDelegateApiController@adminIssueCertificate');
    Route::post('/questions/{question}/answer', 'API\VaDelegateApiController@adminAnswerQuestion');
    Route::post('/polls/{poll}/toggle', 'API\VaDelegateApiController@adminTogglePoll');
});
