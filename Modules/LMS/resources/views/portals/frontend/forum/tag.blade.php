<x-frontend-layout>
    <x-theme::breadcrumbs.breadcrumb-one 
        :pageTitle="'Tag: ' . $tag->name" 
        pageRoute="Forums" 
        :pageName="'Tag: ' . $tag->name" 
    />

    <div class="container py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- En-tête Tag -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="text-3xl font-bold text-gray-900 mb-2 flex items-center">
                                <span class="inline-flex items-center px-4 py-2 rounded-full text-lg font-medium mr-3"
                                      style="background-color: {{ $tag->color ?? '#3B82F6' }}20; color: {{ $tag->color ?? '#3B82F6' }}; border: 2px solid {{ $tag->color ?? '#3B82F6' }};">
                                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M17.707 9.293a1 1 0 010 1.414l-7 7a1 1 0 01-1.414 0l-7-7A.997.997 0 012 10V5a3 3 0 013-3h5c.256 0 .512.098.707.293l7 7zM5 6a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"></path>
                                    </svg>
                                    {{ $tag->name }}
                                </span>
                            </h1>
                            <p class="text-gray-600">
                                {{ $posts->total() }} discussion(s) avec ce tag
                            </p>
                        </div>
                        <a href="{{ route('forumsList') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                            Retour aux forums
                        </a>
                    </div>
                </div>
            </div>

            <!-- Liste des discussions -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if($posts->count() > 0)
                        <div class="space-y-6">
                            @foreach($posts as $post)
                                <div class="border border-gray-200 rounded-xl shadow-sm hover:shadow-md transition-shadow duration-200 p-6">
                                    <div class="flex items-start justify-between mb-3">
                                        <div class="flex-1">
                                            <h3 class="text-xl font-bold text-gray-900 mb-2">
                                                <a href="{{ route('forum.topic.detail', $post->slug) }}" class="hover:text-blue-600 transition">
                                                    {{ $post->name }}
                                                </a>
                                            </h3>
                                            
                                            <!-- Tags du post -->
                                            @if($post->tags && $post->tags->count() > 0)
                                                <div class="flex flex-wrap gap-1.5 mb-2">
                                                    @foreach($post->tags as $postTag)
                                                        <a href="{{ route('forum.tag', $postTag->slug) }}"
                                                           class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium transition"
                                                           style="background-color: {{ $postTag->color ?? '#3B82F6' }}20; color: {{ $postTag->color ?? '#3B82F6' }};">
                                                            #{{ $postTag->name }}
                                                        </a>
                                                    @endforeach
                                                </div>
                                            @endif
                                            
                                            <p class="text-gray-600 text-sm line-clamp-2">
                                                {!! Str::limit(strip_tags($post->description), 150) !!}
                                            </p>
                                        </div>
                                        
                                        <a href="{{ route('forum.topic.detail', $post->slug) }}" 
                                           class="ml-4 inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition">
                                            Voir
                                        </a>
                                    </div>
                                    
                                    <!-- Métadonnées -->
                                    <div class="flex items-center space-x-6 text-sm text-gray-500 border-t border-gray-100 pt-4 mt-4">
                                        <span class="flex items-center">
                                            <svg class="w-4 h-4 mr-1.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                            </svg>
                                            @if($post->user)
                                                {{ $post->user->userable->first_name ?? 'Utilisateur' }} {{ $post->user->userable->last_name ?? '' }}
                                            @else
                                                Utilisateur
                                            @endif
                                        </span>
                                        
                                        <span class="flex items-center">
                                            <svg class="w-4 h-4 mr-1.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            {{ $post->created_at->diffForHumans() }}
                                        </span>
                                        
                                        @if($post->forumPosts && $post->forumPosts->count() > 0)
                                            <span class="flex items-center">
                                                <svg class="w-4 h-4 mr-1.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                                </svg>
                                                {{ $post->forumPosts->count() }} réponse(s)
                                            </span>
                                        @endif
                                        
                                        @if($post->forum)
                                            <span class="flex items-center text-blue-600">
                                                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path>
                                                </svg>
                                                {{ $post->forum->title }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        
                        <!-- Pagination -->
                        <div class="mt-8">
                            {{ $posts->links() }}
                        </div>
                    @else
                        <div class="text-center py-12">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                            </svg>
                            <h3 class="mt-2 text-lg font-medium text-gray-900">Aucune discussion trouvée</h3>
                            <p class="mt-1 text-sm text-gray-500">
                                Aucune discussion n'utilise le tag "{{ $tag->name }}" pour le moment.
                            </p>
                            <div class="mt-6">
                                <a href="{{ route('forumsList') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                                    Retour aux forums
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-frontend-layout>


