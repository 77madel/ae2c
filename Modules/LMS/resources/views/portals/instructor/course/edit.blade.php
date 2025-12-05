{{-- <x-dashboard-layout>
    @push('css')
        <script src="{{ asset('lms/assets/js/vendor/sortable.min.js') }}"></script>
    @endpush
    <x-slot:title> {{ translate('Edit Course') }} </x-slot:title>
    <!-- BREADCRUMB -->
    <x-portal::admin.breadcrumb back-url="{{ route('instructor.course.index') }}" title="Edit Course" page-to="Course" />
    <!-- Multi step Menu -->
    <x-portal::admin.stepper-menu type="edit" />

    <div class="mb-4">
        <div id="msform" class="*:hidden">
            <x-portal::course.basic-form :course=$course action="{{ route('instructor.course.store') }}" />
            <x-portal::course.curriculum.curriculum-form action="{{ route('instructor.course.store') }}"
                :course=$course />
            <x-portal::course.additional-form action="{{ route('instructor.course.store') }}" :course=$course />

            <x-portal::course.price-form action="{{ route('instructor.course.store') }}" :course=$course />

            <x-portal::course.media-form action="{{ route('instructor.course.store') }}" :course=$course />

            <x-portal::course.meeting-form action="{{ route('instructor.course.store') }}" :course=$course />

            <x-portal::course.notice-board-form action="{{ route('instructor.course.store') }}" :course=$course />

            <x-portal::course.setting-form action="{{ route('instructor.course.store') }}" :course=$course />

            <x-portal::course.finish action="{{ route('instructor.course.index') }}" />
        </div>
    </div>

    <x-portal::course.curriculum.chapter-form action="{{ route('instructor.chapter.store') }}" :course=$course />

    <x-portal::course.curriculum.topic-form />

    <x-portal::course.curriculum.quiz.quiz-form action="{{ route('instructor.quiz-question.store') }}" />

    <x-portal::course.curriculum.quiz.question-view />

    <x-portal::course.tag-form action="{{ route('instructor.tag.store') }}" />
    
    <script>
        // Initialise les modals Flowbite après le chargement de la page
        document.addEventListener('DOMContentLoaded', function() {
            // Attendre que Flowbite soit chargé
            setTimeout(function() {
                // Initialise le modal editQuiz
                const editQuizModal = document.getElementById('editQuiz');
                if (editQuizModal && typeof Flowbite !== 'undefined' && Flowbite.Modal) {
                    try {
                        let instance = Flowbite.Modal.getInstance(editQuizModal);
                        if (!instance) {
                            new Flowbite.Modal(editQuizModal);
                        }
                    } catch(e) {
                        // Ignorer les erreurs
                    }
                }
                
                // Initialise le modal questionViewList
                const questionViewModal = document.getElementById('questionViewList');
                if (questionViewModal && typeof Flowbite !== 'undefined' && Flowbite.Modal) {
                    try {
                        let instance = Flowbite.Modal.getInstance(questionViewModal);
                        if (!instance) {
                            new Flowbite.Modal(questionViewModal);
                        }
                    } catch(e) {
                        // Ignorer les erreurs
                    }
                }
            }, 300);
        });
    </script>
    <input type="hidden" id="courseTags" value="{{ isset($course->courseTags) ? $course->courseTags : '' }}">
    @push('js')
        <script src="{{ edulab_asset('lms/assets/js/component/stepper.js') }}"></script>
        <script src="{{ asset('lms/assets/js/vendor/choices.min.js') }}"></script>
        <script src="{{ edulab_asset('lms/assets/js/course.js') }}"></script>
    @endpush
</x-dashboard-layout> --}}
<x-dashboard-layout>
    @push('css')
        <script src="{{ asset('lms/assets/js/vendor/sortable.min.js') }}"></script>
        
        <style>
            /* Cache TOUS les fieldsets - PAS de first-child ! */
            #msform > .fieldset {
                display: none;
            }
            /* Affiche UNIQUEMENT celui avec la classe show-fieldset */
            #msform > .fieldset.show-fieldset {
                display: block !important;
            }
        </style>
    @endpush
    
    <x-slot:title> {{ translate('Edit Course') }} </x-slot:title>
    <x-portal::admin.breadcrumb back-url="{{ route('instructor.course.index') }}" title="Edit Course" page-to="Course" />
    <x-portal::admin.stepper-menu type="edit" />

    <div class="mb-4">
        <div id="msform">
            <x-portal::course.basic-form :course=$course action="{{ route('instructor.course.store') }}" />
            <x-portal::course.curriculum.curriculum-form action="{{ route('instructor.course.store') }}" :course=$course />
            <x-portal::course.additional-form action="{{ route('instructor.course.store') }}" :course=$course />
            <x-portal::course.price-form action="{{ route('instructor.course.store') }}" :course=$course />
            <x-portal::course.media-form action="{{ route('instructor.course.store') }}" :course=$course />
            <x-portal::course.meeting-form action="{{ route('instructor.course.store') }}" :course=$course />
            <x-portal::course.notice-board-form action="{{ route('instructor.course.store') }}" :course=$course />
            <x-portal::course.setting-form action="{{ route('instructor.course.store') }}" :course=$course />
            <x-portal::course.finish action="{{ route('instructor.course.index') }}" />
        </div>
    </div>

    <x-portal::course.curriculum.chapter-form action="{{ route('instructor.chapter.store') }}" :course=$course />
    <x-portal::course.curriculum.topic-form />
    <x-portal::course.curriculum.quiz.quiz-form action="{{ route('instructor.quiz-question.store') }}" />
    <x-portal::course.curriculum.quiz.question-view />
    <x-portal::course.tag-form action="{{ route('instructor.tag.store') }}" />

    <input type="hidden" id="courseTags" value="{{ isset($course->courseTags) ? $course->courseTags : '' }}">
    
    @push('js')
        {{-- Configuration CSRF pour AJAX --}}
        <script>
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
        </script>
        
        <script src="{{ asset('lms/assets/js/component/stepper.min.js') }}"></script>
        <script src="{{ asset('lms/assets/js/vendor/choices.min.js') }}"></script>
        <script src="{{ asset('lms/assets/js/course.js') }}"></script>
    @endpush
</x-dashboard-layout>