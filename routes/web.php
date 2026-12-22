<?php

use App\Http\Controllers\Admin\AchievementController as AdminAchievementController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\EducationController as AdminEducationController;
use App\Http\Controllers\Admin\ProjectController as AdminProjectController;
use App\Http\Controllers\Admin\ProjectDetailController;
use App\Http\Controllers\Admin\PublicSitePublicationController;
use App\Http\Controllers\Admin\SkillController as AdminSkillController;
use App\Http\Controllers\CodingProjectController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GuestBookController;
use App\Http\Controllers\Internal\PublicSiteExportController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\PublicSubmissionController;
use App\Http\Middleware\AdminAuthMiddleware;
use Illuminate\Support\Facades\Route;

// Build-only export for the separate static Vercel project. It is intentionally
// not a public content API and requires a server-side bearer token.
Route::get('/_internal/public-site-export', PublicSiteExportController::class)
    ->name('internal.public-site-export');

Route::prefix('public-api')->name('public-api.')->group(function () {
    Route::post('/testimonials', [PublicSubmissionController::class, 'storeTestimonial'])
        ->middleware('throttle:public-submissions')
        ->name('testimonials.store');
    Route::post('/guestbook', [PublicSubmissionController::class, 'storeGuestbook'])
        ->middleware('throttle:public-submissions')
        ->name('guestbook.store');
});

// Portfolio Routes
Route::get('/', [PortfolioController::class, 'index'])->name('portfolio.home');
Route::get('/en', [PortfolioController::class, 'indexEn'])->name('portfolio.en');
Route::get('/id', [PortfolioController::class, 'indexId'])->name('portfolio.id');
Route::get('/portfolio', [PortfolioController::class, 'index'])->name('portfolio.index');
Route::get('/sitemap.xml', [PortfolioController::class, 'sitemap'])->name('portfolio.sitemap');
Route::redirect('/about', '/#about', 301);
Route::redirect('/skills', '/#skills', 301);
Route::redirect('/experience', '/#experience', 301);
Route::get('/guestbook', [PortfolioController::class, 'guestbook'])->name('portfolio.guestbook');
Route::redirect('/index', '/')->name('portfolio.legacy-index');

// Admin Auth Routes (Public)
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('admin.login.submit');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

// Admin Protected Routes
Route::prefix('admin')->name('admin.')->middleware(AdminAuthMiddleware::class)->group(function () {
    Route::post('/publish-public-site', PublicSitePublicationController::class)->name('public-site.publish');

    // Testimonials
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::patch('/testimonials/{testimonial}/approve', [DashboardController::class, 'approve'])->name('testimonials.approve');
    Route::patch('/testimonials/{testimonial}/reject', [DashboardController::class, 'reject'])->name('testimonials.reject');
    Route::delete('/testimonials/{testimonial}', [DashboardController::class, 'delete'])->name('testimonials.delete');

    // Educations
    Route::get('/educations', [AdminEducationController::class, 'index'])->name('educations.index');
    Route::post('/educations', [AdminEducationController::class, 'store'])->name('educations.store');
    Route::put('/educations/{education}', [AdminEducationController::class, 'update'])->name('educations.update');
    Route::delete('/educations/{education}', [AdminEducationController::class, 'destroy'])->name('educations.delete');

    // Achievements & Certifications
    Route::get('/achievements', [AdminAchievementController::class, 'index'])->name('achievements.index');
    Route::post('/achievements', [AdminAchievementController::class, 'store'])->name('achievements.store');
    Route::put('/achievements/{achievement}', [AdminAchievementController::class, 'update'])->name('achievements.update');
    Route::delete('/achievements/{achievement}', [AdminAchievementController::class, 'destroy'])->name('achievements.delete');

    // Gallery Projects
    Route::get('/projects', [AdminProjectController::class, 'index'])->name('projects.index');
    Route::post('/projects', [AdminProjectController::class, 'store'])->name('projects.store');
    Route::put('/projects/{project}', [AdminProjectController::class, 'update'])->name('projects.update');
    Route::delete('/projects/{project}', [AdminProjectController::class, 'destroy'])->name('projects.destroy');

    // Guestbook
    Route::get('/guestbook', [GuestBookController::class, 'adminIndex'])->name('guestbook.index');
    Route::patch('/guestbook/{guestbook}/read', [GuestBookController::class, 'markRead'])->name('guestbook.read');
    Route::patch('/guestbook/read-all', [GuestBookController::class, 'markAllRead'])->name('guestbook.read-all');
    Route::delete('/guestbook/{guestbook}', [GuestBookController::class, 'destroy'])->name('guestbook.delete');

    // Skills
    Route::get('/skills', [AdminSkillController::class, 'index'])->name('skills.index');
    Route::post('/skills', [AdminSkillController::class, 'store'])->name('skills.store');
    Route::put('/skills/{skill}', [AdminSkillController::class, 'update'])->name('skills.update');
    Route::delete('/skills/{skill}', [AdminSkillController::class, 'destroy'])->name('skills.delete');

    // Coding Projects
    Route::get('/coding-projects', [CodingProjectController::class, 'index'])->name('coding_projects.index');
    Route::post('/coding-projects', [CodingProjectController::class, 'store'])->name('coding_projects.store');
    Route::put('/coding-projects/{codingProject}', [CodingProjectController::class, 'update'])->name('coding_projects.update');
    Route::delete('/coding-projects/{codingProject}', [CodingProjectController::class, 'destroy'])->name('coding_projects.delete');

    // Blog Posts
    Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
    Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
    Route::put('/posts/{post}', [PostController::class, 'update'])->name('posts.update');
    Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('posts.delete');

    // Project Details
    Route::get('/project-details', [ProjectDetailController::class, 'index'])->name('project-details.index');
    Route::get('/project-details/{codingProject}/edit', [ProjectDetailController::class, 'edit'])->name('project-details.edit');
    Route::put('/project-details/{codingProject}', [ProjectDetailController::class, 'update'])->name('project-details.update');
});
