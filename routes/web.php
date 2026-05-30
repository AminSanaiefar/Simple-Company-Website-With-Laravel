<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\home\ReviewController;
use App\Http\Controllers\home\SliderController;
use App\Http\Controllers\home\TitleController;
use App\Http\Controllers\home\FeatureController;
use App\Http\Controllers\home\ClarifiesController;
use App\Http\Controllers\home\UsabilityController;
use App\Http\Controllers\home\UsabilityItemController;
use App\Http\Controllers\home\FaqController;
use App\Http\Controllers\home\AppController;
use App\Http\Controllers\team\TeamController;
use App\Http\Controllers\about\AboutUsController;
use App\Http\Controllers\blog\BlogCategoryController;
use App\Http\Controllers\blog\BlogController;
use App\Http\Controllers\contactUs\ContactUsController;

Route::get('/', function () {
    return view('home.index');
})->name('home');

Route::get('/dashboard', function () {
    return view('admin.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    //Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    //Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::get('/admin/logout', [AdminController::class, 'AdminLogout'])->name('admin.logout');
Route::post('/admin/login', [AdminController::class, 'AdminLogin'])->name('admin.login');
Route::get('/verify', [AdminController::class, 'ShowVerification'])->name('custom.verification.form');
Route::post('/verify', [AdminController::class, 'VerificationVerify'])->name('custom.verification.verify');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [AdminController::class, 'AdminProfile'])->name('admin.profile');
    Route::post('/profile/update', [AdminController::class, 'ProfileUpdate'])->name('profile.update');
    Route::post('/profile/update/password', [AdminController::class, 'ProfileUpdatePassword'])->name('profile.update.password');
});

Route::middleware('auth')->group(function () {
    Route::controller(ReviewController::class)->group(function () {
        Route::get('/reviews/all', 'AllReviews')->name('reviews.all');
        Route::get('/reviews/add', 'AddReviews')->name('reviews.add');
        Route::get('/reviews/edit/{id}', 'EditReview')->name('reviews.edit');
        Route::delete('/reviews/delete', 'DeleteReview')->name('reviews.delete');
        Route::post('/reviews/edit', 'UpdateReview')->name('reviews.update');
        Route::post('/reviews/add', 'InsertReviews')->name('reviews.insert');
    });
});

Route::middleware('auth')->group(function () {
    Route::controller(SliderController::class)->group(function () {
        Route::get('/slider/get', 'GetSlider')->name('slider.get');
        Route::post('/slider/update', 'UpdateSlider')->name('slider.update');
        Route::post('/edit-slider/{sliderId}', 'EditSlider')->name('slider.js.edit');
    });
});

Route::middleware('auth')->group(function () {
   Route::controller(TitleController::class)->group(function () {
       Route::post('/edit-title/{titleId}', 'EditTitle')->name('title.js.edit');
   });
});

Route::middleware('auth')->group(function() {
    Route::controller(FeatureController::class)->group(function () {
        Route::get('/features/all', 'AllFeatures')->name('features.all');
        Route::get('/features/add', 'AddFeatures')->name('features.add');
        Route::post('/features/add', 'InsertFeatures')->name('features.insert');
        Route::get('/features/edit/{id}', 'EditFeatures')->name('features.edit');
        Route::post('/features/update', 'UpdateFeatures')->name('features.update');
        Route::delete('/features/delete', 'DeleteFeatures')->name('features.delete');
    });
});

Route::middleware('auth')->group(function () {
    Route::controller(ClarifiesController::class)->group(function () {
        Route::get('/clarify/get', 'GetClarify')->name('clarify.get');
        Route::post('/clarify/update', 'UpdateClarify')->name('clarify.update');
        Route::post('/edit-clarifies/{clarifiesId}', 'EditClarify')->name('clarify.js.edit');
    });
});

Route::middleware('auth')->group(function () {
    Route::controller(UsabilityController::class)->group(function () {
        Route::get('/usability/get', 'GetUsability')->name('usability.get');
        Route::post('/usability/update', 'UpdateUsability')->name('usability.update');
        Route::post('/edit-usability/{usabilityId}', 'EditUsability')->name('usability.js.edit');
    });
});

