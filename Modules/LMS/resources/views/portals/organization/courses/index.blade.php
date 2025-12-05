@php
    $user = authCheck();
    $isOrganization = isOrganization();
@endphp

<x-dashboard-layout>
    <x-slot:title>{{ translate('Cours Disponibles') }}</x-slot:title>
    
    <!-- BREADCRUMB -->
    <x-portal::admin.breadcrumb title="{{ translate('Course list') }}" page-to="{{ translate('Course') }}" />

    <div class="card mb-6 dk-theme-card-square">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between p-6">
            <div>
                <h3 class="text-lg font-semibold text-heading dark:text-white">
                    {{ translate('Catalogue des cours') }}
                </h3>
                <p class="text-sm text-gray-500 dark:text-dark-text mt-1">
                    {{ translate('Sélectionnez un cours puis définissez votre quota avant achat.') }}
                </p>
            </div>
            <div class="w-full md:w-80">
                <label for="course-search" class="sr-only">{{ translate('Rechercher un cours') }}</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-3 flex items-center text-gray-400">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none">
                            <path d="M21 21L16.65 16.65M18 11.25C18 15.2541 14.7541 18.5 10.75 18.5C6.74594 18.5 3.5 15.2541 3.5 11.25C3.5 7.24594 6.74594 4 10.75 4C14.7541 4 18 7.24594 18 11.25Z"
                                  stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <input type="text"
                           placeholder="{{ translate('Rechercher un cours...') }}"
                           class="form-input w-full pl-9"
                           id="course-search">
                </div>
            </div>
        </div>
    </div>

    @if($courses->count() > 0)
        <div class="card overflow-hidden dk-theme-card-square">
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm text-gray-600 dark:text-dark-text">
                    <thead>
                        <tr class="text-xs uppercase tracking-wider text-[#4C1D95] dark:text-white bg-[#EEE9FF] dark:bg-[#2D1B5A]">
                            <th class="px-4 py-3 first:rounded-l-lg first:dk-theme-card-square-left">
                                {{ translate('Cours') }}
                            </th>
                            <th class="px-4 py-3">
                                {{ translate('Niveau') }}
                            </th>
                            <th class="px-4 py-3">
                                {{ translate('Prix') }}
                            </th>
                            <th class="px-4 py-3">
                                {{ translate('Durée') }}
                            </th>
                            <th class="px-4 py-3">
                                {{ translate('Instructeurs') }}
                            </th>
                            <th class="px-4 py-3">
                                {{ translate('Statut') }}
                            </th>
                            <th class="px-4 py-3 last:rounded-r-lg last:dk-theme-card-square-right">
                                {{ translate('Dernière mise à jour') }}
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-dark-border-three" id="course-table-body">
                    @foreach($courses as $course)
                        @php
                            $translations = parse_translation($course);
                            $title = $translations['title'] ?? ($course->title ?? '');
                            $thumbnail = fileExists('lms/courses/thumbnails', $course->thumbnail) == true
                                ? asset("storage/lms/courses/thumbnails/{$course->thumbnail}")
                                : asset('lms/assets/images/placeholder/thumbnail612.jpg');
                            $currency = $course?->coursePrice?->currency ?? 'USD-$';
                            $currencySymbol = get_currency_symbol($currency);
                            $price = $course?->coursePrice?->price ?? 0;
                            $isFree = $course?->courseSetting?->is_free ?? false;
                            $levelName = $course->levels?->first()?->name;
                            $instructorCount = $course->instructors?->count() ?? 0;
                        @endphp
                        <tr data-title="{{ Str::lower($title) }}"
                            data-href="{{ route('organization.courses.show', $course) }}"
                            class="group hover:bg-purple-50 dark:hover:bg-dark-card cursor-pointer transition">
                            <td class="px-4 py-4">
                                <div class="flex gap-4 items-center">
                                    <div class="size-[70px] rounded-xl overflow-hidden dk-theme-card-square shrink-0">
                                        <img src="{{ $thumbnail }}" alt="{{ $title }}" class="w-full h-full object-cover">
                                    </div>
                                    <div class="space-y-1">
                                        <p class="text-xs text-gray-400">
                                            {{ customDateFormate($course->created_at, $format = 'd M Y') }}
                                        </p>
                                        <h6 class="text-base font-semibold text-heading dark:text-white line-clamp-1" title="{{ $title }}">
                                            {{ $title }}
                                        </h6>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4">
                                <span class="text-sm font-medium text-heading dark:text-white">
                                    {{ $levelName ?? translate('Non défini') }}
                                </span>
                            </td>
                            <td class="px-4 py-4">
                                @if($isFree)
                                    <span class="badge badge-success-solid b-solid px-3 py-1 rounded-full dk-theme-card-square">
                                        {{ translate('Gratuit') }}
                                    </span>
                                @else
                                    <span class="font-semibold text-heading dark:text-white">
                                        {{ $currencySymbol }}{{ number_format($price, 0) }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-4">
                                <span>{{ $course->duration ?? translate('N/A') }}</span>
                            </td>
                            <td class="px-4 py-4">
                                <span class="font-semibold text-heading dark:text-white">
                                    {{ $instructorCount }}
                                </span>
                            </td>
                            <td class="px-4 py-4">
                                <span class="badge badge-primary-outline b-outline px-3 py-1 rounded-full dk-theme-card-square">
                                    {{ translate('Disponible') }}
                                </span>
                            </td>
                            <td class="px-4 py-4">
                                <span class="text-sm text-gray-500 dark:text-dark-text">
                                    {{ customDateFormate($course->updated_at, 'd M Y') }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-6">
            {{ $courses->links('portal::admin.pagination.paginate') }}
        </div>
    @else
        <x-portal::admin.empty-card title="{{ translate('Aucun cours trouvé') }}" />
    @endif
</x-dashboard-layout>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('course-search');
    const tbody = document.getElementById('course-table-body');
    const rows = tbody ? Array.from(tbody.querySelectorAll('tr[data-href]')) : [];

    function normalize(str){ return (str || '').toString().toLowerCase(); }

    function filterCourses() {
        const searchTerm = normalize(searchInput.value);

        tbody.querySelectorAll('tr').forEach(row => {
            const title = normalize(row.dataset.title);
            const show = !searchTerm || title.includes(searchTerm);
            row.classList.toggle('hidden', !show);
        });
    }

    if (searchInput) {
        searchInput.addEventListener('input', filterCourses);
    }

    rows.forEach(row => {
        row.addEventListener('click', () => {
            const href = row.dataset.href;
            if (href) window.location.href = href;
        });
    });
});
</script>
@endpush












