@php
    $webinar = $webinar ?? null;
    $isRegistered = $isRegistered ?? false;
    $currency = config('app.currency', 'XOF-F CFA');
    $currencySymbol = get_currency_symbol($currency);

    $instructorProfile = $webinar?->instructor?->userable;
    $instructorName = trim(($instructorProfile->first_name ?? '') . ' ' . ($instructorProfile->last_name ?? ''));
    if (! $instructorName) {
        $instructorName = $webinar?->instructor?->username ?? $webinar?->instructor?->email ?? translate('Instructeur');
    }

    $categoryTranslations = parse_translation($webinar?->category);
    $categoryTitle = $categoryTranslations['title'] ?? ($webinar?->category?->title ?? $webinar?->category?->name ?? translate('Webinaire'));

    $statusLabel = translate('À venir');
    $statusClass = 'badge b-outline badge-success-outline';
    if ($webinar && method_exists($webinar, 'isCurrentlyLive') && $webinar->isCurrentlyLive()) {
        $statusLabel = translate('En direct');
        $statusClass = 'badge b-solid badge-danger-solid';
    } elseif ($webinar && method_exists($webinar, 'hasEnded') && $webinar->hasEnded()) {
        $statusLabel = translate('Terminé');
        $statusClass = 'badge b-solid badge-secondary-solid';
    }

    $coverImage = asset('lms/frontend/assets/images/webinar-placeholder.svg');
    if (!empty($webinar->image)) {
        $path = ltrim(str_replace(['storage/', 'public/'], '', $webinar->image), '/');
        $coverImage = url('webinars/media/' . $path);
    }
@endphp