Route::middleware('auth')->group(function() {
    Route::controller(UsabilityItemController::class)->group(function () {
        Route::get('/usability-items/all', 'AllUsabilityItems')->name('usability.items.all');
        Route::get('/usability-items/add', 'AddUsabilityItem')->name('usability.items.add');
        Route::post('/usability-items/add', 'InsertUsabilityItem')->name('usability.items.insert');
        Route::get('/usability-items/edit/{id}', 'EditUsabilityItem')->name('usability.items.edit');
        Route::post('/usability-items/update', 'UpdateUsabilityItem')->name('usability.items.update');
        Route::delete('/usability-items/delete', 'DeleteUsabilityItem')->name('usability.items.delete');
        Route::post('/edit-usability-items/{id}', 'EditUsabilityItemFromJS')->name('usability.items.js.edit');
    });
});

Route::middleware('auth')->group(function() {
    Route::controller(FaqController::class)->group(function () {
        Route::get('/faq/all', 'AllFaq')->name('faq.all');
        Route::get('/faq/add', 'AddFaq')->name('faq.add');
        Route::post('/faq/add', 'InsertFaq')->name('faq.insert');
        Route::get('/faq/edit/{id}', 'EditFaq')->name('faq.edit');
        Route::post('/faq/update', 'UpdateFaq')->name('faq.update');
        Route::delete('/faq/delete', 'DeleteFaq')->name('faq.delete');
        Route::post('/edit-faq/{id}', 'EditFaqJS')->name('faq.js.edit');
    });
});

Route::middleware('auth')->group(function() {
    Route::controller(AppController::class)->group(function () {
        Route::post('/edit-App/{id}', 'AppEditJS')->name('app.js.edit');
    });
});

Route::controller(TeamController::class)->group(function () {
    Route::get('/team', 'OurTeam')->name('team.page');
    Route::middleware('auth')->group(function() {
        Route::get('/team/all', 'AllTeamMembers')->name('team.all');
        Route::get('/team/add', 'AddTeamMember')->name('team.add');
        Route::post('/team/insert', 'InsertTeamMember')->name('team.insert');
        Route::get('/team/edit/{id}', 'EditTeamMember')->name('team.edit');
        Route::post('/team/update', 'UpdateTeamMember')->name('team.update');
        Route::delete('/team/delete', 'DeleteTeamMember')->name('team.delete');
    });
});

Route::controller(AboutUsController::class)->group(function() {
    Route::get('/about', 'AboutUs')->name('about');
    Route::middleware('auth')->group(function() {
        Route::get('/about/get', 'AboutUsGet')->name('about.get');
        Route::post('/about/update', 'UpdateAbout')->name('about.update');
        Route::post('/edit-about/{aboutId}', 'EditAbout')->name('about.js.edit');
    });
});

Route::middleware('auth')->group(function() {
    Route::controller(BlogCategoryController::class)->group(function () {
        Route::get('/blog/category/all', 'BlogCategoryAll')->name('blog.category.all');
        Route::post('/blog/category/add', 'InsertCategory')->name('blog.category.insert');
        Route::get('/blog/category/edit/{id}', 'EditBlogCategory')->name('blog.category.edit');
        Route::post('/blog/category/update', 'UpdateBlogCategory')->name('blog.category.update');
        Route::delete('/blog/category/delete', 'DeleteBlogCategory')->name('blog.category.delete');
    });
});

Route::controller(BlogController::class)->group(function () {
    Route::middleware('auth')->group(function() {
        Route::get('/blog/all', 'BlogAll')->name('blog.all');
        Route::get('/blog/add', 'BlogAdd')->name('blog.add');
        Route::post('/blog/add', 'InsertBlog')->name('blog.insert');
        Route::get('/blog/edit/{id}', 'EditBlog')->name('blog.edit');
        Route::post('/blog/update', 'UpdateBlog')->name('blog.update');
        Route::delete('/blog/delete', 'DeleteBlog')->name('blog.delete');
    });
    Route::get('/blogs', 'BlogsPage')->name('blogs.page');
    Route::get('/blog/detail/{slug}', 'BlogDetail')->name('blog.detail');
    Route::get('/blog/category/{slug}', 'CategoryBlogs')->name('blog.category.blogs');
});

Route::controller(ContactUsController::class)->group(function () {
    Route::middleware('auth')->group(function() {
        Route::get('/contact-us/messages/all', 'ContactUsAllMessages')->name('contact.us.messages.all');
        Route::delete('/contact-us/message/delete', 'ContactUsMessageBlog')->name('contact.us.messages.delete');
    });
    Route::get('/contact-us', 'ContactUsPage')->name('contact.us.page');
    Route::post('contact-us/message', 'SendContactMessage')->name('contact.us.send.message');
});
