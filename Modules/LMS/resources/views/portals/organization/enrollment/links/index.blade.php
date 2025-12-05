<x-dashboard-layout>
    <x-slot:title>{{ translate('Liens d\'Inscription') }}</x-slot:title>
    <div class="card p-6">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-xl font-semibold">{{ translate('Liens d\'Inscription Générés Automatiquement') }}</h3>
            <div class="text-sm text-gray-500 dark:text-gray-400">
                {{ translate('Les liens sont créés automatiquement lors de l\'achat de cours') }}
            </div>
        </div>

        @if (session('success'))
            <div class="text-green-500 mb-4">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="text-red-500 mb-4">{{ session('error') }}</div>
        @endif

        <div class="overflow-x-auto scrollbar-table">
            <table class="table-auto border-collapse w-full whitespace-nowrap text-left text-gray-500 dark:text-dark-text">
                <thead>
                    <tr class="text-primary-500">
                        <th class="px-3.5 py-4 bg-[#F2F4F9] dark:bg-dark-card-two first:rounded-l-lg last:rounded-r-lg first:dk-theme-card-square-left last:dk-theme-card-square-right">{{ translate('Nom') }}</th>
                        <th class="px-3.5 py-4 bg-[#F2F4F9] dark:bg-dark-card-two first:rounded-l-lg last:rounded-r-lg first:dk-theme-card-square-left last:dk-theme-card-square-right">{{ translate('Cible') }}</th>
                        <th class="px-3.5 py-4 bg-[#F2F4F9] dark:bg-dark-card-two first:rounded-l-lg last:rounded-r-lg first:dk-theme-card-square-left last:dk-theme-card-square-right">{{ translate('Lien') }}</th>
                        <th class="px-3.5 py-4 bg-[#F2F4F9] dark:bg-dark-card-two first:rounded-l-lg last:rounded-r-lg first:dk-theme-card-square-left last:dk-theme-card-square-right">{{ translate('Inscriptions') }}</th>
                        <th class="px-3.5 py-4 bg-[#F2F4F9] dark:bg-dark-card-two first:rounded-l-lg last:rounded-r-lg first:dk-theme-card-square-left last:dk-theme-card-square-right">{{ translate('Statut') }}</th>
                        <th class="px-3.5 py-4 bg-[#F2F4F9] dark:bg-dark-card-two first:rounded-l-lg last:rounded-r-lg first:dk-theme-card-square-left last:dk-theme-card-square-right w-10">{{ translate('Actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-dark-border-three">
                    @forelse($enrollmentLinks as $link)
                        @php
                            $isQuotaLocked = (bool) $link->quota_locked;
                            $maxQuotaLabel = $link->max_enrollments ?? translate('Illimité');
                        @endphp
                        <tr>
                            <td class="px-4 py-4">{{ $link->name }}</td>
                            <td class="px-4 py-4">
                                @if($link->bundle)
                                    <div>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-purple-100 text-purple-700 mb-1">
                                            {{ translate('Bundle') }}
                                        </span>
                                        <div class="text-heading dark:text-white font-medium">{{ $link->bundle->title }}</div>
                                        <div class="text-xs text-gray-500">
                                            {{ $link->bundle->courses->count() }}
                                            {{ \Illuminate\Support\Str::plural(translate('Cours'), $link->bundle->courses->count()) }}
                                        </div>
                                    </div>
                                @elseif($link->course)
                                    <div>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-blue-100 text-blue-700 mb-1">
                                            {{ translate('Course') }}
                                        </span>
                                        <div class="text-heading dark:text-white font-medium">{{ $link->course->title }}</div>
                                    </div>
                                @else
                                    <span class="text-gray-400">{{ translate('Non défini') }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-4">
                                <input type="text" value="{{ url('/enroll/' . $link->slug) }}" readonly
                                    class="form-input text-sm w-48 dark:bg-gray-700 border-none">
                            </td>
                            <td class="px-4 py-4">
                                <span class="quota-text font-medium {{ $isQuotaLocked ? 'text-heading dark:text-white' : 'text-amber-600 dark:text-amber-400' }}"
                                      data-link-id="{{ $link->id }}">
                                    @if($isQuotaLocked)
                                        {{ $link->current_enrollments }} / {{ $maxQuotaLabel }}
                                    @else
                                        {{ translate('Quota non défini') }}
                                    @endif
                                </span>
                            </td>
                            <td class="px-4 py-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $link->status === 'active' ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200' }}">
                                    {{ ucfirst($link->status) }}
                                </span>
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex items-center gap-2">
                                    <button
                                        type="button"
                                        class="btn-icon btn-warning-icon-light size-8 open-quota-modal disabled:opacity-40 disabled:cursor-not-allowed"
                                        data-link-id="{{ $link->id }}"
                                        data-name="{{ $link->name }}"
                                        data-action="{{ route('organization.enrollment-links.update-quota', $link) }}"
                                        data-max="{{ $link->max_enrollments ?? '' }}"
                                        data-current="{{ $link->current_enrollments }}"
                                        data-locked="{{ $isQuotaLocked ? '1' : '0' }}"
                                        title="{{ $isQuotaLocked ? translate('Quota déjà défini') : translate('Définir le quota') }}"
                                        @if($isQuotaLocked) disabled aria-disabled="true" @endif>
                                        <i class="ri-equalizer-line text-inherit text-base"></i>
                                    </button>
                                    <button 
                                        onclick="copyEnrollmentLink('{{ url('/enroll/' . $link->slug) }}')"
                                        class="btn-icon btn-primary-icon-light size-8"
                                        title="{{ translate('Copier le lien') }}">
                                        <i class="ri-file-copy-line text-inherit text-base"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-4 text-center">
                                <div class="text-gray-500 dark:text-gray-400">
                                    <i class="ri-information-line text-2xl mb-2 block"></i>
                                    {{ translate('Aucun lien d\'inscription généré.') }}<br>
                                    <small class="text-sm">{{ translate('Les liens apparaîtront automatiquement après l\'achat de cours.') }}</small>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <!-- Start Pagination -->
        {{ $enrollmentLinks->links('portal::admin.pagination.paginate') }}
        <!-- End Pagination -->
    </div>

    <!-- Modal Quota -->
    <div id="quota-modal" class="fixed inset-0 z-[9999] hidden items-center justify-center bg-black/50 backdrop-blur-sm">
        <div class="bg-white dark:bg-dark-card rounded-xl shadow-xl mx-auto p-4 relative"
             style="width: min(320px, 92vw);">
            <button type="button" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-white close-quota-modal">
                <i class="ri-close-line text-xl"></i>
            </button>

            <h3 class="text-lg font-semibold text-heading dark:text-white mb-1">
                {{ translate('Définir le quota') }}
            </h3>
            <p class="text-xs text-gray-500 dark:text-gray-400 mb-4" id="quota-link-name"></p>

            <form id="quota-form" class="space-y-4">
                <div class="space-y-2">
                    <label class="flex items-center gap-2 text-sm font-medium text-heading dark:text-white">
                        <input type="radio" name="quota_mode" value="limited" id="quota-mode-limited" class="form-radio">
                        <span>{{ translate('Limiter le nombre d’utilisations') }}</span>
                    </label>
                    <div>
                        <input type="number"
                               id="quota-input"
                               class="form-input w-full"
                               min="1"
                               step="1"
                               placeholder="{{ translate('Ex : 25') }}">
                        <p class="text-[11px] text-gray-500 dark:text-gray-400 mt-1 leading-tight">
                            {{ translate('Nombre maximum d\'apprenants pouvant utiliser ce lien.') }}
                        </p>
                    </div>
                    <label class="flex items-center gap-2 text-sm font-medium text-heading dark:text-white">
                        <input type="radio" name="quota_mode" value="unlimited" id="quota-mode-unlimited" class="form-radio">
                        <span>{{ translate('Illimité (aucune limite)') }}</span>
                    </label>
                </div>

                <div class="flex justify-end gap-2">
                    <button type="button" class="btn b-outline btn-primary-outline close-quota-modal">
                        {{ translate('Annuler') }}
                    </button>
                    <button type="submit" class="btn b-solid btn-primary-solid" id="quota-submit-btn">
                        <i class="ri-save-line mr-2"></i>{{ translate('Enregistrer') }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
    function copyEnrollmentLink(url) {
        // Copier dans le presse-papier
        navigator.clipboard.writeText(url).then(function() {
            // Afficher un message de succès
            if (typeof toastr !== 'undefined') {
                toastr.success('{{ translate("Lien copié dans le presse-papier !") }}');
            } else {
                alert('{{ translate("Lien copié !") }}');
            }
        }).catch(function(err) {
            console.error('Erreur lors de la copie:', err);
            // Fallback: sélectionner le texte
            const tempInput = document.createElement('input');
            tempInput.value = url;
            document.body.appendChild(tempInput);
            tempInput.select();
            document.execCommand('copy');
            document.body.removeChild(tempInput);
            
            if (typeof toastr !== 'undefined') {
                toastr.success('{{ translate("Lien copié dans le presse-papier !") }}');
            } else {
                alert('{{ translate("Lien copié !") }}');
            }
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        const quotaModal = document.getElementById('quota-modal');
        const quotaForm = document.getElementById('quota-form');
        const quotaInput = document.getElementById('quota-input');
        const quotaLinkName = document.getElementById('quota-link-name');
        const limitedRadio = document.getElementById('quota-mode-limited');
        const unlimitedRadio = document.getElementById('quota-mode-unlimited');
        const submitBtn = document.getElementById('quota-submit-btn');
        const csrfToken = '{{ csrf_token() }}';
        const unlimitedLabel = '{{ translate('Illimité') }}';
        let currentAction = null;
        let currentLinkId = null;

        function toggleInputState() {
            const isLimited = limitedRadio.checked;
            quotaInput.disabled = !isLimited;
            if (!isLimited) {
                quotaInput.value = '';
            }
        }

        function closeModal() {
            quotaModal.classList.add('hidden');
            quotaModal.classList.remove('flex');
            quotaForm.reset();
            quotaInput.disabled = false;
            submitBtn.dataset.loading = '0';
            submitBtn.innerHTML = '<i class="ri-save-line mr-2"></i>{{ translate('Enregistrer') }}';
        }

        document.querySelectorAll('.open-quota-modal').forEach(button => {
            if (button.dataset.locked === '1' || button.disabled) {
                return;
            }

            button.addEventListener('click', () => {
                currentAction = button.dataset.action;
                currentLinkId = button.dataset.linkId;
                const max = button.dataset.max ? parseInt(button.dataset.max, 10) : null;

                quotaLinkName.textContent = button.dataset.name;

                if (max) {
                    limitedRadio.checked = true;
                    quotaInput.disabled = false;
                    quotaInput.value = max;
                } else {
                    unlimitedRadio.checked = true;
                    quotaInput.disabled = true;
                    quotaInput.value = '';
                }

                toggleInputState();
                quotaModal.classList.remove('hidden');
                quotaModal.classList.add('flex');
            });
        });

        document.querySelectorAll('.close-quota-modal').forEach(btn => {
            btn.addEventListener('click', closeModal);
        });

        quotaModal.addEventListener('click', (event) => {
            if (event.target === quotaModal) {
                closeModal();
            }
        });

        limitedRadio.addEventListener('change', toggleInputState);
        unlimitedRadio.addEventListener('change', toggleInputState);

        quotaForm.addEventListener('submit', (event) => {
            event.preventDefault();
            if (!currentAction || submitBtn.dataset.loading === '1') {
                return;
            }

            const mode = unlimitedRadio.checked ? 'unlimited' : 'limited';
            const maxEnrollments = mode === 'limited' ? parseInt(quotaInput.value, 10) : null;

            if (mode === 'limited' && (!maxEnrollments || maxEnrollments < 1)) {
                if (typeof toastr !== 'undefined') {
                    toastr.error('{{ translate("Veuillez saisir un quota valide.") }}');
                } else {
                    alert('{{ translate("Veuillez saisir un quota valide.") }}');
                }
                return;
            }

            submitBtn.dataset.loading = '1';
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm mr-2" role="status"></span>{{ translate('Enregistrement...') }}';

            fetch(currentAction, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    mode,
                    max_enrollments: maxEnrollments,
                }),
            })
                .then(async (response) => {
                    const data = await response.json();
                    if (!response.ok) {
                        throw data;
                    }
                    return data;
                })
                .then((data) => {
                    if (typeof toastr !== 'undefined') {
                        toastr.success(data.message || '{{ translate('Quota mis à jour avec succès.') }}');
                    }

                    const quotaCell = document.querySelector(`.quota-text[data-link-id="${data.link.id}"]`);
                    if (quotaCell) {
                        const maxText = data.link.max_enrollments ? data.link.max_enrollments : unlimitedLabel;
                        quotaCell.textContent = `${data.link.current_enrollments} / ${maxText}`;
                        quotaCell.classList.remove('text-amber-600', 'dark:text-amber-400');
                        quotaCell.classList.add('text-heading', 'dark:text-white');
                    }

                    const triggerButton = document.querySelector(`.open-quota-modal[data-link-id="${data.link.id}"]`);
                    if (triggerButton) {
                        triggerButton.dataset.max = data.link.max_enrollments ? data.link.max_enrollments : '';
                        triggerButton.dataset.locked = '1';
                        triggerButton.disabled = true;
                        triggerButton.setAttribute('aria-disabled', 'true');
                        triggerButton.title = '{{ translate('Quota déjà défini') }}';
                        triggerButton.classList.add('opacity-40', 'cursor-not-allowed');
                    }

                    closeModal();
                })
                .catch((error) => {
                    const message = error && error.message
                        ? error.message
                        : '{{ translate("Impossible de mettre à jour le quota pour le moment.") }}';

                    if (typeof toastr !== 'undefined') {
                        toastr.error(message);
                    } else {
                        alert(message);
                    }
                })
                .finally(() => {
                    submitBtn.dataset.loading = '0';
                    submitBtn.innerHTML = '<i class="ri-save-line mr-2"></i>{{ translate('Enregistrer') }}';
                });
        });
    });
    </script>
</x-dashboard-layout>
