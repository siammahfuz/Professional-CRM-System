<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Auth\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\DealController;
use App\Http\Controllers\PipelineStageController;
use App\Http\Controllers\OpportunityController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductCategoryController;
use App\Http\Controllers\QuotationController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\EmailTemplateController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\LeadSourceController;
use App\Http\Controllers\NoteController;

Route::get('/', fn() => redirect()->route('dashboard'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.post');
    Route::get('/forgot-password', [ForgotPasswordController::class, 'show'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'send'])->name('password.email');
    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'show'])->name('password.reset');
    Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');
});

Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'password'])->name('profile.password');

    Route::middleware('permission:view leads')->group(function(){ Route::get('leads/export', [LeadController::class, 'export'])->name('leads.export'); Route::get('leads', [LeadController::class,'index'])->name('leads.index'); Route::get('leads/create', [LeadController::class,'create'])->name('leads.create')->middleware('permission:create leads'); Route::get('leads/{lead}', [LeadController::class,'show'])->name('leads.show'); Route::get('leads/{lead}/edit', [LeadController::class,'edit'])->name('leads.edit')->middleware('permission:edit leads'); });
    Route::post('leads', [LeadController::class,'store'])->name('leads.store')->middleware('permission:create leads');
    Route::put('leads/{lead}', [LeadController::class,'update'])->name('leads.update')->middleware('permission:edit leads');
    Route::delete('leads/{lead}', [LeadController::class,'destroy'])->name('leads.destroy')->middleware('permission:delete leads');
    Route::post('leads/import', [LeadController::class, 'import'])->name('leads.import')->middleware('permission:import leads');
    Route::post('leads/{lead}/convert', [LeadController::class, 'convert'])->name('leads.convert')->middleware('permission:edit leads');

    Route::resource('contacts', ContactController::class);
    Route::resource('customers', CustomerController::class);
    Route::resource('companies', CompanyController::class);
    Route::resource('lead-sources', LeadSourceController::class)->except(['show'])->middleware('permission:manage leads');

    Route::get('deals/pipeline', [DealController::class, 'pipeline'])->name('deals.pipeline')->middleware('permission:view deals');
    Route::post('deals/{deal}/stage', [DealController::class, 'updateStage'])->name('deals.stage')->middleware('permission:edit deals');
    Route::resource('deals', DealController::class);
    Route::resource('pipeline-stages', PipelineStageController::class)->except(['show'])->middleware('permission:manage deals');
    Route::resource('opportunities', OpportunityController::class);

    Route::post('tasks/{task}/status', [TaskController::class, 'updateStatus'])->name('tasks.status')->middleware('permission:edit tasks');
    Route::resource('tasks', TaskController::class);
    Route::resource('activities', ActivityController::class);
    Route::get('calendar', [CalendarController::class, 'index'])->name('calendar.index');
    Route::get('calendar/events', [CalendarController::class, 'events'])->name('calendar.events');

    Route::resource('product-categories', ProductCategoryController::class)->except(['show'])->middleware('permission:manage products');
    Route::resource('products', ProductController::class)->middleware('permission:view products');

    Route::get('quotations/{quotation}/pdf', [QuotationController::class, 'pdf'])->name('quotations.pdf')->middleware('permission:view quotations');
    Route::post('quotations/{quotation}/status', [QuotationController::class, 'status'])->name('quotations.status')->middleware('permission:edit quotations');
    Route::resource('quotations', QuotationController::class)->middleware('permission:view quotations');

    Route::get('invoices/{invoice}/pdf', [InvoiceController::class, 'pdf'])->name('invoices.pdf')->middleware('permission:view invoices');
    Route::post('invoices/{invoice}/status', [InvoiceController::class, 'status'])->name('invoices.status')->middleware('permission:edit invoices');
    Route::resource('invoices', InvoiceController::class)->middleware('permission:view invoices');

    Route::post('tickets/{ticket}/comment', [TicketController::class, 'comment'])->name('tickets.comment')->middleware('permission:view tickets');
    Route::resource('tickets', TicketController::class)->middleware('permission:view tickets');

    Route::resource('email-templates', EmailTemplateController::class)->middleware('permission:view email templates');
    Route::post('email-templates/{email_template}/log', [EmailTemplateController::class, 'logSend'])->name('email-templates.log')->middleware('permission:manage email templates');

    Route::get('reports', [ReportController::class, 'index'])->name('reports.index')->middleware('permission:view reports');
    Route::get('reports/export/{type}', [ReportController::class, 'export'])->name('reports.export')->middleware('permission:export reports');

    Route::resource('users', UserController::class)->except(['show'])->middleware('permission:manage users');
    Route::resource('roles', RoleController::class)->except(['show'])->middleware('permission:manage roles');
    Route::resource('departments', DepartmentController::class)->except(['show'])->middleware('permission:manage users');
    Route::resource('teams', TeamController::class)->except(['show'])->middleware('permission:manage users');

    Route::get('settings', [SettingController::class, 'index'])->name('settings.index')->middleware('permission:manage settings');
    Route::post('settings', [SettingController::class, 'update'])->name('settings.update')->middleware('permission:manage settings');

    Route::get('notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('notifications/{id}/read', [NotificationController::class, 'read'])->name('notifications.read');
    Route::post('notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.readAll');

    Route::get('audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index')->middleware('permission:view audit logs');
    Route::post('notes', [NoteController::class, 'store'])->name('notes.store');
    Route::delete('notes/{note}', [NoteController::class, 'destroy'])->name('notes.destroy');
});