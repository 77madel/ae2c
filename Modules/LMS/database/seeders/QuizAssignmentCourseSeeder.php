<?php

namespace Modules\LMS\Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Modules\LMS\Enums\QuestionTypes;
use Modules\LMS\Models\Auth\Admin;
use Modules\LMS\Models\User;
use Modules\LMS\Models\Category;
use Modules\LMS\Models\Courses\Chapter;
use Modules\LMS\Models\Courses\Course;
use Modules\LMS\Models\Courses\CoursePrice;
use Modules\LMS\Models\Courses\CourseSetting;
use Modules\LMS\Models\Courses\Level;
use Modules\LMS\Models\Courses\Subject;
use Modules\LMS\Models\Courses\Topic;
use Modules\LMS\Models\Courses\TopicType;
use Modules\LMS\Models\Courses\Topics\Assignment;
use Modules\LMS\Models\Courses\Topics\Quiz;
use Modules\LMS\Models\Courses\Topics\Quizzes\Answer;
use Modules\LMS\Models\Courses\Topics\Quizzes\Question;
use Modules\LMS\Models\Courses\Topics\Quizzes\QuestionAnswer;
use Modules\LMS\Models\Courses\Topics\Quizzes\QuizQuestion;
use Modules\LMS\Models\Courses\Topics\Quizzes\QuizType;
use Modules\LMS\Models\Courses\Topics\Reading;
use Modules\LMS\Models\Currency;
use Modules\LMS\Models\Language;

class QuizAssignmentCourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = Admin::first();
        if (!$admin) {
            $this->command?->warn('⚠️ Aucun administrateur trouvé. Exécutez RolesAndAdminsSeeder avant ce seeder.');
            return;
        }

        $instructorUser = User::where('guard', 'instructor')->first();
        if (!$instructorUser) {
            $this->command?->warn('⚠️ Aucun utilisateur instructeur trouvé (guard = instructor).');
            return;
        }

        $instructorProfileId = $instructorUser->userable?->id;
        if (!$instructorProfileId) {
            $this->command?->warn("⚠️ L'utilisateur instructeur {$instructorUser->id} n'a pas de profil lié.");
            return;
        }

        $category = Category::updateOrCreate(
            ['title' => 'Gestion Agile'],
            ['title' => 'Gestion Agile']
        );

        $subject = Subject::updateOrCreate(
            ['name' => 'Pilotage Scrum'],
            ['name' => 'Pilotage Scrum']
        );

        $language = Language::updateOrCreate(
            ['code' => 'fr'],
            ['name' => 'Français', 'code' => 'fr']
        );

        $level = Level::updateOrCreate(
            ['name' => 'Intermédiaire +'],
            ['name' => 'Intermédiaire +']
        );

        $currency = Currency::first();
        if (!$currency) {
            $currency = Currency::create([
                'name' => 'usd',
                'code' => 'USD',
                'symbol' => '$',
                'exchange_rate' => null,
                'status' => 1,
            ]);
        }

        $readingTopicType = TopicType::updateOrCreate(
            ['slug' => 'reading'],
            ['name' => 'Reading']
        );

        $quizTopicType = TopicType::updateOrCreate(
            ['slug' => 'quiz'],
            ['name' => 'Quiz']
        );

        $assignmentTopicType = TopicType::updateOrCreate(
            ['slug' => 'assignment'],
            ['name' => 'Assignment']
        );

        $gradedQuizType = QuizType::updateOrCreate(
            ['slug' => 'grade'],
            ['name' => 'Grade']
        );

        $courseData = [
            'title' => 'Gestion agile : du sprint au livrable',
            'slug' => Str::slug('Gestion agile : du sprint au livrable'),
            'short_description' => 'Apprenez à orchestrer un sprint Scrum complet, de la planification à la livraison, avec quiz et devoir évalués.',
            'description' => '<p>Cette formation combine théorie et pratique pour prendre en main un sprint agile :</p><ul><li>Planification et découpage des user stories</li><li>Simulation de daily stand-up</li><li>Évaluation par quiz chronométré</li><li>Devoir noté : livrable de sprint avec critères fournis</li></ul>',
            'duration' => '8 heures',
            'status' => 'Approved',
            'thumbnail' => 'default-course-thumbnail.jpg',
            'category_id' => $category->id,
            'subject_id' => $subject->id,
            'admin_id' => $admin->id,
        ];

        $course = Course::updateOrCreate(
            ['slug' => $courseData['slug']],
            $courseData
        );

        $course->instructors()->syncWithoutDetaching([
            $instructorUser->id => [
                'percentage' => 100,
                'is_main' => 1,
            ],
        ]);
        $course->languages()->sync([$language->id]);
        $course->levels()->sync([$level->id]);

        CoursePrice::updateOrCreate(
            ['course_id' => $course->id],
            [
                'price' => 350,
                'currency_id' => $currency->id,
                'platform_fee' => 0,
                'discount_flag' => 0,
            ]
        );

        CourseSetting::updateOrCreate(
            ['course_id' => $course->id],
            [
                'seat_capacity' => 150,
                'has_support' => 1,
                'is_certificate' => 1,
                'is_downloadable' => 0,
                'has_course_forum' => 1,
                'has_subscription' => 0,
                'is_wait_list' => 0,
                'is_free' => 0,
                'is_live' => 0,
                'is_upcoming' => 0,
                'sale_count_number' => 0,
            ]
        );

        $chaptersData = [
            [
                'title' => 'Sprint 0 : Préparation et vision produit',
                'order' => 1,
                'topics' => [
                    [
                        'type' => 'reading',
                        'title' => 'Définir la vision et les objectifs de sprint',
                        'order' => 1,
                        'content' => '<p><strong>Vision produit :</strong> identifiez la valeur apportée à l’utilisateur final et fixez un objectif mesurable pour le sprint en cours.</p><p><strong>Objectifs SMART :</strong> chaque sprint doit livrer un incrément concret, testé et prêt à être livré.</p>',
                    ],
                    [
                        'type' => 'reading',
                        'title' => 'Rôles Scrum et responsabilités clés',
                        'order' => 2,
                        'content' => '<ul><li><strong>Product Owner :</strong> priorise le backlog et maximise la valeur métier.</li><li><strong>Scrum Master :</strong> protège l’équipe, supprime les obstacles et anime les rituels.</li><li><strong>Équipe de développement :</strong> auto-organisée, responsable de la livraison de l’incrément.</li></ul>',
                    ],
                ],
            ],
            [
                'title' => 'Sprint Review : Quiz de validation',
                'order' => 2,
                'topics' => [
                    [
                        'type' => 'quiz',
                        'title' => 'Quiz : Planification de sprint & daily Scrum',
                        'duration' => '25 minutes',
                        'order' => 1,
                        'total_mark' => 20,
                        'pass_mark' => 12,
                        'retake' => 1,
                        'instruction' => 'Répondez aux questions à choix multiples pour valider votre compréhension de la planification et du suivi de sprint.',
                        'questions' => [
                            [
                                'name' => 'Quel est l’objectif principal du daily stand-up ?',
                                'mark' => 10,
                                'answers' => [
                                    ['text' => 'Synchroniser l’équipe et identifier les obstacles', 'correct' => true],
                                    ['text' => 'Reporter les tâches non terminées au Product Owner', 'correct' => false],
                                    ['text' => 'Présenter un rapport détaillé au sponsor', 'correct' => false],
                                    ['text' => 'Réaffecter toutes les user stories restantes', 'correct' => false],
                                ],
                            ],
                            [
                                'name' => 'Quel livrable doit être prêt à la fin d’une sprint review ?',
                                'mark' => 10,
                                'answers' => [
                                    ['text' => 'Un incrément potentiellement livrable', 'correct' => true],
                                    ['text' => 'Une nouvelle charte projet signée', 'correct' => false],
                                    ['text' => 'Un backlog entièrement vidé', 'correct' => false],
                                    ['text' => 'Une liste d’actions correctives validée par le CEO', 'correct' => false],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'title' => 'Sprint Retrospective : Devoir évalué',
                'order' => 3,
                'topics' => [
                    [
                        'type' => 'assignment',
                        'title' => 'Devoir : Préparer un livrable de sprint',
                        'duration' => '7 jours',
                        'order' => 1,
                        'total_mark' => 100,
                        'pass_mark' => 70,
                        'retake' => 0,
                        'submission_days' => 7,
                        'description' => '<p>Produisez un incrément de sprint accompagné : </p><ul><li>D’un backlog priorisé</li><li>D’un plan de sprint détaillant les user stories</li><li>D’un tableau de suivi quotidien</li><li>D’une analyse des risques et axes d’amélioration</li></ul>',
                    ],
                ],
            ],
        ];

        foreach ($chaptersData as $chapterData) {
            $chapter = Chapter::updateOrCreate(
                [
                    'course_id' => $course->id,
                    'order' => $chapterData['order'],
                ],
                [
                    'title' => $chapterData['title'],
                ]
            );

            $existingTopicIds = [];

            foreach ($chapterData['topics'] as $topicData) {
                switch ($topicData['type']) {
                    case 'reading':
                        $reading = Reading::updateOrCreate(
                            [
                                'topic_type_id' => $readingTopicType->id,
                                'title' => $topicData['title'],
                            ],
                            [
                                'description' => $topicData['content'] ?? '',
                            ]
                        );

                        $topic = Topic::updateOrCreate(
                            [
                                'chapter_id' => $chapter->id,
                                'course_id' => $course->id,
                                'topicable_id' => $reading->id,
                                'topicable_type' => Reading::class,
                            ],
                            [
                                'order' => $topicData['order'],
                            ]
                        );
                        $existingTopicIds[] = $topic->id;
                        break;

                    case 'quiz':
                        $quiz = Quiz::updateOrCreate(
                            [
                                'title' => $topicData['title'],
                            ],
                            [
                                'topic_type_id' => $quizTopicType->id,
                                'quiz_type_id' => $gradedQuizType->id,
                                'instructor_id' => $instructorProfileId,
                                'duration' => $topicData['duration'],
                                'total_mark' => $topicData['total_mark'],
                                'pass_mark' => $topicData['pass_mark'],
                                'total_retake' => $topicData['retake'],
                                'instruction' => $topicData['instruction'],
                                'is_random_question' => 0,
                                'is_certificate' => 0,
                                'status' => 1,
                                'expire_date' => null,
                            ]
                        );

                        $topic = Topic::updateOrCreate(
                            [
                                'chapter_id' => $chapter->id,
                                'course_id' => $course->id,
                                'topicable_id' => $quiz->id,
                                'topicable_type' => Quiz::class,
                            ],
                            [
                                'order' => $topicData['order'],
                            ]
                        );

                        if ($quiz->topic_id !== $topic->id) {
                            $quiz->update(['topic_id' => $topic->id]);
                        }

                        // Nettoyer les questions existantes pour éviter les doublons
                        $quiz->questions()->each(function (QuizQuestion $quizQuestion) {
                            $quizQuestion->questionAnswers()->delete();
                            $quizQuestion->delete();
                        });

                        $position = 1;
                        foreach ($topicData['questions'] as $questionData) {
                            $question = Question::updateOrCreate(
                                ['name' => $questionData['name']],
                                ['status' => 1]
                            );

                            $quizQuestion = QuizQuestion::create([
                                'quiz_id' => $quiz->id,
                                'question_id' => $question->id,
                                'question_type' => QuestionTypes::SINGLE,
                                'mark' => $questionData['mark'],
                                'position' => $position,
                            ]);

                            foreach ($questionData['answers'] as $answerData) {
                                $answer = Answer::updateOrCreate(
                                    ['name' => $answerData['text']],
                                    ['status' => 1]
                                );

                                QuestionAnswer::create([
                                    'quiz_question_id' => $quizQuestion->id,
                                    'answer_id' => $answer->id,
                                    'correct' => $answerData['correct'] ? 1 : 0,
                                ]);
                            }

                            $position++;
                        }

                        $existingTopicIds[] = $topic->id;
                        break;

                    case 'assignment':
                        $assignment = Assignment::updateOrCreate(
                            [
                                'topic_type_id' => $assignmentTopicType->id,
                                'title' => $topicData['title'],
                            ],
                            [
                                'duration' => $topicData['duration'],
                                'description' => $topicData['description'],
                                'total_mark' => $topicData['total_mark'],
                                'pass_mark' => $topicData['pass_mark'],
                                'retake_number' => $topicData['retake'],
                                'submission_date' => Carbon::now()->addDays($topicData['submission_days'] ?? 7),
                            ]
                        );

                        $topic = Topic::updateOrCreate(
                            [
                                'chapter_id' => $chapter->id,
                                'course_id' => $course->id,
                                'topicable_id' => $assignment->id,
                                'topicable_type' => Assignment::class,
                            ],
                            [
                                'order' => $topicData['order'],
                            ]
                        );

                        $existingTopicIds[] = $topic->id;
                        break;
                }
            }

            Topic::where('chapter_id', $chapter->id)
                ->whereNotIn('id', $existingTopicIds)
                ->delete();
        }

        $this->command?->info('✅ Cours « Gestion agile : du sprint au livrable » créé avec quiz et devoir liés à un instructeur.');
    }
}


