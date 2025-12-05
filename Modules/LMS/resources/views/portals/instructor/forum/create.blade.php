<x-dashboard-layout>
    <x-slot:title>{{ translate('Create Forum') }}</x-slot:title>
    <x-portal::admin.breadcrumb title="Create Forum" page-to="Forum" />

    <div class="card">
        <form method="post" id="forumCreateForm" action="{{ route('instructor.forum.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="">
                <label for="forumTitle" class="form-label">{{ translate('Title') }} *</label>
                <input type="text" id="forumTitle" placeholder="{{ translate('Title') }}" name="title"
                    value="{{ old('title') }}" class="form-input" required>
                <span class="text-danger error-text title_err"></span>
            </div>
            <div class="mt-6">
                <label for="forumSlug" class="form-label">{{ translate('Slug') }}</label>
                <input type="text" id="forumSlug" placeholder="{{ translate('Slug (Auto-généré si vide)') }}" name="slug"
                    value="{{ old('slug') }}" class="form-input">
                <span class="text-danger error-text slug_err"></span>
                <small class="text-gray-500">{{ translate('Laissez vide pour générer automatiquement') }}</small>
            </div>
            <div class="mt-6">
                <label for="course_id" class="form-label">{{ translate('Associate with Course') }} *</label>
                <select name="course_id" id="course_id" class="form-select" required>
                    <option value="">{{ translate('Select a Course') }}</option>
                    @foreach ($courses as $course)
                        <option value="{{ $course->id }}" {{ old('course_id') == $course->id ? 'selected' : '' }}>
                            {{ $course->title }}
                        </option>
                    @endforeach
                </select>
                <span class="text-danger error-text course_id_err"></span>
                <small class="text-gray-500">{{ translate('Obligatoire : Sélectionnez le cours associé à ce forum') }}</small>
            </div>
            <div class="mt-6">
                <label for="forumDescription" class="form-label">{{ translate('Description') }} *</label>
                <textarea class="summernote description" id="forumDescription" name="description" required>{{ old('description') }}</textarea>
                <span class="text-danger error-text description"></span>
            </div>
            <button type="submit" class="btn b-solid btn-primary-solid px-5 cursor-pointer dk-theme-card-square mt-10">
                {{ translate('Submit') }}
            </button>
        </form>
    </div>

    @push('js')
    <script>
        $(document).ready(function() {
            // Initialize Summernote
            if (typeof $.fn.summernote !== 'undefined') {
                $('.summernote').summernote({
                    height: 200,
                    placeholder: '{{ translate("Enter description") }}',
                    toolbar: [
                        ['style', ['bold', 'italic', 'underline', 'clear']],
                        ['font', ['strikethrough', 'superscript', 'subscript']],
                        ['para', ['ul', 'ol', 'paragraph']],
                        ['insert', ['link', 'picture']],
                        ['view', ['fullscreen', 'codeview']]
                    ]
                });
            }

            // Handle form submission
            $('#forumCreateForm').on('submit', function(e) {
                // Sync Summernote content
                if (typeof $.fn.summernote !== 'undefined') {
                    $('.summernote').each(function() {
                        $(this).val($(this).summernote('code'));
                    });
                }
                
                // Let the form submit naturally
                return true;
            });
        });
    </script>
    @endpush
</x-dashboard-layout>
