<x-frontend-layout>
    <x-theme::breadcrumbs.breadcrumb-one 
        :pageTitle="$group->title" 
        :pageRoute="[['name' => __('Messages'), 'url' => route('instructor.messages.index')]]" 
        :pageName="$group->title" 
    />

    <div class="container py-6 sm:py-12 px-4 sm:px-6">
        <div class="max-w-4xl mx-auto bg-white border border-gray-200 rounded-lg sm:rounded-2xl shadow-md overflow-hidden">
            
            <!-- Header du groupe -->
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between px-4 sm:px-6 py-3 sm:py-4 border-b border-gray-200 bg-gradient-to-r from-green-50 to-blue-50 gap-2">
                <div class="flex-1">
                    <div class="flex items-center gap-2 mb-1">
                        @if($group->is_pinned)
                            <i class="ri-pushpin-fill text-yellow-500 text-xl"></i>
                        @endif
                        <h2 class="text-xl sm:text-2xl font-bold text-gray-900">
                            {{ $group->title }}
                        </h2>
                    </div>
                    <div class="flex flex-wrap items-center gap-2 text-sm">
                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                            <i class="ri-book-line mr-1"></i>
                            {{ $group->course->title }}
                        </span>
                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                            <i class="ri-user-line mr-1"></i>
                            {{ $group->participants->count() }} participant(s)
                        </span>
                    </div>
                </div>
                
                <div class="flex items-center gap-2">
                    <!-- Bouton épingler/désépingler -->
                    @if($group->instructor_id === Auth::id())
                        <form action="{{ route('instructor.groups.toggle-pin', $group->id) }}" method="POST">
                            @csrf
                            <button type="submit" 
                                    class="p-2 rounded-lg transition {{ $group->is_pinned ? 'bg-yellow-100 text-yellow-700 hover:bg-yellow-200' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}"
                                    title="{{ $group->is_pinned ? 'Désépingler' : 'Épingler' }}">
                                <i class="ri-pushpin-{{ $group->is_pinned ? 'fill' : 'line' }} text-xl"></i>
                            </button>
                        </form>
                    @endif
                    
                    <a href="{{ route('instructor.messages.index') }}" 
                       class="text-xs sm:text-sm text-blue-600 hover:underline">
                        ← Retour
                    </a>
                </div>
            </div>

            <!-- Liste des participants (collapsible) -->
            <div class="border-b border-gray-200 bg-gray-50">
                <button type="button" 
                        onclick="toggleParticipants()"
                        class="w-full px-4 sm:px-6 py-3 text-left flex items-center justify-between hover:bg-gray-100 transition">
                    <span class="font-medium text-gray-700">
                        <i class="ri-user-line mr-2"></i>
                        Voir les participants ({{ $group->participants->count() }})
                    </span>
                    <i class="ri-arrow-down-s-line text-xl" id="participants-icon"></i>
                </button>
                <div id="participants-list" class="hidden px-4 sm:px-6 pb-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                        @foreach($group->participants as $participant)
                            <div class="flex items-center gap-2 p-2 bg-white rounded-lg border border-gray-200">
                                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-400 to-purple-500 flex items-center justify-center text-white font-bold text-sm">
                                    {{ substr($participant->userable->first_name ?? 'U', 0, 1) }}
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-900 truncate">
                                        {{ $participant->userable->first_name ?? '' }} {{ $participant->userable->last_name ?? '' }}
                                        @if($participant->id === $group->instructor_id)
                                            <span class="text-xs text-green-600">(Instructeur)</span>
                                        @endif
                                    </p>
                                    <p class="text-xs text-gray-500 truncate">{{ $participant->email }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Messages -->
            <div id="messages-container" class="p-3 sm:p-6 h-[400px] sm:h-[480px] overflow-y-auto bg-gray-50 scroll-smooth">
                
                <!-- Messages épinglés -->
                @if($pinnedMessages->count() > 0)
                    <div class="mb-6 pb-4 rounded-lg p-3" style="background-color: #FEF3C7; border: 2px solid #FCD34D;">
                        <div class="flex items-center gap-2 mb-3 px-2">
                            <i class="ri-pushpin-fill text-lg" style="color: #D97706;"></i>
                            <span class="text-sm font-semibold" style="color: #92400E;">Messages épinglés ({{ $pinnedMessages->count() }})</span>
                        </div>
                        @foreach ($pinnedMessages as $message)
                            @php
                                $isMyMessage = $message->sender_id === Auth::id();
                                $senderName = $message->sender->userable->first_name ?? 'Utilisateur';
                            @endphp
                            <div class="flex {{ $isMyMessage ? 'justify-end' : 'justify-start' }} mb-4 relative">
                                <!-- Badge épinglé -->
                                <div class="absolute {{ $isMyMessage ? 'right-0' : 'left-0' }} -top-2 z-10">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 border border-yellow-300 shadow-sm">
                                        <i class="ri-pushpin-fill mr-1"></i>
                                        Épinglé
                                    </span>
                                </div>
                                
                                <div class="relative max-w-[85%] sm:max-w-md mt-4">
                                    <!-- Nom de l'expéditeur (pour les messages des autres) -->
                                    @if(!$isMyMessage)
                                        <p class="text-xs font-semibold text-gray-600 mb-1 ml-2">
                                            {{ $senderName }}
                                            @if($message->sender_id === $group->instructor_id)
                                                <span class="text-green-600">(Instructeur)</span>
                                            @endif
                                        </p>
                                    @endif
                                    
                                    <!-- Triangle pointer -->
                                    <div class="absolute {{ $isMyMessage ? '-right-2 border-l-[10px]' : '-left-2 border-r-[10px]' }} top-0 w-0 h-0 border-t-[10px] border-b-[10px] border-b-transparent border-t-transparent"
                                         style="border-{{ $isMyMessage ? 'left' : 'right' }}-color: {{ $isMyMessage ? '#5BDFE4FF' : '#8B5CF6' }};"></div>
                                    
                                    <!-- Bulle de message -->
                                    <div class="px-4 py-2 rounded-lg shadow-md bg-gradient-to-r {{ $isMyMessage ? 'from-cyan-500 to-cyan-600' : 'from-purple-500 to-purple-600' }}"
                                        style="border-radius: {{ $isMyMessage ? '12px 12px 2px 12px' : '12px 12px 12px 2px' }}; color: #000000;">
                                        <p class="text-sm leading-relaxed mb-1 font-semibold">{{ $message->content }}</p>
                                        
                                        <!-- Pièces jointes -->
                                        @if($message->attachments && count($message->attachments) > 0)
                                            <div class="mt-3 space-y-2">
                                                @foreach($message->attachments as $attachment)
                                                    @php
                                                        $extension = strtolower(pathinfo($attachment['name'], PATHINFO_EXTENSION));
                                                        $isImage = in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                                                    @endphp
                                                    
                                                    @if($isImage)
                                                        <a href="{{ asset($attachment['path']) }}" target="_blank" class="block mb-2">
                                                            <img src="{{ asset($attachment['path']) }}" 
                                                                 alt="{{ $attachment['name'] }}"
                                                                 class="rounded-lg border-2 border-white border-opacity-40 hover:border-opacity-80 transition shadow-lg"
                                                                 style="width: 200px; height: 200px; object-fit: cover;">
                                                        </a>
                                                    @else
                                                        <a href="{{ asset($attachment['path']) }}" 
                                                           download="{{ $attachment['name'] }}"
                                                           class="flex items-center gap-2 px-3 py-2 rounded-lg border-2 hover:border-opacity-60 transition"
                                                           style="border-color: #000000; background-color: rgba(0, 0, 0, 0.1);">
                                                            <i class="ri-file-line text-lg" style="color: #000000;"></i>
                                                            <span class="text-sm font-semibold break-all" style="color: #000000;">{{ $attachment['name'] }}</span>
                                                        </a>
                                                    @endif
                                                @endforeach
                                            </div>
                                        @endif
                                        
                                        <!-- Timestamp + bouton désépingler -->
                                        <div class="flex items-center justify-between mt-1">
                                            <span class="text-[10px] font-medium" style="color: #000000; opacity: 0.6;">
                                                {{ $message->created_at->format('H:i') }}
                                            </span>
                                            @if($group->instructor_id === Auth::id())
                                                <form action="{{ route('instructor.groups.toggle-pin-message', [$group->id, $message->id]) }}" method="POST" class="inline">
                                                    @csrf
                                                    <button type="submit" class="hover:opacity-100 transition" style="color: #000000; opacity: 0.7;" title="Désépingler">
                                                        <i class="ri-unpin-line text-sm"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                <!-- Messages normaux -->
                @forelse ($messages as $message)
                    @php
                        $isMyMessage = $message->sender_id === Auth::id();
                        $senderName = $message->sender->userable->first_name ?? 'Utilisateur';
                    @endphp
                    <div class="flex {{ $isMyMessage ? 'justify-end' : 'justify-start' }} mb-4">
                        <div class="relative max-w-[85%] sm:max-w-md">
                            <!-- Nom de l'expéditeur (pour les messages des autres) -->
                            @if(!$isMyMessage)
                                <p class="text-xs font-semibold text-gray-600 mb-1 ml-2">
                                    {{ $senderName }}
                                    @if($message->sender_id === $group->instructor_id)
                                        <span class="text-green-600">(Instructeur)</span>
                                    @endif
                                </p>
                            @endif
                            
                            <!-- Triangle pointer -->
                            <div class="absolute {{ $isMyMessage ? '-right-2 border-l-[10px]' : '-left-2 border-r-[10px]' }} top-0 w-0 h-0 border-t-[10px] border-b-[10px] border-b-transparent border-t-transparent"
                                 style="border-{{ $isMyMessage ? 'left' : 'right' }}-color: {{ $isMyMessage ? '#5BDFE4FF' : '#8B5CF6' }};"></div>
                            
                            <!-- Bulle de message -->
                            <div class="px-4 py-2 rounded-lg shadow-md text-white"
                                style="background-color: {{ $isMyMessage ? '#5BDFE4FF' : '#8B5CF6' }}; 
                                       border-radius: {{ $isMyMessage ? '12px 12px 2px 12px' : '12px 12px 12px 2px' }};">
                                <p class="text-sm leading-relaxed mb-1">{{ $message->content }}</p>
                                
                                <!-- Pièces jointes -->
                                @if($message->attachments && count($message->attachments) > 0)
                                    <div class="mt-3 space-y-2">
                                        @foreach($message->attachments as $attachment)
                                            @php
                                                $extension = strtolower(pathinfo($attachment['name'], PATHINFO_EXTENSION));
                                                $isImage = in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                                            @endphp
                                            
                                            @if($isImage)
                                                <a href="{{ asset($attachment['path']) }}" target="_blank" class="block mb-2">
                                                    <img src="{{ asset($attachment['path']) }}" 
                                                         alt="{{ $attachment['name'] }}"
                                                         class="rounded-lg border-2 border-white border-opacity-40 hover:border-opacity-80 transition shadow-lg"
                                                         style="width: 200px; height: 200px; object-fit: cover;">
                                                </a>
                                            @else
                                                <a href="{{ asset($attachment['path']) }}" 
                                                   download="{{ $attachment['name'] }}"
                                                   class="flex items-center gap-2 px-3 py-2 rounded-lg border-2 border-white border-opacity-40 hover:border-opacity-60 transition">
                                                    <i class="ri-file-line text-white text-lg"></i>
                                                    <span class="text-sm text-white font-medium break-all">{{ $attachment['name'] }}</span>
                                                </a>
                                            @endif
                                        @endforeach
                                    </div>
                                @endif
                                
                                <!-- Timestamp + bouton épingler -->
                                <div class="flex items-center justify-between mt-1">
                                    <span class="text-[10px] opacity-70">
                                        {{ $message->created_at->format('H:i') }}
                                    </span>
                                    @if($group->instructor_id === Auth::id())
                                        <form action="{{ route('instructor.groups.toggle-pin-message', [$group->id, $message->id]) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="text-white opacity-70 hover:opacity-100 transition" title="Épingler ce message">
                                                <i class="ri-pushpin-line text-sm"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center text-gray-500 italic py-10">
                        Aucun message dans ce groupe. Soyez le premier à envoyer un message !
                    </div>
                @endforelse
            </div>

            <!-- Formulaire d'envoi -->
            <form action="{{ route('instructor.groups.send-message', $group->id) }}" 
                  method="POST" 
                  enctype="multipart/form-data"
                  class="px-3 sm:px-6 py-3 sm:py-4 bg-white border-t border-gray-200">
                @csrf
                
                <!-- Prévisualisation des fichiers -->
                <div id="group-message-files-preview" class="mb-3 flex flex-wrap gap-2"></div>
                
                <div class="flex items-end gap-2 sm:space-x-3">
                    <!-- Bouton d'ajout de fichiers -->
                    <label for="group_message_attachments" class="cursor-pointer p-2 sm:p-3 bg-gray-100 hover:bg-gray-200 rounded-full transition flex-shrink-0">
                        <i class="ri-attachment-line text-lg sm:text-xl text-gray-600"></i>
                        <input type="file" 
                               id="group_message_attachments" 
                               name="attachments[]" 
                               multiple
                               accept="image/*,.pdf,.doc,.docx"
                               onchange="previewGroupMessageFiles(this)"
                               class="hidden">
                    </label>
                    
                    <input type="text" 
                           name="content" 
                           placeholder="Écrivez votre message..."
                           class="flex-1 p-2 sm:p-3 text-sm sm:text-base border border-gray-300 rounded-full focus:ring-2 focus:ring-green-500 focus:outline-none"
                           required>
                    <button type="submit" 
                            class="px-3 sm:px-6 py-2 sm:py-3 rounded-full transition text-white font-medium shadow-sm hover:opacity-90 flex-shrink-0"
                            style="background-color: #5BDFE4FF;">
                        <i class="ri-send-plane-fill text-base sm:text-lg sm:mr-1"></i>
                        <span class="hidden sm:inline">Envoyer</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Défilement automatique vers le bas
        const messagesContainer = document.getElementById('messages-container');
        messagesContainer.scrollTop = messagesContainer.scrollHeight;

        // Toggle participants list
        function toggleParticipants() {
            const list = document.getElementById('participants-list');
            const icon = document.getElementById('participants-icon');
            
            if (list.classList.contains('hidden')) {
                list.classList.remove('hidden');
                icon.classList.remove('ri-arrow-down-s-line');
                icon.classList.add('ri-arrow-up-s-line');
            } else {
                list.classList.add('hidden');
                icon.classList.remove('ri-arrow-up-s-line');
                icon.classList.add('ri-arrow-down-s-line');
            }
        }

        // Prévisualisation des fichiers
        function previewGroupMessageFiles(input) {
            const preview = document.getElementById('group-message-files-preview');
            preview.innerHTML = '';
            
            if (input.files && input.files.length > 0) {
                Array.from(input.files).forEach((file) => {
                    const fileDiv = document.createElement('div');
                    fileDiv.className = 'relative';
                    
                    if (file.type.startsWith('image/')) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            fileDiv.innerHTML = `
                                <div class="relative group">
                                    <img src="${e.target.result}" class="rounded-lg border-2 border-green-400 shadow-lg" style="width: 150px; height: 150px; object-fit: cover;">
                                    <div class="absolute top-1 right-1 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center opacity-0 group-hover:opacity-100 cursor-pointer transition" onclick="this.closest('.relative').remove()">
                                        <i class="ri-close-line text-sm"></i>
                                    </div>
                                </div>
                            `;
                        };
                        reader.readAsDataURL(file);
                    } else {
                        fileDiv.innerHTML = `
                            <div class="flex items-center gap-2 px-3 py-2 bg-green-50 rounded-lg border border-green-200">
                                <i class="ri-file-line text-green-600"></i>
                                <span class="text-xs text-green-800 truncate max-w-[120px]">${file.name}</span>
                            </div>
                        `;
                    }
                    
                    preview.appendChild(fileDiv);
                });
            }
        }
    </script>
</x-frontend-layout>

