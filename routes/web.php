<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\WebsiteController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\VerifyEmailController;




Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('admin')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    //Genre//
    Route::get('/dashboard/Genre/Add', [DashboardController::class, 'add_genre'])->name('Add_Genre');
    Route::post('/dashboard/Genre/Add', [DashboardController::class, 'store_genre'])->name('store_Genre');
    Route::get('/dashboard/Genre', [DashboardController::class, 'genre'])->name('Genre');
    Route::get('/dashboard/Genre/Edit/{id}', [DashboardController::class, 'edit_genre'])->name('Edit_Genre');
    Route::post('/dashboard/Genre/Update/{id}', [DashboardController::class, 'update_genre'])->name('Update_Genre');
    Route::get('/dashboard/Genre/Delete/{id}', [DashboardController::class, 'delete_genre'])->name('Delete_Genre');

    //Language//
    Route::get('/dashboard/language/Add', [DashboardController::class, 'add_language'])->name('Add_Language');
    Route::post('/dashboard/language/Add', [DashboardController::class, 'store_language'])->name('store_Language');
    Route::get('/dashboard/language', [DashboardController::class, 'language'])->name('Language');
    Route::get('/dashboard/language/Edit/{id}', [DashboardController::class, 'edit_language'])->name('Edit_Language');
    Route::post('/dashboard/language/Update/{id}', [DashboardController::class, 'update_language'])->name('Update_Language');
    Route::get('/dashboard/language/Delete/{id}', [DashboardController::class, 'delete_language'])->name('Delete_Language');

    //Music//
    Route::get('/dashboard/Music/Add', [DashboardController::class, 'add_music'])->name('Add_Music');
    Route::post('/dashboard/Music/Add', [DashboardController::class, 'store_music'])->name('store_Music');
    Route::get('/dashboard/Music', [DashboardController::class, 'music'])->name('Music');
    Route::get('/dashboard/Music/Edit/{id}', [DashboardController::class, 'edit_music'])->name('Edit-Music');
    Route::post('/dashboard/Music/Update/{id}', [DashboardController::class, 'update_music'])->name('Update_Music');
    Route::get('/dashboard/Music/Delete/{id}', [DashboardController::class, 'delete_music'])->name('Delete_Music');
    Route::get('/dashboard/Music/Detail/{id}', [DashboardController::class, 'detail_music'])->name('Detail_Music');


    //Video//
    Route::get('/dashboard/Video/Add', [DashboardController::class, 'add_video'])->name('Add_Video');
    Route::post('/dashboard/Video/Add', [DashboardController::class, 'store_video'])->name('store_Video');
    Route::get('/dashboard/Video', [DashboardController::class, 'video'])->name('Video');
    Route::get('/dashboard/Video/Edit/{id}', [DashboardController::class, 'edit_video'])->name('Edit_Video');
    Route::post('/dashboard/Video/Update/{id}', [DashboardController::class, 'update_video'])->name('Update_Video');
    Route::get('/dashboard/Video/Delete/{id}', [DashboardController::class, 'delete_video'])->name('Delete_Video');
    Route::get('/dashboard/Video/Detail/{id}', [DashboardController::class, 'detail_video'])->name('Detail_Video');


    //Album//
    Route::get('/dashboard/Album/Add', [DashboardController::class, 'add_album'])->name('Add_Album');
    Route::post('/dashboard/Album/Add', [DashboardController::class, 'store_album'])->name('store_Album');
    Route::get('/dashboard/Album', [DashboardController::class, 'album'])->name('Album');
    Route::get('/dashboard/Album/Edit/{id}', [DashboardController::class, 'edit_album'])->name('Edit_Album');
    Route::post('/dashboard/Album/Update/{id}', [DashboardController::class, 'update_album'])->name('Update_Album');
    Route::get('/dashboard/Album/Delete/{id}', [DashboardController::class, 'delete_album'])->name('Delete_Album');
    Route::get('/dashboard/Album/Detail/{id}', [DashboardController::class, 'detail_album'])->name('Detail_Album');


    //Artist//
    Route::get('/dashboard/Artist/Add', [DashboardController::class, 'add_artist'])->name('Add_Artist');
    Route::post('/dashboard/Artist/Add', [DashboardController::class, 'store_artist'])->name('store_Artist');
    Route::get('/dashboard/Artist', [DashboardController::class, 'artist'])->name('Artist');
    Route::get('/dashboard/Artist/Edit/{id}', [DashboardController::class, 'edit_artist'])->name('Edit_Artist');
    Route::post('/dashboard/Artist/Update/{id}', [DashboardController::class, 'update_artist'])->name('Update_Artist');
    Route::get('/dashboard/Artist/Delete/{id}', [DashboardController::class, 'delete_artist'])->name('Delete_Artist');
    Route::get('/dashboard/Artist/Detail/{id}', [DashboardController::class, 'detail_artist'])->name('Detail_Artist');


    //User//
    Route::get('/dashboard/User/Add', [DashboardController::class, 'add_user'])->name('Add_User');
    Route::post('/dashboard/User/Add', [DashboardController::class, 'store_user'])->name('store_User');
    Route::get('/dashboard/User', [DashboardController::class, 'user'])->name('User');
    Route::get('/dashboard/User/Edit/{id}', [DashboardController::class, 'edit_user'])->name('Edit_User');
    Route::post('/dashboard/User/Update/{id}', [DashboardController::class, 'update_user'])->name('Update_User');
    Route::get('/dashboard/User/Delete/{id}', [DashboardController::class, 'delete_user'])->name('Delete_User');
    Route::get('/dashboard/User/Detail/{id}', [DashboardController::class, 'detail_user'])->name('Detail_User');


    //Year//
    Route::get('/dashboard/Year/Add', [DashboardController::class, 'add_year'])->name('Add_Year');
    Route::post('/dashboard/Year/Add', [DashboardController::class, 'store_year'])->name('store_Year');
    Route::get('/dashboard/Year', [DashboardController::class, 'year'])->name('Year');
    Route::get('/dashboard/Year/Edit/{id}', [DashboardController::class, 'edit_year'])->name('Edit_Year');
    Route::post('/dashboard/Year/Update/{id}', [DashboardController::class, 'update_year'])->name('Update_Year');
    Route::get('/dashboard/Year/Delete/{id}', [DashboardController::class, 'delete_year'])->name('Delete_Year');

    //Slider//
    Route::get('/dashboard/Slider/Add', [DashboardController::class, 'add_slide'])->name('Add_Slide');
    Route::post('/dashboard/Slider/Add', [DashboardController::class, 'store_slide'])->name('store_Slide');
    Route::get('/dashboard/Slider', [DashboardController::class, 'slider'])->name('Slider');
    Route::get('/dashboard/Slider/Edit/{id}', [DashboardController::class, 'edit_slide'])->name('Edit_Slide');
    Route::post('/dashboard/Slider/Update/{id}', [DashboardController::class, 'update_slide'])->name('Update_Slide');
    Route::get('/dashboard/Slider/Delete/{id}', [DashboardController::class, 'delete_slide'])->name('Delete_Slide');

    //Rating//
    Route::get('/dashboard/Rating', [DashboardController::class, 'rating'])->name('Rating');
    Route::get('/dashboard/Rating/Delete/{id}', [DashboardController::class, 'delete_rating'])->name('Delete_Rating');

    //Review//
    Route::get('/dashboard/Review', [DashboardController::class, 'review'])->name('Review');
    Route::get('/dashboard/Review/Delete/{id}', [DashboardController::class, 'delete_review'])->name('Delete_Review');
});


