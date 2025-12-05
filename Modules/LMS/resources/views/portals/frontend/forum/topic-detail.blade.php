<x-frontend-layout>
    <x-theme::breadcrumbs.breadcrumb-one
        :pageTitle="$topic->title"
        :pageRoute="[
            ['name' => 'Forums', 'url' => route('forumsList')],
            ['name' => $topic->forum->title, 'url' => route('forum.detail', $topic->forum->slug)],
        ]"
        :pageName="$topic->title"
    />

    <div class="container py-6 sm:py-12 px-4 sm:px-6">
        <div class="max-w-6xl mx-auto space-y-6 sm:space-y-10">

            <!-- Bouton retour -->
            <div>
                <a href="{{ route('forum.detail', $topic->forum->slug) }}"
                   class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition text-sm font-medium">
                    <i class="ri-arrow-left-line mr-2"></i>
                    Retour au forum
                </a>
            </div>

            <!-- Sujet principal -->
            <div class="bg-white border border-gray-200 rounded-2xl shadow-sm">
                <div class="p-4 sm:p-8">
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 mb-2 leading-snug break-words">
                        {{ $topic->name }}
                    </h1>

                    {{-- Affichage des tags si disponibles --}}
                    @if(isset($topic->tags) && $topic->tags->count() > 0)
                        <div class="flex flex-wrap gap-2 mb-3">
                            @foreach($topic->tags as $tag)
                                <a href="{{ route('forum.tag', $tag->slug) }}"
                                   class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium transition-colors duration-200"
                                   style="background-color: {{ $tag->color ?? '#3B82F6' }}20; color: {{ $tag->color ?? '#3B82F6' }}; border: 1px solid {{ $tag->color ?? '#3B82F6' }}40;"
                                   onmouseover="this.style.backgroundColor='{{ $tag->color ?? '#3B82F6' }}'; this.style.color='white';"
                                   onmouseout="this.style.backgroundColor='{{ $tag->color ?? '#3B82F6' }}20'; this.style.color='{{ $tag->color ?? '#3B82F6' }}';">
                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M17.707 9.293a1 1 0 010 1.414l-7 7a1 1 0 01-1.414 0l-7-7A.997.997 0 012 10V5a3 3 0 013-3h5c.256 0 .512.098.707.293l7 7zM5 6a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"></path>
                                    </svg>
                                    {{ $tag->name }}
                                </a>
                            @endforeach
                        </div>
                    @endif

                    <div class="flex items-center text-gray-600 text-sm mb-4">
                            Publié par <span class="font-semibold text-gray-900 ml-1">
                            @if ($topic->user)
                                {{ $topic->user->name ?? ($topic->user->userable->name ?? ($topic->user->userable->first_name ?? 'Utilisateur inconnu')) }}
                            @else
                                Utilisateur inconnu
                            @endif
                        </span>
                        @if ($topic->user && $topic->user->userable_type === 'Modules\\LMS\\Models\\Auth\\Instructor')
                            <span class="badge badge-info ml-2">{{ translate('Instructeur') }}</span>
                        @endif
                        <span class="mx-2">•</span>
                        {{ $topic->created_at->diffForHumans() }}
                    </div>
                    <div class="prose prose-gray max-w-none text-gray-800 leading-relaxed">
                        {!! clean($topic->description) !!}
                    </div>

                    {{-- Pièces jointes du sujet principal --}}
                    @if(isset($topic->attachments) && $topic->attachments->count() > 0)
                        <div class="mt-6 pt-6 border-t border-gray-200">
                            <h4 class="text-sm font-semibold text-gray-700 mb-3 flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path>
                                </svg>
                                Fichiers partagés ({{ $topic->attachments->count() }})
                            </h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                @foreach($topic->attachments as $attachment)
                                    @if($attachment->file_type === 'link')
                                        <a href="{{ $attachment->url }}"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="flex items-center p-3 bg-gray-50 hover:bg-green-50 border border-gray-200 rounded-lg transition group">
                                            <div class="flex-shrink-0 mr-3">
                                                <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path>
                                                </svg>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <p class="text-sm font-medium text-gray-900 truncate group-hover:text-green-600">
                                                    {{ $attachment->file_name }}
                                                </p>
                                                <p class="text-xs text-gray-500 truncate">{{ $attachment->url }}</p>
                                            </div>
                                            <svg class="w-5 h-5 text-gray-400 group-hover:text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                            </svg>
                                        </a>
                                    @else
                                        <a href="{{ Storage::url($attachment->file_path) }}"
                                           target="_blank"
                                           download="{{ $attachment->file_name }}"
                                           class="flex items-center p-3 bg-gray-50 hover:bg-blue-50 border border-gray-200 rounded-lg transition group">
                                            <div class="flex-shrink-0 mr-3">
                                                @if($attachment->file_type === 'image')
                                                    <svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                    </svg>
                                                @else
                                                    <svg class="w-8 h-8 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                                    </svg>
                                                @endif
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <p class="text-sm font-medium text-gray-900 truncate group-hover:text-blue-600">
                                                    {{ $attachment->file_name }}
                                                </p>
                                                @if($attachment->file_size)
                                                    <p class="text-xs text-gray-500">
                                                        {{ number_format($attachment->file_size / 1024 / 1024, 2) }} Mo
                                                    </p>
                                                @endif
                                            </div>
                                            <svg class="w-5 h-5 text-gray-400 group-hover:text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                            </svg>
                                        </a>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Liste des posts -->
            <div class="space-y-6">
                @forelse ($topic->forumPosts as $post)
                    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm hover:shadow-md transition-shadow duration-200
                        @if ($post->user && $post->user->userable_type === 'Modules\\LMS\\Models\\Auth\\Instructor')
                            !bg-blue-50 !border-blue-300
                        @endif
                    ">
                        {{-- @if ($post->user && $post->user->userable_type === 'Modules\\LMS\\Models\\Auth\\Instructor')
                            <div class="bg-blue-600 text-black px-6 py-2 rounded-t-2xl flex items-center justify-between">
                                <span class="font-bold text-sm">Réponse de l'instructeur</span>
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-5 h-5">
                                    <path fill-rule="evenodd" d="M16.403 12.652a3 3 0 000-5.304 3 3 0 00-3.75-3.75 3 3 0 00-5.304 0 3 3 0 00-3.75 3.75 3 3 0 000 5.304 3 3 0 003.75 3.75 3 3 0 005.304 0 3 3 0 003.75-3.75zm-2.546-4.464a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.06l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        @endif --}}
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-center space-x-3">
                                    <div>
                                            <div class="font-semibold text-gray-900 text-lg">
                                            @if ($post->user)
                                                {{ $post->user->name ?? ($post->user->userable->name ?? ($post->user->userable->first_name.' '.$post->user->userable->last_name ?? 'Utilisateur inconnu')) }}
                                            @else
                                                Utilisateur inconnu
                                            @endif
                                            @if ($post->user && $post->user->userable_type === 'Modules\\LMS\\Models\\Auth\\Instructor')
                                                <span class="inline-flex items-center px-3 py-0.5 rounded-full text-sm font-medium bg-blue-600 text-black ml-2">
                                                    <svg class="-ml-1 mr-1.5 h-2 w-2 text-white" fill="currentColor" viewBox="0 0 8 8">
                                                        <circle cx="4" cy="4" r="3" />
                                                    </svg>
                                                    {{ translate('Instructeur') }}
                                                </span>
                                            @endif
                                        </div>
                                        <div class="text-gray-500 text-sm">{{ $post->created_at->diffForHumans() }}</div>
                                    </div>
                                </div>

                                {{-- Badge "Solution" ou bouton pour marquer comme solution --}}
                                @if(isset($post->is_solution) && $post->is_solution)
                                    <div class="inline-flex items-center px-4 py-2 bg-green-100 border border-green-400 rounded-lg">
                                        <svg class="w-5 h-5 text-green-600 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                        </svg>
                                        <span class="text-sm font-bold text-green-700">✓ Solution acceptée</span>
                                    </div>
                                @else
                                    @auth
                                        {{-- Seul l'auteur du sujet ou un instructeur peut marquer comme solution --}}
                                        @if(auth()->id() === $topic->author_id || ($isInstructor ?? false))
                                            <form action="{{ route('forum.post.mark-solution', $post->id) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit"
                                                        class="inline-flex items-center px-3 py-1.5 border border-green-500 text-green-700 rounded-lg text-sm font-medium hover:bg-green-50 transition">
                                                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                    </svg>
                                                    Marquer comme solution
                                                </button>
                                            </form>
                                        @endif
                                    @endauth
                                @endif
                            </div>
                            <div class="text-gray-800 leading-relaxed">
                                {!! clean($post->description) !!}
                            </div>

                            {{-- Affichage des pièces jointes si elles existent --}}
                            @if(isset($post->attachments) && $post->attachments->count() > 0)
                                <div class="mt-4 pt-4 border-t border-gray-200">
                                    <h4 class="text-sm font-semibold text-gray-700 mb-3 flex items-center">

                                        Pièces jointes ({{ $post->attachments->count() }})
                                    </h4>
                                    <div class="flex flex-wrap gap-3">
                                        @foreach($post->attachments as $attachment)
                                            @php
                                                $isImage = in_array(strtolower(pathinfo($attachment->file_name, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp']);
                                            @endphp

                                            @if($isImage)
                                                {{-- Affichage image avec lightbox --}}
                                                <a href="{{ Storage::url($attachment->file_path) }}"
                                                   target="_blank"
                                                   class="block group relative overflow-hidden rounded-lg border-2 border-gray-200 hover:border-blue-400 transition"
                                                   style="width: 130px; height: 95px;">
                                                    <img src="{{ Storage::url($attachment->file_path) }}"
                                                         alt="{{ $attachment->file_name }}"
                                                         style="width: 100%; height: 100%; object-fit: cover;">
                                                    <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-40 transition flex items-center justify-center">
                                                        <svg class="w-8 h-8 text-white opacity-0 group-hover:opacity-100 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"></path>
                                                        </svg>
                                                    </div>
                                                    <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/60 to-transparent p-2">
                                                        <p class="text-xs text-white truncate">{{ $attachment->file_name }}</p>
                                                    </div>
                                                </a>
                                            @else
                                                {{-- Affichage fichier normal --}}
                                                <a href="{{ Storage::url($attachment->file_path) }}"
                                                   target="_blank"
                                                   download="{{ $attachment->file_name }}"
                                                   class="flex items-center p-2 bg-gray-50 hover:bg-blue-50 border border-gray-200 rounded-lg transition group"
                                                   style="width: 130px;">
                                                    <div class="flex-shrink-0 mr-2">
                                                        @if($attachment->file_type === 'document')
                                                            <i class="ri-file-pdf-line text-lg text-red-500"></i>
                                                        @else
                                                            <i class="ri-file-line text-lg text-gray-500"></i>
                                                        @endif
                                                    </div>
                                                    <div class="flex-1 min-w-0">
                                                        <p class="text-sm font-medium text-gray-900 truncate group-hover:text-blue-600">
                                                            {{ $attachment->file_name }}
                                                        </p>
                                                        @if($attachment->file_size)
                                                            <p class="text-xs text-gray-500">
                                                                {{ number_format($attachment->file_size / 1024 / 1024, 2) }} Mo
                                                            </p>
                                                        @endif
                                                    </div>
                                                    <i class="ri-download-line text-gray-400 group-hover:text-blue-600"></i>
                                                </a>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            {{-- Interactions (likes, répondre) --}}
                            <div class="mt-4 flex items-center gap-4 pt-4 border-t border-gray-100">
                                {{-- Bouton Like avec compteur --}}
                                <form action="{{ route('forum.post.like', $post->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit"
                                            class="inline-flex items-center px-3 py-1.5 rounded-lg text-sm font-medium transition-all duration-200
                                                   {{ isset($post->likes) && $post->likes > 0 ? 'bg-blue-50 text-blue-600 hover:bg-blue-100' : 'bg-gray-50 text-gray-600 hover:bg-gray-100' }}">
                                        <svg class="w-5 h-5 mr-1.5" fill="{{ isset($post->is_liked_by_user) && $post->is_liked_by_user ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5"></path>
                                        </svg>
                                        <span class="font-semibold">{{ $post->likes ?? 0 }}</span>
                                        <span class="ml-1.5">{{ ($post->likes ?? 0) > 1 ? 'J\'aime' : 'J\'aime' }}</span>
                                    </button>
                                </form>

                                {{-- Compteur de réponses (si applicable) --}}
                                @if(isset($post->replies) && $post->replies->count() > 0)
                                    <span class="inline-flex items-center text-sm text-gray-500">
                                        <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                        </svg>
                                        {{ $post->replies->count() }} {{ $post->replies->count() > 1 ? 'réponses' : 'réponse' }}
                                    </span>
                                @endif

                            @auth
                                    {{-- Boutons éditer/supprimer si l'utilisateur est l'auteur --}}
                                    @if(auth()->id() === $post->author_id)
                                        <a href="{{ route('forum.post.edit', $post->id) }}"
                                           class="inline-flex items-center px-3 py-1.5 bg-gray-100 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-200 transition">
                                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                            </svg>
                                            Éditer
                                        </a>

                                        <button type="button"
                                                onclick="deletePost({{ $post->id }})"
                                                class="inline-flex items-center px-3 py-1.5 bg-red-50 text-red-600 text-sm font-medium rounded-lg hover:bg-red-100 transition">
                                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                            Supprimer
                                        </button>
                                    @endif

                                @if($isInstructor)
                                        <a href="{{ route('instructor.forum.show', $post->id) }}"
                                           class="inline-flex items-center px-3 py-1.5 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700 transition">
                                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"></path>
                                            </svg>
                                            Répondre (formateur)
                                        </a>
                                @endif
                            @endauth
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-8 text-center text-gray-500">
                        Aucun message dans ce sujet pour le moment.<br>
                        <span class="text-gray-700 font-medium">Soyez le premier à répondre ! 💬</span>
                    </div>
                @endforelse
            </div>

            <!-- Formulaire de réponse -->
            <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">Laisser une réponse</h2>
                <form action="{{ route('forum.reply.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                    @csrf
                    <input type="hidden" name="forum_id" value="{{ $topic->forum_id }}">
                    <input type="hidden" name="sub_forum_id" value="{{ $topic->id }}">

                    <div>
                        <label for="reply_description" class="block text-sm font-medium text-gray-700 mb-2">
                            Votre réponse <span class="text-red-500">*</span>
                        </label>
                        <textarea
                            name="description"
                            id="reply_description"
                            rows="5"
                            class="w-full p-4 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition placeholder-gray-400"
                            placeholder="Écrivez votre réponse ici..." required></textarea>
                    </div>

                    <!-- Pièces jointes dans réponse -->
                    <div>
                        <label for="reply_attachments" class="block text-sm font-medium text-gray-700 mb-2">
                            Ajouter des fichiers <span class="text-gray-500 text-xs">(optionnel)</span>
                        </label>
                        <input type="file"
                               name="attachments[]"
                               id="reply_attachments"
                               multiple
                               accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png,.gif,.svg,.zip"
                               onchange="previewReplyFiles(this)"
                               class="w-full p-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                        <p class="text-xs text-gray-500 mt-1">
                            Documents, images (Max 10 Mo par fichier)
                        </p>
                        <div id="reply-files-preview" class="mt-3 flex flex-wrap gap-2"></div>
                    </div>

                    <!-- Liens externes dans réponse -->
                    <div>
                        <label for="reply_links" class="block text-sm font-medium text-gray-700 mb-2">
                            Ajouter des liens <span class="text-gray-500 text-xs">(optionnel)</span>
                        </label>
                        <input type="text"
                               name="external_links"
                               id="reply_links"
                               class="w-full p-3 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition placeholder-gray-400"
                               placeholder="https://example.com">
                        <p class="text-xs text-gray-500 mt-1">
                            Lien vers une ressource externe
                        </p>
                    </div>

                    <div>
                        <button type="submit"
                            class="inline-flex items-center px-6 py-3 text-white font-semibold rounded-lg transition hover:opacity-90"
                            style="background-color: #5BDFE4FF;">
                            <i class="ri-send-plane-line mr-2"></i>
                            Publier la réponse
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>

    <script>
        function deletePost(postId) {
            // Créer et soumettre le formulaire directement
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '{{ route("forum.post.destroy", ":id") }}'.replace(':id', postId);

            const csrfToken = document.createElement('input');
            csrfToken.type = 'hidden';
            csrfToken.name = '_token';
            csrfToken.value = '{{ csrf_token() }}';

            const methodField = document.createElement('input');
            methodField.type = 'hidden';
            methodField.name = '_method';
            methodField.value = 'DELETE';

            form.appendChild(csrfToken);
            form.appendChild(methodField);
            document.body.appendChild(form);

            // Afficher toastr si disponible
            if (typeof toastr !== 'undefined') {
                toastr.info('Suppression en cours...', '', {
                    positionClass: 'toast-top-right',
                    timeOut: 1500
                });
            }

            // Soumettre après un court délai
            setTimeout(() => {
                form.submit();
            }, 100);
        }

        // Prévisualisation des fichiers de réponse
        function previewReplyFiles(input) {
            const preview = document.getElementById('reply-files-preview');
            preview.innerHTML = '';

            if (input.files && input.files.length > 0) {
                Array.from(input.files).forEach((file, index) => {
                    const fileDiv = document.createElement('div');
                    fileDiv.className = 'relative';

                    // Si c'est une image, afficher la prévisualisation
                    if (file.type.startsWith('image/')) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            fileDiv.innerHTML = `
                                <div class="relative group">
                                    <img src="${e.target.result}" class="h-20 w-20 object-cover rounded-lg border-2 border-gray-300 shadow-sm">
                                    <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-50 transition rounded-lg flex items-center justify-center">
                                        <span class="text-white text-xs opacity-0 group-hover:opacity-100 px-1 text-center">${file.name}</span>
                                    </div>
                                </div>
                            `;
                        };
                        reader.readAsDataURL(file);
                    } else {
                        // Pour les autres fichiers, afficher juste le nom avec une icône
                        const icon = getFileIcon(file.name);
                        fileDiv.innerHTML = `
                            <div class="flex items-center gap-2 px-3 py-2 bg-blue-50 rounded-lg border border-blue-200">
                                <i class="${icon} text-blue-600"></i>
                                <span class="text-sm text-blue-800 truncate max-w-[150px]" title="${file.name}">${file.name}</span>
                            </div>
                        `;
                    }

                    preview.appendChild(fileDiv);
                });
            }
        }

        // Obtenir l'icône selon le type de fichier
        function getFileIcon(filename) {
            const ext = filename.split('.').pop().toLowerCase();
            const icons = {
                'pdf': 'ri-file-pdf-line',
                'doc': 'ri-file-word-line',
                'docx': 'ri-file-word-line',
                'xls': 'ri-file-excel-line',
                'xlsx': 'ri-file-excel-line',
                'zip': 'ri-file-zip-line',
                'default': 'ri-file-line'
            };
            return icons[ext] || icons['default'];
        }
    </script>
</x-frontend-layout>
