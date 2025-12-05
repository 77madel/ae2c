<x-frontend-layout>
    <x-slot:title>{{ translate('Modifier le post') }}</x-slot:title>

    <div class="container mx-auto px-4 py-8">
        <!-- Breadcrumb -->
        <nav class="mb-6">
            <ol class="flex items-center space-x-2 text-sm text-gray-600 dark:text-gray-400">
                <li><a href="{{ route('home.index') }}" class="hover:text-primary-500">{{ translate('Accueil') }}</a></li>
                <li><span class="mx-2">/</span></li>
                <li><a href="{{ route('forumsList') }}" class="hover:text-primary-500">{{ translate('Forums') }}</a></li>
                <li><span class="mx-2">/</span></li>
                @if(isset($data->subForum))
                    <li><a href="{{ route('forum.topic.detail', $data->subForum->slug) }}" class="hover:text-primary-500">{{ $data->subForum->name }}</a></li>
                    <li><span class="mx-2">/</span></li>
                @endif
                <li class="text-gray-900 dark:text-white">{{ translate('Modifier') }}</li>
            </ol>
        </nav>

        <!-- Edit Form -->
        <div class="bg-white dark:bg-dark-card overflow-hidden shadow-sm sm:rounded-lg p-6">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">
                {{ translate('Modifier votre post') }}
            </h1>

            <form action="{{ route('forum.post.update', $data->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Title -->
                <div class="mb-6">
                    <label for="title" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        {{ translate('Titre') }} *
                    </label>
                    <input type="text" 
                           name="title" 
                           id="title" 
                           value="{{ old('title', $data->title) }}"
                           class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 dark:bg-gray-700 dark:text-white"
                           required>
                    @error('title')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Description -->
                <div class="mb-6">
                    <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        {{ translate('Description') }} *
                    </label>
                    <textarea name="description" 
                              id="description" 
                              rows="8"
                              class="summernote w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 dark:bg-gray-700 dark:text-white"
                              required>{{ old('description', $data->description) }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Attachments (if needed) -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        {{ translate('Pièces jointes') }} (Optionnel)
                    </label>
                    <input type="file" 
                           name="attachments[]" 
                           multiple
                           class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 dark:bg-gray-700 dark:text-white">
                    <p class="mt-1 text-xs text-gray-500">{{ translate('Vous pouvez joindre plusieurs fichiers') }}</p>
                    
                    @if(isset($data->attachments) && $data->attachments->count() > 0)
                        <div class="mt-3">
                            <p class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{ translate('Fichiers actuels') }} :</p>
                            <div class="space-y-1">
                                @foreach($data->attachments as $attachment)
                                    <div class="flex items-center text-sm text-gray-600 dark:text-gray-400">
                                        <i class="ri-attachment-2 mr-2"></i>
                                        <a href="{{ asset('storage/' . $attachment->file_path) }}" target="_blank" class="hover:text-primary-500">
                                            {{ $attachment->file_name ?? 'Fichier' }}
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <!-- External Links -->
                <div class="mb-6">
                    <label for="external_links" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        {{ translate('Liens externes') }} (Optionnel)
                    </label>
                    <textarea name="external_links" 
                              id="external_links" 
                              rows="3"
                              placeholder="https://exemple.com&#10;https://autreexemple.com"
                              class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 dark:bg-gray-700 dark:text-white">{{ old('external_links', $data->external_links ?? '') }}</textarea>
                    <p class="mt-1 text-xs text-gray-500">{{ translate('Un lien par ligne') }}</p>
                </div>

                <!-- Tags -->
                <div class="mb-6">
                    <label for="tags" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        {{ translate('Tags') }} (Optionnel)
                    </label>
                    <input type="text" 
                           name="tags" 
                           id="tags" 
                           value="{{ old('tags', isset($data->tags) ? $data->tags->pluck('name')->implode(', ') : '') }}"
                           placeholder="{{ translate('Séparés par des virgules') }}"
                           class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 dark:bg-gray-700 dark:text-white">
                    <p class="mt-1 text-xs text-gray-500">{{ translate('Exemple : php, laravel, développement') }}</p>
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center gap-4">
                    <button type="submit" 
                            class="px-6 py-2 text-white rounded-lg transition hover:opacity-90"
                            style="background-color: #5BDFE4FF;">
                        <i class="ri-save-line mr-2"></i>{{ translate('Enregistrer les modifications') }}
                    </button>
                    <a href="{{ route('forum.topic.detail', $data->subForum->slug ?? '#') }}" 
                       class="px-6 py-2 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition">
                        {{ translate('Annuler') }}
                    </a>
                </div>

                <div class="mt-4 p-4 bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-lg">
                    <p class="text-sm text-yellow-800 dark:text-yellow-200">
                        <i class="ri-information-line mr-1"></i>
                        {{ translate('Votre post sera marqué comme modifié avec la date de modification') }}
                    </p>
                </div>
            </form>
        </div>
    </div>
</x-frontend-layout>

