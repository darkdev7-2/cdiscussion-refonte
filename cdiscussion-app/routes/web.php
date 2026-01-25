<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\RecruiterController;
use App\Http\Controllers\CandidateController;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::post('/newsletter/subscribe', [App\Http\Controllers\NewsletterController::class, 'subscribe'])->name('newsletter.subscribe');
Route::post('/polls/{poll}/vote', [App\Http\Controllers\PollController::class, 'vote'])->name('polls.vote');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Public Job Board
Route::get('/jobs', [App\Http\Controllers\JobBoardController::class, 'index'])->name('jobs.index');
Route::get('/jobs/{job:slug}', [App\Http\Controllers\JobBoardController::class, 'show'])->name('jobs.show');
Route::get('/companies/{slug}', [App\Http\Controllers\CompanyProfileController::class, 'show'])->name('companies.show');
Route::get('/articles', [App\Http\Controllers\ArticleController::class, 'index'])->name('articles.index');
Route::get('/articles/{article:slug}', [App\Http\Controllers\ArticleController::class, 'show'])->name('articles.show');

// Forum Routes
Route::get('/forum', [App\Http\Controllers\ForumController::class, 'index'])->name('forum.index');
Route::get('/forum/c/{category:slug}', [App\Http\Controllers\ForumController::class, 'category'])->name('forum.category');
Route::get('/forum/t/{category:slug}/{thread:slug}', [App\Http\Controllers\ThreadController::class, 'show'])->name('forum.threads.show');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/forum/create', [App\Http\Controllers\ThreadController::class, 'create'])->name('forum.threads.create');
    Route::post('/forum/create', [App\Http\Controllers\ThreadController::class, 'store'])->name('forum.threads.store');
    Route::post('/forum/t/{thread:slug}/reply', [App\Http\Controllers\PostController::class, 'store'])->name('forum.posts.store');
    Route::delete('/forum/p/{post}', [App\Http\Controllers\PostController::class, 'destroy'])->name('forum.posts.destroy');

    // Admin Routes
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

        // Jobs
        Route::get('/jobs', [AdminController::class, 'jobs'])->name('jobs');
        Route::delete('/jobs/{job}', [AdminController::class, 'deleteJob'])->name('jobs.delete');

        // Articles
        Route::resource('articles', App\Http\Controllers\AdminArticleController::class);

        // Forum Management
        Route::get('/forum/categories', [App\Http\Controllers\AdminForumController::class, 'categories'])->name('forum.categories');
        Route::post('/forum/categories', [App\Http\Controllers\AdminForumController::class, 'storeCategory'])->name('forum.categories.store');
        Route::get('/forum/categories/{category}/edit', [App\Http\Controllers\AdminForumController::class, 'editCategory'])->name('forum.categories.edit');
        Route::put('/forum/categories/{category}', [App\Http\Controllers\AdminForumController::class, 'updateCategory'])->name('forum.categories.update');
        Route::delete('/forum/categories/{category}', [App\Http\Controllers\AdminForumController::class, 'destroyCategory'])->name('forum.categories.destroy');

        // Forum Moderation
        Route::get('/forum/threads', [App\Http\Controllers\AdminForumController::class, 'threads'])->name('forum.threads');
        Route::patch('/forum/threads/{thread}/pin', [App\Http\Controllers\AdminForumController::class, 'togglePin'])->name('forum.threads.togglePin');
        Route::patch('/forum/threads/{thread}/lock', [App\Http\Controllers\AdminForumController::class, 'toggleLock'])->name('forum.threads.toggleLock');
        Route::delete('/forum/threads/{thread}', [App\Http\Controllers\AdminForumController::class, 'destroyThread'])->name('forum.threads.destroy');

        // Newsletter
        Route::get('/newsletter', [App\Http\Controllers\AdminNewsletterController::class, 'index'])->name('newsletter.index');
        Route::delete('/newsletter/{subscriber}', [App\Http\Controllers\AdminNewsletterController::class, 'destroy'])->name('newsletter.destroy');

        // Polls
        Route::get('/polls', [App\Http\Controllers\AdminPollController::class, 'index'])->name('polls.index');
        Route::get('/polls/create', [App\Http\Controllers\AdminPollController::class, 'create'])->name('polls.create');
        Route::post('/polls', [App\Http\Controllers\AdminPollController::class, 'store'])->name('polls.store');
        Route::delete('/polls/{poll}', [App\Http\Controllers\AdminPollController::class, 'destroy'])->name('polls.destroy');
        Route::patch('/polls/{poll}/toggle', [App\Http\Controllers\AdminPollController::class, 'toggleActive'])->name('polls.toggle');
    });

    // Recruiter Routes
    Route::middleware('role:recruiter')->prefix('recruiter')->name('recruiter.')->group(function () {
        Route::get('/dashboard', [RecruiterController::class, 'index'])->name('dashboard');
        Route::get('/search', [App\Http\Controllers\RecruiterSearchController::class, 'index'])->name('search');
        Route::resource('companies', App\Http\Controllers\CompanyController::class);
        Route::resource('jobs', App\Http\Controllers\JobOfferController::class)->except(['show']);

        // Application Management
        Route::get('/applications', [App\Http\Controllers\RecruiterApplicationController::class, 'index'])->name('applications.index');
        Route::get('/applications/{application}', [App\Http\Controllers\RecruiterApplicationController::class, 'show'])->name('applications.show');
        Route::patch('/applications/{application}', [App\Http\Controllers\RecruiterApplicationController::class, 'update'])->name('applications.update');
    });

    // Candidate Routes
    Route::middleware('role:candidate')->prefix('candidate')->name('candidate.')->group(function () {
        Route::get('/dashboard', [CandidateController::class, 'index'])->name('dashboard');
        Route::get('/profile', [App\Http\Controllers\CandidateProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [App\Http\Controllers\CandidateProfileController::class, 'update'])->name('profile.update');
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/chat', [App\Http\Controllers\ChatController::class, 'index'])->name('chat.index');
    Route::get('/chat/{user}', [App\Http\Controllers\ChatController::class, 'show'])->name('chat.show');
    Route::post('/chat/{user}/send', [App\Http\Controllers\ChatController::class, 'sendMessage'])->name('chat.send');
    Route::get('/chat/{user}/fetch', [App\Http\Controllers\ChatController::class, 'fetchMessages'])->name('chat.fetch');
});

require __DIR__ . '/auth.php';
