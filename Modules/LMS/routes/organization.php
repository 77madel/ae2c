<?php

use Illuminate\Support\Facades\Route;
use Modules\LMS\Http\Controllers\Admin\Courses\ChapterController;
use Modules\LMS\Http\Controllers\Admin\Courses\Quizzes\QuestionController;
use Modules\LMS\Http\Controllers\Admin\Courses\Quizzes\QuizController;
use Modules\LMS\Http\Controllers\Admin\Courses\Quizzes\QuizQuestionController;
use Modules\LMS\Http\Controllers\Admin\Courses\Quizzes\QuizTypeController;
use Modules\LMS\Http\Controllers\Admin\Courses\Topics\TopicController;
use Modules\LMS\Http\Controllers\Admin\Localization\CountryController;
use Modules\LMS\Http\Controllers\Admin\Localization\StateController;
use Modules\LMS\Http\Controllers\Organization\Courses\Bundle\BundleController;
use Modules\LMS\Http\Controllers\Organization\BundlePurchaseController;
use Modules\LMS\Http\Controllers\Organization\CourseController;
use Modules\LMS\Http\Controllers\Organization\Courses\CourseController as OrganizationCourseController;
use Modules\LMS\Http\Controllers\Organization\EnrollmentController;
use Modules\LMS\Http\Controllers\Organization\Courses\TagController;
use Modules\LMS\Http\Controllers\Organization\DashboardController;
use Modules\LMS\Http\Controllers\Organization\InstructorController;
use Modules\LMS\Http\Controllers\Organization\StudentController;
use Modules\LMS\Http\Controllers\Organization\NoticesBoardController;
use Modules\LMS\Http\Controllers\Organization\NotificationController;
use Modules\LMS\Http\Controllers\Organization\PayoutController;
use Modules\LMS\Http\Controllers\Organization\ReviewController;
use Modules\LMS\Http\Controllers\Organization\SaleController;
use Modules\LMS\Http\Controllers\Organization\SettingController;
use Modules\LMS\Http\Controllers\Organization\SupportController;
use Modules\LMS\Http\Controllers\Organization\ReportsController;

