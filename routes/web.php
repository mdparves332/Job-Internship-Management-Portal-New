<?php
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AdminRecoveryPinController;
use App\Http\Controllers\StudentRecoveryPinController;
use App\Http\Controllers\CompanyRecoveryPinController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\StudentAuthController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\JobApplicationController;
use App\Http\Controllers\MyApplicationController;

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminJobController;
use App\Http\Controllers\AdminCompanyController;
use App\Http\Controllers\AdminMessageController;

use App\Http\Controllers\CompanyController;
use App\Http\Controllers\CompanyJobController;
use App\Http\Controllers\CompanyApplicationController;

use App\Http\Controllers\StudentMessageController;
use App\Http\Controllers\CompanyMessageController;
use App\Http\Controllers\ComplaintController;

use App\Http\Controllers\VivaController;
use App\Http\Controllers\PasswordRecoveryController;


// ==========================================
// WELCOME PAGE
// ==========================================

Route::get('/', function () {
    return view('welcome');
});


// ==========================================
// STUDENT MANAGEMENT
// ==========================================

Route::get('/student/register', [StudentController::class, 'create'])
    ->name('student.register');

Route::post('/student/register', [StudentController::class, 'store'])
    ->name('student.register.store');


// Student Login
Route::get('/student/login', [StudentAuthController::class, 'showLogin'])
    ->name('student.login');

Route::post('/student/login', [StudentAuthController::class, 'login'])
    ->name('student.login.submit');


// STUDENT PASSWORD RECOVERY
Route::get('/student/forgot-password', [
    PasswordRecoveryController::class, 'showForm'
])->defaults('type', 'student')
  ->name('student.password.recovery');

Route::post('/student/forgot-password/verify', [
    PasswordRecoveryController::class, 'verifyPin'
])->defaults('type', 'student')
  ->name('student.password.recovery.verify');

Route::get('/student/reset-password', [
    PasswordRecoveryController::class, 'showResetForm'
])->defaults('type', 'student')
  ->name('student.password.recovery.reset');

Route::post('/student/reset-password', [
    PasswordRecoveryController::class, 'resetPassword'
])->defaults('type', 'student')
  ->name('student.password.recovery.update');


// Student Dashboard & Logout
Route::get('/student/dashboard', [StudentAuthController::class, 'dashboard'])
    ->name('student.dashboard');

Route::post('/student/logout', [StudentAuthController::class, 'logout'])
    ->name('student.logout');


// ==========================================
// STUDENT RECOVERY PIN MANAGEMENT
// ==========================================

Route::get('/student/recovery-pin', [
    StudentRecoveryPinController::class, 'edit'
])->name('student.recovery-pin.edit');

Route::post('/student/recovery-pin', [
    StudentRecoveryPinController::class, 'update'
])->name('student.recovery-pin.update');


// Student Profile
Route::get('/student/profile', [StudentController::class, 'profile'])
    ->name('student.profile');

// Student CV View
Route::get('/student/cv/view', [StudentController::class, 'viewCv'])
    ->name('student.cv.view');

Route::put('/student/profile', [StudentController::class, 'updateProfile'])
    ->name('student.profile.update');

Route::put('/student/profile/password', [StudentController::class, 'updatePassword'])
    ->name('student.password.update');

Route::post('/student/profile/photo', [StudentAuthController::class, 'updateProfilePicture'])
    ->name('student.profile.photo');


// Student Complaint Management
Route::get('/student/complaints', [ComplaintController::class, 'index'])
    ->name('student.complaints.index');

Route::get('/student/complaints/create', [ComplaintController::class, 'create'])
    ->name('student.complaints.create');

Route::post('/student/complaints', [ComplaintController::class, 'store'])
    ->name('student.complaints.store');


// Student Admin Messages
Route::get('/student/admin-messages', [AdminMessageController::class, 'studentIndex'])
    ->name('student.admin-messages');


// ==========================================
// JOB MANAGEMENT
// ==========================================

Route::get('/jobs/create', [JobController::class, 'create'])
    ->name('jobs.create');

Route::post('/jobs/store', [JobController::class, 'store'])
    ->name('jobs.store');

Route::get('/jobs', [JobController::class, 'index'])
    ->name('jobs.index');

Route::get('/internships', [JobController::class, 'internships'])
    ->name('jobs.internships');

Route::get('/jobs/{id}', [JobController::class, 'show'])
    ->name('jobs.show');


