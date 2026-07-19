<?php

use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AssistantController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClubController;
use App\Http\Controllers\GpaController;
use App\Http\Controllers\LostFoundController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\StudyMaterialController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| CampusIQ API Routes
|--------------------------------------------------------------------------
| All routes are prefixed with /api. Authenticated routes use Laravel
| Sanctum bearer tokens issued at /login and /register.
*/

// ---- Public ----
// ---- Public ----
Route::middleware('throttle:6,1')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/forgot-password', [\App\Http\Controllers\PasswordResetController::class, 'sendCode']);
    Route::post('/reset-password', [\App\Http\Controllers\PasswordResetController::class, 'reset']);
    Route::post('/verify-reset-code', [\App\Http\Controllers\PasswordResetController::class, 'verifyCode']);
});

// ---- Authenticated (student + admin) ----
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/profile', [ProfileController::class, 'show']);
    Route::put('/profile', [ProfileController::class, 'update']);

    Route::get('/announcements', [AnnouncementController::class, 'index']);
    Route::post('/announcements', [AnnouncementController::class, 'store']); // admin-checked in controller
    Route::put('/announcements/{announcement}', [AnnouncementController::class, 'update']);
    Route::delete('/announcements/{announcement}', [AnnouncementController::class, 'destroy']);

    Route::get('/materials', [StudyMaterialController::class, 'index']);
    Route::post('/materials', [StudyMaterialController::class, 'store']);
    Route::get('/materials/{material}/download', [StudyMaterialController::class, 'download']);
    Route::patch('/materials/{material}/approve', [StudyMaterialController::class, 'approve']);
    Route::delete('/materials/{material}', [StudyMaterialController::class, 'destroy']);

    Route::get('/lost-found', [LostFoundController::class, 'index']);
    Route::post('/lost-found', [LostFoundController::class, 'store']);
    Route::put('/lost-found/{lostFound}', [LostFoundController::class, 'updateStatus']);

    Route::get('/clubs', [ClubController::class, 'index']);
    Route::post('/clubs', [ClubController::class, 'store']);
    Route::put('/clubs/{club}', [ClubController::class, 'update']);
    Route::delete('/clubs/{club}', [ClubController::class, 'destroy']);

    Route::get('/schedule', [ScheduleController::class, 'index']);
    Route::post('/schedule', [ScheduleController::class, 'store']);
    Route::delete('/schedule/{schedule}', [ScheduleController::class, 'destroy']);

    Route::post('/gpa/calculate', [GpaController::class, 'calculate']);
    Route::post('/gpa/predict', [GpaController::class, 'predict']);
    Route::post('/gpa/records', [GpaController::class, 'storeRecord']);
    Route::get('/gpa/records', [GpaController::class, 'records']);

    Route::post('/assistant/chat', [AssistantController::class, 'chat']);

    // ---- Admin only (enforced in controller via isAdmin()) ----
    Route::get('/users', [UserController::class, 'index']);
    Route::delete('/users/{user}', [UserController::class, 'destroy']);

    Route::get('/discussions', [\App\Http\Controllers\DiscussionController::class, 'index']);
    Route::post('/discussions', [\App\Http\Controllers\DiscussionController::class, 'store']);
    Route::delete('/discussions/{question}', [\App\Http\Controllers\DiscussionController::class, 'destroy']);
    Route::post('/discussions/{question}/react', [\App\Http\Controllers\DiscussionController::class, 'reactQuestion']);
    Route::post('/discussions/{question}/answers', [\App\Http\Controllers\DiscussionController::class, 'storeAnswer']);
    Route::get('/discussions/unread-count', [\App\Http\Controllers\DiscussionController::class, 'unreadCount']);
    Route::post('/discussions/mark-read', [\App\Http\Controllers\DiscussionController::class, 'markRead']);
    Route::delete('/discussions/answers/{answer}', [\App\Http\Controllers\DiscussionController::class, 'destroyAnswer']);
    Route::post('/discussions/answers/{answer}/react', [\App\Http\Controllers\DiscussionController::class, 'reactAnswer']);
});