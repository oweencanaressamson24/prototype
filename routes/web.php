<?php

use App\Http\Controllers\RankController;
use App\Http\Controllers\PresentationController;
use App\Http\Controllers\PublicationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\CollegeController;
use App\Http\Controllers\UserController;
use App\Models\Project;
use App\Models\Presentation;
use App\Models\Publication;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::redirect('/', '/login');



Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', function () {
        $presentationQuery = Presentation::query();
        $publicationQuery = Publication::query();

        if (Auth::user()->hasRole('author')) {
            $presentationQuery->where('user_id', Auth::id());
            $publicationQuery->where('user_id', Auth::id());
        }

        $presentationStats = [
            'total' => (clone $presentationQuery)->count(),
            'under_review' => (clone $presentationQuery)->where('status', 'under review')->count(),
            'for_revision' => (clone $presentationQuery)->whereIn('status', ['for revision', 'revised'])->count(),
            'approved' => (clone $presentationQuery)->where('status', 'approved')->count(),
        ];

        $publicationStats = [
            'total' => (clone $publicationQuery)->count(),
            'under_review' => (clone $publicationQuery)->where('status', 'under review')->count(),
            'for_revision' => (clone $publicationQuery)->whereIn('status', ['for revision', 'revised'])->count(),
            'approved' => (clone $publicationQuery)->where('status', 'approved')->count(),
        ];

        return view('dashboard', compact('presentationStats', 'publicationStats'));
    })->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


    // Presentation
    Route::get('/presentations', [PresentationController::class, 'index'])->name('presentations.index');
    Route::get('/presentations/create', [PresentationController::class, 'create'])->name('presentations.create');
    Route::post('/presentations', [PresentationController::class, 'store'])->name('presentations.store');
    Route::get('/presentations/{presentation}', [PresentationController::class, 'show'])->name('presentations.show');
    Route::get('/presentations/{presentation}/edit', [PresentationController::class, 'edit'])->name('presentations.edit');
    Route::put('/presentations/{presentation}', [PresentationController::class, 'update'])->name('presentations.update');
    Route::delete('/presentations/{presentation}', [PresentationController::class, 'destroy'])->name('presentations.delete');

    // Presentation status
    Route::patch('/presentations/{presentation}/review', [PresentationController::class, 'review'])->name('presentations.review');
    Route::patch('/presentations/{presentation}/for-revision', [PresentationController::class, 'forRevision'])->name('presentations.forRevision');
    Route::get('/presentations/{presentation}/revise', [PresentationController::class, 'revise'])->name('presentations.revise');
    Route::patch('/presentations/{presentation}/revise', [PresentationController::class, 'revised'])
        ->name('presentations.revised');
    Route::patch('/presentations/{presentation}/approved', [PresentationController::class, 'approved'])
        ->name('presentations.approved');


    // Publications
    Route::get('/publications', [PublicationController::class, 'index'])->name('publications.index');
    Route::get('/publications/create', [PublicationController::class, 'create'])->name('publications.create');
    Route::post('/publications', [PublicationController::class, 'store'])->name('publications.store');
    Route::get('/publications/{publication}', [PublicationController::class, 'show'])->name('publications.show');
    Route::get('/publications/{publication}/edit', [PublicationController::class, 'edit'])->name('publications.edit');
    Route::put('/publications/{publication}', [PublicationController::class, 'update'])->name('publications.update');
    Route::delete('/publications/{publication}', [PublicationController::class, 'destroy'])->name('publications.delete');

    // Publications status
    Route::patch('/publications/{publication}/review', [PublicationController::class, 'review'])->name('publications.review');
    Route::patch('/publications/{publication}/for-revision', [PublicationController::class, 'forRevision'])->name('publications.forRevision');
    Route::get('/publications/{publication}/revise', [PublicationController::class, 'revise'])->name('publications.revise');
    Route::patch('/publications/{publication}/revise', [PublicationController::class, 'revised'])
        ->name('publications.revised');
    Route::patch('/publications/{publication}/approved', [PublicationController::class, 'approved'])
        ->name('publications.approved');


    Route::get('/projects', [ProjectController::class, 'index'])->name('project.index');

    Route::get('/projects/create', function () {
        return view('project.create');
    })->name('project.create');

    Route::post('/projects', [ProjectController::class, 'store'])->name('project.store');
    Route::get('/projects/{project}/edit', [ProjectController::class, 'edit'])->name('project.edit');
    Route::put('/projects/{project}', [ProjectController::class, 'update'])->name('project.update');
    Route::delete('/projects/{project}', [ProjectController::class, 'destroy'])->name('project.destroy');

    Route::get('/notifications', function () {
        return view('notification.index', [
            'notifications' => auth()->user()->notifications
        ]);
    })->name('notifications.index');

    Route::get('/notifications/{id}', function ($id) {
        $notification = auth()->user()->notifications()->findOrFail($id);
        $notification->markAsRead();

        return view('notification.show', compact('notification'));
    })->name('notifications.show');

    Route::delete('/notifications/{id}', function ($id) {
        $notification = auth()->user()->notifications()->findOrFail($id);
        $notification->delete();

        return redirect()->route('notifications.index')->with('success', 'Notification deleted successfully.');
    })->name('notifications.destroy');

    Route::get('/colleges', [CollegeController::class, 'index'])->name('college.index');
    Route::post('/colleges', [CollegeController::class, 'store'])->name('college.store');

    Route::get('/ranks', [RankController::class, 'index'])->name('rank.index');
    Route::post('/ranks', [RankController::class, 'store'])->name('rank.store');



    Route::get('/users', [UserController::class, 'index'])->name('user.index');
    Route::get('/users/create', function () {
        return view('user.create');
    })->name('user.create');
    Route::post('/users', [UserController::class, 'store'])->name('user.store');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('user.edit');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('user.destroy');


    // // Accessible only to authenticated users with the 'admin' role
    // Route::middleware(['auth', 'role:admin'])->group(function () {
    //     Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    //     Route::post('/admin/users', [AdminController::class, 'store']);
    // });

    // // Accessible only to authenticated users with the 'manager' role
    // Route::middleware(['auth', 'role:manager'])->group(function () {
    //     Route::get('/manager/reports', [ReportController::class, 'index']);
    // });
});

require __DIR__ . '/auth.php';
