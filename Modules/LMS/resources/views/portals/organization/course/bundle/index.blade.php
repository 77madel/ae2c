<x-dashboard-layout>
    <x-slot:title>{{ translate('Vos bundles achetés') }}</x-slot:title>

    <div class="card">
        <div class="flex-center-between mb-6">
            <h6 class="card-title">{{ translate('Bundles achetés') }}</h6>
        </div>

        @if ($bundles->count() > 0)
            <div class="overflow-x-auto scrollbar-table">
                <table class="table-auto border-collapse w-full whitespace-nowrap text-left text-gray-500 dark:text-dark-text">
                    <thead>
                        <tr class="text-primary-500">
                            <th class="px-3.5 py-4 bg-[#F2F4F9] dark:bg-dark-card-two first:rounded-l-lg last:rounded-r-lg first:dk-theme-card-square-left last:dk-theme-card-square-right">
                                {{ translate('Bundle') }}
                            </th>
                            <th class="px-3.5 py-4 bg-[#F2F4F9] dark:bg-dark-card-two first:rounded-l-lg last:rounded-r-lg first:dk-theme-card-square-left last:dk-theme-card-square-right">
                                {{ translate('Prix') }}
                            </th>
                            <th class="px-3.5 py-4 bg-[#F2F4F9] dark:bg-dark-card-two first:rounded-l-lg last:rounded-r-lg first:dk-theme-card-square-left last:dk-theme-card-square-right">
                                {{ translate('Date d\'achat') }}
                            </th>
                            <th class="px-3.5 py-4 bg-[#F2F4F9] dark:bg-dark-card-two first:rounded-l-lg last:rounded-r-lg first:dk-theme-card-square-left last:dk-theme-card-square-right">
                                {{ translate('Statut') }}
                            </th>
                            <th class="px-3.5 py-4 bg-[#F2F4F9] dark:bg-dark-card-two first:rounded-l-lg last:rounded-r-lg first:dk-theme-card-square-left last:dk-theme-card-square-right text-right">
                                {{ translate('Actions') }}
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-dark-border-three">
                        @foreach ($bundles as $purchase)
                            @php
                                $bundle = $purchase->courseBundle;
                            @endphp
                            <tr>
                                <td class="px-4 py-4">
                                    <div class="flex items-center gap-3.5">
                                        <img src="{{ $bundle && fileExists('lms/bundles/thumbnails', $bundle->thumbnail) ? asset('storage/lms/bundles/thumbnails/' . $bundle->thumbnail) : asset('lms/assets/images/placeholder/thumbnail612.jpg') }}"
                                            alt="{{ $bundle?->title }}" class="w-12 h-12 rounded-md object-cover">
                                        <div>
                                            <div class="text-sm font-medium text-gray-900 dark:text-white">
                                                {{ $bundle?->title ?? translate('Bundle indisponible') }}
                                            </div>
                                            <div class="text-xs text-gray-500 dark:text-dark-text">
                                                {{ $bundle?->slug }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-4 text-sm text-gray-900 dark:text-white">
                                    {{ number_format($purchase->price ?? 0, 0) }}
                                </td>
                                <td class="px-4 py-4 text-sm text-gray-500 dark:text-gray-400">
                                    {{ $purchase->created_at?->format('d/m/Y H:i') }}
                                </td>
                                <td class="px-4 py-4">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        {{ ($purchase->status ?? '') === 'completed'
                                            ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200'
                                            : 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200' }}">
                                        {{ ucfirst($purchase->status ?? 'pending') }}
                                    </span>
                                </td>
                                <td class="px-4 py-4 text-right">
                                    @if ($bundle)
                                        <a href="{{ route('bundle.detail', $bundle->slug) }}"
                                            class="btn b-solid btn-primary-outline btn-sm">
                                            {{ translate('Voir le bundle') }}
                                        </a>
                                    @else
                                        <span class="text-xs text-gray-400">{{ translate('Bundle supprimé') }}</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                {{ $bundles->links() }}
            </div>
        @else
            <x-portal::admin.empty-card title="{{ translate('Aucun bundle acheté pour le moment.') }}"
                btn-text="{{ translate('Explorer les bundles') }}"
                action="{{ route('bundle.index') }}" />
        @endif
    </div>
</x-dashboard-layout>
