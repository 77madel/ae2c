<?php

namespace Modules\LMS\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Modules\LMS\Models\Auth\Admin;
use Modules\LMS\Models\Auth\User;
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
use Modules\LMS\Models\Level;
use Modules\LMS\Models\Subject;

class ReadingCourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = Admin::where('email', 'superadmin@example.com')->first();
        if (!$admin) {
            $this->command?->warn('⚠️ Super admin introuvable, exécutez RolesAndAdminsSeeder avant ReadingCourseSeeder.');
            return;
        }

        $instructor = User::where('guard', 'instructor')->first();
        if (!$instructor) {
            $this->command?->warn('⚠️ Aucun instructeur trouvé. Le cours sera créé sans affectation d’instructeur.');
        }

        $category = Category::updateOrCreate(
            ['slug' => 'lecture-analyse'],
            ['title' => 'Lecture & Analyse']
        );

        $subject = Subject::updateOrCreate(
            ['slug' => 'lecture-critique'],
            ['name' => 'Lecture critique']
        );

        $language = Language::updateOrCreate(
            ['slug' => 'francais'],
            ['name' => 'Français', 'code' => 'fr']
        );

        $level = Level::updateOrCreate(
            ['slug' => 'intermediaire'],
            ['name' => 'Intermédiaire']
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

        $readingTopicType = TopicType::where('slug', 'reading')->first();
        if (!$readingTopicType) {
            $readingTopicType = TopicType::create([
                'name' => 'Reading',
                'slug' => 'reading',
            ]);
        }

        $courseData = [
            'title' => 'Lecture critique : Les secrets de la forêt',
            'slug' => Str::slug('Lecture critique : Les secrets de la forêt'),
            'short_description' => 'Développez vos compétences de lecture critique avec une histoire immersive et des activités guidées.',
            'description' => '<p>Ce cours de lecture vous accompagne pas à pas dans l’analyse du texte « Les secrets de la forêt » :</p><ul><li>Lecture guidée et annotations</li><li>Analyse du vocabulaire thématique</li><li>Mini quiz intermédiaires</li><li>Devoir de rédaction argumentatif</li></ul>',
            'duration' => '6 heures',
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

        // Lier l’instructeur, la langue et le niveau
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
                'seat_capacity' => 200,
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
                'title' => 'Chapitre 1 — Entrée dans la forêt',
                'order' => 1,
                'topics' => [
                    [
                        'title' => 'Présentation des protagonistes',
                        'description' => 'Découvrez Lina et Malik, leurs motivations et leur lien familial avec la forêt.',
                    ],
                    [
                        'title' => 'Enjeux de la forêt protégée',
                        'description' => 'Analyse des enjeux écologiques et historiques liés à la forêt.',
                    ],
                    [
                        'title' => 'Questions de pré-lecture',
                        'description' => 'Questions ouvertes pour activer les connaissances avant la lecture.',
                    ],
                    [
                        'title' => 'Mini-quiz de repérage',
                        'description' => 'Mini quiz (3 questions vrai/faux) pour valider la compréhension du contexte.',
                    ],
                ],
            ],
            [
                'title' => 'Chapitre 2 — Lecture guidée et annotation',
                'order' => 2,
                'topics' => [
                    [
                        'title' => 'Lecture segmentée 1 (Pages 1-2)',
                        'description' => 'Lecture guidée avec annotations sur les premières pages du texte.',
                    ],
                    [
                        'title' => 'Lecture segmentée 2 (Pages 3-5)',
                        'description' => 'Analyse des passages clés : carnet et rencontres avec le garde forestier.',
                    ],
                    [
                        'title' => 'Clarification lexicale',
                        'description' => 'Tableau lexical sur la nature et les émotions ressenties.',
                    ],
                    [
                        'title' => 'Mini-quiz de lecture',
                        'description' => 'Quiz de 4 QCM portant sur le déroulé narratif.',
                    ],
                ],
            ],
            [
                'title' => 'Chapitre 3 — Analyse et vocabulaire',
                'order' => 3,
                'topics' => [
                    [
                        'title' => 'Symbolisme de la lumière',
                        'description' => 'Interprétation du motif de la lumière et du carnet dans le récit.',
                    ],
                    [
                        'title' => 'Vocabulaire thématique',
                        'description' => 'Liste commentée du vocabulaire spécifique à la nature et aux émotions.',
                    ],
                    [
                        'title' => 'Quiz récapitulatif',
                        'description' => 'Quiz de 5 questions pour vérifier la maîtrise des symboles et du lexique.',
                    ],
                ],
            ],
            [
                'title' => 'Chapitre 4 — Devoir : lettre persuasive',
                'order' => 4,
                'topics' => [
                    [
                        'title' => 'Consignes du devoir',
                        'description' => 'Instructions détaillées pour la lettre au garde forestier.',
                    ],
                    [
                        'title' => 'Grille d’évaluation',
                        'description' => 'Critères d’argumentation, références textuelles et langue.',
                    ],
                    [
                        'title' => 'Checklist d’autoévaluation',
                        'description' => 'Liste de vérification avant la remise du devoir.',
                    ],
                    [
                        'title' => 'Mini-quiz méthodologique',
                        'description' => '2 questions pour valider la compréhension de la structure persuasive.',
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

            $existingTopicIds = [];

            foreach ($chapterData['topics'] as $index => $topicData) {
                $reading = Reading::updateOrCreate(
                    [
                        'topic_type_id' => $readingTopicType->id,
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

                $existingTopicIds[] = $topic->id;
            }

            Topic::where('chapter_id', $chapter->id)
                ->whereNotIn('id', $existingTopicIds)
                ->delete();
        }

        $this->command?->info('✅ Cours de lecture « Les secrets de la forêt » ajouté avec succès (prix : 300).');
    }
}

