<x-frontend-layout>
    <x-theme::breadcrumbs.breadcrumb-one
        :pageTitle="__('Conversation avec :name', ['name' => $instructor->first_name])"
        :pageRoute="[['name' => __('Messages'), 'url' => route('student.messages.index')]]"
        :pageName="__('Conversation')"
    />

    <div class="container py-6 sm:py-12 px-4 sm:px-6">
        <div class="max-w-4xl mx-auto bg-white border border-gray-200 rounded-lg sm:rounded-2xl shadow-md overflow-hidden">
            <!-- Header -->
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between px-4 sm:px-6 py-3 sm:py-4 border-b border-gray-200 bg-gray-50 gap-2">
                <div class="flex items-center space-x-3">
                    {{-- <img src="{{ $instructor->profile_photo_url ?? asset('images/default-avatar.png') }}" alt="{{ $instructor->first_name }}"
                         class="w-12 h-12 rounded-full object-cover border border-gray-300"> --}}
                    <div>
                        <h2 class="text-xl font-semibold text-gray-800">
                            {{ $instructor->first_name . ' ' . $instructor->last_name }}
                        </h2>
                        <p class="text-sm text-gray-500">Formateur</p>
                    </div>
                </div>
                <a href="{{ route('student.messages.index') }}"
                   class="text-sm text-blue-600 hover:underline">← Retour</a>
            </div>

            <!-- Messages -->
            <div id="messages-container" class="p-3 sm:p-6 h-[400px] sm:h-[480px] overflow-y-auto bg-gray-50 scroll-smooth space-y-2">
                @forelse ($messages as $message)
                    <div class="flex {{ $message->sender_id === Auth::id() ? 'justify-end' : 'justify-start' }} mb-4">
                        <div class="relative max-w-[85%] sm:max-w-xs lg:max-w-md">
                            <!-- Triangle pointer style WhatsApp -->
                            <div class="absolute {{ $message->sender_id === Auth::id() ? '-right-2 border-l-[10px]' : '-left-2 border-r-[10px]' }} top-0 w-0 h-0 border-t-[10px] border-b-[10px] border-b-transparent border-t-transparent"
                                 style="border-{{ $message->sender_id === Auth::id() ? 'left' : 'right' }}-color: {{ $message->sender_id === Auth::id() ? '#5BDFE4FF' : '#572571FF' }};"></div>
                            
                            <div class="px-4 py-2 rounded-lg shadow-md text-white"
                                style="background-color: {{ $message->sender_id === Auth::id() ? '#5BDFE4FF' : '#572571FF' }}; 
                                       border-radius: {{ $message->sender_id === Auth::id() ? '12px 12px 2px 12px' : '12px 12px 12px 2px' }};">
                                <p class="text-sm leading-relaxed mb-1">{{ $message->content }}</p>
                                
                                {{-- Afficher les pièces jointes --}}
                                @if($message->attachments && count($message->attachments) > 0)
                                    <div class="mt-3 space-y-2">
                                        @foreach($message->attachments as $attachment)
                                            @php
                                                $extension = strtolower(pathinfo($attachment['name'], PATHINFO_EXTENSION));
                                                $isImage = in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp']) || str_contains($attachment['type'] ?? '', 'image');
                                                
                                                // Gérer les anciens et nouveaux chemins
                                                $imagePath = $attachment['path'];
                                                if (str_starts_with($imagePath, 'lms/messages/')) {
                                                    // Ancien chemin : utiliser storage/
                                                    $imageUrl = asset('storage/' . $imagePath);
                                                } else {
                                                    // Nouveau chemin : uploads/messages/
                                                    $imageUrl = asset($imagePath);
                                                }
                                            @endphp
                                            
                                            @if($isImage)
                                                <a href="{{ $imageUrl }}" target="_blank" class="block mb-2">
                                                    <img src="{{ $imageUrl }}" 
                                                         alt="{{ $attachment['name'] }}"
                                                         class="rounded-lg border-2 border-white border-opacity-40 hover:border-opacity-80 transition shadow-lg"
                                                         style="width: 200px; height: 200px; object-fit: cover;"
                                                         onerror="this.parentElement.innerHTML='<div class=\'text-white text-xs\'>Image non disponible: {{ $attachment['name'] }}</div>'">
                                                </a>
                                            @else
                                                @php
                                                    $filePath = $attachment['path'];
                                                    if (str_starts_with($filePath, 'lms/messages/')) {
                                                        $fileUrl = asset('storage/' . $filePath);
                                                    } else {
                                                        $fileUrl = asset($filePath);
                                                    }
                                                @endphp
                                                <a href="{{ $fileUrl }}" 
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
                                    @if ($message->sender_id === Auth::id())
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
                    <div class="text-center text-gray-500 italic py-10">
                        {{ __('Aucun message dans cette conversation. Soyez le premier à envoyer un message !') }}
                    </div>
                @endforelse
            </div>

            <!-- Formulaire d'envoi -->
            <form action="{{ route('student.messages.store', $instructor->id) }}" method="POST" enctype="multipart/form-data"
                  class="px-3 sm:px-6 py-3 sm:py-4 bg-white border-t border-gray-200">
                @csrf
                
                <!-- Prévisualisation des fichiers -->
                <div id="message-files-preview" class="mb-3 flex flex-wrap gap-2"></div>
                
                <div class="flex items-end gap-2 sm:space-x-3">
                    <!-- Bouton d'ajout de fichiers -->
                    <label for="message_attachments" class="cursor-pointer p-2 sm:p-3 bg-gray-100 hover:bg-gray-200 rounded-full transition flex-shrink-0">
                        <i class="ri-attachment-line text-lg sm:text-xl text-gray-600"></i>
                        <input type="file" 
                               id="message_attachments" 
                               name="attachments[]" 
                               multiple
                               accept="image/*,.pdf,.doc,.docx"
                               onchange="previewMessageFiles(this)"
                               class="hidden">
                    </label>
                    
                    <input type="text"
                           name="content"
                           placeholder="{{ __('Écrivez votre message...') }}"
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
        // Défilement automatique vers le bas à chaque chargement
        const messagesContainer = document.getElementById('messages-container');
        messagesContainer.scrollTop = messagesContainer.scrollHeight;

        // Prévisualisation des fichiers
        function previewMessageFiles(input) {
            const preview = document.getElementById('message-files-preview');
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
