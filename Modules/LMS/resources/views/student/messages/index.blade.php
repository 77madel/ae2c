<x-frontend-layout>
    <x-theme::breadcrumbs.breadcrumb-one
        :pageTitle="__('Messages')"
        :pageRoute="[['name' => __('Dashboard'), 'url' => route('student.dashboard')]]"
        :pageName="__('Messages')"
    />
    <div class="container py-12">
        <div class="max-w-6xl mx-auto">

            <!-- Groupes de discussion -->
            @if(isset($groups) && $groups->count() > 0)
                <div class="mb-12">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                        <i class="ri-group-2-line mr-2" style="color: #572571FF;"></i>
                        {{ __('Groupes de Discussion') }}
                    </h2>

                    @foreach ($groups as $group)
                        <a href="{{ route('student.groups.show', $group->id) }}"
                            class="block bg-white border rounded-lg shadow-sm hover:shadow-md transition-all duration-200 p-4 mb-3 relative
                                   {{ $group->unread_count > 0 ? 'border-purple-300 bg-purple-50' : 'border-gray-200' }}">
                            <div class="flex items-center justify-between">
                                <div class="flex-1">
                                    <div class="flex items-center gap-2 mb-1">
                                        @if($group->is_pinned)
                                            <i class="ri-pushpin-fill text-yellow-500"></i>
                                        @endif
                                        
                                        <p class="text-lg font-semibold {{ $group->unread_count > 0 ? 'text-purple-900' : 'text-gray-900' }}">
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
                                        <p class="text-sm truncate {{ $group->unread_count > 0 ? 'text-purple-700 font-medium' : 'text-gray-500' }}">
                                            <strong>{{ $group->lastMessage->sender->userable->first_name ?? 'Quelqu\'un' }}:</strong> {{ $group->lastMessage->content }}
                                        </p>
                                        <p class="text-xs {{ $group->unread_count > 0 ? 'text-purple-600' : 'text-gray-400' }}">
                                            {{ $group->lastMessage->created_at->diffForHumans() }}
                                        </p>
                                    @else
                                        <p class="text-sm text-gray-500">{{ __('Aucun message') }}</p>
                                    @endif
                                </div>
                                
                                <!-- Badge non lu -->
                                @if($group->unread_count > 0)
                                    <div class="flex-shrink-0 ml-4">
                                        <div class="flex items-center justify-center w-8 h-8 rounded-full text-white font-bold text-sm" style="background-color: #572571FF;">
                                            {{ $group->unread_count }}
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif

            <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                <i class="ri-message-3-line mr-2 text-blue-600"></i>
                {{ __('Conversations Individuelles') }}
            </h2>

            @forelse ($conversations as $conversation)
                @php
                    $otherUser = ($conversation->user1_id === Auth::id()) ? $conversation->user2 : $conversation->user1;
                    $hasUnread = isset($conversation->unread_count) && $conversation->unread_count > 0;
                @endphp
                <a href="{{ route('student.messages.show', $otherUser->id) }}" 
                   class="block bg-white border rounded-lg shadow-sm hover:shadow-md transition-all duration-200 p-4 relative
                          {{ $hasUnread ? 'border-blue-300 bg-blue-50' : 'border-gray-200' }}">
                    <div class="flex items-center space-x-4">
                        {{-- Badge "non lu" --}}
                        @if($hasUnread)
                            <div class="flex-shrink-0">
                                <div class="flex items-center justify-center w-12 h-12 rounded-full bg-blue-100">
                                    <span class="text-blue-600 font-bold">{{ $conversation->unread_count }}</span>
                                </div>
                            </div>
                        @endif
                        
                        {{-- <div class="flex-shrink-0">
                            <img class="h-10 w-10 rounded-full" src="{{ $otherUser->profile_photo_url }}" alt="{{ $otherUser->first_name }}">
                        </div> --}}
                        
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between">
                                <p class="text-lg font-semibold {{ $hasUnread ? 'text-blue-900' : 'text-gray-900' }}">
                                    {{ $otherUser->first_name }} {{ $otherUser->last_name }}
                                </p>
                                @if($hasUnread)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-500 text-white">
                                        Nouveau
                                    </span>
                                @endif
                            </div>
                            @if ($conversation->lastMessage)
                                <p class="text-sm truncate {{ $hasUnread ? 'text-blue-700 font-medium' : 'text-gray-500' }}">
                                    {{ $conversation->lastMessage->content }}
                                </p>
                                <p class="text-xs {{ $hasUnread ? 'text-blue-600' : 'text-gray-400' }}">
                                    {{ $conversation->lastMessage->created_at->diffForHumans() }}
                                </p>
                            @else
                                <p class="text-sm text-gray-500">{{ __('Commencez une conversation') }}</p>
                            @endif
                        </div>
                        
                        {{-- Indicateur visuel "non lu" --}}
                        @if($hasUnread)
                            <div class="flex-shrink-0">
                                <svg class="w-6 h-6 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10 2a8 8 0 100 16 8 8 0 000-16z"></path>
                                </svg>
                            </div>
                        @endif
                    </div>
                </a>
            @empty
                <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6 text-center text-gray-500">
                    <p>Vous n'avez pas encore de conversations.</p>
                </div>
            @endforelse

            <h2 class="text-2xl font-bold text-gray-900 mt-8 mb-4">{{ __('Démarrer une nouvelle conversation') }}</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($instructors as $instructor)
                    @php
                        $hasConversation = $conversations->contains(function ($conv) use ($instructor) {
                            return ($conv->user1_id === $instructor->id || $conv->user2_id === $instructor->id);
                        });
                    @endphp
                    @if (!$hasConversation)
                        <a href="{{ route('student.messages.show', $instructor->id) }}" class="block bg-white border border-gray-200 rounded-lg shadow-sm hover:shadow-md transition-shadow duration-200 p-4 text-center">
                            {{-- <img class="h-16 w-16 rounded-full mx-auto mb-2" src="{{ $instructor->profile_photo_url }}" alt="{{ $instructor->first_name }}"> --}}
                            <p class="text-lg font-semibold text-gray-900">{{ $instructor->first_name }} {{ $instructor->last_name }}</p>
                            <p class="text-sm text-gray-500">{{ __('Instructeur') }}</p>
                        </a>
                    @endif
                @endforeach
            </div>
        </div>
    </div>
</x-frontend-layout>