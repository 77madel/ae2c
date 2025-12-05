@php
    use Illuminate\Support\Str;
@endphp

<x-dashboard-layout>
    <x-slot:title>{{ translate('Bundles disponibles') }}</x-slot:title>

    <x-portal::admin.breadcrumb title="{{ translate('Bundles') }}" page-to="{{ translate('Catalogue') }}" />

    <div class="card mb-6 dk-theme-card-square">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between p-6">
            <div>
                <h3 class="text-lg font-semibold text-heading dark:text-white">
                    {{ translate('Catalogue des bundles') }}
                </h3>
                <p class="text-sm text-gray-500 dark:text-dark-text mt-1">
                    {{ translate('Explorez les bundles et achetez-en un pour générer un lien d’inscription unique.') }}
                </p>
            </div>
            <div class="w-full md:w-80">
                <div class="relative">
                    <span class="absolute inset-y-0 left-3 flex items-center text-gray-400">
                        <i class="ri-search-line"></i>
                    </span>
                    <input type="text"
                        placeholder="{{ translate('Rechercher un bundle...') }}"
                        class="form-input w-full pl-9"
                        id="bundle-search">
                </div>
            </div>
        </div>
    </div>

    @if($bundles->count() > 0)
        <div class="card overflow-hidden dk-theme-card-square">
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm text-gray-600 dark:text-dark-text">
                    <thead>
                        <tr class="text-xs uppercase tracking-wider text-[#4C1D95] dark:text-white bg-[#EEE9FF] dark:bg-[#2D1B5A]">
                            <th class="px-4 py-3 first:rounded-l-lg first:dk-theme-card-square-left">
                                {{ translate('Bundle') }}
                            </th>
                            <th class="px-4 py-3">
                                {{ translate('Cours inclus') }}
                            </th>
                            <th class="px-4 py-3">
                                {{ translate('Catégorie') }}
                            </th>
                            <th class="px-4 py-3">
                                {{ translate('Prix') }}
                            </th>
                            <th class="px-4 py-3 last:rounded-r-lg last:dk-theme-card-square-right text-right">
                                {{ translate('Action') }}
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-dark-border-three" id="bundle-table-body">
                        @foreach($bundles as $bundle)
                            @php
                                $thumbnail = fileExists('lms/bundles/thumbnails', $bundle->thumbnail) == true
                                    ? asset("storage/lms/bundles/thumbnails/{$bundle->thumbnail}")
                                    : asset('lms/assets/images/placeholder/thumbnail612.jpg');
                                $currencySymbol = get_currency_symbol($bundle->currency ?? 'USD-$');
                            @endphp
                            <tr data-title="{{ Str::lower($bundle->title) }}"
                                class="group hover:bg-purple-50 dark:hover:bg-dark-card transition">
                                <td class="px-4 py-4">
                                    <div class="flex gap-4 items-center">
                                        <div class="size-[70px] rounded-xl overflow-hidden dk-theme-card-square shrink-0">
                                            <img src="{{ $thumbnail }}" alt="{{ $bundle->title }}" class="w-full h-full object-cover">
                                        </div>
                                        <div>
                                            <p class="text-xs text-gray-400">
                                                {{ customDateFormate($bundle->created_at, 'd M Y') }}
                                            </p>
                                            <h6 class="text-base font-semibold text-heading dark:text-white line-clamp-1" title="{{ $bundle->title }}">
                                                {{ $bundle->title }}
                                            </h6>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-4">
                                    <span class="font-semibold text-heading dark:text-white">
                                        {{ $bundle->courses_count }}
                                    </span>
                                </td>
                                <td class="px-4 py-4">
                                    {{ $bundle->category?->name ?? translate('Non défini') }}
                                </td>
                                <td class="px-4 py-4">
                                    <span class="font-semibold text-heading dark:text-white">
                                        {{ $currencySymbol }}{{ number_format($bundle->price ?? 0, 0) }}
                                    </span>
                                </td>
                                <td class="px-4 py-4 text-right">
                                    <a href="{{ route('organization.bundles.show', $bundle) }}"
                                        class="btn b-solid btn-primary-outline btn-sm">
                                        {{ translate('Voir & acheter') }}
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                {{ $bundles->links('portal::admin.pagination.paginate') }}
            </div>
        </div>
    @else
        <x-portal::admin.empty-card
            title="{{ translate('Aucun bundle disponible') }}"
            subtitle="{{ translate('Revenez plus tard pour découvrir de nouveaux bundles.') }}" />
    @endif
</x-dashboard-layout>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('bundle-search');
    const tbody = document.getElementById('bundle-table-body');

    if (!searchInput || !tbody) return;

    const rows = Array.from(tbody.querySelectorAll('tr'));

    function normalize(str) {
        return (str || '').toString().toLowerCase();
    }

    function filterBundles() {
        const searchTerm = normalize(searchInput.value);

        rows.forEach(row => {
            const title = normalize(row.dataset.title);
            const show = !searchTerm || title.includes(searchTerm);
            row.classList.toggle('hidden', !show);
        });
    }

    searchInput.addEventListener('input', filterBundles);
});
</script>
@endpush

