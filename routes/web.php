<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\StudentProfileController;
use App\Http\Controllers\UserReportController;
use App\Http\Controllers\ClubController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\AnnouncementController;

use App\Http\Controllers\AuditionRegistrationController;
use App\Http\Controllers\AuditionEvaluationController;
use App\Http\Controllers\AuditionFinalListController;
use App\Http\Controllers\QualifiedListController;
use App\Http\Controllers\UpcomingAuditionController;
use App\Http\Livewire\Dashboard;
use App\Http\Livewire\Tables;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Landing page
Route::get('/', function () {
    return view('authentication.login');
});

// Authentication routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'processLogin'])->name('submit');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// Registration route (optional self-registration)
Route::get('/register', [AuthController::class, 'ShowRegistration'])->name('auth.register');
Route::post('/register', [AuthController::class, 'processRegistration'])->name('registerUser');

// Dashboard for all roles
Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');

// Reports & student profile
Route::get('/showUser', [UserReportController::class, 'showUsers'])->name('showUsers');
Route::get('/showStudent', [StudentProfileController::class, 'showStudents'])->name('showStudents');

// Club management
Route::resource('clubs', ClubController::class);

// Document handling
Route::resource('documents', DocumentController::class)->except(['show']);
Route::get('documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download');

// Document Tracking Route (Combined)
Route::get('documents', [DocumentController::class, 'index'])->name('documents.index');

// Announcements
Route::resource('announcements', AnnouncementController::class);



//Superadmin Audition Management Routes
Route::resource('audition-registrations', AuditionRegistrationController::class)->except(['create', 'store']);
Route::get('audition-registrations/sync', [AuditionRegistrationController::class, 'syncData'])->name('audition-registrations.sync');
Route::get('audition-registrations/export', [AuditionRegistrationController::class, 'export'])->name('audition-registrations.export');
Route::post('audition-registrations/bulk-update', [AuditionRegistrationController::class, 'bulkUpdateStatus'])->name('audition-registrations.bulk-update');
Route::get('audition-registrations/statistics', [AuditionRegistrationController::class, 'getStatistics'])->name('audition-registrations.statistics');
Route::resource('audition-evaluations', AuditionEvaluationController::class)->except(['index', 'show']);
Route::get('audition-evaluations', [AuditionEvaluationController::class, 'index'])->name('audition-evaluations.index');
Route::get('audition-evaluations/{evaluation}', [AuditionEvaluationController::class, 'show'])->name('audition-evaluations.show');
Route::get('audition-registrations/{auditionRegistration}/evaluate', [AuditionEvaluationController::class, 'evaluate'])->name('auditions.evaluations.create');
Route::post('audition-registrations/{auditionRegistration}/evaluate', [AuditionEvaluationController::class, 'store'])->name('auditions.evaluations.store');
Route::get('audition-evaluations/{evaluation}/edit', [AuditionEvaluationController::class, 'edit'])->name('auditions.evaluations.edit');
Route::put('audition-evaluations/{evaluation}', [AuditionEvaluationController::class, 'update'])->name('auditions.evaluations.update');
Route::delete('audition-evaluations/{evaluation}', [AuditionEvaluationController::class, 'destroy'])->name('auditions.evaluations.destroy');
Route::get('audition-evaluations-statistics', [AuditionEvaluationController::class, 'statistics'])->name('audition-evaluations.statistics');

//Superadmin Upcoming Auditions Routes
Route::resource('upcoming-auditions', UpcomingAuditionController::class);
Route::post('upcoming-auditions/{upcomingAudition}/mark-completed', [UpcomingAuditionController::class, 'markAsCompleted'])->name('upcoming-auditions.mark-completed');
Route::post('upcoming-auditions/{upcomingAudition}/send-reminder', [UpcomingAuditionController::class, 'sendReminder'])->name('upcoming-auditions.send-reminder');

//Superadmin Final List Routes
Route::prefix('audition-final-list')->name('audition-final-list.')->group(function () {
    Route::get('/', [AuditionFinalListController::class, 'index'])->name('index');
    Route::get('/review', [AuditionFinalListController::class, 'reviewEvaluations'])->name('review');
    Route::post('/{registration}/approve', [AuditionFinalListController::class, 'approveRegistration'])->name('approve');
    Route::post('/lock', [AuditionFinalListController::class, 'lockApprovedList'])->name('lock');
    Route::post('/unlock', [AuditionFinalListController::class, 'unlockFinalList'])->name('unlock');
    Route::get('/final-list', [AuditionFinalListController::class, 'viewFinalList'])->name('final-list');
    Route::get('/statistics', [AuditionFinalListController::class, 'approvalStatistics'])->name('statistics');
    Route::get('/export-results', [AuditionFinalListController::class, 'exportFinalResults'])->name('export-results');
    Route::get('/export-documents', [AuditionFinalListController::class, 'exportDocumentStatus'])->name('export-documents');
});

