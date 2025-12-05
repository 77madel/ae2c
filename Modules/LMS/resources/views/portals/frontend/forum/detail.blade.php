<x-frontend-layout>
    <x-theme::breadcrumbs.breadcrumb-one :pageTitle="$forum->title" pageRoute="Forums" :pageName="$forum->title" />

    <div class="container py-6 sm:py-12 px-4 sm:px-6">
        <div class="max-w-7xl mx-auto">
            <!-- Bouton retour -->
            <div class="mb-4">
                <a href="{{ route('forumsList') }}" 
                   class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition text-sm font-medium">
                    <i class="ri-arrow-left-line mr-2"></i>
                    Retour aux forums
                </a>
            </div>

            <!-- Main Forum Info -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-4 sm:p-6 bg-white border-b border-gray-200">
                    <h1 class="text-2xl sm:text-3xl font-bold mb-4">{{ $forum->title }}</h1>
                    <div class="text-gray-700 text-base sm:text-lg">
                        {!! clean($forum->description) !!}
                    </div>
                </div>
            </div>

            <!-- Recherche dans ce forum -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-4">
                    <form action="{{ route('forum.search') }}" method="GET">
                        <input type="hidden" name="forum_id" value="{{ $forum->id }}">
                        <div class="flex gap-2">
                            <input type="text"
                                   name="q"
                                   value="{{ request('q') }}"
                                   placeholder="Rechercher dans ce forum..."
                                   class="flex-1 px-4 py-2.5 border border-gray-300 rounded-lg text-sm bg-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <button type="submit"
                                    class="px-6 py-2.5 text-white text-sm font-medium rounded-lg transition hover:opacity-90"
                                    style="background-color: #5BDFE4FF;">
                                <i class="ri-search-line mr-1"></i>
                                Rechercher
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Topic List -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 mb-6">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
                    <h2 class="text-xl sm:text-2xl font-extrabold text-gray-900">Sujets du forum</h2>
                    <a href="{{ route('forum.topic.create', $forum->slug) }}"
                       class="inline-flex items-center justify-center px-4 sm:px-5 py-2 sm:py-2.5 border border-transparent text-sm sm:text-base font-medium rounded-lg shadow-sm text-white transition hover:opacity-90 w-full sm:w-auto"
                       style="background-color: #572571FF;">
                        <i class="ri-add-line mr-2 text-lg"></i>
                        Nouveau sujet
                    </a>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-4 sm:p-6 space-y-4 sm:space-y-6">
                    @forelse ($forum->subForums as $subForum)
                        <div class="p-4 sm:p-6 border border-gray-200 rounded-2xl shadow-sm hover:shadow-md transition-shadow duration-200">
                            <div class="flex flex-col sm:flex-row items-start justify-between gap-3 mb-3">
                                <div class="flex-1 w-full">
                                    <h3 class="text-lg sm:text-xl font-extrabold text-gray-900 mb-1">
                                        <a href="{{ route('forum.topic.detail', $subForum->slug) }}" class="hover:text-blue-600 transition-colors duration-200 break-words">
                                            {{ $subForum->name }}
                                        </a>
                                    </h3>
                                    <p class="text-gray-600 text-sm leading-relaxed">
                                        {!! $subForum->description !!}
                                    </p>

                                    {{-- Tags du sous-forum si disponibles --}}
                                    @if(isset($subForum->tags) && $subForum->tags->count() > 0)
                                        <div class="flex flex-wrap gap-1.5 mt-2">
                                            @foreach($subForum->tags->take(5) as $tag)
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium"
                                                      style="background-color: {{ $tag->color ?? '#3B82F6' }}20; color: {{ $tag->color ?? '#3B82F6' }};">
                                                    #{{ $tag->name }}
                                                </span>
                                            @endforeach
                                            @if($subForum->tags->count() > 5)
                                                <span class="text-xs text-gray-500">+{{ $subForum->tags->count() - 5 }}</span>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                                <a href="{{ route('forum.topic.detail', $subForum->slug) }}"
                                   class="inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg shadow-sm text-white transition hover:opacity-90 w-full sm:w-auto"
                                   style="background-color: #572571FF;">
                                    <i class="ri-arrow-right-line mr-1"></i>
                                    Voir le sujet
                                </a>
                            </div>
                            <div class="flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-6 text-xs sm:text-sm text-gray-500 border-t border-gray-100 pt-4">
                                <span class="flex items-center">
                                    <strong class="text-gray-800">
                                        @if($subForum->user && $subForum->user->userable)
                                            {{ $subForum->user->userable->first_name.' '.$subForum->user->userable->last_name }}
                                        @else
                                            {{ translate('Administrateur') }}
                                        @endif
                                    </strong>
                                </span>
                                &nbsp;
                                <span class="flex items-center">
                                    <strong class="text-gray-800">Il y a {{ $subForum->created_at->diffForHumans() }}</strong>
                                </span>
                                <!-- You can add replies count here if $subForum has a relationship for posts -->
                                {{-- <span class="flex items-center">
                                    <svg class="w-4 h-4 mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                                    <strong class="text-gray-800">{{ $subForum->forumPosts->count() }}</strong> Réponses
                                </span> --}}
                            </div>
                        </div>
                    @empty
                        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-8 text-center text-gray-500">
                            Aucun sujet n'a été créé dans ce forum pour le moment.<br>
                            @auth
                                <span class="text-gray-700 font-medium">Soyez le premier à <a href="{{ route('forum.topic.create', $forum->slug) }}" class="text-blue-600 hover:underline">créer un sujet</a> ! 💬</span>
                            @else
                                <span class="text-gray-700 font-medium">Connectez-vous pour créer un sujet ! 💬</span>
                            @endauth
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-frontend-layout>