<x-frontend-layout>
    <x-theme::breadcrumbs.breadcrumb-one pageTitle="{{ $webinar->title }}"
        pageRoute="{{ route('webinar.detail', $webinar->slug) }}" pageName="{{ translate('Webinaire') }}" />

    <section class="py-10 lg:py-16 bg-white">
        <div class="container grid grid-cols-12 gap-10 lg:gap-14">
            <div class="col-span-full xl:col-span-8 space-y-8">
                <div class="rounded-3xl border border-border bg-white shadow-sm p-6 lg:p-8">
                    <div class="rounded-2xl overflow-hidden mb-6">
                        <img src="{{ $coverImage }}" alt="{{ $webinar->title }}" class="w-full object-cover">
                    </div>
                    <div class="flex flex-wrap items-center gap-3 mb-4">
                        <span class="{{ $statusClass }} rounded-full leading-none px-3 py-1 text-sm">{{ $statusLabel }}</span>
                        <span class="inline-flex items-center gap-2 text-sm text-heading/70">
                            <i class="ri-calendar-event-line text-primary"></i>
                            {{ optional($webinar->start_date)->format('d M Y · H:i') }}
                        </span>
                        <span class="inline-flex items-center gap-2 text-sm text-heading/70">
                            <i class="ri-time-line text-primary"></i>
                            {{ $webinar->duration ?? 0 }} {{ translate('min') }}
                        </span>
                        <span class="inline-flex items-center gap-2 text-sm text-heading/70">
                            <i class="ri-hashtag text-primary"></i>
                            {{ $categoryTitle }}
                        </span>
                        @if ($webinar->is_free)
                            <span class="inline-flex items-center gap-2 text-sm font-medium text-emerald-600">
                                <i class="ri-cash-line"></i>{{ translate('Gratuit') }}
                            </span>
                        @else
                            <span class="inline-flex items-center gap-2 text-sm font-medium text-primary">
                                <i class="ri-cash-line"></i>
                                {{ number_format((float) $webinar->price, 0, ' ', ' ') }} {{ $currencySymbol }}
                            </span>
                        @endif
                    </div>

                    <h1 class="text-2xl md:text-3xl font-bold text-heading leading-tight mb-4">
                        {{ $webinar->title }}
                    </h1>

                    <p class="text-heading/70 text-base leading-relaxed">
                        {{ $webinar->short_description ?? \Illuminate\Support\Str::limit($webinar->description, 220) }}
                    </p>

                    <div class="mt-6 flex flex-wrap gap-3">
                        @if (!$isRegistered && !$webinar->hasEnded())
                            <form method="POST" action="{{ route('webinar.register', $webinar->id) }}">
                                @csrf
                                <button type="submit"
                                    class="btn b-solid btn-primary-solid btn-lg !rounded-full font-semibold inline-flex items-center gap-2">
                                    <i class="ri-check-double-line text-lg"></i>
                                    {{ translate('Je participe') }}
                                </button>
                            </form>
                        @elseif($isRegistered)
                            <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-primary-100 text-primary-700 font-medium">
                                <i class="ri-checkbox-circle-line text-lg"></i>
                                {{ translate('Vous êtes inscrit à ce webinaire') }}
                            </span>
                        @endif

                        <a href="{{ route('webinar.list') }}"
                            class="btn b-outline btn-primary-outline btn-lg !rounded-full font-medium inline-flex items-center gap-2">
                            <i class="ri-arrow-left-line text-lg"></i>
                            {{ translate('Retour aux webinaires') }}
                        </a>
                    </div>
                </div>

                <div class="rounded-3xl border border-border bg-white shadow-sm p-6 lg:p-8" id="program">
                    <h2 class="text-xl font-semibold text-heading mb-4">{{ translate('À propos du webinaire') }}</h2>
                    <div class="prose max-w-none text-heading/80">
                        {!! clean($webinar->description) !!}
                    </div>
                </div>

                <div class="rounded-3xl border border-border bg-white shadow-sm p-6 lg:p-8">
                    <h3 class="text-lg font-semibold text-heading mb-4">{{ translate('Ce que vous apprendrez') }}</h3>
                    @php
                        $outcomes = is_array($webinar->learning_outcomes)
                            ? $webinar->learning_outcomes
                            : ($webinar->notes ? array_filter(array_map('trim', explode("\n", $webinar->notes))) : []);
                    @endphp
                    @if (!empty($outcomes))
                        <ul class="grid grid-cols-1 md:grid-cols-2 gap-3 text-heading/70">
                            @foreach ($outcomes as $outcome)
                                <li class="flex items-start gap-3">
                                    <span class="text-primary"><i class="ri-checkbox-circle-line text-lg"></i></span>
                                    <span>{{ $outcome }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-heading/60">{{ translate('Les objectifs détaillés seront communiqués prochainement.') }}</p>
                    @endif
                </div>
            </div>

            <div class="col-span-full xl:col-span-4 space-y-8">
                <div class="rounded-3xl border border-primary/20 bg-primary-50 p-6 lg:p-8 shadow-sm">
                    <h3 class="text-lg font-semibold text-heading mb-6">{{ translate('Informations pratiques') }}</h3>
                    <ul class="space-y-4 text-heading/80 text-sm">
                        <li class="flex items-start gap-3">
                            <span class="text-primary"><i class="ri-calendar-2-line text-lg"></i></span>
                            <div>
                                <p class="font-semibold">{{ translate('Date & heure') }}</p>
                                <p>{{ optional($webinar->start_date)->format('d/m/Y H:i') }}</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="text-primary"><i class="ri-time-line text-lg"></i></span>
                            <div>
                                <p class="font-semibold">{{ translate('Durée estimée') }}</p>
                                <p>{{ $webinar->duration ?? 0 }} {{ translate('minutes') }}</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="text-primary"><i class="ri-mic-line text-lg"></i></span>
                            <div>
                                <p class="font-semibold">{{ translate('Plateforme') }}</p>
                                <p>{{ ucfirst($webinar->platform ?? translate('Plateforme en ligne')) }}</p>
                            </div>
                        </li>
                        @if (!empty($webinar->max_participants))
                            <li class="flex items-start gap-3">
                                <span class="text-primary"><i class="ri-group-line text-lg"></i></span>
                                <div>
                                    <p class="font-semibold">{{ translate('Places disponibles') }}</p>
                                    <p>{{ max($webinar->max_participants - $webinar->current_participants, 0) }}</p>
                                </div>
                            </li>
                        @endif
                    </ul>
                </div>

                <div class="rounded-3xl border border-border bg-white shadow-sm p-6 lg:p-8">
                    <h3 class="text-lg font-semibold text-heading mb-4 flex items-center gap-2">
                        <i class="ri-user-star-line text-xl text-primary"></i>
                        {{ translate('Animé par') }}
                    </h3>
                    <div class="flex items-center gap-4">
                        <div class="size-14 rounded-full bg-primary-100 text-primary-600 flex items-center justify-center text-xl">
                            <i class="ri-user-line"></i>
                        </div>
                        <div>
                            <p class="text-heading font-semibold text-lg">{{ $instructorName }}</p>
                            <p class="text-heading/60 text-sm">
                                {{ $webinar->instructor?->userable?->designation?->name ?? translate('Formateur') }}
                            </p>
                            @if ($webinar->instructor?->email)
                                <p class="text-heading/50 text-sm mt-1 flex items-center gap-2">
                                    <i class="ri-mail-line text-primary"></i>{{ $webinar->instructor->email }}
                                </p>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="rounded-3xl border border-border bg-white shadow-sm p-6 lg:p-8">
                    <h3 class="text-lg font-semibold text-heading mb-4">{{ translate('Pourquoi participer ?') }}</h3>
                    <ul class="space-y-3 text-heading/70 text-sm">
                        <li class="flex gap-3">
                            <i class="ri-live-line text-primary"></i>
                            {{ translate('Session interactive en direct avec questions/réponses') }}
                        </li>
                        <li class="flex gap-3">
                            <i class="ri-vidicon-line text-primary"></i>
                            {{ translate('Accès au replay si disponible') }}
                        </li>
                        <li class="flex gap-3">
                            <i class="ri-sticky-note-line text-primary"></i>
                            {{ translate('Supports et ressources téléchargeables') }}
                        </li>
                        <li class="flex gap-3">
                            <i class="ri-customer-service-2-line text-primary"></i>
                            {{ translate('Assistance technique pendant la diffusion') }}
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    @if (!empty($relatedWebinars) && $relatedWebinars->count())
        <section class="bg-primary-50 py-12 lg:py-16">
            <div class="container">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <p class="area-subtitle">{{ translate('Pour aller plus loin') }}</p>
                        <h2 class="text-2xl md:text-3xl font-bold text-heading">
                            {{ translate('Webinaires recommandés') }}
                        </h2>
                    </div>
                    <a href="{{ route('webinar.list') }}"
                        class="btn b-outline btn-primary-outline btn-lg !rounded-full font-medium inline-flex items-center gap-2">
                        <i class="ri-arrow-right-line text-lg"></i>
                        {{ translate('Tous les webinaires') }}
                    </a>
                </div>

                <div class="grid grid-cols-12 gap-6">
                    @foreach ($relatedWebinars as $related)
                        @php
                            $relatedCategoryTranslations = parse_translation($related?->category);
                            $relatedCategoryTitle = $relatedCategoryTranslations['title'] ?? ($related?->category?->title ?? $related?->category?->name ?? translate('Webinaire'));
                            $relatedInstructorProfile = $related?->instructor?->userable;
                            $relatedInstructorName = trim(($relatedInstructorProfile->first_name ?? '') . ' ' . ($relatedInstructorProfile->last_name ?? ''));
                            if (! $relatedInstructorName) {
                                $relatedInstructorName = $related?->instructor?->username ?? translate('Instructeur');
                            }
                            $relatedImage = asset('lms/frontend/assets/images/webinar-placeholder.svg');
                            if (!empty($related->image)) {
                                $relatedPath = ltrim(str_replace(['storage/', 'public/'], '', $related->image), '/');
                                $relatedImage = url('webinars/media/' . $relatedPath);
                            }
                        @endphp
                        <div class="col-span-full md:col-span-6 xl:col-span-4">
                            <div class="rounded-2xl border border-border bg-white p-5 shadow-sm hover:shadow-lg transition">
                                <div class="relative aspect-video rounded-xl overflow-hidden mb-4">
                                    <img src="{{ $relatedImage }}" alt="{{ $related->title }}" class="w-full h-full object-cover" loading="lazy">
                                </div>
                                <span class="badge badge-heading-outline b-outline rounded-full text-sm">
                                    {{ $relatedCategoryTitle }}
                                </span>
                                <h3 class="text-lg font-semibold text-heading leading-snug mt-3 hover:text-primary transition">
                                    <a href="{{ route('webinar.detail', $related->slug) }}" class="line-clamp-2">
                                        {{ $related->title }}
                                    </a>
                                </h3>
                                <div class="flex items-center gap-2 text-sm text-heading/60 mt-3">
                                    <i class="ri-calendar-todo-line text-primary"></i>
                                    {{ optional($related->start_date)->format('d M Y') }}
                                </div>
                                <div class="flex items-center gap-2 text-sm text-heading/60">
                                    <i class="ri-user-line text-primary"></i>
                                    {{ $relatedInstructorName }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-frontend-layout>
@php
    $webinar = $webinar ?? null;
    $instructorProfile = $webinar?->instructor?->userable;
    $instructorName = trim(($instructorProfile->first_name ?? '') . ' ' . ($instructorProfile->last_name ?? ''));
    if (! $instructorName) {
        $instructorName = $webinar?->instructor?->username ?? $webinar?->instructor?->email ?? translate('Instructeur');
    }

    $categoryTranslations = parse_translation($webinar?->category);
    $categoryTitle = $categoryTranslations['title'] ?? ($webinar?->category?->title ?? $webinar?->category?->name ?? translate('Webinaire'));

    $statusLabel = translate('À venir');
    $statusClass = 'badge b-outline badge-success-outline';
    if ($webinar && method_exists($webinar, 'isCurrentlyLive') && $webinar->isCurrentlyLive()) {
        $statusLabel = translate('En direct');
        $statusClass = 'badge b-solid badge-danger-solid';
    } elseif ($webinar && method_exists($webinar, 'hasEnded') && $webinar->hasEnded()) {
        $statusLabel = translate('Terminé');
        $statusClass = 'badge b-solid badge-secondary-solid';
    }

    $currency = config('app.currency', 'XOF-F CFA');
    $currencySymbol = get_currency_symbol($currency);
    $isRegistered = $isRegistered ?? false;
@endphp

<x-frontend-layout>
    <section class="relative overflow-hidden bg-gradient-to-br from-primary-500 via-primary-600 to-primary-700 text-white">
        <div class="container py-16 md:py-24">
            <div class="grid grid-cols-12 gap-6 items-center">
                <div class="col-span-full md:col-span-7 space-y-6">
                    <div class="flex flex-wrap gap-3 items-center">
                        <span class="{{ $statusClass }} rounded-full px-3 py-1 text-sm">
                            {{ $statusLabel }}
                        </span>
                        <span class="inline-flex items-center gap-2 px-3 py-1 text-sm font-medium rounded-full bg-white/10">
                            <i class="ri-calendar-event-line"></i>
                            {{ optional($webinar->start_date)->format('d M Y · H:i') }}
                        </span>
                        <span class="inline-flex items-center gap-2 px-3 py-1 text-sm font-medium rounded-full bg-white/10">
                            <i class="ri-time-line"></i>
                            {{ $webinar->duration ?? 0 }} {{ translate('min') }}
                        </span>
                        @if ($webinar->is_free)
                            <span class="inline-flex items-center gap-2 px-3 py-1 text-sm font-medium rounded-full bg-emerald-500/20 text-emerald-100">
                                <i class="ri-cash-line"></i>
                                {{ translate('Gratuit') }}
                            </span>
                        @else
                            <span class="inline-flex items-center gap-2 px-3 py-1 text-sm font-medium rounded-full bg-white/10">
                                <i class="ri-money-euro-circle-line"></i>
                                {{ number_format((float) $webinar->price, 0, ' ', ' ') }} {{ $currencySymbol }}
                            </span>
                        @endif
                    </div>

                    <h1 class="text-3xl md:text-4xl xl:text-5xl font-bold leading-tight">
                        {{ $webinar->title }}
                    </h1>

                    <p class="text-base md:text-lg text-white/80 max-w-3xl">
                        {{ $webinar->short_description ?? \Illuminate\Support\Str::limit($webinar->description, 220) }}
                    </p>

                    <div class="flex flex-wrap gap-3">
                        <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 text-sm">
                            <i class="ri-hashtag"></i>
                            {{ $categoryTitle }}
                        </span>

                        @if ($webinar->platform)
                            <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 text-sm">
                                <i class="ri-mic-line"></i>
                                {{ ucfirst($webinar->platform) }}
                            </span>
                        @endif

                        @if (!empty($webinar->max_participants))
                            <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 text-sm">
                                <i class="ri-group-line"></i>
                                {{ $webinar->current_participants }}/{{ $webinar->max_participants }}
                            </span>
                        @endif
                    </div>

                    <div class="flex flex-wrap gap-3 mt-6">
                        @if (!$isRegistered && !$webinar->hasEnded())
                            <form method="POST" action="{{ route('webinar.register', $webinar->id) }}">
                                @csrf
                                <button type="submit"
                                    class="btn b-solid btn-white btn-xl !rounded-full font-semibold inline-flex items-center gap-2">
                                    <i class="ri-check-double-line text-lg"></i>
                                    {{ translate('Je participe') }}
                                </button>
                            </form>
                        @elseif($isRegistered)
                            <span class="inline-flex items-center gap-2 px-5 py-3 rounded-full bg-white/10 border border-white/20 text-white">
                                <i class="ri-checkbox-circle-line text-lg text-emerald-200"></i>
                                {{ translate('Vous êtes inscrit à ce webinaire') }}
                            </span>
                        @endif
                        <a href="#program" class="btn b-outline btn-white-outline btn-xl !rounded-full font-medium inline-flex items-center gap-2">
                            <i class="ri-information-line text-lg"></i>
                            {{ translate('Voir le programme') }}
                        </a>
                    </div>
                </div>

                <div class="col-span-full md:col-span-5">
                    <div class="bg-white/10 border border-white/10 rounded-2xl p-6 backdrop-blur">
                        <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">
                            <i class="ri-user-3-line text-xl"></i>
                            {{ translate('Animé par') }}
                        </h3>
                        <div class="flex items-center gap-4">
                            <div class="size-16 rounded-full bg-white/20 text-white flex items-center justify-center text-2xl">
                                <i class="ri-user-star-line"></i>
                            </div>
                            <div>
                                <p class="text-lg font-semibold">{{ $instructorName }}</p>
                                <p class="text-sm text-white/70">
                                    {{ $webinar->instructor?->userable?->designation?->name ?? translate('Formateur') }}
                                </p>
                                @if ($webinar->instructor?->email)
                                    <p class="text-sm text-white/60 mt-1 flex items-center gap-2">
                                        <i class="ri-mail-line"></i>
                                        {{ $webinar->instructor->email }}
                                    </p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="absolute inset-x-0 bottom-0 h-24 bg-gradient-to-t from-white/10 to-transparent pointer-events-none"></div>
    </section>

    <section id="program" class="bg-white">
        <div class="container py-16 md:py-24">
            <div class="grid grid-cols-12 gap-10 lg:gap-16">
                <div class="col-span-full lg:col-span-8 space-y-10">
                    <div class="bg-white rounded-3xl border border-border p-8 lg:p-10 shadow-sm">
                        <h2 class="text-2xl font-bold text-heading mb-6">{{ translate('À propos du webinaire') }}</h2>
                        <div class="prose max-w-none text-heading/80">
                            {!! clean($webinar->description) !!}
                        </div>
                    </div>

                    <div class="bg-white rounded-3xl border border-border p-8 lg:p-10 shadow-sm">
                        <h3 class="text-xl font-semibold text-heading mb-4">{{ translate('Ce que vous apprendrez') }}</h3>
                        @php
                            $outcomes = is_array($webinar->learning_outcomes)
                                ? $webinar->learning_outcomes
                                : ($webinar->notes ? explode("\n", $webinar->notes) : []);
                        @endphp
                        @if (!empty($outcomes))
                            <ul class="grid grid-cols-1 md:grid-cols-2 gap-3 text-heading/70">
                                @foreach ($outcomes as $outcome)
                                    <li class="flex items-start gap-3">
                                        <span class="text-primary"><i class="ri-checkbox-circle-line text-lg"></i></span>
                                        <span>{{ $outcome }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p class="text-heading/60">{{ translate('Les objectifs seront précisés prochainement.') }}</p>
                        @endif
                    </div>
                </div>

                <div class="col-span-full lg:col-span-4 space-y-8">
                    <div class="bg-primary-50 border border-primary/20 rounded-3xl p-8 shadow-sm">
                        <h3 class="text-xl font-semibold text-heading mb-6">{{ translate('Informations pratiques') }}</h3>
                        <ul class="space-y-4 text-heading/80">
                            <li class="flex gap-3">
                                <span class="text-primary"><i class="ri-calendar-2-line text-lg"></i></span>
                                <div>
                                    <p class="font-semibold">{{ translate('Date & heure') }}</p>
                                    <p>{{ optional($webinar->start_date)->format('d/m/Y H:i') }}</p>
                                </div>
                            </li>
                            <li class="flex gap-3">
                                <span class="text-primary"><i class="ri-time-line text-lg"></i></span>
                                <div>
                                    <p class="font-semibold">{{ translate('Durée estimée') }}</p>
                                    <p>{{ $webinar->duration ?? 0 }} {{ translate('minutes') }}</p>
                                </div>
                            </li>
                            <li class="flex gap-3">
                                <span class="text-primary"><i class="ri-global-line text-lg"></i></span>
                                <div>
                                    <p class="font-semibold">{{ translate('Plateforme') }}</p>
                                    <p>{{ ucfirst($webinar->platform ?? translate('Plateforme en ligne')) }}</p>
                                </div>
                            </li>
                            @if ($webinar->is_free)
                                <li class="flex gap-3">
                                    <span class="text-primary"><i class="ri-cash-line text-lg"></i></span>
                                    <div>
                                        <p class="font-semibold">{{ translate('Tarif') }}</p>
                                        <p>{{ translate('Gratuit') }}</p>
                                    </div>
                                </li>
                            @else
                                <li class="flex gap-3">
                                    <span class="text-primary"><i class="ri-cash-line text-lg"></i></span>
                                    <div>
                                        <p class="font-semibold">{{ translate('Tarif') }}</p>
                                        <p>{{ number_format((float) $webinar->price, 0, ' ', ' ') }} {{ $currencySymbol }}</p>
                                    </div>
                                </li>
                            @endif
                            @if (!empty($webinar->max_participants))
                                <li class="flex gap-3">
                                    <span class="text-primary"><i class="ri-group-line text-lg"></i></span>
                                    <div>
                                        <p class="font-semibold">{{ translate('Places disponibles') }}</p>
                                        <p>{{ max($webinar->max_participants - $webinar->current_participants, 0) }}</p>
                                    </div>
                                </li>
                            @endif
                        </ul>

                        <div class="mt-8 flex flex-wrap gap-3">
                            @if (!$isRegistered && !$webinar->hasEnded())
                                <form method="POST" action="{{ route('webinar.register', $webinar->id) }}">
                                    @csrf
                                    <button type="submit"
                                        class="btn b-solid btn-primary-solid btn-lg !rounded-full font-semibold inline-flex items-center gap-2">
                                        <i class="ri-check-double-line text-lg"></i>
                                        {{ translate('Je participe') }}
                                    </button>
                                </form>
                            @elseif($isRegistered)
                                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-primary-100 text-primary-700 font-medium">
                                    <i class="ri-checkbox-circle-line"></i>
                                    {{ translate('Déjà inscrit') }}
                                </span>
                            @endif

                            <a href="{{ route('webinar.list') }}"
                                class="btn b-outline btn-primary-outline btn-lg !rounded-full font-medium inline-flex items-center gap-2">
                                <i class="ri-arrow-left-line text-lg"></i>
                                {{ translate('Retour aux webinaires') }}
                            </a>
                        </div>
                    </div>

                    <div class="bg-white border border-border rounded-3xl p-8 shadow-sm">
                        <h3 class="text-xl font-semibold text-heading mb-4">{{ translate('Informations complémentaires') }}</h3>
                        <ul class="space-y-3 text-heading/70 text-sm">
                            <li class="flex gap-3">
                                <i class="ri-live-line text-primary"></i>
                                {{ translate('Session interactive en direct avec questions/réponses') }}
                            </li>
                            <li class="flex gap-3">
                                <i class="ri-vidicon-line text-primary"></i>
                                {{ translate('Accès aux replays (si disponible)') }}
                            </li>
                            <li class="flex gap-3">
                                <i class="ri-sticky-note-line text-primary"></i>
                                {{ translate('Supports et ressources partagés après le webinaire') }}
                            </li>
                            <li class="flex gap-3">
                                <i class="ri-customer-service-2-line text-primary"></i>
                                {{ translate('Assistance technique avant et pendant la session') }}
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if (!empty($relatedWebinars) && $relatedWebinars->count())
        <section class="bg-primary-50">
            <div class="container py-16 md:py-24">
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <p class="area-subtitle">{{ translate('Pour aller plus loin') }}</p>
                        <h2 class="text-2xl md:text-3xl font-bold text-heading">
                            {{ translate('Webinaires recommandés') }}
                        </h2>
                    </div>
                    <a href="{{ route('webinar.list') }}"
                        class="btn b-outline btn-primary-outline btn-lg !rounded-full font-medium inline-flex items-center gap-2">
                        <i class="ri-arrow-right-line text-lg"></i>
                        {{ translate('Tous les webinaires') }}
                    </a>
                </div>

                <div class="grid grid-cols-12 gap-6">
                    @foreach ($relatedWebinars as $related)
                        @php
                            $relatedCategoryTranslations = parse_translation($related?->category);
                            $relatedCategoryTitle = $relatedCategoryTranslations['title'] ?? ($related?->category?->title ?? $related?->category?->name ?? translate('Webinaire'));
                            $relatedInstructorProfile = $related?->instructor?->userable;
                            $relatedInstructorName = trim(($relatedInstructorProfile->first_name ?? '') . ' ' . ($relatedInstructorProfile->last_name ?? ''));
                            if (! $relatedInstructorName) {
                                $relatedInstructorName = $related?->instructor?->username ?? translate('Instructeur');
                            }
                            $relatedImage = asset('lms/frontend/assets/images/420x252.svg');
                            if (!empty($related->image)) {
                                $relatedPath = ltrim(str_replace(['storage/', 'public/'], '', $related->image), '/');
                                $relatedImage = route('webinar.media', ['path' => $relatedPath]);
                            }
                        @endphp
                        <div class="col-span-full md:col-span-6 xl:col-span-4">
                            <div class="flex flex-col h-full rounded-2xl border border-border bg-white p-5 hover:shadow-lg transition">
                                <div class="relative aspect-video rounded-xl overflow-hidden">
                                    <img src="{{ $relatedImage }}" alt="{{ $related->title }}" class="w-full h-full object-cover" loading="lazy">
                                </div>
                                <div class="mt-4 space-y-3">
                                    <span class="badge badge-heading-outline b-outline rounded-full text-sm">
                                        {{ $relatedCategoryTitle }}
                                    </span>
                                    <h3 class="text-lg font-semibold text-heading leading-snug hover:text-primary transition">
                                        <a href="{{ route('webinar.detail', $related->slug) }}" class="line-clamp-2">
                                            {{ $related->title }}
                                        </a>
                                    </h3>
                                    <div class="flex items-center justify-between text-sm text-heading/70">
                                        <div class="flex items-center gap-2">
                                            <i class="ri-calendar-todo-line text-primary"></i>
                                            <span>{{ optional($related->start_date)->format('d M Y') }}</span>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <i class="ri-time-line text-primary"></i>
                                            <span>{{ $related->duration ?? 0 }} {{ translate('min') }}</span>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-2 text-sm text-heading/70">
                                        <i class="ri-user-line text-primary"></i>
                                        <span>{{ $relatedInstructorName }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-frontend-layout>

