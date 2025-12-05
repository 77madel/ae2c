<x-dashboard-layout>
    @push('css')
        <script src="{{ asset('lms/assets/js/vendor/sortable.min.js') }}"></script>
        <style>
            #msform>.fieldset {
                display: none;
            }

            #msform>.fieldset.show-fieldset {
                display: block !important;
            }
        </style>
    @endpush
    <x-slot:title> {{ translate('Create Course') }} </x-slot:title>
    <x-portal::admin.breadcrumb back-url="{{ route('organization.course.index') }}" title="Create Course"
        page-to="Course" />

    <div class="justify-end mb-4">
        <span class="text-danger error-text course_id_err"></span>
    </div>

    <x-portal::admin.stepper-menu type="edit" />

    <div class="mb-4">
        <div id="msform">
            <x-portal::course.basic-form action="{{ route('organization.course.store') }}" />
            <x-portal::course.curriculum.curriculum-form action="{{ route('organization.course.store') }}" />
            <x-portal::course.additional-form action="{{ route('organization.course.store') }}" />
            <x-portal::course.price-form action="{{ route('organization.course.store') }}" />
            <x-portal::course.media-form action="{{ route('organization.course.store') }}" />
            <x-portal::course.meeting-form action="{{ route('organization.course.store') }}" />
            <x-portal::course.notice-board-form action="{{ route('organization.course.store') }}" />
            <x-portal::course.setting-form action="{{ route('organization.course.store') }}" />
            <x-portal::course.finish action="{{ route('organization.course.index') }}" />
        </div>
    </div>

    <x-portal::course.curriculum.chapter-form action="{{ route('organization.chapter.store') }}" />
    <x-portal::course.curriculum.topic-form />
    <x-portal::course.curriculum.quiz.quiz-form action="{{ route('organization.quiz-question.store') }}" />
    <x-portal::course.curriculum.quiz.question-view />
    <x-portal::course.tag-form action="{{ route('organization.tag.store') }}" />

    <input type="hidden" id="courseTags" value="">

    @push('js')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                setTimeout(function() {
                    const editQuizModal = document.getElementById('editQuiz');
                    if (editQuizModal && typeof Flowbite !== 'undefined' && Flowbite.Modal) {
                        try {
                            let instance = Flowbite.Modal.getInstance(editQuizModal);
                            if (!instance) {
                                new Flowbite.Modal(editQuizModal);
                            }
                        } catch (e) {}
                    }

                    const questionViewModal = document.getElementById('questionViewList');
                    if (questionViewModal && typeof Flowbite !== 'undefined' && Flowbite.Modal) {
                        try {
                            let instance = Flowbite.Modal.getInstance(questionViewModal);
                            if (!instance) {
                                new Flowbite.Modal(questionViewModal);
                            }
                        } catch (e) {}
                    }
                }, 300);
            });
        </script>
        <script src="{{ edulab_asset('lms/assets/js/component/stepper.js') }}"></script>
        <script src="{{ asset('lms/assets/js/vendor/choices.min.js') }}"></script>
        <script src="{{ edulab_asset('lms/assets/js/course.js') }}"></script>
    @endpush
</x-dashboard-layout>
