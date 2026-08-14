<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Dashboard;
use App\Http\Controllers\Website;
use App\Http\Controllers\AuthController;


Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('admin')->group(function () {

    Route::get('/dashboard', [Dashboard::class, 'index'])->name('dashboard');

    //Genre//
    Route::get('/dashboard/Genre/Add', [Dashboard::class, 'add_genre'])->name('Add_Genre');
    Route::post('/dashboard/Genre/Add', [Dashboard::class, 'store_genre'])->name('store_Genre');
    Route::get('/dashboard/Genre', [Dashboard::class, 'genre'])->name('Genre');
    Route::get('/dashboard/Genre/Edit/{id}', [Dashboard::class, 'edit_genre'])->name('Edit_Genre');
    Route::post('/dashboard/Genre/Update/{id}', [Dashboard::class, 'update_genre'])->name('Update_Genre');
    Route::get('/dashboard/Genre/Delete/{id}', [Dashboard::class, 'delete_genre'])->name('Delete_Genre');

    //Language//
    Route::get('/dashboard/language/Add', [Dashboard::class, 'add_language'])->name('Add_Language');
    Route::post('/dashboard/language/Add', [Dashboard::class, 'store_language'])->name('store_Language');
    Route::get('/dashboard/language', [Dashboard::class, 'language'])->name('Language');
    Route::get('/dashboard/language/Edit/{id}', [Dashboard::class, 'edit_language'])->name('Edit_Language');
    Route::post('/dashboard/language/Update/{id}', [Dashboard::class, 'update_language'])->name('Update_Language');
    Route::get('/dashboard/language/Delete/{id}', [Dashboard::class, 'delete_language'])->name('Delete_Language');

    //Music//
    Route::get('/dashboard/Music/Add', [Dashboard::class, 'add_music'])->name('Add_Music');
    Route::post('/dashboard/Music/Add', [Dashboard::class, 'store_music'])->name('store_Music');
    Route::get('/dashboard/Music', [Dashboard::class, 'music'])->name('Music');
    Route::get('/dashboard/Music/Edit/{id}', [Dashboard::class, 'edit_music'])->name('Edit-Music');
    Route::post('/dashboard/Music/Update/{id}', [Dashboard::class, 'update_music'])->name('Update_Music');
    Route::get('/dashboard/Music/Delete/{id}', [Dashboard::class, 'delete_music'])->name('Delete_Music');
    Route::get('/dashboard/Music/Detail/{id}', [Dashboard::class, 'detail_music'])->name('Detail_Music');


    //Video//
    Route::get('/dashboard/Video/Add', [Dashboard::class, 'add_video'])->name('Add_Video');
    Route::post('/dashboard/Video/Add', [Dashboard::class, 'store_video'])->name('store_Video');
    Route::get('/dashboard/Video', [Dashboard::class, 'video'])->name('Video');
    Route::get('/dashboard/Video/Edit/{id}', [Dashboard::class, 'edit_video'])->name('Edit_Video');
    Route::post('/dashboard/Video/Update/{id}', [Dashboard::class, 'update_video'])->name('Update_Video');
    Route::get('/dashboard/Video/Delete/{id}', [Dashboard::class, 'delete_video'])->name('Delete_Video');
    Route::get('/dashboard/Video/Detail/{id}', [Dashboard::class, 'detail_video'])->name('Detail_Video');


    //Album//
    Route::get('/dashboard/Album/Add', [Dashboard::class, 'add_album'])->name('Add_Album');
    Route::post('/dashboard/Album/Add', [Dashboard::class, 'store_album'])->name('store_Album');
    Route::get('/dashboard/Album', [Dashboard::class, 'album'])->name('Album');
    Route::get('/dashboard/Album/Edit/{id}', [Dashboard::class, 'edit_album'])->name('Edit_Album');
    Route::post('/dashboard/Album/Update/{id}', [Dashboard::class, 'update_album'])->name('Update_Album');
    Route::get('/dashboard/Album/Delete/{id}', [Dashboard::class, 'delete_album'])->name('Delete_Album');
    Route::get('/dashboard/Album/Detail/{id}', [Dashboard::class, 'detail_album'])->name('Detail_Album');


    //Artist//
    Route::get('/dashboard/Artist/Add', [Dashboard::class, 'add_artist'])->name('Add_Artist');
    Route::post('/dashboard/Artist/Add', [Dashboard::class, 'store_artist'])->name('store_Artist');
    Route::get('/dashboard/Artist', [Dashboard::class, 'artist'])->name('Artist');
    Route::get('/dashboard/Artist/Edit/{id}', [Dashboard::class, 'edit_artist'])->name('Edit_Artist');
    Route::post('/dashboard/Artist/Update/{id}', [Dashboard::class, 'update_artist'])->name('Update_Artist');
    Route::get('/dashboard/Artist/Delete/{id}', [Dashboard::class, 'delete_artist'])->name('Delete_Artist');
    Route::get('/dashboard/Artist/Detail/{id}', [Dashboard::class, 'detail_artist'])->name('Detail_Artist');


    //User//
    Route::get('/dashboard/User/Add', [Dashboard::class, 'add_user'])->name('Add_User');
    Route::post('/dashboard/User/Add', [Dashboard::class, 'store_user'])->name('store_User');
    Route::get('/dashboard/User', [Dashboard::class, 'user'])->name('User');
    Route::get('/dashboard/User/Edit/{id}', [Dashboard::class, 'edit_user'])->name('Edit_User');
    Route::post('/dashboard/User/Update/{id}', [Dashboard::class, 'update_user'])->name('Update_User');
    Route::get('/dashboard/User/Delete/{id}', [Dashboard::class, 'delete_user'])->name('Delete_User');
    Route::get('/dashboard/User/Detail/{id}', [Dashboard::class, 'detail_user'])->name('Detail_User');


    //Year//
    Route::get('/dashboard/Year/Add', [Dashboard::class, 'add_year'])->name('Add_Year');
    Route::post('/dashboard/Year/Add', [Dashboard::class, 'store_year'])->name('store_Year');
    Route::get('/dashboard/Year', [Dashboard::class, 'year'])->name('Year');
    Route::get('/dashboard/Year/Edit/{id}', [Dashboard::class, 'edit_year'])->name('Edit_Year');
    Route::post('/dashboard/Year/Update/{id}', [Dashboard::class, 'update_year'])->name('Update_Year');
    Route::get('/dashboard/Year/Delete/{id}', [Dashboard::class, 'delete_year'])->name('Delete_Year');


    //Rating//
    Route::get('/dashboard/Rating', [Dashboard::class, 'rating'])->name('Rating');
    Route::get('/dashboard/Rating/Delete/{id}', [Dashboard::class, 'delete_rating'])->name('Delete_Rating');

    //Review//
    Route::get('/dashboard/Review', [Dashboard::class, 'review'])->name('Review');
    Route::get('/dashboard/Review/Delete/{id}', [Dashboard::class, 'delete_review'])->name('Delete_Review');

});


Route::get('/', [Website::class, 'index'])->name('home');

Route::get('/signup', [Website::class, 'signup'])->name('signup');

Route::get('/albums', [Website::class, 'albums'])->name('albums');

Route::get('/videos', [Website::class, 'videos'])->name('videos');

Route::get('/music', [Website::class, 'music'])->name('music');

Route::get('/faq', [Website::class, 'faq'])->name('faq');

Route::get('/help-center', [Website::class, 'helpCenter'])->name('help.center');

Route::get('/support', [Website::class, 'support'])->name('support');

Route::get('/terms', [Website::class, 'terms'])->name('terms');

Route::get('/privacy-policy', [Website::class, 'privacyPolicy'])->name('privacy.policy');

Route::get('/report-problem', [Website::class, 'reportProblem'])->name('report.problem');

Route::get('/step1', [Website::class, 'step1'])->name('step1');

Route::get('/step2', [Website::class, 'step2'])->name('step2');

Route::get('/step3', [Website::class, 'step3'])->name('step3');