//Admin Auditionee Records Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('auditionees', \App\Http\Controllers\Admin\AuditioneeController::class);
    
    // Admin Evaluation Routes
    Route::get('auditionees/{auditionee}/evaluate', [\App\Http\Controllers\Admin\AuditioneeEvaluationController::class, 'evaluate'])->name('auditionees.evaluate');
    Route::post('auditionees/{auditionee}/evaluations', [\App\Http\Controllers\Admin\AuditioneeEvaluationController::class, 'store'])->name('auditionees.evaluations.store');
    Route::get('auditionees/evaluations', [\App\Http\Controllers\Admin\AuditioneeEvaluationController::class, 'index'])->name('auditionees.evaluations.index');
    Route::get('auditionees/evaluations/{evaluation}', [\App\Http\Controllers\Admin\AuditioneeEvaluationController::class, 'show'])->name('auditionees.evaluations.show');
    Route::get('auditionees/evaluations/{evaluation}/edit', [\App\Http\Controllers\Admin\AuditioneeEvaluationController::class, 'edit'])->name('auditionees.evaluations.edit');
    Route::put('auditionees/evaluations/{evaluation}', [\App\Http\Controllers\Admin\AuditioneeEvaluationController::class, 'update'])->name('auditionees.evaluations.update');
    Route::get('auditionees/evaluations-statistics', [\App\Http\Controllers\Admin\AuditioneeEvaluationController::class, 'statistics'])->name('auditionees.evaluations.statistics');

    
    Route::resource('submissions', \App\Http\Controllers\Admin\SubmissionController::class)->except(['create', 'store', 'edit', 'update', 'destroy']);
        Route::post('submissions/{submission}/evaluate', [\App\Http\Controllers\Admin\SubmissionController::class, 'evaluate'])->name('submissions.evaluate');
        Route::post('submissions/{submission}/submit-to-superadmin', [\App\Http\Controllers\Admin\SubmissionController::class, 'submitToSuperadmin'])->name('submissions.submit-to-superadmin');
        Route::post('submissions/{submission}/notify-student', [\App\Http\Controllers\Admin\SubmissionController::class, 'notifyStudent'])->name('submissions.notify-student');
        Route::get('submissions/{submission}/download', [\App\Http\Controllers\Admin\SubmissionController::class, 'download'])->name('submissions.download');
        Route::get('submissions-send-alerts', [\App\Http\Controllers\Admin\SubmissionController::class, 'sendAlerts'])->name('submissions.send-alerts');
});



// Qualified List Management Routes (Admin)
Route::resource('qualified-lists', QualifiedListController::class);
Route::post('qualified-lists/{qualifiedList}/submit', [QualifiedListController::class, 'submit'])->name('qualified-lists.submit');
Route::get('qualified-lists/{qualifiedList}/export-excel', [QualifiedListController::class, 'exportExcel'])->name('qualified-lists.export-excel');
Route::get('qualified-lists/{qualifiedList}/export-pdf', [QualifiedListController::class, 'exportPdf'])->name('qualified-lists.export-pdf');

// Superadmin Final List Approval Routes
Route::prefix('superadmin/auditions/final-lists')->name('superadmin.auditions.final-lists.')->group(function () {
    Route::get('/', [\App\Http\Controllers\SuperAdmin\FinalListController::class, 'index'])->name('index');
    Route::get('/create', [\App\Http\Controllers\SuperAdmin\FinalListController::class, 'create'])->name('create');
    Route::post('/', [\App\Http\Controllers\SuperAdmin\FinalListController::class, 'store'])->name('store');
    Route::get('/{finalList}', [\App\Http\Controllers\SuperAdmin\FinalListController::class, 'show'])->name('show');
    Route::get('/{finalList}/edit', [\App\Http\Controllers\SuperAdmin\FinalListController::class, 'edit'])->name('edit');
    Route::put('/{finalList}', [\App\Http\Controllers\SuperAdmin\FinalListController::class, 'update'])->name('update');
    Route::delete('/{finalList}', [\App\Http\Controllers\SuperAdmin\FinalListController::class, 'destroy'])->name('destroy');
    Route::post('/{finalList}/approve', [\App\Http\Controllers\SuperAdmin\FinalListController::class, 'approve'])->name('approve');
    Route::post('/{finalList}/reject', [\App\Http\Controllers\SuperAdmin\FinalListController::class, 'reject'])->name('reject');
    Route::get('/{finalList}/export-pdf', [\App\Http\Controllers\SuperAdmin\FinalListController::class, 'exportPdf'])->name('export-pdf');
});

// Club directory table
Route::get('tables', Tables::class, 'index')->name('Club-directory');


//SUPERADMIN: Manage Admins/Head Coaches (role: admin)
Route::prefix('superadmin/users')->name('manage.users.')->group(function () {
    Route::get('/', [AuthController::class, 'showUserList'])->name('index');      // index
    Route::get('/create', [AuthController::class, 'showCreateForm'])->name('create');  // create user form
    Route::post('/store', [AuthController::class, 'processRegistration'])->name('store'); // process create
    Route::get('/{user}/edit', [AuthController::class, 'editUser'])->name('edit');       // edit
    Route::put('/{user}', [AuthController::class, 'updateUser'])->name('update');        // update
    Route::delete('/{user}', [AuthController::class, 'destroyUser'])->name('destroy');   // delete
});


