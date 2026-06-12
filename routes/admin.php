<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\BugReports\BugReportController as AdminBugReportController;
use App\Http\Controllers\Admin\Books\BookEditorController;
use App\Http\Controllers\Admin\Books\CreateBookController;
use App\Http\Controllers\Admin\Books\DeleteBookPageController;
use App\Http\Controllers\Admin\Books\DeleteBookLineController;
use App\Http\Controllers\Admin\Books\GenerateBookLineAudioController;
use App\Http\Controllers\Admin\Books\ListBookController;
use App\Http\Controllers\Admin\Books\StoreBookController;
use App\Http\Controllers\Admin\Books\StoreBookLineController;
use App\Http\Controllers\Admin\Books\StoreBookPageController;
use App\Http\Controllers\Admin\Books\EditBookController;
use App\Http\Controllers\Admin\Books\UpdateBookController;
use App\Http\Controllers\Admin\Books\UpdateBookInfoController;
use App\Http\Controllers\Admin\Books\UpdateBookLineController;
use App\Http\Controllers\Admin\Books\UpdateBookPageController;
use App\Http\Controllers\Admin\Books\UpdateBookPageImageController;
use App\Http\Controllers\Admin\Categories\CategoryController;
use App\Http\Controllers\Admin\Histories\HistoryOfExamController;
use App\Http\Controllers\Admin\Tags\TagController;
use App\Http\Controllers\Admin\Questions\CreateQuestionController;
use App\Http\Controllers\Admin\Questions\DeleteQuestionController;
use App\Http\Controllers\Admin\Questions\GenerateQuestionAudioController;
use App\Http\Controllers\Admin\Questions\EditQuestionController;
use App\Http\Controllers\Admin\Questions\ListQuestionController;
use App\Http\Controllers\Admin\Questions\StoreQuestionController;
use App\Http\Controllers\Admin\Questions\Types\MatchedGroupQuestionController;
use App\Http\Controllers\Admin\Questions\UpdateQuestionController;
use App\Http\Controllers\Admin\Quizs\CreateQuizController;
use App\Http\Controllers\Admin\Quizs\EditQuizController as QuizEditController;
use App\Http\Controllers\Admin\Quizs\ListQuizController;
use App\Http\Controllers\Admin\Quizs\StoreQuizController;
use App\Http\Controllers\Admin\Quizs\UpdateQuizController as QuizUpdateController;
use App\Http\Controllers\Admin\Settings\PageSettingController;
use App\Http\Controllers\Admin\Settings\UpdateSettingController;
use App\Http\Controllers\Admin\Subjects\CreateSubjectController;
use App\Http\Controllers\Admin\Subjects\EditSubjectController as SubjectEditController;
use App\Http\Controllers\Admin\Subjects\ListSubjectController;
use App\Http\Controllers\Admin\Subjects\StoreSubjectController;
use App\Http\Controllers\Admin\Subjects\UpdateSubjectController as SubjectUpdateController;
use App\Http\Controllers\Admin\Topics\AdminTopicController;
use App\Http\Controllers\Admin\Topics\CreateTopicController;
use App\Http\Controllers\Admin\Topics\EditTopicController as TopicEditController;
use App\Http\Controllers\Admin\Topics\ListTopicController;
use App\Http\Controllers\Admin\Topics\StoreTopicController;
use App\Http\Controllers\Admin\Topics\UpdateTopicController as TopicUpdateController;
use App\Http\Controllers\Admin\Orders\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\Stories\StoryController;
use App\Http\Controllers\Admin\Stories\StoryLessonImportController;
use App\Http\Controllers\Admin\StoryAccess\VerifiedOtpController as AdminStoryAccessVerifiedOtpController;
use App\Http\Controllers\Admin\Users\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
|
| Tất cả các route admin sử dụng prefix '/admin' và middleware 'admin'
| để đảm bảo chỉ user có quyền admin mới truy cập được
|
*/