Route::get("/search/song", [WebsiteController::class, "filter"])->name("filter_data");

Route::get('/', [WebsiteController::class, 'index'])->name('home');

Route::get('/login/Website', [WebsiteController::class, 'website_login'])->name('website_login');



Route::get('/signup', [RegisteredUserController::class, 'create'])->name('signup');

Route::get('/profile', [WebsiteController::class, 'profile'])->middleware('website.auth')->name('profile');

Route::post('/signup/store', [RegisteredUserController::class, 'signup_email_store'])->name('signup.email.store');

Route::get('/signup/password', [RegisteredUserController::class, 'signup_password'])->name('signup.password');

Route::post('/signup/password/store', [RegisteredUserController::class, 'signup_password_store'])->name('signup.password.store');

Route::get('/signup/profile', [RegisteredUserController::class, 'signup_profile'])->name('signup.profile');

Route::post('/signup/profile/store', [RegisteredUserController::class, 'signup_profile_store'])->name('signup.profile.store');

Route::get('/signup/contact', [RegisteredUserController::class, 'signup_contact'])->name('signup.contact');

Route::post('/signup/contact/store', [RegisteredUserController::class, 'signup_contact_store'])->name('signup.contact.store');

Route::get('/signup/terms', [RegisteredUserController::class, 'signup_terms'])->name('signup.terms');

