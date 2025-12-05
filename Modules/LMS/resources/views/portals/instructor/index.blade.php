@php
    $user = authCheck()?->userable;
    $translations = parse_translation($user);

    $backendSetting = get_theme_option(key: 'backend_general') ?? null;
    $currency = $backendSetting['currency'] ?? 'USD-$';
    $currencySymbol = get_currency_symbol($currency);
@endphp

<x-dashboard-layout>
    <x-slot:title> {{ translate('Dashboard') }} </x-slot:title>
    <div class="grid grid-cols-12 gap-x-4">
        <!-- Start Instructor Profile -->
        <div class="col-span-full lg:col-span-4 card p-0">
            <div class="rounded-15 overflow-hidden dk-theme-card-square">
                <x-portal::admin.show-card-profile-img />
                <div class="p-7 mt-6 text-center">
                    <h4 class="text-[22px] leading-none text-heading dark:text-white font-semibold">
                        {{ $translations['first_name'] ?? $user->first_name }}
                        {{ $translations['last_name'] ?? $user->last_name }}
                    </h4>
                    <p class="text-xs leading-none text-gray-500 dark:text-dark-text mt-1.5"> {{ authCheck()->email }}
                    </p>
                    <div
                        class="flex-center gap-3.5 font-spline_sans mt-5 border-b border-gray-200 dark:border-dark-border pb-4 flex-wrap">
                        <div class="flex items-center gap-1.5">
                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="13" viewBox="0 0 15 13"
                                fill="none">
                                <path
                                    d="M13.6111 0H1.38889C1.02053 0 0.667263 0.146329 0.406796 0.406796C0.146329 0.667263 0 1.02053 0 1.38889V8.61111C0 8.97947 0.146329 9.33274 0.406796 9.5932C0.667263 9.85367 1.02053 10 1.38889 10H13.6111C13.9795 10 14.3327 9.85367 14.5932 9.5932C14.8537 9.33274 15 8.97947 15 8.61111V1.38889C15 1.02053 14.8537 0.667263 14.5932 0.406796C14.3327 0.146329 13.9795 0 13.6111 0ZM13.3333 8.33333H1.66667V1.66667H13.3333V8.33333ZM15 11.9444C15 12.1655 14.9122 12.3774 14.7559 12.5337C14.5996 12.69 14.3877 12.7778 14.1667 12.7778H0.833333C0.61232 12.7778 0.400358 12.69 0.244078 12.5337C0.0877974 12.3774 0 12.1655 0 11.9444C0 11.7234 0.0877974 11.5115 0.244078 11.3552C0.400358 11.1989 0.61232 11.1111 0.833333 11.1111H14.1667C14.3877 11.1111 14.5996 11.1989 14.7559 11.3552C14.9122 11.5115 15 11.7234 15 11.9444ZM5.83333 6.38889V3.61111C5.83328 3.46233 5.87306 3.31625 5.94855 3.18805C6.02403 3.05984 6.13246 2.95417 6.26257 2.88203C6.39269 2.80989 6.53974 2.77389 6.68847 2.77778C6.8372 2.78168 6.98217 2.82531 7.10833 2.90417L9.33056 4.29306C9.45053 4.36794 9.54948 4.47212 9.61808 4.5958C9.68668 4.71947 9.72267 4.85857 9.72267 5C9.72267 5.14143 9.68668 5.28053 9.61808 5.4042C9.54948 5.52788 9.45053 5.63206 9.33056 5.70694L7.10833 7.09583C6.98217 7.17468 6.8372 7.21832 6.68847 7.22222C6.53974 7.22611 6.39269 7.19011 6.26257 7.11797C6.13246 7.04582 6.02403 6.94016 5.94855 6.81195C5.87306 6.68374 5.83328 6.53767 5.83333 6.38889Z"
                                    fill="#795DED" />
                            </svg>
                            <div class="text-sm leading-none text-gray-500 dark:text-dark-text">
                                {{ $data['total_course'] }} {{ translate('Courses') }}</div>
                        </div>
                    </div>
                    <div class="flex-center gap-2 mt-6 flex-wrap">
                        <a href="{{ route('instructor.course.create') }}"
                            class="btn b-solid btn-primary-solid dk-theme-card-square">
                            <i class="ri-add-circle-line text-inherit"></i>
                            {{ translate('New course') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Instructor Profile -->

        <!-- Start Instructor Earning Overview -->
        <div class="col-span-full lg:col-span-8 card">
            <div class="grid grid-cols-12 gap-4 mb-4">
                <!-- Instructor Revenue Chart -->
                <div class="col-span-full sm:col-span-4 p-4 dk-border-one rounded-xl h-full dk-theme-card-square">
                    <div class="flex-center-between">
                        <h6 class="leading-none text-gray-500 dark:text-dark-text font-semibold">
                            {{ translate('Purchase Amount') }} </h6>
                    </div>
                    <div
                        class="pt-3 bg-[url('../../assets/images/card/pattern.png')] dark:bg-[url('../../assets/images/card/pattern-dark.png')] bg-no-repeat bg-100% flex gap-4 mt-3">
                        <div class="pb-8 shrink-0">
                            <div class="flex items-center gap-2 mb-3">
                                <div class="card-title text-2xl">
                                    {{ $currencySymbol }}<span class="counter-value"
                                        data-value="{{ $data['total_amount'] }}">{{ translate('0') }}</span>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-span-full sm:col-span-4 p-4 dk-border-one rounded-xl h-full dk-theme-card-square">
                    <div class="flex-center-between">
                        <h6 class="leading-none text-gray-500 dark:text-dark-text font-semibold">
                            {{ translate('PlatForm Fee') }} </h6>
                    </div>
                    <div
                        class="pt-3 bg-[url('../../assets/images/card/pattern.png')] dark:bg-[url('../../assets/images/card/pattern-dark.png')] bg-no-repeat bg-100% flex gap-4 mt-3">
                        <div class="pb-8 shrink-0">
                            <div class="flex items-center gap-2 mb-3">
                                <div class="card-title text-2xl">
                                    {{ $currencySymbol }}<span class="counter-value"
                                        data-value="{{ $data['total_platform_fee'] }}">{{ translate('0') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-span-full sm:col-span-4 p-4 dk-border-one rounded-xl h-full dk-theme-card-square">
                    <div class="flex-center-between">
                        <h6 class="leading-none text-gray-500 dark:text-dark-text font-semibold">
                            {{ translate('Total Profit') }} </h6>
                    </div>
                    <div
                        class="pt-3 bg-[url('../../assets/images/card/pattern.png')] dark:bg-[url('../../assets/images/card/pattern-dark.png')] bg-no-repeat bg-100% flex gap-4 mt-3">
                        <div class="pb-8 shrink-0">
                            <div class="flex items-center gap-2 mb-3">
                                <div class="card-title text-2xl">
                                    {{ $currencySymbol }}<span class="counter-value"
                                        data-value="{{ $data['total_amount'] - $data['total_platform_fee'] }}">{{ translate('0') }}</span>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-span-full sm:col-span-4 p-4 dk-border-one rounded-xl h-full dk-theme-card-square">
                    <div class="flex-center-between">
                        <h6 class="leading-none text-gray-500 dark:text-dark-text font-semibold">
                            {{ translate('Available Balance') }} </h6>
                    </div>
                    <div
                        class="pt-3 bg-[url('../../assets/images/card/pattern.png')] dark:bg-[url('../../assets/images/card/pattern-dark.png')] bg-no-repeat bg-100% flex gap-4 mt-3">
                        <div class="pb-8 shrink-0">
                            <div class="flex items-center gap-2 mb-3">
                                <div class="card-title text-2xl">
                                    {{ $currencySymbol }}<span class="counter-value"
                                        data-value="{{ $user->user_balance ?? 0 }}">{{ translate('0') }}</span>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                <!-- Instructor Course -->
                <div class="col-span-full sm:col-span-4 p-4 dk-border-one rounded-xl h-full dk-theme-card-square">
                    <div class="flex-center-between">
                        <h6 class="leading-none text-gray-500 dark:text-dark-text font-semibold">
                            {{ translate('Total Course') }} </h6>
                    </div>
                    <div
                        class="pt-3 bg-[url('../../assets/images/card/pattern.png')] dark:bg-[url('../../assets/images/card/pattern-dark.png')] bg-no-repeat bg-100% flex gap-4 mt-3">
                        <div class="pb-8 shrink-0">
                            <div class="flex items-center gap-2 mb-3">
                                <div class="card-title text-2xl">
                                    <span class="counter-value"
                                        data-value="{{ $data['total_course'] }}">{{ translate('0') }}</span>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-span-full sm:col-span-6 p-4 dk-border-one rounded-xl h-full dk-theme-card-square">
                    <div class="flex-center-between">
                        <h6 class="leading-none text-gray-500 dark:text-dark-text font-semibold">
                            {{ translate('Total Bundles') }} </h6>
                    </div>
                    <div
                        class="pt-3 bg-[url('../../assets/images/card/pattern.png')] dark:bg-[url('../../assets/images/card/pattern-dark.png')] bg-no-repeat bg-100% flex gap-4 mt-3">
                        <div class="pb-8 shrink-0">
                            <div class="flex items-center gap-2 mb-3">
                                <div class="card-title text-2xl">
                                    <span class="counter-value"
                                        data-value="{{ $data['total_bundle'] }}">{{ translate('0') }}</span>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Instructor Overview -->

        <!-- Start Webinar Statistics -->
        <div class="col-span-full card">
            <div class="flex-center-between mb-6">
                <h6 class="card-title">{{ translate('Statistiques des Webinaires') }}</h6>
                <a href="{{ route('instructor.webinars.index') }}" class="btn b-solid btn-primary-solid btn-sm dk-theme-card-square">
                    {{ translate('Voir tous') }}
                </a>
            </div>
            <div class="grid grid-cols-12 gap-4 mb-4">
                <!-- Total Webinaires -->
                <div class="col-span-full sm:col-span-6 p-4 dk-border-one rounded-xl h-full dk-theme-card-square">
                    <div class="flex-center-between">
                        <h6 class="leading-none text-gray-500 dark:text-dark-text font-semibold">
                            {{ translate('Total Webinaires') }}
                        </h6>
                    </div>
                    <div class="pt-3 bg-[url('../../assets/images/card/pattern.png')] dark:bg-[url('../../assets/images/card/pattern-dark.png')] bg-no-repeat bg-100% flex gap-4 mt-3">
                        <div class="pb-8 shrink-0">
                            <div class="flex items-center gap-2 mb-3">
                                <div class="card-title text-2xl">
                                    <span class="counter-value" data-value="{{ $data['webinar_stats']['total'] }}">{{ translate('0') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Webinaires Publiés -->
                <div class="col-span-full sm:col-span-6 p-4 dk-border-one rounded-xl h-full dk-theme-card-square">
                    <div class="flex-center-between">
                        <h6 class="leading-none text-gray-500 dark:text-dark-text font-semibold">
                            {{ translate('Publiés') }}
                        </h6>
                    </div>
                    <div class="pt-3 bg-[url('../../assets/images/card/pattern.png')] dark:bg-[url('../../assets/images/card/pattern-dark.png')] bg-no-repeat bg-100% flex gap-4 mt-3">
                        <div class="pb-8 shrink-0">
                            <div class="flex items-center gap-2 mb-3">
                                <div class="card-title text-2xl">
                                    <span class="counter-value" data-value="{{ $data['webinar_stats']['published'] }}">{{ translate('0') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Brouillons -->
                <div class="col-span-full sm:col-span-6 p-4 dk-border-one rounded-xl h-full dk-theme-card-square">
                    <div class="flex-center-between">
                        <h6 class="leading-none text-gray-500 dark:text-dark-text font-semibold">
                            {{ translate('Brouillons') }}
                        </h6>
                    </div>
                    <div class="pt-3 bg-[url('../../assets/images/card/pattern.png')] dark:bg-[url('../../assets/images/card/pattern-dark.png')] bg-no-repeat bg-100% flex gap-4 mt-3">
                        <div class="pb-8 shrink-0">
                            <div class="flex items-center gap-2 mb-3">
                                <div class="card-title text-2xl">
                                    <span class="counter-value" data-value="{{ $data['webinar_stats']['drafts'] }}">{{ translate('0') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Participants -->
                <div class="col-span-full sm:col-span-6 p-4 dk-border-one rounded-xl h-full dk-theme-card-square">
                    <div class="flex-center-between">
                        <h6 class="leading-none text-gray-500 dark:text-dark-text font-semibold">
                            {{ translate('Participants') }}
                        </h6>
                    </div>
                    <div class="pt-3 bg-[url('../../assets/images/card/pattern.png')] dark:bg-[url('../../assets/images/card/pattern-dark.png')] bg-no-repeat bg-100% flex gap-4 mt-3">
                        <div class="pb-8 shrink-0">
                            <div class="flex items-center gap-2 mb-3">
                                <div class="card-title text-2xl">
                                    <span class="counter-value" data-value="{{ $data['webinar_stats']['participants'] }}">{{ translate('0') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Webinar Statistics -->


        <!-- Start Enrolled Students Section -->
        @php
            $enrolledStudents = $data['enrolled_students'] ?? collect();
            $studentsProgress = $data['students_progress'] ?? collect();
            $enrolledStudentsCount = $enrolledStudents->count();
            $studentsProgressCount = $studentsProgress->count();
            
            \Log::info('🔍 [instructor.index.blade.php] Vérification données étudiants', [
                'enrolled_students_count' => $enrolledStudentsCount,
                'students_progress_count' => $studentsProgressCount,
                'total_enrolled_students' => $data['total_enrolled_students'] ?? 0,
                'condition_result' => ($enrolledStudentsCount > 0 && $studentsProgressCount > 0),
                'students_progress_is_collection' => $studentsProgress instanceof \Illuminate\Support\Collection,
                'students_progress_items' => $studentsProgress->toArray(),
            ]);
        @endphp
        
        <div class="col-span-full card">
            <div class="flex-center-between mb-6">
                <h6 class="card-title">{{ translate('Apprenants Enrollés') }} 
                    <span class="text-sm text-gray-500 dark:text-dark-text">({{ $data['total_enrolled_students'] ?? 0 }})</span>
                </h6>
                <a href="{{ route('instructor.students.progress') }}"
                    class="btn b-solid btn-primary-solid btn-sm dk-theme-card-square">
                    {{ translate('Voir tous') }}
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="table-auto border-collapse w-full whitespace-nowrap text-left text-gray-500 dark:text-dark-text">
                    <thead>
                        <tr class="text-primary-500">
                            <th class="px-3.5 py-4 bg-[#F2F4F9] dark:bg-dark-card-two first:rounded-l-lg last:rounded-r-lg">{{ translate('Apprenant') }}</th>
                            <th class="px-3.5 py-4 bg-[#F2F4F9] dark:bg-dark-card-two">{{ translate('Email') }}</th>
                            <th class="px-3.5 py-4 bg-[#F2F4F9] dark:bg-dark-card-two">{{ translate('Leçons complétées') }}</th>
                            <th class="px-3.5 py-4 bg-[#F2F4F9] dark:bg-dark-card-two">{{ translate('Total leçons') }}</th>
                            <th class="px-3.5 py-4 bg-[#F2F4F9] dark:bg-dark-card-two">{{ translate('Progression') }}</th>
                            <th class="px-3.5 py-4 bg-[#F2F4F9] dark:bg-dark-card-two last:rounded-r-lg">{{ translate('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-dark-border-three">
                        @if($studentsProgress && $studentsProgress->count() > 0)
                            @foreach($studentsProgress as $index => $progress)
                                @php
                                    $student = isset($progress['student']) ? $progress['student'] : null;
                                    $userInfo = ($student && isset($student->userable)) ? $student->userable : null;
                                @endphp
                                @if($student)
                                <tr>
                                    <td class="px-4 py-4">
                                        <h6 class="leading-none text-heading dark:text-white font-semibold capitalize">
                                            @if($userInfo && (isset($userInfo->first_name) || isset($userInfo->last_name)))
                                                {{ trim(($userInfo->first_name ?? '') . ' ' . ($userInfo->last_name ?? '')) }}
                                            @else
                                                {{ $student->email }}
                                            @endif
                                        </h6>
                                    </td>
                                    <td class="px-4 py-4">{{ $student->email }}</td>
                                    <td class="px-4 py-4">{{ isset($progress['completed_topics']) ? $progress['completed_topics'] : 0 }}</td>
                                    <td class="px-4 py-4">{{ isset($progress['total_topics']) ? $progress['total_topics'] : 0 }}</td>
                                    <td class="px-4 py-4">
                                        <div class="flex items-center gap-2">
                                            <div class="w-24 h-2 bg-gray-200 rounded">
                                                <div class="h-2 bg-primary rounded" style="width: {{ isset($progress['progress']) ? $progress['progress'] : 0 }}%"></div>
                                            </div>
                                            <span class="text-sm">{{ isset($progress['progress']) ? $progress['progress'] : 0 }}%</span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-4">
                                        <a href="{{ route('instructor.students.progress') }}?student={{ $student->id }}" 
                                           class="btn-icon btn-primary-icon-light size-8" title="{{ translate('Voir la progression') }}">
                                            <i class="ri-eye-line text-inherit text-base"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endif
                            @endforeach
                        @else
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-gray-500 dark:text-dark-text">
                                    <div class="flex flex-col items-center gap-2">
                                        <i class="ri-user-line text-4xl text-gray-400"></i>
                                        <p class="text-sm font-medium">{{ translate('Aucun apprenant enrollé pour le moment') }}</p>
                                        <p class="text-xs text-gray-400">{{ translate('Les apprenants apparaîtront ici une fois qu\'ils seront enrollés à vos cours.') }}</p>
                                    </div>
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
        <!-- End Enrolled Students Section -->

        <!-- Start Instructor Best Selling Course Table -->

        @if (isset($topCourses) && $topCourses->count() > 0)
            <div class="col-span-full card">
                <div class="flex-center-between mb-6">
                    <h6 class="card-title"> {{ translate('Top performing courses') }} </h6>
                    <a href="{{ route('instructor.course.index') }}"
                        class="btn b-solid btn-primary-solid btn-sm dk-theme-card-square">
                        {{ translate('See all') }}
                    </a>
                </div>
                <x-portal::admin.admin.top-course :topCourses="$data['best_total_course']" sales="true" />
            </div>
        @endif
        <!-- End Instructor Best Selling Course Table -->
    </div>
</x-dashboard-layout>