Route::prefix('admin')->middleware(['auth', 'admin'])->name('admin.')->group(function () {

    // Dashboard
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard.report');

    // ── Admin only routes (mod không được truy cập) ───────────────────────────
    Route::middleware('admin_only')->group(function () {

    // Question Management
    Route::get('questions', [ListQuestionController::class, 'index'])->name('questions.index');
    Route::get('questions/create', [CreateQuestionController::class, 'create'])->name('questions.create');
    Route::post('questions', [StoreQuestionController::class, 'store'])->name('questions.store');
    Route::get('questions/{question}/edit', [EditQuestionController::class, 'edit'])->name('questions.edit');
    Route::put('questions/{question}', [UpdateQuestionController::class, 'update'])->name('questions.update');
    Route::post('questions/{question}/generate-audio', GenerateQuestionAudioController::class)
        ->name('questions.generate-audio');
    Route::delete('questions/{question}', [DeleteQuestionController::class, 'destroy'])->name('questions.destroy');
    Route::post('questions/bulk-delete', [DeleteQuestionController::class, 'bulkDelete'])->name('questions.bulk-delete');
    Route::post('questions/{question}/duplicate', [ListQuestionController::class, 'duplicate'])->name('questions.duplicate');

    // Question Type Specific Routes
    Route::get('questions/create/matched_group', [MatchedGroupQuestionController::class, 'create'])->name('questions.create.matched_group');
    Route::post('questions/matched_group', [MatchedGroupQuestionController::class, 'store'])->name('questions.store.matched_group');
    Route::get('questions/{question}/edit/matched_group', [MatchedGroupQuestionController::class, 'edit'])->name('questions.edit.matched_group');
    Route::put('questions/{question}/matched_group', [MatchedGroupQuestionController::class, 'update'])->name('questions.update.matched_group');

    // Subject Management
    // Custom controllers for list/create/edit/update
    Route::get('subjects', [ListSubjectController::class, 'index'])->name('subjects.index');
    Route::get('subjects/create', [CreateSubjectController::class, 'create'])->name('subjects.create');
    Route::post('subjects', [StoreSubjectController::class, 'store'])->name('subjects.store');
    Route::get('subjects/{subject}/edit', [SubjectEditController::class, 'edit'])->name('subjects.edit');
    Route::put('subjects/{subject}', [SubjectUpdateController::class, 'update'])->name('subjects.update');

    // Topic Management
    // Custom controllers for list/create/edit/update
    Route::get('topics', [ListTopicController::class, 'index'])->name('topics.index');
    Route::get('topics/create', [CreateTopicController::class, 'create'])->name('topics.create');
    Route::post('topics', [StoreTopicController::class, 'store'])->name('topics.store');
    Route::get('topics/{topic}/edit', [TopicEditController::class, 'edit'])->name('topics.edit');
    Route::put('topics/{topic}', [TopicUpdateController::class, 'update'])->name('topics.update');
    // Keep show/destroy/duplicate on AdminTopicController
    Route::get('topics/{topic}', [AdminTopicController::class, 'show'])->name('topics.show');
    Route::delete('topics/{topic}', [AdminTopicController::class, 'destroy'])->name('topics.destroy');
    Route::post('topics/bulk-delete', [ListTopicController::class, 'bulkDelete'])->name('topics.bulk-delete');
    Route::post('topics/{topic}/duplicate', [ListTopicController::class, 'duplicate'])->name('topics.duplicate');

    // Quiz Management
    // Custom controllers for list/create/edit/update
    Route::get('quizzes', [ListQuizController::class, 'index'])->name('quizzes.index');
    Route::get('quizzes/create', [CreateQuizController::class, 'create'])->name('quizzes.create');
    Route::post('quizzes', [StoreQuizController::class, 'store'])->name('quizzes.store');
    Route::get('quizzes/{quiz}/edit', [QuizEditController::class, 'edit'])->name('quizzes.edit');
    Route::put('quizzes/{quiz}', [QuizUpdateController::class, 'update'])->name('quizzes.update');

    // Orders (payments / game access)
    Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('orders/users/search', [AdminOrderController::class, 'searchUsers'])
        ->name('orders.users-search');
    Route::get('orders/create', [AdminOrderController::class, 'create'])->name('orders.create');
    Route::post('orders', [AdminOrderController::class, 'store'])->name('orders.store');
    Route::get('orders/{order}/edit', [AdminOrderController::class, 'edit'])->name('orders.edit');
    Route::put('orders/{order}', [AdminOrderController::class, 'update'])->name('orders.update');
    Route::patch('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.update-status');
    Route::delete('orders/{order}', [AdminOrderController::class, 'destroy'])->name('orders.destroy');

    // User Management
    Route::resource('users', UserController::class);
    Route::post('users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');
    Route::post('users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password');
    Route::post('users/{user}/proxy-login', [UserController::class, 'proxyLogin'])->name('users.proxy-login');
    Route::post('users/{user}/activate', [UserController::class, 'activate'])->name('users.activate');

    Route::get('story-access/verified-otps', [AdminStoryAccessVerifiedOtpController::class, 'index'])
        ->name('story-access.verified-otps.index');

    // Exam Results Management
    Route::get('exam-results', [HistoryOfExamController::class, 'index'])->name('exam-results.index');
    Route::get('exam-results/{attempt}', [HistoryOfExamController::class, 'show'])->name('exam-results.show');
    Route::delete('exam-results/{attempt}', [HistoryOfExamController::class, 'destroy'])->name('exam-results.destroy');
    Route::post('exam-results/bulk-delete', [HistoryOfExamController::class, 'bulkDelete'])->name('exam-results.bulk-delete');
    Route::post('exam-results/export', [HistoryOfExamController::class, 'export'])->name('exam-results.export');

    // Quiz Attempts & Results (Legacy - redirect to exam-results)
    Route::get('quiz-attempts', [HistoryOfExamController::class, 'index'])->name('quiz-attempts.index');
    Route::get('quiz-attempts/{attempt}', [HistoryOfExamController::class, 'show'])->name('quiz-attempts.show');
    Route::delete('quiz-attempts/{attempt}', [HistoryOfExamController::class, 'destroy'])->name('quiz-attempts.destroy');

    // Tag Management (Stories)
    Route::get('tags', [TagController::class, 'index'])->name('tags.index');
    Route::get('tags/create', [TagController::class, 'create'])->name('tags.create');
    Route::post('tags', [TagController::class, 'store'])->name('tags.store');
    Route::get('tags/{tag}/edit', [TagController::class, 'edit'])->name('tags.edit');
    Route::put('tags/{tag}', [TagController::class, 'update'])->name('tags.update');
    Route::delete('tags/{tag}', [TagController::class, 'destroy'])->name('tags.destroy');
    Route::post('tags/bulk-delete', [TagController::class, 'bulkDelete'])->name('tags.bulk-delete');

    // Category Management (Stories)
    Route::get('categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('categories/create', [CategoryController::class, 'create'])->name('categories.create');
    Route::post('categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::get('categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
    Route::put('categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');
    Route::post('categories/bulk-delete', [CategoryController::class, 'bulkDelete'])->name('categories.bulk-delete');

    // Story Management
    Route::get('stories/videos', [StoryController::class, 'searchVideos'])->name('stories.videos.search');
    Route::get('stories/create', [StoryController::class, 'create'])->name('stories.create');
    Route::post('stories', [StoryController::class, 'store'])->name('stories.store');
    Route::get('stories', [StoryController::class, 'index'])->name('stories.index');
    Route::get('stories/{course:id}/edit', [StoryController::class, 'edit'])->name('stories.edit');
    Route::post('stories/{course:id}/convert-image-webp', [StoryController::class, 'convertImageToWebp'])->name('stories.convert-image-webp');
    Route::put('stories/{course:id}', [StoryController::class, 'update'])->name('stories.update');
    Route::delete('stories/{course:id}', [StoryController::class, 'destroy'])->name('stories.destroy');
    Route::get('stories/{course:id}/lessons', [StoryController::class, 'lessons'])->name('stories.lessons');
    Route::get('stories/{course:id}/lessons/import/browse', [StoryLessonImportController::class, 'browse'])->name('stories.lessons.import.browse');
    Route::post('stories/{course:id}/lessons/import/preview', [StoryLessonImportController::class, 'preview'])->name('stories.lessons.import.preview');
    Route::post('stories/{course:id}/lessons/import', [StoryLessonImportController::class, 'store'])->name('stories.lessons.import.store');
    Route::post('stories/{course:id}/lessons/import/repair', [StoryLessonImportController::class, 'repair'])->name('stories.lessons.import.repair');
    Route::put('stories/{course:id}/lessons/reorder', [StoryController::class, 'reorderLessons'])->name('stories.lessons.reorder');
    Route::put('stories/{course:id}/lessons/{lesson}', [StoryController::class, 'updateLesson'])->name('stories.lessons.update');
    Route::patch('stories/{course:id}/lessons/{lesson}/name', [StoryController::class, 'updateLessonName'])->name('stories.lessons.update-name');
    Route::put('stories/{course:id}/lessons/{lesson}/video', [StoryController::class, 'updateLessonVideo'])->name('stories.lessons.update-video');
    Route::delete('stories/{course:id}/lessons/{lesson}', [StoryController::class, 'destroyLesson'])->name('stories.lessons.destroy');

    // System Settings
    Route::get('settings', [PageSettingController::class, 'index'])->name('settings.index');
    Route::post('settings', [UpdateSettingController::class, 'update'])->name('settings.update');

    }); // end admin_only

    // Bug reports — admin (3) và mod (4)
    Route::get('bug-reports', [AdminBugReportController::class, 'index'])->name('bug-reports.index');
    Route::get('bug-reports/{bugReport}', [AdminBugReportController::class, 'show'])->name('bug-reports.show');
    Route::put('bug-reports/{bugReport}', [AdminBugReportController::class, 'update'])->name('bug-reports.update');

    // ── Books Management ──────────────────────────────────────────────────────
    Route::get('books', [ListBookController::class, 'index'])->name('books.index');
    Route::get('books/create', [CreateBookController::class, '__invoke'])->name('books.create');
    Route::post('books', [StoreBookController::class, '__invoke'])->name('books.store');
    Route::get('books/{book}/edit', [EditBookController::class, '__invoke'])->name('books.edit');
    Route::post('books/{book}/edit', [UpdateBookInfoController::class, '__invoke'])->name('books.update-info');
    Route::get('books/{book}/editor', [BookEditorController::class, '__invoke'])->name('books.editor');
    Route::put('books/{book}', [UpdateBookController::class, '__invoke'])->name('books.update');
    Route::delete('books/{book}', [ListBookController::class, 'destroy'])->name('books.destroy');

    // Book Pages (JSON API — called from Editor via axios)
    Route::post('books/{book}/pages', [StoreBookPageController::class, '__invoke'])->name('books.pages.store');
    Route::put('books/{book}/pages/{page}', [UpdateBookPageController::class, '__invoke'])->name('books.pages.update');
    Route::delete('books/{book}/pages/{page}', [DeleteBookPageController::class, '__invoke'])->name('books.pages.destroy');
    Route::post('books/{book}/pages/{page}/image', [UpdateBookPageImageController::class, '__invoke'])->name('books.pages.update-image');

    // Book Lines (JSON API — called from Editor via axios)
    Route::post('books/{book}/pages/{page}/lines', [StoreBookLineController::class, '__invoke'])->name('books.lines.store');
    Route::put('books/{book}/pages/{page}/lines/{line}', [UpdateBookLineController::class, '__invoke'])->name('books.lines.update');
    Route::delete('books/{book}/pages/{page}/lines/{line}', [DeleteBookLineController::class, '__invoke'])->name('books.lines.destroy');
    Route::post('books/{book}/pages/{page}/lines/{line}/generate-audio', [GenerateBookLineAudioController::class, '__invoke'])->name('books.lines.generate-audio');

    // Media Upload
    Route::post('media/upload-image', [\App\Http\Controllers\Admin\Media\UploadController::class, 'uploadImage'])->name('media.upload-image');
});
