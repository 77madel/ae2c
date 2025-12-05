<x-frontend-layout>
    <x-theme::breadcrumbs.breadcrumb-one pageTitle="Create Topic" :pageRoute="[
        ['name' => 'Forums', 'url' => route('forumsList')],
        ['name' => $forum->title, 'url' => route('forum.detail', $forum->slug)],
    ]" pageName="Create Topic" />

    <div class="container py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h1 class="text-3xl font-extrabold text-gray-900 mb-6">Créer un nouveau sujet</h1>
                    <p class="text-gray-600 mb-6">Forum : <span class="font-semibold text-blue-600">{{ $forum->title }}</span></p>

                    <form action="{{ route('forum.topic.store', $forum->slug) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        <input type="hidden" name="forum_id" value="{{ $forum->id }}">

                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Titre du sujet
                                <span class="text-red-500">*</span></label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}"
                                class="w-full p-3 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition placeholder-gray-400"
                                placeholder="Entrez le titre de votre sujet" required>
                            @error('name')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description
                                <span class="text-red-500">*</span></label>
                            <textarea name="description" id="description" rows="7"
                                class="w-full p-3 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition placeholder-gray-400"
                                placeholder="Décrivez votre sujet en détail" required>{{ old('description') }}</textarea>
                            @error('description')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Pièces jointes -->
                        <div>
                            <label for="attachments" class="block text-sm font-medium text-gray-700 mb-1">
                                Pièces jointes <span class="text-gray-500 text-xs">(optionnel)</span>
                            </label>
                            <input type="file"
                                   name="attachments[]"
                                   id="attachments"
                                   multiple
                                   accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.jpg,.jpeg,.png,.gif,.svg,.zip"
                                   onchange="previewFiles(this)"
                                   class="w-full p-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                            <p class="text-xs text-gray-500 mt-1">
                                Formats acceptés : PDF, Word, Excel, PowerPoint, Images, ZIP • Max 10 Mo par fichier
                            </p>
                            <div id="files-preview" class="mt-3 flex flex-wrap gap-2"></div>
                            @error('attachments')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Liens externes -->
                        <div>
                            <label for="external_links" class="block text-sm font-medium text-gray-700 mb-1">
                                Liens externes <span class="text-gray-500 text-xs">(optionnel)</span>
                            </label>
                            <textarea name="external_links"
                                      id="external_links"
                                      rows="3"
                                      class="w-full p-3 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition placeholder-gray-400"
                                      placeholder="Un lien par ligne, ex: https://example.com">{{ old('external_links') }}</textarea>
                            <p class="text-xs text-gray-500 mt-1">
                                Ajoutez des liens vers des ressources externes (un par ligne)
                            </p>
                        </div>

                        <!-- Tags/Mots-clés -->
                        <div>
                            <label for="tags" class="block text-sm font-medium text-gray-700 mb-1">
                                Tags / Mots-clés <span class="text-gray-500 text-xs">(optionnel)</span>
                            </label>
                            <input type="text"
                                   name="tags"
                                   id="tags"
                                   value="{{ old('tags') }}"
                                   class="w-full p-3 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition placeholder-gray-400"
                                   placeholder="Exemple: débutant, eloquent, question, astuce">
                            <p class="text-xs text-gray-500 mt-1 flex items-start gap-2">
                                <span>Séparez les tags par des virgules. Cela aide les autres à retrouver votre sujet plus facilement.</span>
                            </p>
                            <div id="tags-suggestions" class="mt-2 flex flex-wrap gap-2">
                                <!-- Tags populaires suggérés (si disponibles) -->
                            </div>
                        </div>

                        <div>
                            <button type="submit"
                                class="inline-flex items-center px-6 py-3 text-white font-semibold rounded-lg shadow-md transition hover:opacity-90"
                                style="background-color: #572571FF;">
                                <i class="ri-add-circle-line mr-2 text-lg"></i>
                                Créer le sujet
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function previewFiles(input) {
            const preview = document.getElementById('files-preview');
            preview.innerHTML = '';
            
            if (input.files) {
                Array.from(input.files).forEach((file, index) => {
                    const fileDiv = document.createElement('div');
                    fileDiv.className = 'relative';
                    
                    // Si c'est une image, afficher la prévisualisation
                    if (file.type.startsWith('image/')) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            fileDiv.innerHTML = `
                                <div class="relative group">
                                    <img src="${e.target.result}" class="h-20 w-20 object-cover rounded-lg border border-gray-300 shadow-sm">
                                    <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-30 transition rounded-lg flex items-center justify-center">
                                        <span class="text-white text-xs opacity-0 group-hover:opacity-100">${file.name}</span>
                                    </div>
                                </div>
                            `;
                        };
                        reader.readAsDataURL(file);
                    } else {
                        // Pour les autres fichiers, afficher juste le nom
                        fileDiv.innerHTML = `
                            <div class="flex items-center gap-2 px-3 py-2 bg-gray-100 rounded-lg border border-gray-300">
                                <i class="ri-file-line text-gray-600"></i>
                                <span class="text-sm text-gray-700 truncate max-w-[150px]">${file.name}</span>
                            </div>
                        `;
                    }
                    
                    preview.appendChild(fileDiv);
                });
            }
        }
    </script>
    @endpush
</x-frontend-layout>
