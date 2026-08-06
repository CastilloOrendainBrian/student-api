<?php

use App\Http\Controllers\StudentController;
use App\Http\Controllers\StudentSubscriptionController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\SubjectSubscriptionController;
use App\Http\Controllers\SubscriptionController;
use Illuminate\Support\Facades\Route;

Route::get('students/{student}/subjects', [StudentController::class, 'subjects']);
Route::apiResource('students', StudentController::class);
Route::apiResource('student-subscriptions', StudentSubscriptionController::class);
Route::apiResource('subjects', SubjectController::class);
Route::apiResource('subject-subscriptions', SubjectSubscriptionController::class);
Route::apiResource('subscriptions', SubscriptionController::class);