<x-frontend-layout>
    <x-theme::breadcrumbs.breadcrumb-one 
        :pageTitle="__('Créer un groupe de discussion')" 
        :pageRoute="[['name' => __('Messages'), 'url' => route('instructor.messages.index')]]" 
        :pageName="__('Nouveau groupe')" 
    />

    <div class="container py-6 sm:py-12 px-4 sm:px-6">
        <div class="max-w-3xl mx-auto bg-white border border-gray-200 rounded-lg shadow-sm p-4 sm:p-8">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold text-gray-900">
                    <i class="ri-group-line mr-2 text-green-600"></i>
                    Créer un groupe de discussion
                </h2>
                <a href="{{ route('instructor.messages.index') }}" 
                   class="text-sm text-blue-600 hover:underline">
                    ← Retour
                </a>
            </div>

            <form action="{{ route('instructor.groups.store') }}" method="POST" id="create-group-form">
                @csrf

                <!-- Titre du groupe -->
                <div class="mb-6">
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                        Titre du groupe <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           name="title" 
                           id="title" 
                           required
                           class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                           placeholder="Ex: Discussion TD - Marketing Digital">
                </div>

                <!-- Sélection du cours -->
                <div class="mb-6">
                    <label for="course_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Cours associé <span class="text-red-500">*</span>
                    </label>
                    <select name="course_id" 
                            id="course_id" 
                            required
                            class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                        <option value="">Sélectionnez un cours</option>
                        @foreach ($courses as $course)
                            <option value="{{ $course->id }}">{{ $course->title }}</option>
                        @endforeach
                    </select>
                    <p class="text-xs text-gray-500 mt-1">
                        Seuls les Apprenants inscrits à ce cours seront disponibles
                    </p>
                </div>

                <!-- Liste des Apprenants (chargée dynamiquement) -->
                <div class="mb-6" id="students-container" style="display: none;">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Sélectionnez les Apprenants <span class="text-red-500">*</span>
                    </label>
                    <div class="border border-gray-300 rounded-lg p-4 max-h-96 overflow-y-auto" id="students-list">
                        <p class="text-center text-gray-500 italic">Chargement...</p>
                    </div>
                    <p class="text-xs text-gray-500 mt-1" id="selected-count">
                        Aucun Apprenant sélectionné
                    </p>
                </div>

                <!-- Boutons -->
                <div class="flex justify-end gap-3">
                    <a href="{{ route('instructor.messages.index') }}" 
                       class="px-6 py-3 bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold rounded-lg transition">
                        Annuler
                    </a>
                    <button type="submit" 
                            id="submit-btn"
                            disabled
                            class="px-6 py-3 text-white font-semibold rounded-lg transition disabled:opacity-50 disabled:cursor-not-allowed hover:opacity-90"
                            style="background-color: #572571FF;">
                        <i class="ri-check-line mr-1"></i>
                        Créer le groupe
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const courseSelect = document.getElementById('course_id');
            const studentsContainer = document.getElementById('students-container');
            const studentsList = document.getElementById('students-list');
            const selectedCount = document.getElementById('selected-count');
            const submitBtn = document.getElementById('submit-btn');
            let selectedStudents = [];

            courseSelect.addEventListener('change', function() {
                const courseId = this.value;
                
                if (!courseId) {
                    studentsContainer.style.display = 'none';
                    return;
                }

                // Charger les Apprenants du cours via AJAX
                studentsList.innerHTML = '<p class="text-center text-gray-500 italic">Chargement...</p>';
                studentsContainer.style.display = 'block';

                fetch(`/instructor/groups/course/${courseId}/students`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.students && data.students.length > 0) {
                            let html = '';
                            data.students.forEach(student => {
                                html += `
                                    <label class="flex items-center p-3 hover:bg-gray-50 rounded-lg cursor-pointer transition">
                                        <input type="checkbox" 
                                               name="students[]" 
                                               value="${student.id}"
                                               class="student-checkbox w-5 h-5 text-green-600 border-gray-300 rounded focus:ring-green-500"
                                               onchange="updateSelectedCount()">
                                        <div class="ml-3">
                                            <p class="font-medium text-gray-900">${student.name}</p>
                                            <p class="text-sm text-gray-500">${student.email}</p>
                                        </div>
                                    </label>
                                `;
                            });
                            studentsList.innerHTML = html;
                        } else {
                            studentsList.innerHTML = '<p class="text-center text-gray-500 italic">Aucun Apprenant inscrit à ce cours</p>';
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        studentsList.innerHTML = '<p class="text-center text-red-500">Erreur lors du chargement des Apprenants</p>';
                    });
            });

            // Fonction pour mettre à jour le compteur et activer le bouton
            window.updateSelectedCount = function() {
                const checkboxes = document.querySelectorAll('.student-checkbox:checked');
                const count = checkboxes.length;
                
                selectedCount.textContent = count === 0 
                    ? 'Aucun Apprenant sélectionné' 
                    : `${count} Apprenant(s) sélectionné(s)`;
                
                // Activer le bouton si au moins un Apprenant est sélectionné
                submitBtn.disabled = count === 0;
            };
        });
    </script>
</x-frontend-layout>


