<?php

use App\Http\Controllers\Admin\AdminControler;
use App\Http\Controllers\Admin\CertificateContoler;
use App\Http\Controllers\Admin\CollegeController;
use App\Http\Controllers\Admin\CourseControler;
use App\Http\Controllers\Admin\DepartmentControler;
use App\Http\Controllers\Admin\StudentControler;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('front.index');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');



    //Department Routes
    Route::get('/department/all', [DepartmentControler::class, 'AllDepartment'])->name('all.department');
    Route::get('/department/add', [DepartmentControler::class, 'AddDepartment'])->name('add.department');
    Route::post('/department/store', [DepartmentControler::class, 'StoreDepartment'])->name('store.department');
    Route::get('/department/edit/{id}', [DepartmentControler::class, 'EditDepartment'])->name('edit.department');
    Route::post('/department/update/{id}', [DepartmentControler::class, 'UpdateDepartment'])->name('update.department');
    Route::get('/department/delete/{id}', [DepartmentControler::class, 'DestroyDepartment'])->name('delete.department');


    //course
    Route::get('/course/all', [CourseControler::class, 'AllCourse'])->name('all.course');
    Route::get('/course/add', [CourseControler::class, 'AddCourse'])->name('add.course');
    Route::post('/course/store', [CourseControler::class, 'StoreCourse'])->name('store.course');
    Route::get('/course/edit/{id}', [CourseControler::class, 'EditCourse'])->name('edit.course');
    Route::post('/course/update/{id}', [CourseControler::class, 'UpdateCourse'])->name('update.course');
    Route::get('/course/delete/{id}', [CourseControler::class, 'DestroyCourse'])->name('delete.course');


    //student
    Route::get('/student/all', [StudentControler::class, 'AllStudent'])->name('all.student');
    Route::get('/student/add', [StudentControler::class, 'CreateStudent'])->name('add.student');
    Route::post('/student/store', [StudentControler::class, 'StoreStudent'])->name('store.student');
    Route::get('/student/edit/{id}', [StudentControler::class, 'EditStudent'])->name('edit.student');
    Route::post('/student/update/{id}', [StudentControler::class, 'UpdateStudent'])->name('update.student');
    Route::get('/student/delete/{id}', [StudentControler::class, 'DestroyStudent'])->name('delete.student');


    //college
    Route::get('/college/all', [CollegeController::class, 'AllCollege'])->name('all.college');
    Route::get('/college/add', [CollegeController::class, 'CreateCollege'])->name('add.college');
    Route::post('/college/store', [CollegeController::class, 'StoreCollege'])->name('store.college');
    Route::get('/college/edit/{id}', [CollegeController::class, 'EditCollege'])->name('edit.college');
    Route::post('/college/update/{id}', [CollegeController::class, 'UpdateCollege'])->name('update.college');
    Route::get('/college/delete/{id}', [CollegeController::class, 'DestroyCollege'])->name('delete.college');

    //Certificate
    Route::get('/certificate/all', [CertificateContoler::class, 'AllCertificate'])->name('all.certificate');
    Route::get('/certificate/print/{id}', [CertificateContoler::class, 'PrintCertificate'])->name('certificate.show');


    //Admin Logout
    Route::get('/logout', [AdminControler::class, 'AdminLogOut'])->name('admin.logout');

});

require __DIR__.'/auth.php';
