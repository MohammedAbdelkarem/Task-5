<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\IssueController;
use App\Http\Controllers\LabelController;
use App\Http\Controllers\CommentController;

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


Route::prefix('issue-tracker')->group(function () {
    // Projects
    Route::apiResource('projects', ProjectController::class);

    // Issues
    Route::apiResource('issues', IssueController::class);
    Route::get('issues-open-by-project', [IssueController::class, 'openIssuesByProject']);
    Route::get('issues-urgent-open', [IssueController::class, 'urgentOpenIssues']);
    Route::get('issues-completed-by-user', [IssueController::class, 'completedIssuesByUser']);

    // Labels
    Route::apiResource('labels', LabelController::class);
    Route::get('labels-by-issue', [LabelController::class, 'labelsByIssue']);

    // Comments
    Route::apiResource('comments', CommentController::class);
    Route::get('comments-by-issue', [CommentController::class, 'commentsByIssue']);
    Route::get('comments-by-user', [CommentController::class, 'commentsByUser']);
});
