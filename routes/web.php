<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Models\Task;
use Illuminate\Http\Request;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\InstructionController;
use App\Http\Controllers\SubmissionController;
use App\Http\Controllers\UploadController;
use App\Http\Controllers\AdminController;


/*
| Public
*/

Route::get('/', function () {
    return redirect('/dashboard');
});


/*
| Protected Routes
*/

Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard',[DashboardController::class,'index'])
        ->name('dashboard');


    /*
    | Tasks
    */

    Route::get('/tasks',[TaskController::class,'index'])
        ->name('tasks');

    Route::get('/task/{id}',[TaskController::class,'show'])
        ->name('task.show');


    /*
    | Instructions
    */

    Route::get('/instructions',[InstructionController::class,'index'])
        ->name('instructions');

    Route::get('/instruction/{id}',[InstructionController::class,'show'])
        ->name('instruction.show');


    /*
    | Submission
    */

    Route::post('/submit/{task}',[SubmissionController::class,'store'])
        ->name('submit');


    /*
    | Upload (Teacher + Admin)
    */

    Route::middleware(['role:teacher,admin'])->group(function(){

        Route::get('/upload',[UploadController::class,'index'])
            ->name('upload');

        Route::post('/upload',[UploadController::class,'store'])
            ->name('upload.store');

    });


    /*
    | Admin
    */

    Route::middleware(['role:admin'])->group(function(){

        Route::get('/admin',[AdminController::class,'index'])
            ->name('admin');

    });


    /*
    | Profile (Breeze)
    */

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});


/*
| API Routes
*/

Route::middleware(['auth'])->group(function () {

    // Get latest tasks (optional but useful)
    Route::get('/api/tasks', function () {
        return Task::latest()->take(5)->get();
    });

    // Mark task as completed
    Route::post('/api/tasks/{task}/complete', function (Task $task) {
        $task->completed = true;
        $task->save();

        return response()->json([
            'success' => true,
            'task_id' => $task->id
        ]);
    });

});


/*
| Auth Routes (Breeze)
*/

require __DIR__.'/auth.php';