// Job Application
Route::post('/jobs/{id}/apply', [JobApplicationController::class, 'apply'])
    ->name('jobs.apply');

Route::get('/student/my-applications', [MyApplicationController::class, 'index'])
    ->name('student.my-applications');


// ==========================================
// STUDENT MESSAGING
// ==========================================

Route::get('/student/messages/{companyId?}', [StudentMessageController::class, 'index'])
    ->name('student.messages');

Route::post('/student/messages/{companyId}', [StudentMessageController::class, 'store'])
    ->name('student.messages.store');


// ==========================================
// STUDENT VIVA MANAGEMENT
// ==========================================

Route::get('/student/vivas', [VivaController::class, 'studentIndex'])
    ->name('student.vivas');

Route::get('/student/vivas/{invitationId}', [VivaController::class, 'studentShow'])
    ->name('student.vivas.show');

Route::post('/student/vivas/{invitationId}/start', [VivaController::class, 'startOnline'])
    ->name('student.vivas.start');

Route::post('/student/vivas/{invitationId}/submit', [VivaController::class, 'submitOnline'])
    ->name('student.vivas.submit');


// ==========================================
// ADMIN MANAGEMENT
// ==========================================

// Admin Login
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])
    ->name('admin.login');

Route::post('/admin/login', [AdminAuthController::class, 'login'])
    ->name('admin.login.submit');


// Admin Dashboard
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])
    ->name('admin.dashboard');


// ==========================================
// ADMIN RECOVERY PIN MANAGEMENT
// ==========================================

Route::get('/admin/recovery-pins', [
    AdminRecoveryPinController::class, 'index'
])->name('admin.recovery-pins');

Route::post('/admin/recovery-pins/student/{id}', [
    AdminRecoveryPinController::class, 'generateStudentPin'
])->name('admin.recovery-pins.student');

Route::post('/admin/recovery-pins/company/{id}', [
    AdminRecoveryPinController::class, 'generateCompanyPin'
])->name('admin.recovery-pins.company');


// Admin Information Update
Route::put('/admin/information', [AdminController::class, 'updateInformation'])
    ->name('admin.information.update');


// Admin Student Management
Route::get('/admin/students', [AdminController::class, 'students'])
    ->name('admin.students');

Route::delete('/admin/students/{id}', [AdminController::class, 'destroyStudent'])
    ->name('admin.students.delete');


// Admin Applications
Route::get('/admin/applications', [AdminController::class, 'applications'])
    ->name('admin.applications');

Route::put('/admin/applications/{id}/{status}', [AdminController::class, 'updateApplicationStatus'])
    ->name('admin.applications.update');

Route::get('/admin/applications/{id}/view-cv', [AdminController::class, 'viewCv'])
    ->name('admin.applications.viewCv');


// Admin Complaint Management
Route::get('/admin/complaints', [AdminController::class, 'complaints'])
    ->name('admin.complaints');

Route::put('/admin/complaints/{id}', [AdminController::class, 'updateComplaint'])
    ->name('admin.complaints.update');


// Admin Warning and Message Management
Route::get('/admin/messages', [AdminMessageController::class, 'index'])
    ->name('admin.messages');

Route::post('/admin/messages', [AdminMessageController::class, 'store'])
    ->name('admin.messages.store');


// Admin Job Management
Route::get('/admin/jobs', [AdminJobController::class, 'index'])
    ->name('admin.jobs');

Route::put('/admin/jobs/{id}/status', [AdminJobController::class, 'updateStatus'])
    ->name('admin.jobs.update');

Route::delete('/admin/jobs/{id}', [AdminJobController::class, 'destroy'])
    ->name('admin.jobs.destroy');


// Admin Company Management
Route::get('/admin/companies', [AdminCompanyController::class, 'index'])
    ->name('admin.companies');

Route::get('/admin/companies/{id}', [AdminCompanyController::class, 'show'])
    ->name('admin.companies.show');

Route::put('/admin/companies/{id}/status', [AdminCompanyController::class, 'updateStatus'])
    ->name('admin.companies.updateStatus');

Route::delete('/admin/companies/{id}', [AdminCompanyController::class, 'destroy'])
    ->name('admin.companies.destroy');


// Admin Logout
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])
    ->name('admin.logout');


// ==========================================
// COMPANY MANAGEMENT
// ==========================================

