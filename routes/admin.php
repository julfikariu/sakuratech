<?php

use App\Http\Controllers\Admin\AttachmentController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\InvoiceController;
use App\Http\Controllers\Admin\LeadController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\PortfolioController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\TaskController;
use App\Http\Controllers\Admin\TeamMemberController;
use App\Http\Controllers\Admin\TicketController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    // Resourceful routes for contacts (index, create, store, show, edit, update, destroy)
    Route::resource('contacts', ContactController::class)->names('contacts');

    // Manage Roles
    Route::resource('role', RoleController::class)->except('create', 'show', 'edit');

    // Manage Permissions
    Route::resource('permission', PermissionController::class)->except('create', 'show', 'edit');

    // Assign Permissions to Roles
    Route::get('role/{role}/permissions', [RoleController::class, 'editPermissions'])->name('role.permissions.edit');
    Route::put('role/{role}/permissions', [RoleController::class, 'updatePermissions'])->name('role.permissions.update');

    // Manage Clients
    Route::resource('clients', ClientController::class)->names('clients');
    Route::get('clients/{client}/projects', [ClientController::class, 'projects'])->name('clients.projects');
    Route::get('clients/{client}/invoices', [ClientController::class, 'invoices'])->name('clients.invoices');
    Route::get('clients/{client}/payments', [ClientController::class, 'payments'])->name('clients.payments');
    Route::get('clients/{client}/notes', [ClientController::class, 'notes'])->name('clients.notes');
    Route::get('clients/{client}/files', [ClientController::class, 'files'])->name('clients.files');
    Route::post('clients/{client}/upload-file', [ClientController::class, 'uploadFile'])->name('clients.upload-file');
    Route::delete('clients/delete-file/{attachment}', [ClientController::class, 'deleteFile'])->name('clients.delete-file');
    Route::get('clients/{client}/change-password', [ClientController::class, 'changePasswordForm'])->name('clients.change-password.form');
    Route::post('clients/{client}/change-password', [ClientController::class, 'changePassword'])->name('clients.change-password');
    Route::get('clients/{client}/tickets', [ClientController::class, 'tickets'])->name('clients.tickets');

    // Manage Portfolios
    Route::resource('portfolios', PortfolioController::class)->names('portfolios');

    // Manage Leads
    Route::resource('leads', LeadController::class)->names('leads');

    // Manage Services
    Route::resource('services', ServiceController::class)->names('services');
    Route::post('services/{service}/toggle-status', [ServiceController::class, 'toggleStatus'])->name('services.toggle-status');
    Route::post('services/{service}/toggle-featured', [ServiceController::class, 'toggleFeatured'])->name('services.toggle-featured');
    Route::post('services/reorder', [ServiceController::class, 'reorder'])->name('services.reorder');

    // Manage Projects
    Route::resource('projects', ProjectController::class)->names('projects');
    Route::get('projects/{project}/files', [ProjectController::class, 'files'])->name('projects.files');
    Route::get('projects/{project}/notes', [ProjectController::class, 'notes'])->name('projects.notes');
    Route::post('projects/{project}/upload-file', [ProjectController::class, 'uploadFile'])->name('projects.upload-file');
    Route::delete('projects/delete-file/{attachment}', [ProjectController::class, 'deleteFile'])->name('projects.delete-file');
    Route::get('projects/{project}/tickets', [ProjectController::class, 'tickets'])->name('projects.tickets');

    // Note CRUD
    Route::post('notes', [\App\Http\Controllers\Admin\NoteController::class, 'store'])->name('notes.store');
    Route::put('notes/{note}', [\App\Http\Controllers\Admin\NoteController::class, 'update'])->name('notes.update');
    Route::delete('notes/{note}', [\App\Http\Controllers\Admin\NoteController::class, 'destroy'])->name('notes.destroy');

    // Manage Tickets
    Route::resource('tickets', TicketController::class)->names('tickets');
    Route::post('tickets/{ticket}/change-status', [\App\Http\Controllers\Admin\TicketController::class, 'changeStatus'])->name('tickets.change-status');

    // Manage Tasks
    Route::resource('tasks', TaskController::class)->names('tasks');
    Route::get('tasks/{task}/checklists', [TaskController::class, 'checklists'])->name('tasks.checklists');
    Route::get('tasks/{task}/checklists/create', [TaskController::class, 'createChecklist'])->name('tasks.checklists.create');
    Route::post('tasks/{task}/checklists', [TaskController::class, 'storeChecklist'])->name('tasks.checklists.store');
    Route::get('tasks/{task}/checklists/{checklist}/edit', [TaskController::class, 'editChecklist'])->name('tasks.checklists.edit');
    Route::put('tasks/{task}/checklists/{checklist}', [TaskController::class, 'updateChecklist'])->name('tasks.checklists.update');
    Route::delete('tasks/{task}/checklists/{checklist}', [TaskController::class, 'destroyChecklist'])->name('tasks.checklists.destroy');

    // Task comments
    Route::post('tasks/{task}/comments', [TaskController::class, 'storeComment'])->name('tasks.comments.store');
    Route::put('tasks/{task}/comments/{comment}', [TaskController::class, 'updateComment'])->name('tasks.comments.update');
    Route::delete('tasks/{task}/comments/{comment}', [TaskController::class, 'destroyComment'])->name('tasks.comments.destroy');

    // Checklist comments
    Route::post('tasks/{task}/checklists/{checklist}/comments', [TaskController::class, 'storeChecklistComment'])->name('tasks.checklists.comments.store');
    Route::put('tasks/{task}/checklists/{checklist}/comments/{comment}', [TaskController::class, 'updateChecklistComment'])->name('tasks.checklists.comments.update');
    Route::delete('tasks/{task}/checklists/{checklist}/comments/{comment}', [TaskController::class, 'destroyChecklistComment'])->name('tasks.checklists.comments.destroy');

    // Ticket replies
    Route::post('tickets/{ticket}/replies', [\App\Http\Controllers\Admin\TicketReplyController::class, 'store'])->name('tickets.replies.store');
    Route::delete('tickets/{ticket}/replies/{reply}', [\App\Http\Controllers\Admin\TicketReplyController::class, 'destroy'])->name('tickets.replies.destroy');

    // Manage Invoices
    Route::resource('invoices', InvoiceController::class)->names('invoices');
    Route::get('invoices/{invoice}/download', [InvoiceController::class, 'download'])->name('invoices.download');

    // Manage Payments
    Route::resource('payments', PaymentController::class)->names('payments');

    Route::get('/get-projects-by-client/{client}', [ProjectController::class, 'getProjectsByClient'])->name('get-projects-by-client');

    // Manage Team Member
    Route::resource('team-members', TeamMemberController::class)->names('team-members');

    // Settings
    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('general', [SettingController::class, 'general'])->name('general');
        Route::post('general', [SettingController::class, 'updateGeneral'])->name('general.update');
    });

    // General Attachment Deletion
    Route::delete('attachments/{attachment}', [AttachmentController::class, 'destroy'])->name('attachments.destroy');

});

Route::get('/attachments/download/{attachment}', [AttachmentController::class, 'download'])->name('attachments.download')->middleware('auth');
