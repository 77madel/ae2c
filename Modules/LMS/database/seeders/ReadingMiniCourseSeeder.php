<?php

namespace Modules\LMS\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Modules\LMS\Models\Auth\Admin;
use Modules\LMS\Models\User;
use Modules\LMS\Models\Category;
use Modules\LMS\Models\Courses\Chapter;
use Modules\LMS\Models\Courses\Course;
use Modules\LMS\Models\Courses\CoursePrice;
use Modules\LMS\Models\Courses\CourseSetting;
use Modules\LMS\Models\Courses\Topic;
use Modules\LMS\Models\Courses\TopicType;
use Modules\LMS\Models\Courses\Topics\Reading;
use Modules\LMS\Models\Currency;
use Modules\LMS\Models\Language;
use Modules\LMS\Models\Courses\Level;
use Modules\LMS\Models\Courses\Subject;

class ReadingMiniCourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = Admin::where('email', 'superadmin@example.com')->first();
        if (!$admin) {
            $this->command?->warn('⚠️ Super admin introuvable. Exécutez RolesAndAdminsSeeder avant ReadingMiniCourseSeeder.');
            return;
        }

        $instructor = User::where('guard', 'instructor')->first();
        if (!$instructor) {
            $this->command?->warn('⚠️ Aucun instructeur trouvé. Le cours sera créé sans instructeur assigné.');
        }

        $category = Category::updateOrCreate(
            ['slug' => 'lecture-analyse'],
            ['title' => 'Lecture & Analyse']
        );

        $subject = Subject::updateOrCreate(
            ['name' => 'Analyse culturelle'],
            ['name' => 'Analyse culturelle']
        );

        $language = Language::updateOrCreate(
            ['code' => 'fr'],
            ['name' => 'Français', 'code' => 'fr']
        );

        $level = Level::updateOrCreate(
            ['name' => 'Avancé'],
            ['name' => 'Avancé']
        );

        $currency = Currency::firstOrCreate(
            ['code' => 'USD'],
            [
                'name' => 'usd',
                'symbol' => '$',
                'exchange_rate' => null,
                'status' => 1,
            ]
        );

        $readingType = TopicType::where('slug', 'reading')->first();
        if (!$readingType) {
            $readingType = TopicType::create([
                'name' => 'Reading',
                'slug' => 'reading',
            ]);
        }

        $courseData = [
            'title' => 'Lecture analytique : Un marché coloré à Dakar',
            'slug' => Str::slug('Lecture analytique : Un marché coloré à Dakar'),
            'short_description' => 'Analysez un reportage narratif sur le marché Sandaga et découvrez ses codes culturels.',
            'description' => '<p>Ce mini cours en deux chapitres vous plonge dans un texte riche en couleurs et en symboles :</p><ul><li>Contexte historique et socio-économique</li><li>Lecture guidée du texte</li><li>Analyse culturelle & quiz express</li><li>Consignes de commentaire composé</li></ul>',
            'duration' => '3 heures',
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

        if ($instructor) {
            $course->instructors()->syncWithoutDetaching([$instructor->id]);
        }

        $course->languages()->sync([$language->id]);
        $course->levels()->sync([$level->id]);

        CoursePrice::updateOrCreate(
            ['course_id' => $course->id],
            [
                'price' => 300,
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
            ]
        );

        $chapters = [
            [
                'title' => 'Chapitre 1 — Cartographie du marché',
                'order' => 1,
                'topics' => [
                    [
                        'title' => 'Contexte historique',
                        'description' => 'Présentation du marché Sandaga, de son histoire et de sa place dans l’économie locale.',
                    ],
                    [
                        'title' => 'Portraits croisés',
                        'description' => 'Lecture guidée des passages décrivant Laye, Awa et les touristes.',
                    ],
                    [
                        'title' => 'Mini-quiz contexte',
                        'description' => 'Quiz rapide (3 questions) pour valider la compréhension du contexte socio-économique.',
                    ],
                ],
            ],
            [
                'title' => 'Chapitre 2 — Analyse culturelle et devoir',
                'order' => 2,
                'topics' => [
                    [
                        'title' => 'Teranga et sociabilité',
                        'description' => 'Analyse du concept de teranga et du rôle des échanges dans le récit.',
                    ],
                    [
                        'title' => 'Consignes du commentaire',
                        'description' => 'Instructions pour rédiger un commentaire composé en trois axes (commerce, culture, identité).',
                    ],
                    [
                        'title' => 'Mini-quiz méthodologie',
                        'description' => 'Deux questions pour vérifier la compréhension de la structure du commentaire.',
                    ],
                ],
            ],
        ];

        foreach ($chapters as $chapterData) {
            $chapter = Chapter::updateOrCreate(
                [
                    'course_id' => $course->id,
                    'order' => $chapterData['order'],
                ],
                [
                    'title' => $chapterData['title'],
                ]
            );

            $topicIds = [];

            foreach ($chapterData['topics'] as $index => $topicData) {
                $reading = Reading::updateOrCreate(
                    [
                        'topic_type_id' => $readingType->id,
                        'title' => $topicData['title'],
                    ],
                    [
                        'description' => $topicData['description'],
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
                        'order' => $index + 1,
                    ]
                );

                $topicIds[] = $topic->id;
            }

            Topic::where('chapter_id', $chapter->id)
                ->whereNotIn('id', $topicIds)
                ->delete();
        }

        $this->command?->info('✅ Cours de lecture « Un marché coloré à Dakar » créé avec succès (prix : 300).');
    }
}

