<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CourseController;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\CommentController;

// Public authentication routes
Route::post('/register', [AuthController::class, 'register'])
    ->middleware('throttle:5,1');

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1');

// Protected mobile application routes
Route::middleware('auth:sanctum')->group(function () {

    // Authentication
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    Route::get('/user', function (Request $request) {
        return response()->json([
            'success' => true,
            'data' => $request->user(),
        ]);
    });

    // Courses
    Route::get('/courses', [CourseController::class, 'index']);
    Route::get('/my-courses', [CourseController::class, 'myCourses']);
    Route::get('/courses/{course}', [CourseController::class, 'show']);

    Route::post('/courses/{course}/enroll', [CourseController::class, 'enroll']);
    Route::delete('/courses/{course}/enroll', [CourseController::class, 'unenroll']);

    // Discussions
    Route::get('/posts', [PostController::class, 'index']);
    Route::post('/posts', [PostController::class, 'store']);
    Route::get('/posts/{post}', [PostController::class, 'show']);
    Route::put('/posts/{post}', [PostController::class, 'update']);
    Route::patch('/posts/{post}', [PostController::class, 'update']);
    Route::delete('/posts/{post}', [PostController::class, 'destroy']);

    // Comments
    Route::post('/posts/{post}/comments', [CommentController::class, 'store']);
    Route::delete(
        '/posts/{post}/comments/{comment}',
        [CommentController::class, 'destroy']
    );
});
