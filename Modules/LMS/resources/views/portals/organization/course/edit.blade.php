<x-dashboard-layout>
    @push('css')
        <script src="{{ asset('lms/assets/js/vendor/sortable.min.js') }}"></script>
    @endpush
    <x-slot:title> {{ translate('Edit Course') }} </x-slot:title>
    <!-- BREADCRUMB -->
    <x-portal::admin.breadcrumb back-url="{{ route('organization.course.index') }}"title="Edit Course" page-to="Course" />
    <!-- Multi step Menu -->
    <x-portal::admin.stepper-menu type="edit" />
    <div class="mb-4">
        <div id="msform" class="*:hidden">
            <x-portal::course.basic-form :course=$course action="{{ route('organization.course.store') }}" />
            <x-portal::course.curriculum.curriculum-form action="{{ route('organization.course.store') }}"
                :course=$course />

            <x-portal::course.additional-form action="{{ route('organization.course.store') }}" :course=$course />

            <x-portal::course.price-form action="{{ route('organization.course.store') }}" :course=$course />

            <x-portal::course.media-form action="{{ route('organization.course.store') }}" :course=$course />

            <x-portal::course.meeting-form action="{{ route('organization.course.store') }}" :course=$course />

            <x-portal::course.notice-board-form action="{{ route('organization.course.store') }}" :course=$course />

            <x-portal::course.setting-form action="{{ route('organization.course.store') }}" :course=$course />

            <x-portal::course.finish action="{{ route('organization.course.index') }}" />
        </div>
    </div>

    <x-portal::course.curriculum.chapter-form action="{{ route('organization.chapter.store') }}" :course=$course />

    <x-portal::course.curriculum.topic-form />

    <x-portal::course.curriculum.quiz.quiz-form action="{{ route('organization.quiz-question.store') }}" />

    <x-portal::course.curriculum.quiz.question-view />

    <x-portal::course.tag-form action="{{ route('organization.tag.store') }}" />
    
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
        
        <script>
            // Fallback pour s'assurer que le stepper s'initialise correctement
            (function() {
                function ensureStepperInit() {
                    const fieldsets = document.querySelectorAll(".fieldset");
                    if (fieldsets.length > 0) {
                        // Vérifier si le stepper est initialisé
                        let allHidden = true;
                        fieldsets.forEach(function(fieldset, index) {
                            if (index === 0 && (fieldset.style.display === 'block' || fieldset.classList.contains('!block'))) {
                                allHidden = false;
                            }
                        });
                        
                        if (allHidden) {
                            // Le stepper n'est pas initialisé, forcer l'initialisation
                            if (typeof initStepper === 'function') {
                                initStepper();
                            } else {
                                // Initialisation manuelle
                                fieldsets.forEach(function(fieldset, index) {
                                    if (index === 0) {
                                        fieldset.classList.add("!block");
                                        fieldset.style.display = "block";
                                    } else {
                                        fieldset.classList.remove("!block");
                                        fieldset.style.display = "none";
                                    }
                                });
                                
                                const stepperStepButton = document.querySelectorAll(".stepper-step-btn");
                                if (stepperStepButton.length > 0) {
                                    stepperStepButton.forEach(function(btn, index) {
                                        if (index === 0) {
                                            btn.classList.add("active");
                                        } else {
                                            btn.classList.remove("active");
                                        }
                                    });
                                }
                            }
                        }
                    }
                }
                
                // Essayer plusieurs fois pour s'assurer que le stepper s'initialise
                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', function() {
                        setTimeout(ensureStepperInit, 50);
                        setTimeout(ensureStepperInit, 200);
                        setTimeout(ensureStepperInit, 500);
                    });
                } else {
                    setTimeout(ensureStepperInit, 50);
                    setTimeout(ensureStepperInit, 200);
                    setTimeout(ensureStepperInit, 500);
                }
            })();
        </script>
    @endpush
</x-dashboard-layout>
