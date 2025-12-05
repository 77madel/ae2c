<x-frontend-layout>
    <x-theme::breadcrumbs.breadcrumb-one :pageTitle="__('Conversation avec :name', ['name' => $student->userable->first_name])" :pageRoute="[['name' => __('Messages'), 'url' => route('instructor.messages.index')]]" :pageName="__('Conversation')" />

    <div class="container py-6 sm:py-12 px-4 sm:px-6">
        <div class="max-w-3xl mx-auto bg-white border border-gray-200 rounded-lg shadow-sm p-4 sm:p-6">
            <div class="flex items-center justify-between mb-4 sm:mb-6">
                <h2 class="text-lg sm:text-2xl font-bold text-gray-900">
                    {{ __('Conversation avec :name', ['name' => $student->userable->first_name . ' ' . $student->userable->last_name]) }}
                </h2>
                <a href="{{ route('instructor.messages.index') }}" 
                   class="text-xs sm:text-sm text-blue-600 hover:underline">
                    ← Retour
                </a>
            </div>

            <div class="flex flex-col h-[400px] sm:h-96 overflow-y-auto p-3 sm:p-4 border border-gray-300 rounded-lg mb-4 sm:mb-6 space-y-2"
                id="messages-container">
                @forelse ($messages as $message)
                    @php
                        $isMyMessage = $message->sender_id === Auth::user()->id;
                    @endphp
                    <div class="flex @if ($isMyMessage) justify-end @else justify-start @endif mb-4">
                        <div class="relative max-w-[85%] sm:max-w-xs lg:max-w-md">
                            <!-- Triangle pointer style WhatsApp -->
                            <div class="absolute {{ $isMyMessage ? '-right-2 border-l-[10px]' : '-left-2 border-r-[10px]' }} top-0 w-0 h-0 border-t-[10px] border-b-[10px] border-b-transparent border-t-transparent"
                                 style="border-{{ $isMyMessage ? 'left' : 'right' }}-color: {{ $isMyMessage ? '#5BDFE4FF' : '#572571FF' }};"></div>
                            
                            <div class="px-4 py-2 rounded-lg shadow-md text-white"
                                style="background-color: {{ $isMyMessage ? '#5BDFE4FF' : '#572571FF' }}; 
                                       border-radius: {{ $isMyMessage ? '12px 12px 2px 12px' : '12px 12px 12px 2px' }};">
                                <p class="text-sm leading-relaxed mb-1">{{ $message->content }}</p>
                                
                                {{-- Afficher les pièces jointes --}}
                                @if($message->attachments && count($message->attachments) > 0)
                                    <div class="mt-3 space-y-2">
                                        @foreach($message->attachments as $attachment)
                                            @php
                                                $extension = strtolower(pathinfo($attachment['name'], PATHINFO_EXTENSION));
                                                $isImage = in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp']) || str_contains($attachment['type'] ?? '', 'image');
                                                
                                                // Gérer les anciens et nouveaux chemins
                                                $path = $attachment['path'];
                                                if (str_starts_with($path, 'lms/messages/')) {
                                                    $url = asset('storage/' . $path);
                                                } else {
                                                    $url = asset($path);
                                                }
                                            @endphp
                                            
                                            @if($isImage)
                                                <a href="{{ $url }}" target="_blank" class="block mb-2">
                                                    <img src="{{ $url }}" 
                                                         alt="{{ $attachment['name'] }}"
                                                         class="rounded-lg border-2 border-white border-opacity-40 hover:border-opacity-80 transition shadow-lg"
                                                         style="width: 200px; height: 200px; object-fit: cover;"
                                                         onerror="this.parentElement.innerHTML='<div class=\'text-white text-xs\'>Image non disponible: {{ $attachment['name'] }}</div>'">
                                                </a>
                                            @else
                                                <a href="{{ $url }}" 
                                                   download="{{ $attachment['name'] }}"
                                                   class="flex items-center gap-2 px-3 py-2 rounded-lg border-2 border-white border-opacity-40 hover:border-opacity-60 transition">
                                                    <i class="ri-file-line text-white text-lg"></i>
                                                    <span class="text-sm text-white font-medium">{{ $attachment['name'] }}</span>
                                                    <i class="ri-download-line text-white text-lg ml-2"></i>
                                                </a>
                                            @endif
                                        @endforeach
                                    </div>
                                @endif
                                
                                <!-- Timestamp + Status de lecture style WhatsApp -->
                                <div class="flex items-center justify-end gap-1 mt-1">
                                    <span class="text-[10px] opacity-70">
                                        {{ $message->created_at->format('H:i') }}
                                    </span>
                                    
                                    @if ($isMyMessage)
                                        @if ($message->read_at)
                                            <!-- Double check = lu -->
                                            <i class="ri-check-double-line text-white text-xs opacity-80"></i>
                                        @else
                                            <!-- Simple check = envoyé -->
                                            <i class="ri-check-line text-white text-xs opacity-60"></i>
                                        @endif
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center text-gray-500 italic">
                        {{ __('Aucun message dans cette conversation. Soyez le premier à envoyer un message !') }}</div>
                @endforelse
            </div>

            <form action="{{ route('instructor.messages.store', $student->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <!-- Prévisualisation des fichiers -->
                <div id="instructor-message-files-preview" class="mb-3 flex flex-wrap gap-2"></div>
                
                <div class="flex items-end gap-2 sm:space-x-3">
                    <!-- Bouton d'ajout de fichiers -->
                    <label for="instructor_message_attachments" class="cursor-pointer p-2 sm:p-3 bg-gray-100 hover:bg-gray-200 rounded-full transition flex-shrink-0">
                        <i class="ri-attachment-line text-lg sm:text-xl text-gray-600"></i>
                        <input type="file" 
                               id="instructor_message_attachments" 
                               name="attachments[]" 
                               multiple
                               accept="image/*,.pdf,.doc,.docx"
                               onchange="previewInstructorMessageFiles(this)"
                               class="hidden">
                    </label>
                    
                    <input type="text" 
                           name="content" 
                           placeholder="Écrivez votre message..."
                           class="flex-1 p-2 sm:p-3 text-sm sm:text-base border border-gray-300 rounded-full focus:ring-2 focus:ring-blue-500 focus:outline-none"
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

        // Prévisualisation des fichiers instructor
        function previewInstructorMessageFiles(input) {
            const preview = document.getElementById('instructor-message-files-preview');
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
                                    <img src="${e.target.result}" class="rounded-lg border-2 border-blue-400 shadow-lg" style="width: 150px; height: 150px; object-fit: cover;">
                                    <div class="absolute top-1 right-1 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center opacity-0 group-hover:opacity-100 cursor-pointer transition" onclick="this.closest('.relative').remove()">
                                        <i class="ri-close-line text-sm"></i>
                                    </div>
                                </div>
                            `;
                        };
                        reader.readAsDataURL(file);
                    } else {
                        fileDiv.innerHTML = `
                            <div class="flex items-center gap-2 px-3 py-2 bg-blue-50 rounded-lg border border-blue-200">
                                <i class="ri-file-line text-blue-600"></i>
                                <span class="text-xs text-blue-800 truncate max-w-[120px]">${file.name}</span>
                            </div>
                        `;
                    }
                    
                    preview.appendChild(fileDiv);
                });
            }
        }
    </script>
</x-frontend-layout>