Route::post('/signup', [RegisteredUserController::class, 'signup_register'])->name('signup.register');

Route::post('/profile/additional/update', [RegisteredUserController::class, 'profile_additional_update'])->name('profile.additional.update');

Route::post('/profile/image/update', [RegisteredUserController::class, 'profile_image_update'])->name('profile.image.update');

Route::post('/profile/update', [RegisteredUserController::class, 'profile_update'])->name('profile.update');

Route::post('/report-problem/submit', [WebsiteController::class, 'submitReportProblem'])->name('report.problem.submit');

Route::post('/login/Website/store', [RegisteredUserController::class, 'website_login_store'])->name('website_login.store');

Route::post('/website/logout', [RegisteredUserController::class, 'website_logout'])->name('website.logout');

Route::get('/albums', [WebsiteController::class, 'albums'])->name('albums');

Route::get('/videos', [WebsiteController::class, 'videos'])->name('videos');

Route::get('/music', [WebsiteController::class, 'music'])->name('music');

Route::get('/artist/{id}', [WebsiteController::class, 'artist'])->name('artist');

Route::get('/artists', [WebsiteController::class, 'artists'])->name('artists');

Route::get('/genre/{id}', [WebsiteController::class, 'genre'])->name('genre');

Route::get('/year/{id}', [WebsiteController::class, 'year'])->name('year');

Route::get('/faq', [WebsiteController::class, 'faq'])->name('faq');

Route::get('/help-center', [WebsiteController::class, 'helpCenter'])->name('help.center');

Route::get('/support', [WebsiteController::class, 'support'])->name('support');

Route::get('/terms', [WebsiteController::class, 'terms'])->name('terms');

Route::get('/privacy-policy', [WebsiteController::class, 'privacyPolicy'])->name('privacy.policy');

Route::get('/report-problem', [WebsiteController::class, 'reportProblem'])->name('report.problem');

Route::get('/music/stream/{filename}', [WebsiteController::class, 'streamAudio'])->name('music.stream');

Route::get('/video/audio/{filename}', [WebsiteController::class, 'videoAudio'])->name('video.stream');

Route::get('/music/{music_id}/comments', [WebsiteController::class, 'get_music_comments'])->name('music.comments');
Route::get('/video/{video_id}/comments', [WebsiteController::class, 'video_comments'])->name('video.comments');
Route::post('/music/comment', [WebsiteController::class, 'add_music_comment'])->name('music.comment.add');
Route::post('/video/comment', [WebsiteController::class, 'add_video_comment'])->name('video.comment.add');
Route::post('/comment/update', [WebsiteController::class, 'update_comment'])->name('comment.update');

Route::get('/music/{music_id}/rating', [WebsiteController::class, 'get_music_rating'])->name('music.rating.get');
Route::post('/music/rating', [WebsiteController::class, 'save_music_rating'])->name('music.rating.save');
Route::get('/video/{video_id}/rating', [WebsiteController::class, 'get_video_rating'])->name('video.rating.get');
Route::post('/video/rating', [WebsiteController::class, 'save_video_rating'])->name('video.rating.save');
