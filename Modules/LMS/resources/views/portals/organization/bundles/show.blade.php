@php
    $translations = parse_translation($bundle);
    $title = $translations['title'] ?? $bundle->title;
    $description = $translations['description'] ?? $bundle->description;
    $thumbnail = fileExists('lms/bundles/thumbnails', $bundle->thumbnail) == true
        ? asset("storage/lms/bundles/thumbnails/{$bundle->thumbnail}")
        : asset('lms/assets/images/placeholder/thumbnail612.jpg');
    $currencySymbol = get_currency_symbol($bundle->currency ?? 'USD-$');
@endphp

<x-dashboard-layout>
    <x-slot:title>{{ $title }}</x-slot:title>

    <x-portal::admin.breadcrumb title="{{ translate('Détails du bundle') }}" page-to="{{ translate('Bundles') }}" />

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2">
            <div class="card">
                <div class="p-6 space-y-6">
                    <img src="{{ $thumbnail }}" alt="{{ $title }}" class="w-full h-64 object-cover rounded-2xl">

                    <div>
                        <div class="flex items-center gap-3 mb-3">
                            <span class="badge badge-primary-outline b-outline">
                                {{ translate('Bundle') }}
                            </span>
                            <span class="text-sm text-gray-500 dark:text-gray-400">
                                {{ customDateFormate($bundle->created_at, 'd M Y') }}
                            </span>
                        </div>
                        <h1 class="text-3xl font-bold text-heading dark:text-white">
                            {{ $title }}
                        </h1>
                    </div>

                    <div>
                        <h3 class="text-lg font-semibold text-heading dark:text-white mb-3">
                            {{ translate('Description') }}
                        </h3>
                        <div class="prose dark:prose-invert max-w-none">
                            {!! $description !!}
                        </div>
                    </div>

                    <div>
                        <h3 class="text-lg font-semibold text-heading dark:text-white mb-3">
                            {{ translate('Cours inclus') }} ({{ $bundle->courses->count() }})
                        </h3>
                        <div class="space-y-3">
                            @foreach($bundle->courses as $course)
                                @php
                                    $courseTranslations = parse_translation($course);
                                    $courseTitle = $courseTranslations['title'] ?? $course->title;
                                    $courseThumb = fileExists('lms/courses/thumbnails', $course->thumbnail) == true
                                        ? asset("storage/lms/courses/thumbnails/{$course->thumbnail}")
                                        : asset('lms/assets/images/placeholder/thumbnail612.jpg');
                                @endphp
                                <div class="flex items-center gap-4 p-4 border border-gray-200 dark:border-gray-700 rounded-lg">
                                    <img src="{{ $courseThumb }}" alt="{{ $courseTitle }}" class="w-16 h-16 rounded-lg object-cover">
                                    <div class="flex-1">
                                        <h4 class="font-semibold text-heading dark:text-white">
                                            {{ $courseTitle }}
                                        </h4>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">
                                            {{ $course->levels?->first()?->name ?? translate('Niveau non défini') }}
                                        </p>
                                    </div>
                                    <span class="text-sm text-gray-500 dark:text-gray-400">
                                        {{ $course->duration ?? translate('Libre') }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-1">
            <div class="card sticky top-6">
                <div class="p-6 space-y-5">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            {{ translate('Prix du bundle') }}
                        </p>
                        <p class="text-3xl font-bold text-heading dark:text-white">
                            {{ $currencySymbol }}{{ number_format($bundle->price, 0) }}
                        </p>
                    </div>

                    <div class="space-y-2">
                        <div class="flex items-center gap-2 text-sm">
                            <i class="ri-checkbox-circle-line text-green-500"></i>
                            {{ translate('Inclut un lien d’inscription unique') }}
                        </div>
                        <div class="flex items-center gap-2 text-sm">
                            <i class="ri-checkbox-circle-line text-green-500"></i>
                            {{ translate('Accès à tous les cours du bundle') }}
                        </div>
                        <div class="flex items-center gap-2 text-sm">
                            <i class="ri-checkbox-circle-line text-green-500"></i>
                            {{ translate('Quota configurable après achat') }}
                        </div>
                    </div>

                    <form action="{{ route('organization.bundles.purchase', $bundle) }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label for="bundle-max-enrollments" class="text-sm font-medium text-heading dark:text-white mb-1 block">
                                {{ translate("Nombre d'inscriptions autorisées") }}
                            </label>
                            <input type="number"
                                name="max_enrollments"
                                id="bundle-max-enrollments"
                                min="1"
                                step="1"
                                value="{{ old('max_enrollments') }}"
                                placeholder="{{ translate('Ex : 50 participants') }}"
                                class="form-input w-full">
                            @error('max_enrollments')
                                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @else
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                    {{ translate('Optionnel : laissez vide pour définir le quota plus tard.') }}
                                </p>
                            @enderror
                        </div>

                        <button type="submit" class="btn b-solid btn-primary-solid w-full text-lg py-3">
                            {{ translate('Acheter ce bundle') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-dashboard-layout>

