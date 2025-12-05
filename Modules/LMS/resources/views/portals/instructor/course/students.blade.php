<x-dashboard-layout>
    <x-slot:title>{{ translate('Apprenants - ') . ($course->title ?? 'Course') }}</x-slot:title>

    <div class="card mb-4">
        <div class="p-4 flex items-center justify-between gap-2">
            <div>
                <h3 class="text-lg font-semibold text-heading dark:text-white">{{ $course->title }}</h3>
                <p class="text-sm text-gray-500">{{ translate('Progression des Apprenants inscrits au cours') }}</p>
            </div>
            <a href="{{ route('instructor.course.index') }}" class="btn b-light btn-primary-light btn-sm rounded-full">{{ translate('Retour aux cours') }}</a>
        </div>
    </div>

    <div class="card">
        <div class="overflow-x-auto scrollbar-table">
            <table class="table-auto border-collapse w-full whitespace-nowrap text-left text-gray-500 dark:text-dark-text">
                <thead>
                    <tr class="text-primary-500">
                        <th class="px-3.5 py-4 bg-[#F2F4F9] dark:bg-dark-card-two first:rounded-l-lg last:rounded-r-lg first:dk-theme-card-square-left last:dk-theme-card-square-right">{{ translate('Apprenant') }}</th>
                        <th class="px-3.5 py-4 bg-[#F2F4F9] dark:bg-dark-card-two first:rounded-l-lg last:rounded-r-lg first:dk-theme-card-square-left last:dk-theme-card-square-right">{{ translate('Cours') }}</th>
                        <th class="px-3.5 py-4 bg-[#F2F4F9] dark:bg-dark-card-two first:rounded-l-lg last:rounded-r-lg first:dk-theme-card-square-left last:dk-theme-card-square-right">{{ translate('Leçons terminées') }}</th>
                        <th class="px-3.5 py-4 bg-[#F2F4F9] dark:bg-dark-card-two first:rounded-l-lg last:rounded-r-lg first:dk-theme-card-square-left last:dk-theme-card-square-right">{{ translate('Total leçons') }}</th>
                        <th class="px-3.5 py-4 bg-[#F2F4F9] dark:bg-dark-card-two first:rounded-l-lg last:rounded-r-lg first:dk-theme-card-square-left last:dk-theme-card-square-right">{{ translate('Progression') }}</th>
                        <th class="px-3.5 py-4 bg-[#F2F4F9] dark:bg-dark-card-two first:rounded-l-lg last:rounded-r-lg first:dk-theme-card-square-left last:dk-theme-card-square-right">{{ translate('Temps total') }}</th>
                        <th class="px-3.5 py-4 bg-[#F2F4F9] dark:bg-dark-card-two first:rounded-l-lg last:rounded-r-lg first:dk-theme-card-square-left last:dk-theme-card-square-right">{{ translate('Certificat') }}</th>
                        <th class="px-3.5 py-4 bg-[#F2F4F9] dark:bg-dark-card-two first:rounded-l-lg last:rounded-r-lg first:dk-theme-card-square-left last:dk-theme-card-square-right w-10">{{ translate('Actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-dark-border-three">
                    @php
                        \Log::info('🔍 [students.blade.php] Données reçues', [
                            'course_id' => $course->id ?? 'N/A',
                            'rows_count' => $rows->count() ?? 0,
                            'students_count' => $students->count() ?? 0,
                            'rows_data' => $rows->toArray() ?? [],
                        ]);
                    @endphp
                    @forelse($rows as $r)
                        @php $student = $r['student']; $userInfo = $student->userable ?? null; @endphp
                        <tr>
                            <td class="px-4 py-4">
                                <div class="flex items-center gap-3.5">
                                    <div>
                                        <h6 class="leading-none text-heading dark:text-white font-semibold capitalize">
                                            {{ trim(($userInfo->first_name ?? '') . ' ' . ($userInfo->last_name ?? '')) ?: $student->email }}
                                        </h6>
                                        <div class="text-xs text-gray-500">{{ $student->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4">{{ $course->title }}</td>
                            <td class="px-4 py-4">{{ $r['completed_topics'] }}</td>
                            <td class="px-4 py-4">{{ $r['total_topics'] }}</td>
                            <td class="px-4 py-4">
                                <div class="flex items-center gap-2">
                                    <div class="w-24 h-2 bg-gray-200 rounded">
                                        <div class="h-2 bg-primary rounded" style="width: {{ $r['avg_progress'] }}%"></div>
                                    </div>
                                    <span class="text-sm">{{ $r['avg_progress'] }}%</span>
                                </div>
                            </td>
                            <td class="px-4 py-4">{{ \App\Helpers\TimeHelper::formatTimeSpent($r['time_spent'] ?? 0) }}</td>
                            <td class="px-4 py-4">
                                @if(isset($r['certificate']) && $r['certificate'])
                                    <a href="{{ route('instructor.certificates.index') }}?course={{ $course->id }}&student={{ $student->id }}" 
                                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-success/10 text-success-700 dark:bg-success-900/30 dark:text-success-200 text-sm hover:bg-success/20 transition">
                                        <i class="fas fa-certificate text-sm"></i>
                                        {{ translate('Certificat obtenu') }}
                                    </a>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-gray-100 text-gray-500 dark:bg-dark-card dark:text-dark-text text-sm">
                                        <i class="fas fa-clock text-sm"></i>
                                        {{ translate('En cours') }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-4">
                                <a href="{{ route('instructor.course.students.progress', [$course->id, $student->id]) }}" class="btn-icon btn-primary-icon-light size-8">
                                    <i class="ri-eye-line text-inherit text-base"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-8 text-center text-gray-500 dark:text-dark-text">
                                <div class="flex flex-col items-center gap-2">
                                    <i class="ri-user-line text-4xl text-gray-400"></i>
                                    <p class="text-sm font-medium">{{ translate('Aucun apprenant enrollé pour ce cours') }}</p>
                                    <p class="text-xs text-gray-400">{{ translate('Les apprenants apparaîtront ici une fois qu\'ils seront enrollés au cours.') }}</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            {{ $students->withQueryString()->links('portal::admin.pagination.paginate') }}
        </div>
    </div>
</x-dashboard-layout>



