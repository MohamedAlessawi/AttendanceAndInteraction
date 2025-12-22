<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\TwoFactorController;

use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\SectionController;
use App\Http\Controllers\Admin\EnrollmentController;
use App\Http\Controllers\Admin\SectionScheduleController;
use App\Http\Controllers\Admin\LectureController;

use App\Http\Controllers\Student\StudentAttendanceController;
use App\Http\Controllers\Teacher\TeacherLectureController;

use App\Http\Controllers\Student\StudentLectureController;
use App\Http\Controllers\Teacher\TeacherLectureScheduleController;

use App\Http\Controllers\Admin\CourseAssignmentController;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Auth routes
// route::post('register',[RegisterController::class, 'register']);
Route::post('verify-email', [RegisterController::class, 'verifyEmail']);
Route::middleware('throttle:2,10')->post('resend-verification-code',[RegisterController::class,'resendVerificationCode'])
    ->name('resend.verification.code');;
Route::post('login', [LoginController::class, 'login'])
    ->name('login');
Route::post('refresh-token',[LoginController::class, 'refresh']);
Route::post('logout', [LoginController::class, 'logout'])->middleware('auth:sanctum');


Route::post('forgot-password', [ForgotPasswordController::class, 'sendResetCode']);
Route::post('reset-password', [ForgotPasswordController::class, 'reset']);


Route::middleware('auth:sanctum')->group(function () {
    Route::post('2fa/enable', [TwoFactorController::class, 'enable']);
    Route::post('2fa/disable', [TwoFactorController::class, 'disable']);
    Route::post('2fa/verify', [TwoFactorController::class, 'verify']);
});
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::post('register', [RegisterController::class, 'register']);
});


Route::middleware(['auth:sanctum', 'role:admin'])->prefix('admin')->group(function () {
    Route::post('register', [RegisterController::class, 'register']);
});


Route::middleware(['auth:sanctum', 'role:admin'])->prefix('admin')->group(function () {

    // Courses CRUD
    Route::post('courses', [CourseController::class, 'store']);
    Route::get('courses', [CourseController::class, 'index']);
    Route::get('courses/{id}', [CourseController::class, 'show']);
    Route::put('courses/{id}', [CourseController::class, 'update']);
    Route::delete('courses/{id}', [CourseController::class, 'destroy']);

    // Sections CRUD
    Route::post('sections', [SectionController::class, 'store']);
    Route::get('sections', [SectionController::class, 'index']);
    Route::get('sections/{id}', [SectionController::class, 'show']);
    Route::put('sections/{id}', [SectionController::class, 'update']);
    Route::delete('sections/{id}', [SectionController::class, 'destroy']);

    // Enrollments
    Route::post('enrollments', [EnrollmentController::class, 'store']);
    Route::get('enrollments', [EnrollmentController::class, 'index']);
    Route::get('enrollments/{id}', [EnrollmentController::class, 'show']);
    Route::delete('enrollments/{id}', [EnrollmentController::class, 'destroy']);
    Route::get('sections/{sectionId}/enrollments', [EnrollmentController::class, 'listBySection']);

    // Section schedules
    Route::post('section-schedules', [SectionScheduleController::class, 'store']);
    Route::get('section-schedules', [SectionScheduleController::class, 'index']);
    Route::get('section-schedules/{id}', [SectionScheduleController::class, 'show']);
    Route::put('section-schedules/{id}', [SectionScheduleController::class, 'update']);
    Route::delete('section-schedules/{id}', [SectionScheduleController::class, 'destroy']);
    Route::get('sections/{sectionId}/section-schedules', [SectionScheduleController::class, 'listBySection']);

    // Generate next week lectures
    Route::post('lectures/generate-next-week', [LectureController::class, 'generateNextWeek']);
});


// Student
Route::middleware(['auth:sanctum','role:student'])->prefix('student')->group(function () {
    Route::post('attendance/token', [StudentAttendanceController::class, 'token']);
    Route::post('attendance/heartbeat', [StudentAttendanceController::class, 'heartbeat']);
});

// Teacher
Route::middleware(['auth:sanctum','role:teacher'])->prefix('teacher')->group(function () {
    Route::post('lectures/{id}/start', [TeacherLectureController::class, 'start']);
    Route::post('lectures/{id}/end', [TeacherLectureController::class, 'end']);
    Route::get('lectures/{id}/attendance-live', [TeacherLectureController::class, 'live']);
});


// Student lectures
Route::middleware(['auth:sanctum','role:student'])->prefix('student')->group(function () {
    Route::get('lectures/week', [StudentLectureController::class, 'week']);
    Route::get('lectures/today', [StudentLectureController::class, 'today']);
});

// Teacher lectures
Route::middleware(['auth:sanctum','role:teacher'])->prefix('teacher')->group(function () {
    Route::get('lectures/week', [TeacherLectureScheduleController::class, 'week']);
    Route::get('lectures/today', [TeacherLectureScheduleController::class, 'today']);
});


Route::middleware(['auth:sanctum','role:admin'])->prefix('admin')->group(function () {
    Route::post('assignments', [CourseAssignmentController::class, 'store']);
    Route::get('assignments', [CourseAssignmentController::class, 'index']);
    Route::get('assignments/{id}', [CourseAssignmentController::class, 'show']);
    Route::put('assignments/{id}', [CourseAssignmentController::class, 'update']);
    Route::delete('assignments/{id}', [CourseAssignmentController::class, 'destroy']);
});

use App\Http\Controllers\Teacher\LectureQuestionController;
use App\Http\Controllers\Student\LectureQuestionAnswerController;
use App\Http\Controllers\Teacher\LectureInteractionReportController;

// Teacher Interaction
Route::middleware(['auth:sanctum','role:teacher'])->prefix('teacher')->group(function () {
    Route::post('questions', [LectureQuestionController::class,'store']);               // create question
    Route::get('lectures/{lectureId}/questions', [LectureQuestionController::class,'index']); // list questions
    Route::post('questions/publish', [LectureQuestionController::class,'publish']);     // publish => creates publication
    Route::post('publications/{id}/close', [LectureQuestionController::class,'close']); // close publication

    Route::get('lectures/{lectureId}/interaction-report', [LectureInteractionReportController::class,'show']);
});

// Student Interaction
Route::middleware(['auth:sanctum','role:student'])->prefix('student')->group(function () {
    Route::get('lectures/{lectureId}/active-questions', [LectureQuestionAnswerController::class,'active']);
    Route::post('answers', [LectureQuestionAnswerController::class,'answer']);
});

use App\Http\Controllers\Teacher\LectureChatController as TeacherChatController;
use App\Http\Controllers\Student\LectureChatController as StudentChatController;

Route::middleware(['auth:sanctum','role:teacher'])->prefix('teacher')->group(function () {
    Route::get('lectures/{lectureId}/chat', [TeacherChatController::class,'index']);
    Route::post('lectures/{lectureId}/chat', [TeacherChatController::class,'send']);
});

Route::middleware(['auth:sanctum','role:student'])->prefix('student')->group(function () {
    Route::get('lectures/{lectureId}/chat', [StudentChatController::class,'index']);
    Route::post('lectures/{lectureId}/chat', [StudentChatController::class,'send']);
});


Route::get('debug-time', function () {
    return response()->json([
        'app_timezone' => config('app.timezone'),
        'php_now' => date('Y-m-d H:i:s'),
        'carbon_now' => now()->toDateTimeString(),
        'db_now' => \DB::selectOne("SELECT NOW() as now")->now,
        'db_tz' => \DB::selectOne("SELECT @@session.time_zone as tz")->tz,
    ]);
});
