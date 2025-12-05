<x-dashboard-layout>
    <x-slot:title>{{ translate('Créer un Topic') }}</x-slot:title>
    <!-- BREADCRUMB -->
    <x-portal::admin.breadcrumb title="Créer un Topic" page-to="Forum" />

    <div class="card">
        <form method="post" class="form" enctype="multipart/form-data"
            action="{{ route('instructor.forum.topic.store', $forum->id) }}">
            @csrf
            <input type="hidden" name="forum_id" value="{{ $forum->id }}">
            
            <div class="mb-4 p-4 bg-gray-50 dark:bg-gray-800 rounded-lg">
                <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-200 mb-2">
                    Forum : {{ $forum->title }}
                </h3>
                @if($forum->course)
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        Cours : {{ $forum->course->title }}
                    </p>
                @endif
            </div>

            <div class="">
                <label for="topicName" class="form-label">{{ translate('Nom du Topic') }} *</label>
                <input type="text" id="topicName" placeholder="{{ translate('Nom du Topic') }}" name="name"
                    value="{{ old('name') }}" class="form-input" required>
                <span class="text-danger error-text name_err"></span>
            </div>

            <div class="mt-6">
                <label for="topicDescription" class="form-label">{{ translate('Description') }} *</label>
                <textarea class="summernote description" name="description" required>{{ old('description') }}</textarea>
                <span class="text-danger error-text description_err"></span>
            </div>

            <div class="mt-6">
                <label class="form-label">{{ translate('Icône du Topic') }} (Optionnel)</label>
                <label for="topicIcon"
                    class="dropzone-wrappe file-container ac-bg text-xs leading-none font-semibold mb-3 cursor-pointer size-[200px] flex flex-col items-center justify-center gap-2.5 border border-dashed border-gray-900 rounded-10 dk-theme-card-square">
                    <input type="file" hidden name="sub_forum_img" id="topicIcon"
                        class="dropzone dropzone-image img-src peer/file" accept="image/*">
                    <span class="flex-center flex-col peer-[.uploaded]/file:hidden">
                        <img src="{{ asset('lms/assets/images/icons/upload-file.svg') }}"
                            alt="{{ translate('file-icon') }}" class="size-8 lg:size-auto">
                        <div class="text-gray-500 dark:text-dark-text mt-2"> {{ translate('Choisir une icône') }} </div>
                    </span>
                    <span class="text-danger error-text icon_err"></span>
                </label>
                <div class="preview-zone dropzone-preview">
                    <div class="box box-solid">
                        <div class="box-body flex items-center gap-2 flex-wrap"></div>
                    </div>
                </div>
            </div>

            <div class="flex gap-3 mt-10">
                <button type="submit" class="btn b-solid btn-primary-solid px-5 cursor-pointer dk-theme-card-square">
                    {{ translate('Créer le Topic') }}
                </button>
                <a href="{{ route('instructor.forum.index') }}" class="btn b-outline btn-gray-outline px-5 cursor-pointer dk-theme-card-square">
                    {{ translate('Annuler') }}
                </a>
            </div>
        </form>
    </div>
</x-dashboard-layout>