Route::group(
    ['prefix' => 'org', 'as' => 'organization.', 'middleware' => ['auth', 'role:Organization', 'checkInstaller', 'verify-org-access', 'check.session.token']],
    function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('logout', [DashboardController::class, 'logout'])->name('logout');
        // Route::get('students', [DashboardController::class, 'students'])->name('student.list'); // Désactivé - remplacé par organizationStudents
        Route::get('students/profile/{id}', [DashboardController::class, 'profile'])->name('student.profile');
        Route::get('wishlists', [DashboardController::class, 'wishlists'])->name('wishlist');
        Route::delete('wishlists/{id}', [DashboardController::class, 'removeWishlist'])->name('remove.wishlist');

        Route::get('searching-suggestion', [DashboardController::class, 'searchingSuggestion'])->name('searching.suggestion');
        Route::get('notification', [NotificationController::class, 'history'])->name('notification.history');
        Route::get('notification/read/{id}', [NotificationController::class, 'notificationHistoryStatus'])->name('notification.history.status');
        Route::delete('notification/delete/{id}', [NotificationController::class, 'notificationHistoryDelete'])->name('notification.history.delete');
        Route::get('notification/read-all', [NotificationController::class, 'notificationReadAll'])->name('notification.read.all');

        /* Course Purchase for Organizations */
        Route::get('courses', [CourseController::class, 'index'])->name('courses.index');
        Route::get('courses/my', [CourseController::class, 'index'])->name('courses.my'); // Alias pour compatibilité
        Route::get('courses/{course}', [CourseController::class, 'show'])->name('courses.show');
        Route::post('courses/{course}/purchase', [CourseController::class, 'purchase'])->name('courses.purchase');
        Route::get('courses/{course}/purchase/success', [CourseController::class, 'purchaseSuccess'])->name('courses.purchase.success');
        Route::get('courses/{course}/purchase/cancel', [CourseController::class, 'purchaseCancel'])->name('courses.purchase.cancel');
        Route::get('courses/{course}/purchase/callback', [CourseController::class, 'purchaseCallback'])->name('courses.purchase.callback');
        Route::post('courses/{course}/purchase/callback', [CourseController::class, 'purchaseCallback'])->name('courses.purchase.callback.post');

        /* Bundle Purchase for Organizations */
        Route::get('bundles/catalog', [BundlePurchaseController::class, 'index'])->name('bundles.index');
        Route::get('bundles/{bundle}', [BundlePurchaseController::class, 'show'])->name('bundles.show');
        Route::post('bundles/{bundle}/purchase', [BundlePurchaseController::class, 'purchase'])->name('bundles.purchase');
        Route::get('bundles/{bundle}/purchase/success', [BundlePurchaseController::class, 'purchaseSuccess'])->name('bundles.purchase.success');
        Route::get('bundles/{bundle}/purchase/cancel', [BundlePurchaseController::class, 'purchaseCancel'])->name('bundles.purchase.cancel');
        Route::match(['get', 'post'], 'bundles/{bundle}/purchase/callback', [BundlePurchaseController::class, 'purchaseCallback'])->name('bundles.purchase.callback');

        /* Enrollment Links Management */
        Route::get('enrollment-links', [DashboardController::class, 'enrollmentLinks'])->name('enrollment-links.index');
        Route::patch('enrollment-links/{link}/quota', [DashboardController::class, 'updateEnrollmentLinkQuota'])->name('enrollment-links.update-quota');

        /* Students and Progress Management */
        Route::get('students', [DashboardController::class, 'organizationStudents'])->name('students.index');
        Route::get('student/list', function() {
            return redirect()->route('organization.students.index');
        })->name('student.list'); // Alias pour compatibilité
        Route::get('students/{student}/progress', [DashboardController::class, 'studentProgress'])->name('students.progress');
        Route::get('students/export', [DashboardController::class, 'exportStudents'])->name('students.export');

        Route::resource('student', StudentController::class)->only(['create', 'store', 'edit', 'update']);

        Route::resource('instructor', InstructorController::class);
        Route::get('instructor/profile/{id}', [InstructorController::class, 'profile'])->name('instructor.profile');
        Route::put('instructor/restore/{id}', [InstructorController::class, 'restore'])->name('instructor.restore');
        Route::get('instructors/status-change/{id}', [InstructorController::class, 'statusChange'])->name('instructor.status');
        Route::get('instructor/{id}/translate/{locale}', [InstructorController::class, 'edit'])->name('instructor.translate');
        Route::get('instructor/verify-email/{id}', [InstructorController::class, 'verifyEmail'])->name('instructor.verify.email');

        /* course */
        Route::get('course', [OrganizationCourseController::class, 'index'])->name('course.index');
        // Les organisations ne peuvent plus créer de cours - seul l'admin le fait
        // Route::get('course/create', [OrganizationCourseController::class, 'create'])->name('course.create');
        // Route::post('course', [OrganizationCourseController::class, 'store'])->name('course.store');
        Route::get('course/{course}/edit', [OrganizationCourseController::class, 'edit'])->name('course.edit');
        Route::get('course/{course}/translate/{locale}', [OrganizationCourseController::class, 'translate'])->name('course.translate');
        Route::put('course/{course}', [OrganizationCourseController::class, 'update'])->name('course.update');
        Route::delete('course/{course}', [OrganizationCourseController::class, 'destroy'])->name('course.destroy');
        Route::post('tag', [TagController::class, 'store'])->name('tag.store');

        /* bundles - affichage uniquement */
        Route::get('bundle', [BundleController::class, 'index'])->name('bundle.index');

        Route::prefix('course')->group(
            function () {
                Route::get('delete-information', [OrganizationCourseController::class, 'deleteInformation'])->name('course.delete.information');
                Route::get('image-remove/{id}', [OrganizationCourseController::class, 'deleteImage'])->name('course.multiple.image.delete');
                Route::resource('chapter', ChapterController::class);
                Route::get('chapter-sorted', [ChapterController::class, 'chapterSorted'])->name('chapter.sorted');
                Route::resource('topic', TopicController::class);
                Route::get('assignment-file-delete/{id}', [TopicController::class, 'assignmentFileDelete'])->name('assignment.file.delete');
                Route::get('topic-sorted', [TopicController::class, 'topicSorted'])->name('topic.sorted');
                Route::get('chapter-topic-type/{type}', [TopicController::class, 'topicType'])->name('chapter.topic.type');
                Route::get('tag-search', [OrganizationCourseController::class, 'tagSearch'])->name('tag.search');
            }
        );

        /* quizzes */

        Route::prefix('quizzes')->group(
            function () {
                Route::resource('quiz-type', QuizTypeController::class);
                Route::resource('question', QuestionController::class);
                Route::resource('answer', QuestionController::class);
                Route::resource('quiz', QuizController::class)->names('quiz');
                Route::resource('quiz-question', QuizQuestionController::class);
                Route::get('quiz-question-sorted', [QuizQuestionController::class, 'quizQuestionSorted']);
                Route::get('searching-suggestion', [QuizQuestionController::class, 'searchingSuggestion']);
            }
        );

        Route::group(['prefix' => 'financial'], function () {
            Route::get('sale', [SaleController::class, 'index'])->name('sale.index');
            Route::get('payout', [PayoutController::class, 'index'])->name('payout.index');
            Route::post('payout', [PayoutController::class, 'payoutRequest'])->name('payout.request');
        });

        Route::get('setting', [SettingController::class, 'index'])->name('setting');
        Route::post('profile', [SettingController::class, 'profileUpdate'])->name('profile.update');
        Route::get('skill-remove/{id}', [SettingController::class, 'removeSkill'])->name('skill.remove');
        Route::get('delete-info-setting/{type}/{id}', [SettingController::class, 'settingInformationUser'])->name('setting.info.delete');

        /* localization */

        Route::prefix('localization')->group(function () {
            Route::get('country-status-change/{id}', [CountryController::class, 'statusChange'])->name('country.status');
            Route::get('country-state/{id}', [CountryController::class, 'stateGetByCountry'])->name('country.state');
            Route::get('state-city/{id}', [StateController::class, 'cityGetByState']);
        });

        /* Notification */
        Route::resource('noticeboard', NoticesBoardController::class);

        /* supports */
        Route::resource('supports', SupportController::class);
        Route::get('reply/{id}', [SupportController::class, 'reply'])->name('reply');
        Route::post('ticket-reply', [SupportController::class, 'ticketReply'])->name('ticket.reply');
        Route::post('ticket-close/{ticket_id}', [SupportController::class, 'ticketClose'])->name('ticket.close');

        Route::group(['prefix' => 'review'], function () {
            Route::resource('course-review', ReviewController::class);
        });

        /* Reports & Statistics */
        Route::group(['prefix' => 'reports', 'as' => 'reports.'], function () {
            Route::get('/', [ReportsController::class, 'index'])->name('index');
            Route::get('/participants', [ReportsController::class, 'participants'])->name('participants');
            Route::get('/courses', [ReportsController::class, 'courses'])->name('courses');
            Route::get('/usage', [ReportsController::class, 'usage'])->name('usage');

            Route::get('/export/participants', [ReportsController::class, 'exportParticipants'])->name('participants.export');
            Route::get('/export/courses', [ReportsController::class, 'exportCourses'])->name('courses.export');
            Route::get('/export/usage', [ReportsController::class, 'exportUsage'])->name('usage.export');
        });
    }
);

// Routes d'inscription via lien d'organisation déplacées vers web.php