// Company Registration
Route::get('/company/register', [CompanyController::class, 'showRegister'])
    ->name('company.register');

Route::post('/company/register', [CompanyController::class, 'register'])
    ->name('company.register.store');


// Company Login
Route::get('/company/login', [CompanyController::class, 'showLogin'])
    ->name('company.login');

Route::post('/company/login', [CompanyController::class, 'login'])
    ->name('company.login.submit');


// COMPANY PASSWORD RECOVERY
Route::get('/company/forgot-password', [
    PasswordRecoveryController::class, 'showForm'
])->defaults('type', 'company')
  ->name('company.password.recovery');

Route::post('/company/forgot-password/verify', [
    PasswordRecoveryController::class, 'verifyPin'
])->defaults('type', 'company')
  ->name('company.password.recovery.verify');

Route::get('/company/reset-password', [
    PasswordRecoveryController::class, 'showResetForm'
])->defaults('type', 'company')
  ->name('company.password.recovery.reset');

Route::post('/company/reset-password', [
    PasswordRecoveryController::class, 'resetPassword'
])->defaults('type', 'company')
  ->name('company.password.recovery.update');


// Company Dashboard
Route::get('/company/dashboard', [CompanyController::class, 'dashboard'])
    ->name('company.dashboard');


// ==========================================
// COMPANY RECOVERY PIN MANAGEMENT
// ==========================================

Route::get('/company/recovery-pin', [
    CompanyRecoveryPinController::class, 'edit'
])->name('company.recovery-pin.edit');

Route::post('/company/recovery-pin', [
    CompanyRecoveryPinController::class, 'update'
])->name('company.recovery-pin.update');


// Company Profile
Route::get('/company/profile', [CompanyController::class, 'profile'])
    ->name('company.profile');

Route::put('/company/profile', [CompanyController::class, 'updateProfile'])
    ->name('company.profile.update');

Route::put('/company/profile/password', [CompanyController::class, 'updatePassword'])
    ->name('company.password.update');


// Company Job Management
Route::get('/company/jobs/{id}/edit', [CompanyJobController::class, 'edit'])
    ->name('company.jobs.edit');

Route::put('/company/jobs/{id}', [CompanyJobController::class, 'update'])
    ->name('company.jobs.update');

Route::delete('/company/jobs/{id}', [CompanyJobController::class, 'destroy'])
    ->name('company.jobs.destroy');


// ==========================================
// COMPANY APPLICATION MANAGEMENT
// ==========================================

Route::get('/company/applications', [CompanyApplicationController::class, 'index'])
    ->name('company.applications');

Route::put('/company/applications/{id}/status', [CompanyApplicationController::class, 'updateStatus'])
    ->name('company.applications.update');

Route::get('/company/applications/{id}/view-cv', [CompanyApplicationController::class, 'viewCv'])
    ->name('company.applications.viewCv');

Route::get('/company/applications/{id}/download-cv', [CompanyApplicationController::class, 'downloadCv'])
    ->name('company.applications.downloadCv');


// ==========================================
// COMPANY VIVA MANAGEMENT
// ==========================================

Route::get('/company/applications/{applicationId}/viva/create', [VivaController::class, 'createInvitation'])
    ->name('company.viva.create');

Route::post('/company/applications/{applicationId}/viva', [VivaController::class, 'storeInvitation'])
    ->name('company.viva.store');

Route::get('/company/viva/{invitationId}/results', [VivaController::class, 'companyResults'])
    ->name('company.viva.results');


// ==========================================
// COMPANY MESSAGING
// ==========================================

Route::get('/company/messages/{studentId?}', [CompanyMessageController::class, 'index'])
    ->name('company.messages');

Route::post('/company/messages/{studentId}', [CompanyMessageController::class, 'store'])
    ->name('company.messages.store');


// Company Complaint Management
Route::get('/company/complaints', [ComplaintController::class, 'companyIndex'])
    ->name('company.complaints.index');

Route::get('/company/complaints/create', [ComplaintController::class, 'companyCreate'])
    ->name('company.complaints.create');

Route::post('/company/complaints', [ComplaintController::class, 'companyStore'])
    ->name('company.complaints.store');


// Company Admin Messages
Route::get('/company/admin-messages', [AdminMessageController::class, 'companyIndex'])
    ->name('company.admin-messages');


// Company Logout
Route::post('/company/logout', [CompanyController::class, 'logout'])
    ->name('company.logout');
