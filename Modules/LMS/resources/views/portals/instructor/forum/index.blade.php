<x-dashboard-layout>
    <x-slot:title>{{ translate('My Forums') }}</x-slot:title>
    <!-- BREADCRUMB -->
    <x-portal::admin.breadcrumb title="Mes Forums" page-to="Forum" action-route="{{ route('instructor.forum.create') }}" />

    @if ($forums->count() > 0)
        <!-- Forum List -->
        <div class="card">
            <div class="overflow-x-auto scrollbar-table">
                <table
                    class="table-auto w-full whitespace-nowrap text-left text-gray-500 dark:text-dark-text font-medium leading-none">
                    <thead class="text-primary">
                        <tr>
                            <th
                                class="px-3.5 py-4 bg-[#F2F4F9] dark:bg-dark-card-two first:rounded-l-lg last:rounded-r-lg first:dk-theme-card-square-left last:dk-theme-card-square-right">
                                {{ translate('Title') }}
                            </th>
                            <th
                                class="px-3.5 py-4 bg-[#F2F4F9] dark:bg-dark-card-two first:rounded-l-lg last:rounded-r-lg first:dk-theme-card-square-left last:dk-theme-card-square-right">
                                {{ translate('Cours associé') }}
                            </th>
                            <th
                                class="px-3.5 py-4 bg-[#F2F4F9] dark:bg-dark-card-two first:rounded-l-lg last:rounded-r-lg first:dk-theme-card-square-left last:dk-theme-card-square-right">
                                {{ translate('Sub Forum') }}
                            </th>
                            <th
                                class="px-3.5 py-4 bg-[#F2F4F9] dark:bg-dark-card-two first:rounded-l-lg last:rounded-r-lg first:dk-theme-card-square-left last:dk-theme-card-square-right">
                                {{ translate('Posts') }}
                            </th>
                            <th
                                class="px-3.5 py-4 bg-[#F2F4F9] dark:bg-dark-card-two first:rounded-l-lg last:rounded-r-lg first:dk-theme-card-square-left last:dk-theme-card-square-right">
                                {{ translate('Published Date') }}
                            </th>
                            <th
                                class="px-3.5 py-4 bg-[#F2F4F9] dark:bg-dark-card-two first:rounded-l-lg last:rounded-r-lg first:dk-theme-card-square-left last:dk-theme-card-square-right">
                                {{ translate('Status') }}
                            </th>
                            <th
                                class="px-3.5 py-4 bg-[#F2F4F9] dark:bg-dark-card-two first:rounded-l-lg last:rounded-r-lg first:dk-theme-card-square-left last:dk-theme-card-square-right w-10">
                                {{ translate('Action') }}
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-dark-border-three">
                        @foreach ($forums as $forum)
                            <tr>
                                <td class="px-3.5 py-4">
                                    <h6 class="text-md leading-none font-semibold">
                                        {{ $forum->title }}
                                    </h6>
                                </td>
                                <td class="px-3.5 py-4">
                                    @if($forum->course)
                                        <span class="text-sm text-gray-600 dark:text-gray-400">
                                            {{ $forum->course->title }}
                                        </span>
                                    @else
                                        <span class="text-sm text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="px-3.5 py-4">{{ $forum?->subForums?->count() ?? 0 }}</td>
                                <td class="px-3.5 py-4">{{ $forum?->forumPosts?->count() ?? 0 }}</td>
                                <td class="px-3.5 py-4">{{ customDateFormate($forum->updated_at, $format = 'y-m-d') }}
                                </td>
                                <td class="px-3.5 py-4">
                                    <span class="badge {{ $forum->status == 1 ? 'badge-success' : 'badge-danger' }}">
                                        {{ $forum->status == 1 ? translate('Active') : translate('Inactive') }}
                                    </span>
                                </td>
                                <td class="px-3.5 py-4">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('instructor.forum.posts.index', $forum->id) }}"
                                            class="btn-icon btn-info-icon-light size-8" title="Voir les sujets">
                                            <i class="ri-eye-line text-inherit text-base"></i>
                                        </a>
                                        <a href="{{ route('instructor.forum.topic.create', $forum->id) }}"
                                            class="btn-icon btn-primary-icon-light size-8" title="Ajouter un topic">
                                            <i class="ri-add-line text-inherit text-base"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <x-portal::admin.empty-card title="Forums" action="{{ route('instructor.forum.create') }}"
            btnText="Créer un Forum"></x-portal::admin.empty-card>
    @endif
</x-dashboard-layout>
