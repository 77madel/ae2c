<x-frontend-layout>
    <x-slot:title>{{ translate('Résultats de recherche') }}</x-slot:title>

    <div class="container mx-auto px-4 py-8">
        <!-- Breadcrumb -->
        <nav class="mb-6">
            <ol class="flex items-center space-x-2 text-sm text-gray-600 dark:text-gray-400">
                <li><a href="{{ route('home.index') }}" class="hover:text-primary-500">{{ translate('Accueil') }}</a></li>
                <li><span class="mx-2">/</span></li>
                <li><a href="{{ route('forumsList') }}" class="hover:text-primary-500">{{ translate('Forums') }}</a></li>
                <li><span class="mx-2">/</span></li>
                <li class="text-gray-900 dark:text-white">{{ translate('Recherche') }}</li>
            </ol>
        </nav>

        <!-- Search Header -->
        <div class="bg-white dark:bg-dark-card overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">
                {{ translate('Résultats de recherche') }}
            </h1>
            
            @if(request('query'))
                <p class="text-gray-600 dark:text-gray-400">
                    {{ translate('Recherche pour') }} : <strong>"{{ request('query') }}"</strong>
                </p>
                <p class="text-sm text-gray-500 dark:text-gray-500 mt-2">
                    {{ count($results) }} {{ translate('résultat(s) trouvé(s)') }}
                </p>
            @endif

            <!-- Search Form -->
            <form action="{{ route('forum.search') }}" method="GET" class="mt-6">
                <div class="flex gap-2">
                    <input type="text" name="query" value="{{ request('query') }}" 
                        placeholder="{{ translate('Rechercher dans les forums...') }}"
                        class="flex-1 px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 dark:bg-gray-700 dark:text-white">
                    <button type="submit" class="px-6 py-2 text-white rounded-lg" style="background-color: #572571FF;">
                        <i class="ri-search-line mr-2"></i>{{ translate('Rechercher') }}
                    </button>
                </div>
            </form>
        </div>

        <!-- Results -->
        @if(count($results) > 0)
            <div class="space-y-4">
                @foreach($results as $result)
                    <div class="bg-white dark:bg-dark-card overflow-hidden shadow-sm sm:rounded-lg p-6 hover:shadow-md transition-shadow">
                        <div class="flex items-start gap-4">
                            <!-- Icon based on type -->
                            <div class="flex-shrink-0">
                                @if($result->searchable_type === 'Modules\LMS\Models\Forum\ForumPost')
                                    <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900 rounded-full flex items-center justify-center">
                                        <i class="ri-chat-3-line text-2xl text-blue-600 dark:text-blue-300"></i>
                                    </div>
                                @elseif($result->searchable_type === 'Modules\LMS\Models\Forum\SubForum')
                                    <div class="w-12 h-12 bg-green-100 dark:bg-green-900 rounded-full flex items-center justify-center">
                                        <i class="ri-folder-line text-2xl text-green-600 dark:text-green-300"></i>
                                    </div>
                                @else
                                    <div class="w-12 h-12 bg-gray-100 dark:bg-gray-900 rounded-full flex items-center justify-center">
                                        <i class="ri-file-text-line text-2xl text-gray-600 dark:text-gray-300"></i>
                                    </div>
                                @endif
                            </div>

                            <!-- Content -->
                            <div class="flex-1">
                                @if($result->searchable)
                                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">
                                        @if($result->searchable_type === 'Modules\LMS\Models\Forum\ForumPost')
                                            <a href="{{ route('forum.topic.detail', $result->searchable->subForum->slug ?? '#') }}" 
                                                class="hover:text-primary-500">
                                                {{ $result->searchable->title ?? translate('Sans titre') }}
                                            </a>
                                        @elseif($result->searchable_type === 'Modules\LMS\Models\Forum\SubForum')
                                            <a href="{{ route('forum.topic.detail', $result->searchable->slug ?? '#') }}" 
                                                class="hover:text-primary-500">
                                                {{ $result->searchable->name ?? translate('Sans nom') }}
                                            </a>
                                        @else
                                            {{ translate('Résultat') }}
                                        @endif
                                    </h3>

                                    <!-- Description preview -->
                                    @if(isset($result->searchable->description))
                                        <p class="text-gray-600 dark:text-gray-400 mb-3 line-clamp-2">
                                            {!! Str::limit(strip_tags($result->searchable->description), 200) !!}
                                        </p>
                                    @endif

                                    <!-- Meta info -->
                                    <div class="flex items-center gap-4 text-sm text-gray-500 dark:text-gray-500">
                                        <span>
                                            <i class="ri-user-line mr-1"></i>
                                            {{ $result->searchable->user->name ?? translate('Anonyme') }}
                                        </span>
                                        <span>
                                            <i class="ri-time-line mr-1"></i>
                                            {{ $result->searchable->created_at?->diffForHumans() ?? translate('Date inconnue') }}
                                        </span>
                                        @if($result->searchable_type === 'Modules\LMS\Models\Forum\ForumPost')
                                            <span>
                                                <i class="ri-message-2-line mr-1"></i>
                                                {{ $result->searchable->replies?->count() ?? 0 }} {{ translate('réponses') }}
                                            </span>
                                        @endif
                                    </div>
                                @else
                                    <p class="text-gray-500 dark:text-gray-500">{{ translate('Contenu non disponible') }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <!-- No results -->
            <div class="bg-white dark:bg-dark-card overflow-hidden shadow-sm sm:rounded-lg p-12 text-center">
                <div class="w-24 h-24 bg-gray-100 dark:bg-gray-800 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="ri-search-line text-5xl text-gray-400"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">
                    {{ translate('Aucun résultat trouvé') }}
                </h3>
                <p class="text-gray-600 dark:text-gray-400 mb-6">
                    {{ translate('Essayez avec d\'autres mots-clés ou parcourez les forums') }}
                </p>
                <a href="{{ route('forumsList') }}" class="inline-block px-6 py-2 text-white rounded-lg" style="background-color: #572571FF;">
                    <i class="ri-arrow-left-line mr-2"></i>{{ translate('Retour aux forums') }}
                </a>
            </div>
        @endif
    </div>
</x-frontend-layout>

