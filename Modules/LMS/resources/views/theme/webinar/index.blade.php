@php
    $categories = $categories ?? collect();
    $currency = config('app.currency', 'XOF-F CFA');
    $currencySymbol = get_currency_symbol($currency);
@endphp

<x-frontend-layout>
    <x-theme::breadcrumbs.breadcrumb-one pageTitle="{{ translate('Webinaires') }}"
        pageRoute="{{ route('webinar.list') }}" pageName="{{ translate('Webinaires') }}" />

    <section class="py-10 lg:py-16 bg-white">
        <div class="container grid grid-cols-12 gap-6 xl:gap-8">

            <aside class="col-span-full lg:col-span-4">
                <div class="rounded-3xl border border-border bg-white shadow-sm p-6 lg:p-8">
                    <h3 class="text-xl font-semibold text-heading mb-1">{{ translate('Filtrer les webinaires') }}</h3>
                    <p class="text-heading/60 text-sm mb-6">{{ translate('Affinez la liste selon vos besoins') }}</p>

                    <form method="GET" action="{{ route('webinar.list') }}" class="space-y-5">
                        <div>
                            <label class="form-label text-heading/80">{{ translate('Rechercher') }}</label>
                            <input type="text" name="search" class="form-input"
                                placeholder="{{ translate('Titre, description...') }}"
                                value="{{ request('search') }}">
                        </div>

                        <div>
                            <label class="form-label text-heading/80">{{ translate('Catégorie') }}</label>
                            <select name="category" class="form-input">
                                <option value="">{{ translate('Toutes les catégories') }}</option>
                                @foreach ($categories as $category)
                                    @php $catTranslations = parse_translation($category); @endphp
                                    <option value="{{ $category->id }}" @selected(request('category') == $category->id)>
                                        {{ $catTranslations['title'] ?? $category->title ?? $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="form-label text-heading/80">{{ translate('Statut') }}</label>
                                <select name="status" class="form-input">
                                    <option value="">{{ translate('Tous les statuts') }}</option>
                                    <option value="upcoming" @selected(request('status') == 'upcoming')>{{ translate('À venir') }}</option>
                                    <option value="live" @selected(request('status') == 'live')>{{ translate('En direct') }}</option>
                                    <option value="completed" @selected(request('status') == 'completed')>{{ translate('Terminés') }}</option>
                                </select>
                            </div>

                            <div>
                                <label class="form-label text-heading/80">{{ translate('Tarif') }}</label>
                                <select name="price" class="form-input">
                                    <option value="">{{ translate('Tous') }}</option>
                                    <option value="free" @selected(request('price') == 'free')>{{ translate('Gratuits') }}</option>
                                    <option value="paid" @selected(request('price') == 'paid')>{{ translate('Payants') }}</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="form-label text-heading/80">{{ translate('Trier par') }}</label>
                            <select name="sort" class="form-input" onchange="this.form.submit()">
                                <option value="start_date" @selected(request('sort', 'start_date') == 'start_date')>{{ translate('Date de début') }}</option>
                                <option value="title" @selected(request('sort') == 'title')>{{ translate('Titre') }}</option>
                                <option value="price" @selected(request('sort') == 'price')>{{ translate('Tarif') }}</option>
                            </select>
                        </div>

                        <div class="flex flex-wrap gap-3 pt-2">
                            <button type="submit"
                                class="btn b-solid btn-primary-solid btn-lg !rounded-full font-semibold inline-flex items-center gap-2">
                                <i class="ri-equalizer-fill text-lg"></i>
                                {{ translate('Appliquer les filtres') }}
                            </button>

                            @if (request()->hasAny(['search', 'category', 'status', 'price', 'sort']))
                                <a href="{{ route('webinar.list') }}"
                                    class="btn b-outline btn-primary-outline btn-lg !rounded-full font-medium inline-flex items-center gap-2">
                                    <i class="ri-refresh-line text-lg"></i>
                                    {{ translate('Réinitialiser') }}
                                </a>
                            @endif
                        </div>
                    </form>
                </div>
            </aside>

            <div class="col-span-full lg:col-span-8">
                <div class="flex items-end justify-between flex-wrap gap-3 mb-6">
                    <div>
                        <p class="area-subtitle">{{ translate('Agenda') }}</p>
                        <h2 class="text-2xl md:text-3xl font-bold text-heading">
                            {{ translate('Webinaires disponibles') }}
                        </h2>
                        <p class="text-heading/60 text-sm mt-2">
                            {{ $webinars instanceof \Illuminate\Pagination\AbstractPaginator ? $webinars->total() : $webinars->count() }}
                            {{ translate('webinaire(s) trouvé(s)') }}
                        </p>
                    </div>
                </div>

                @if ($webinars->count())
                    <div class="space-y-6">
                        @foreach ($webinars as $webinar)
                            @php
                                $categoryTranslations = parse_translation($webinar?->category);
                                $categoryTitle = $categoryTranslations['title'] ?? ($webinar?->category?->title ?? $webinar?->category?->name ?? translate('Webinaire'));

                                $instructorProfile = $webinar?->instructor?->userable;
                                $instructorName = trim(($instructorProfile->first_name ?? '') . ' ' . ($instructorProfile->last_name ?? ''));
                                if (! $instructorName) {
                                    $instructorName =
                                        $webinar?->instructor?->username ??
                                        $webinar?->instructor?->email ??
                                        translate('Instructeur');
                                }

                                $statusLabel = translate('À venir');
                                $statusClass = 'badge b-outline badge-success-outline';
                                if (method_exists($webinar, 'isCurrentlyLive') && $webinar->isCurrentlyLive()) {
                                    $statusLabel = translate('En direct');
                                    $statusClass = 'badge b-solid badge-danger-solid';
                                } elseif (method_exists($webinar, 'hasEnded') && $webinar->hasEnded()) {
                                    $statusLabel = translate('Terminé');
                                    $statusClass = 'badge b-solid badge-secondary-solid';
                                }

                                $imagePath = asset('lms/frontend/assets/images/webinar-placeholder.svg');
                                if (!empty($webinar->image)) {
                                    $path = ltrim(str_replace(['storage/', 'public/'], '', $webinar->image), '/');
                                    $imagePath = route('webinar.media', ['path' => $path]);
                                }

                                $shortDescription = \Illuminate\Support\Str::limit(
                                    $webinar->short_description ?? $webinar->description ?? '',
                                    160
                                );
                            @endphp

                            <div class="rounded-3xl border border-border bg-white p-5 lg:p-6 shadow-sm hover:shadow-md transition">
                                <div class="grid grid-cols-12 gap-4 lg:gap-6">
                                    <div class="col-span-full md:col-span-4">
                                        <div class="relative aspect-video rounded-2xl overflow-hidden">
                                            <img src="{{ $imagePath }}" alt="{{ $webinar->title }}" class="w-full h-full object-cover" loading="lazy">
                                            <span class="{{ $statusClass }} rounded-full absolute top-4 left-4 rtl:left-auto rtl:right-4">
                                                {{ $statusLabel }}
                                            </span>
                                            <span class="badge b-solid badge-primary-solid rounded-full absolute top-4 right-4 rtl:right-auto rtl:left-4">
                                                @if ($webinar->is_free)
                                                    {{ translate('Gratuit') }}
                                                @else
                                                    {{ number_format((float) $webinar->price, 0, ' ', ' ') }} {{ $currencySymbol }}
                                                @endif
                                            </span>
                                        </div>
                                    </div>

                                    <div class="col-span-full md:col-span-8 flex flex-col gap-4">
                                        <div class="flex flex-wrap items-center gap-3 text-sm text-heading/70">
                                            <span class="badge badge-heading-outline b-outline rounded-full">
                                                {{ $categoryTitle }}
                                            </span>
                                            <span class="inline-flex items-center gap-2">
                                                <i class="ri-calendar-todo-line text-primary"></i>
                                                {{ optional($webinar->start_date)->format('d M Y · H:i') }}
                                            </span>
                                            <span class="inline-flex items-center gap-2">
                                                <i class="ri-time-line text-primary"></i>
                                                {{ $webinar->duration ?? 0 }} {{ translate('min') }}
                                            </span>
                                        </div>

                                        <h3 class="text-xl font-semibold leading-snug text-heading hover:text-primary transition">
                                            <a href="{{ route('webinar.detail', $webinar->slug) }}" class="line-clamp-2">
                                                {{ $webinar->title }}
                                            </a>
                                        </h3>

                                        @if ($shortDescription)
                                            <p class="text-sm md:text-base text-heading/70 leading-relaxed line-clamp-3">
                                                {{ $shortDescription }}
                                            </p>
                                        @endif

                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm text-heading/70">
                                            <div class="flex items-center gap-2">
                                                <i class="ri-user-line text-primary"></i>
                                                <span class="font-medium">{{ $instructorName }}</span>
                                            </div>
                                            <div class="flex items-center gap-2">
                                                <i class="ri-mic-line text-primary"></i>
                                                <span>{{ $webinar->platform ?? translate('Plateforme en ligne') }}</span>
                                            </div>
                                            @if (!empty($webinar->max_participants))
                                                <div class="flex items-center gap-2">
                                                    <i class="ri-group-line text-primary"></i>
                                                    <span>
                                                        {{ translate('Places') }} :
                                                        {{ max($webinar->max_participants - $webinar->current_participants, 0) }}
                                                        / {{ $webinar->max_participants }}
                                                    </span>
                                                </div>
                                            @endif
                                        </div>

                                        <div class="flex flex-wrap gap-3 pt-2">
                                            <a href="{{ route('webinar.detail', $webinar->slug) }}"
                                                class="btn b-solid btn-primary-solid btn-lg !rounded-full font-semibold inline-flex items-center gap-2">
                                                <i class="ri-information-line text-lg"></i>
                                                {{ translate('Voir le webinaire') }}
                                            </a>

                                            @if ($webinar->isCurrentlyLive())
                                                <a href="{{ $webinar->meeting_url ?? '#' }}" target="_blank"
                                                    class="btn b-outline btn-danger-outline btn-lg !rounded-full inline-flex items-center gap-2">
                                                    <i class="ri-live-line text-lg"></i>
                                                    {{ translate('Rejoindre maintenant') }}
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if ($webinars instanceof \Illuminate\Pagination\AbstractPaginator)
                        <div class="mt-12">
                            {{ $webinars->withQueryString()->links('theme::pagination.pagination-one') }}
                        </div>
                    @endif
                @else
                    <div class="rounded-3xl border border-primary/20 bg-primary-50 p-10 text-center">
                        <div class="flex justify-center mb-6">
                            <div class="size-16 rounded-full bg-primary-100 text-primary-600 flex items-center justify-center text-2xl">
                                <i class="ri-live-line"></i>
                            </div>
                        </div>
                        <h3 class="text-2xl font-semibold text-heading">
                            {{ translate('Aucun webinaire disponible pour le moment') }}
                        </h3>
                        <p class="text-heading/70 mt-3 max-w-2xl mx-auto">
                            {{ translate('Revenez bientôt ou ajustez vos filtres pour découvrir d’autres sessions en direct.') }}
                        </p>
                        <a href="{{ route('home.index') }}"
                            class="btn b-outline btn-primary-outline btn-lg !rounded-full font-medium mt-6 inline-flex items-center gap-2">
                            <i class="ri-arrow-left-line text-lg"></i>
                            {{ translate('Retour à l’accueil') }}
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </section>
</x-frontend-layout>

