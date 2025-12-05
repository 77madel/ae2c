<x-frontend-layout>
    <x-theme::breadcrumbs.breadcrumb-one :pageTitle="__('Messages')" :pageRoute="[['name' => __('Dashboard'), 'url' => route('instructor.dashboard')]]" :pageName="__('Messages')" />

    <div class="container py-10 px-4 sm:px-6">
        <div class="max-w-6xl mx-auto">

            <!-- 🔹 Bouton pour créer un groupe -->
            <div class="flex justify-end mb-16">
                <a href="{{ route('instructor.groups.create') }}" 
                   class="inline-flex items-center px-6 py-3 text-white font-semibold rounded-lg shadow-md transition hover:opacity-90"
                   style="background-color: #572571FF;">
                    <i class="ri-group-line mr-2 text-xl"></i>
                    Créer un groupe de discussion
                </a>
            </div>

            <!-- 🔹 Groupes de discussion -->
            @if(isset($groups) && $groups->count() > 0)
                <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6 mb-16">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                        <i class="ri-group-2-line mr-2 text-green-600"></i>
                        {{ __('Groupes de Discussion') }}
                    </h2>

                    @foreach ($groups as $group)
                        <a href="{{ route('instructor.groups.show', $group->id) }}"
                            class="block bg-white border rounded-lg shadow-sm hover:shadow-md transition-all duration-200 p-4 mb-3 relative
                                   {{ $group->unread_count > 0 ? 'border-green-300 bg-green-50' : 'border-gray-200' }}">
                            <div class="flex items-center justify-between">
                                <div class="flex-1">
                                    <div class="flex items-center gap-2 mb-1">
                                        <!-- Icône épinglé -->
                                        @if($group->is_pinned)
                                            <i class="ri-pushpin-fill text-yellow-500"></i>
                                        @endif
                                        
                                        <p class="text-lg font-semibold {{ $group->unread_count > 0 ? 'text-green-900' : 'text-gray-900' }}">
                                            {{ $group->title }}
                                        </p>
                                        
                                        <!-- Badge du cours -->
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            <i class="ri-book-line mr-1"></i>
                                            {{ $group->course->title ?? 'Sans cours' }}
                                        </span>
                                        
                                        <!-- Badge nombre de participants -->
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                            <i class="ri-user-line mr-1"></i>
                                            {{ $group->participants_count }} participant(s)
                                        </span>
                                    </div>
                                    
                                    @if ($group->lastMessage)
                                        <p class="text-sm truncate {{ $group->unread_count > 0 ? 'text-green-700 font-medium' : 'text-gray-500' }}">
                                            <strong>{{ $group->lastMessage->sender->userable->first_name ?? 'Quelqu\'un' }}:</strong> {{ $group->lastMessage->content }}
                                        </p>
                                        <p class="text-xs {{ $group->unread_count > 0 ? 'text-green-600' : 'text-gray-400' }}">
                                            {{ $group->lastMessage->created_at->diffForHumans() }}
                                        </p>
                                    @else
                                        <p class="text-sm text-gray-500">{{ __('Aucun message') }}</p>
                                    @endif
                                </div>
                                
                                <!-- Badge non lu -->
                                @if($group->unread_count > 0)
                                    <div class="flex-shrink-0 ml-4">
                                        <div class="flex items-center justify-center w-8 h-8 rounded-full bg-green-500 text-white font-bold text-sm">
                                            {{ $group->unread_count }}
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif

            <!-- 🔹 Vos conversations individuelles -->
            <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6 mb-16">
                <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                    <i class="ri-message-3-line mr-2 text-blue-600"></i>
                    {{ __('Conversations Individuelles') }}
                </h2>

                @forelse ($conversations as $conversation)
                    @php
                        // Ici, l'instructeur est TOUJOURS user2
                        $otherUser = $conversation->user1; // donc user1 = Apprenant
                        $lastMessage = $conversation->lastMessage;
                        $hasUnread = isset($conversation->unread_count) && $conversation->unread_count > 0;
                    @endphp
                    @if($otherUser && $otherUser->userable && $otherUser->id)
                        <a href="{{ route('instructor.messages.show', $otherUser->id) }}"
                            class="block bg-white border rounded-lg shadow-sm hover:shadow-md transition-all duration-200 p-4 mb-3 relative
                                   {{ $hasUnread ? 'border-green-300 bg-green-50' : 'border-gray-200' }}">
                            <div class="flex items-center space-x-4">
                                {{-- Badge "non lu" pour instructeur --}}
                                @if($hasUnread)
                                    <div class="flex-shrink-0">
                                        <div class="flex items-center justify-center w-12 h-12 rounded-full bg-green-100">
                                            <span class="text-green-600 font-bold">{{ $conversation->unread_count }}</span>
                                        </div>
                                    </div>
                                @endif
                                
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between">
                                        <p class="text-lg font-semibold {{ $hasUnread ? 'text-green-900' : 'text-gray-900' }}">
                                            {{ $otherUser->userable->first_name ?? '' }} {{ $otherUser->userable->last_name ?? '' }}
                                        </p>
                                    @if($hasUnread)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-500 text-white">
                                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path>
                                                <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
                                            </svg>
                                            Nouveau message
                                        </span>
                                    @endif
                                </div>
                                @if ($lastMessage)
                                    <p class="text-sm truncate {{ $hasUnread ? 'text-green-700 font-medium' : 'text-gray-500' }}">
                                        {{ $lastMessage->content }}
                                    </p>
                                    <p class="text-xs {{ $hasUnread ? 'text-green-600' : 'text-gray-400' }}">
                                        {{ $lastMessage->created_at->diffForHumans() }}
                                    </p>
                                @else
                                    <p class="text-sm text-gray-500">{{ __('Commencez une conversation') }}</p>
                                @endif
                            </div>
                            
                            {{-- Indicateur visuel "non lu" --}}
                            @if($hasUnread)
                                <div class="flex-shrink-0">
                                    <svg class="w-6 h-6 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M10 2a8 8 0 100 16 8 8 0 000-16z"></path>
                                    </svg>
                                </div>
                            @endif
                        </div>
                    </a>
                    @endif
                @empty
                    <div class="text-center py-6 text-gray-500 italic">
                        {{ __('Aucune conversation trouvée.') }}
                    </div>
                @endforelse
            </div>

            <!-- 🔹 Démarrer une nouvelle conversation -->
            <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6 mb-16">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">{{ __('Démarrer une nouvelle conversation') }}</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($students as $student)
                        @php
                            // Vérifie si une conversation existe déjà entre l'instructeur connecté et cet Apprenant
                            $hasConversation = $conversations->contains(function ($conv) use ($student, $instructor) {
                                return ($conv->user1_id === $student->id &&
                                    $conv->user2_id === $instructor->userable_id) ||
                                    ($conv->user1_id === $instructor->userable_id && $conv->user2_id === $student->id);
                            });
                        @endphp

                        @if (!$hasConversation && $student->user && $student->user->id)
                            <a href="{{ route('instructor.messages.show', $student->user->id) }}"
                                class="block text-center bg-gray-50 border border-gray-200 hover:bg-blue-50 rounded-lg shadow-sm p-5 transition">
                                <p class="font-semibold text-gray-900">{{ $student->first_name }}
                                    {{ $student->last_name }}</p>
                                <p class="text-sm text-gray-500">{{ __('Apprenant') }}</p>
                            </a>
                        @endif
                    @endforeach

                </div>
            </div>
        </div>
    </div>
</x-frontend-layout>

