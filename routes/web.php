<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\SectionController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\ExamAttemptController;
use App\Http\Controllers\ResultController;

/*
|--------------------------------------------------------------------------
| Home
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index']);

/*
|--------------------------------------------------------------------------
| Create Exam
|--------------------------------------------------------------------------
*/
Route::get('/exam/create', [ExamController::class, 'create']);
Route::post('/exam/store', [ExamController::class, 'store']);

/*
|--------------------------------------------------------------------------
| Resume Exam
|--------------------------------------------------------------------------
*/
Route::get('/exam/resume', [ExamController::class, 'showResume']);
Route::post('/exam/resume', [ExamController::class, 'resumeExam']);

/*
|--------------------------------------------------------------------------
| Sections
|--------------------------------------------------------------------------
*/
Route::get('/exam/{exam}/sections', [SectionController::class, 'create']);
Route::post('/exam/{exam}/sections', [SectionController::class, 'store']);

/*
|--------------------------------------------------------------------------
| Questions
|--------------------------------------------------------------------------
*/
Route::get('/exam/{exam}/questions', [QuestionController::class, 'create']);
Route::post('/exam/{exam}/questions', [QuestionController::class, 'store']);
Route::post('/exam/{exam}/questions/ajax', [QuestionController::class, 'storeAjax']);

Route::post('/question/{question}/update', [QuestionController::class, 'updateAjax'])
    ->name('question.update.ajax');

Route::delete('/question/{question}', [QuestionController::class, 'destroyAjax'])
    ->name('question.destroy.ajax');

Route::get('/exam/{exam}/questions/review', [QuestionController::class, 'review']);

/*
|--------------------------------------------------------------------------
| Start Exam
|--------------------------------------------------------------------------
*/
Route::get('/exam/start', [ExamAttemptController::class, 'showStartForm']);
Route::post('/exam/start', [ExamAttemptController::class, 'startExam']);

/*
|--------------------------------------------------------------------------
| Attempt & Submit Exam
|--------------------------------------------------------------------------
*/
Route::get('/exam/{exam}/attempt/{student}', [ExamAttemptController::class, 'attempt']);
Route::post('/exam/submit', [ExamAttemptController::class, 'submitExam']);

/*
|--------------------------------------------------------------------------
| Result
|--------------------------------------------------------------------------
*/
Route::get('/exam/result', [ResultController::class, 'showResult'])
    ->name('exam.result.show');
