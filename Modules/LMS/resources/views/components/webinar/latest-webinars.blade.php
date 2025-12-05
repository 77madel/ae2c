@php
    $webinars = collect($webinars ?? [])->unique('id')->values();
    $totalWebinars = $webinars->count();

    $webinarRoute = '';
    $webinarBtnText = '';

    if ($totalWebinars > 0 && Route::has('webinar.list')) {
        $webinarRoute = route('webinar.list');
        $webinarBtnText = 'Voir tous les webinaires';
    }

    if (isAdmin() && $totalWebinars < 1 && Route::has('webinars.create')) {
        $webinarRoute = route('webinars.create');
        $webinarBtnText = 'Ajouter un webinaire';
    }

    $currency = config('app.currency', 'XOF-F CFA');
    $currencySymbol = get_currency_symbol($currency);
@endphp

<div class="bg-white pt-16 sm:pt-24 lg:pt-[120px]">
    <div class="container">
        <div class="grid grid-cols-12 gap-4 items-center">
            <div class="col-span-full md:col-span-7 xl:col-span-6 md:pr-20">
                <div class="area-subtitle">{{ translate('Évènements en direct') }}</div>
                <h2 class="area-title mt-2">
                    {{ translate('Nos prochains') }}
                    <span class="title-highlight-one">{{ translate('webinaires') }}</span>
                </h2>
            </div>

            @if ($webinarRoute && $webinarBtnText)
                <div class="col-span-full md:col-span-5 xl:col-span-6 md:justify-self-end">
                    <a href="{{ $webinarRoute }}" title="{{ translate($webinarBtnText) }}"
                        class="btn b-solid btn-primary-solid btn-xl !rounded-full font-medium text-[16px] md:text-[18px]"
                        aria-label="{{ translate($webinarBtnText) }}">
                        {{ translate($webinarBtnText) }}
                        <span class="hidden md:block">
                            <i class="ri-arrow-right-up-line text-[20px] rtl:before:content-['\ea66']"></i>
                        </span>
                    </a>
                </div>
            @endif
        </div>

        @if ($totalWebinars > 0)
            <div class="swiper webinar-slider mt-10 lg:mt-[60px]">
                <div class="swiper-wrapper">
                    @foreach ($webinars as $webinar)
                        @php
                            $categoryTranslations = parse_translation($webinar?->category);
                            $categoryTitle = $categoryTranslations['title'] ?? ($webinar?->category?->title ?? translate('Webinaire'));

                            $instructorProfile = $webinar?->instructor?->userable;
                            $instructorName = trim(
                                ($instructorProfile->first_name ?? '') . ' ' . ($instructorProfile->last_name ?? '')
                            );
                            if (! $instructorName) {
                                $instructorName =
                                    $webinar?->instructor?->username ??
                                    $webinar?->instructor?->email ??
                                    translate('Instructeur');
                            }

                            $statusLabel = translate('À venir');
                            $statusClass = 'badge badge-success-outline b-outline';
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
                                $imagePath = url('webinars/media/' . $path);
                            }

                            $shortDescription = \Illuminate\Support\Str::limit(
                                $webinar->short_description ?? $webinar->description ?? '',
                                110
                            );
                        @endphp

                        <div class="swiper-slide col-span-full md:col-span-6 xl:col-span-4">
                            <div
                                class="flex flex-col bg-white rounded-2xl h-full p-5 border border-border hover:shadow-md custom-transition">
                                <div class="relative aspect-video rounded-xl overflow-hidden">
                                    <img src="{{ $imagePath }}" alt="{{ $webinar->title }}"
                                        class="w-full h-full object-cover" loading="lazy">

                                    <span
                                        class="{{ $statusClass }} rounded-full absolute top-4 left-4 rtl:left-auto rtl:right-4">
                                        {{ $statusLabel }}
                                    </span>

                                    <span
                                        class="badge b-solid badge-primary-solid rounded-full absolute top-4 right-4 rtl:right-auto rtl:left-4">
                                        @if ($webinar->is_free)
                                            {{ translate('Gratuit') }}
                                        @else
                                            {{ number_format((float) $webinar->price, 0, ' ', ' ') }} {{ $currencySymbol }}
                                        @endif
                                    </span>
                                </div>

                                <div class="mt-6 flex flex-col gap-4">
                                    <div class="flex items-center gap-3 text-sm text-heading/70">
                                        <span class="badge badge-heading-outline b-outline rounded-full">
                                            {{ $categoryTitle }}
                                        </span>
                                        <div class="flex items-center gap-1">
                                            <i class="ri-calendar-line text-primary"></i>
                                            <span>
                                                {{ optional($webinar->start_date)->format('d M Y · H:i') }}
                                            </span>
                                        </div>
                                    </div>

                                    <h3 class="area-title !text-xl font-bold leading-snug hover:text-primary custom-transition">
                                        <a href="{{ route('webinar.detail', $webinar->slug) }}" class="line-clamp-2"
                                            aria-label="{{ $webinar->title }}">
                                            {{ $webinar->title }}
                                        </a>
                                    </h3>

                                    @if ($shortDescription)
                                        <p class="area-description text-sm leading-relaxed line-clamp-3">
                                            {{ $shortDescription }}
                                        </p>
                                    @endif

                                    <div class="flex items-center justify-between text-sm text-heading/70 border-t border-heading/10 pt-4">
                                        <div class="flex items-center gap-2">
                                            <i class="ri-user-line text-primary"></i>
                                            <span class="line-clamp-1">{{ $instructorName }}</span>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <i class="ri-time-line text-primary"></i>
                                            <span>{{ $webinar->duration ?? 0 }} {{ translate('min') }}</span>
                                        </div>
                                    </div>

                                    <div class="flex items-center justify-between text-sm text-heading/70">
                                        <div class="flex items-center gap-2">
                                            <i class="ri-mic-line text-primary"></i>
                                            <span>{{ $webinar->platform ?? translate('Plateforme en ligne') }}</span>
                                        </div>
                                        @if(!empty($webinar->max_participants))
                                            <div class="flex items-center gap-2">
                                                <i class="ri-group-line text-primary"></i>
                                                <span>{{ $webinar->current_participants }}/{{ $webinar->max_participants }}</span>
                                            </div>
                                        @endif
                                    </div>

                                    <a href="{{ route('webinar.detail', $webinar->slug) }}"
                                        class="btn b-outline btn-primary-outline btn-lg !rounded-full font-medium w-full mt-2 text-center"
                                        aria-label="{{ translate('Voir le webinaire') }}">
                                        {{ translate('Voir le webinaire') }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="webinar-pagination mt-8"></div>
        @else
            <div class="mt-10 lg:mt-[60px]">
                <div class="bg-primary-50 border border-primary/20 rounded-2xl p-10 text-center">
                    <h3 class="area-title text-2xl font-semibold">
                        {{ translate('Aucun webinaire disponible pour le moment') }}
                    </h3>
                    <p class="area-description mt-3 max-w-2xl mx-auto">
                        {{ translate('Revenez bientôt pour découvrir nos prochains évènements en direct et sessions interactives.') }}
                    </p>

                    @if ($webinarRoute && $webinarBtnText)
                        <a href="{{ $webinarRoute }}"
                            class="btn b-solid btn-primary-solid btn-xl !rounded-full font-medium mt-6 inline-flex items-center gap-2"
                            aria-label="{{ translate($webinarBtnText) }}">
                            <i class="ri-add-line text-[20px]"></i>
                            {{ translate($webinarBtnText) }}
                        </a>
                    @endif
                </div>
            </div>
        @endif
    </div>
</div>

