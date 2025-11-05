<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;


use App\Http\Controllers\ExerciseController;
use App\Http\Controllers\ProgressController;
use App\Http\Controllers\Admin\HomeController as AdminHomeController;
use App\Http\Controllers\Admin\LessonController as AdminLessonController;
use App\Http\Controllers\Admin\ExerciseController as AdminExerciseController;
use App\Http\Controllers\Admin\CourseController as AdminCourseController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\User\ExerciseController as UserExerciseController;
use App\Http\Controllers\User\CourseController as UserCourseController;
use App\Http\Controllers\User\LessonController as UserLessonController;
use Illuminate\Support\Facades\File;
// Trang chính
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/vechungtoi', function () {
    return view('user.vechungtoi.index');
})->name('about');
Route::get('/myproduct', function () {
    return view('user.myproduct.index');
})->name('myproduct');


// trang lí thuyết
Route::get('/theory/{id}', function ($id) {
    // Bảo vệ: chỉ cho phép id từ 1 đến 6
    if (!in_array($id, range(1, 6))) {
        abort(404);
    }

    $path = resource_path("views/user/lesson/theory/{$id}.blade.php");
    if (!File::exists($path)) {
        abort(404);
    }

    return view("user.lesson.theory.$id");
})->name('lessons.theory');
// Hồ sơ
Route::get('/ho-so', [HomeController::class, 'profile'])->name('profile');

// Tiến độ (chỉ giữ 1 route)
Route::get('/tien-do', [ProgressController::class, 'index'])->name('progress.index');

// Bài tập
// Danh sách courses
Route::get('/courses', [\App\Http\Controllers\User\CourseController::class, 'index'])
    ->name('user.courses.index');

// Chi tiết course (hiển thị lessons)
Route::get('/courses/{course}', [\App\Http\Controllers\User\CourseController::class, 'show'])
    ->name('courses.show');

// Chi tiết lesson (hiển thị exercises)
Route::get('/lessons/{lesson}', [\App\Http\Controllers\User\LessonController::class, 'show'])
    ->name('lessons.show');

// Chi tiết exercise
Route::get('/exercises/{exercise}', [\App\Http\Controllers\User\ExerciseController::class, 'show'])
    ->name('exercises.show');


Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminHomeController::class, 'index'])->name('home');

    Route::resource('courses', AdminCourseController::class);
    Route::resource('courses', AdminCourseController::class);
    Route::resource('lessons', AdminLessonController::class);
    Route::resource('exercises', AdminExerciseController::class);
    // Route::resource('users', AdminUserController::class);
    // Route::resource('reports', AdminReportController::class)->only(['index']);
    Route::get('courses', [AdminCourseController::class, 'index'])->name('courses.index');
    route::get('lesson', [AdminLessonController::class, 'index'])->name('lesson.index');
    route::get('exercises', [AdminExerciseController::class, 'index'])->name('exercises.index');
    Route::get('courses/{course}/lessons-json', [AdminExerciseController::class, 'getLessonsByCourse'])
        ->name('courses.lessons.json');
    // lessons

    Route::get('courses/{course}/lessons/create', [AdminLessonController::class, 'create'])->name('lessons.create');
    Route::post('courses/{course}/lessons', [AdminLessonController::class, 'store'])->name('lessons.store');
    Route::get('lessons/{lesson}/edit', [AdminLessonController::class, 'edit'])->name('lessons.edit');
    Route::put('lessons/{lesson}', [AdminLessonController::class, 'update'])->name('lessons.update');
    Route::delete('lessons/{lesson}', [AdminLessonController::class, 'destroy'])->name('lessons.destroy');

    // exercises
    Route::get('lessons/{lesson}/exercises/create', [AdminExerciseController::class, 'create'])->name('exercises.create');
    Route::post('lessons/{lesson}/exercises', [AdminExerciseController::class, 'store'])->name('exercises.store');
    Route::get('exercises/{exercise}/edit', [AdminExerciseController::class, 'edit'])->name('exercises.edit');
    Route::put('exercises/{exercise}', [AdminExerciseController::class, 'update'])->name('exercises.update');
    Route::delete('exercises/{exercise}', [AdminExerciseController::class, 'destroy'])->name('exercises.destroy');
});

