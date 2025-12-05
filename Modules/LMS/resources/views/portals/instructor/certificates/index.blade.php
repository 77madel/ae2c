<x-dashboard-layout>
    <x-slot:title>{{ translate('Mes certificats délivrés') }}</x-slot:title>

    <div class="card">
        <div class="card-body pb-0">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                <div>
                    <h4 class="text-lg font-semibold text-heading dark:text-white">
                        {{ translate('Certificats générés pour vos cours') }}
                    </h4>
                    <p class="text-sm text-gray-500 dark:text-dark-text mt-1">
                        {{ translate("Visualisez les certificats obtenus par vos apprenants et signez-les si nécessaire.") }}
                    </p>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto scrollbar-table mt-6">
            <table class="table-auto w-full whitespace-nowrap text-left text-gray-500 dark:text-dark-text font-medium leading-none">
                <thead class="text-primary-500">
                    <tr>
                        <th class="px-4 py-3 bg-primary-50/60 dark:bg-dark-card-two first:rounded-l-lg last:rounded-r-lg first:dk-theme-card-square-left last:dk-theme-card-square-right">
                            {{ translate('Apprenant') }}
                        </th>
                        <th class="px-4 py-3 bg-primary-50/60 dark:bg-dark-card-two first:rounded-l-lg last:rounded-r-lg first:dk-theme-card-square-left last:dk-theme-card-square-right">
                            {{ translate('Cours') }}
                        </th>
                        <th class="px-4 py-3 bg-primary-50/60 dark:bg-dark-card-two first:rounded-l-lg last:rounded-r-lg first:dk-theme-card-square-left last:dk-theme-card-square-right">
                            {{ translate('Certificat ID') }}
                        </th>
                        <th class="px-4 py-3 bg-primary-50/60 dark:bg-dark-card-two first:rounded-l-lg last:rounded-r-lg first:dk-theme-card-square-left last:dk-theme-card-square-right">
                            {{ translate('Date d\'obtention') }}
                        </th>
                        <th class="px-4 py-3 bg-primary-50/60 dark:bg-dark-card-two first:rounded-l-lg last:rounded-r-lg first:dk-theme-card-square-left last:dk-theme-card-square-right">
                            {{ translate('Signatures') }}
                        </th>
                        <th class="px-4 py-3 bg-primary-50/60 dark:bg-dark-card-two first:rounded-l-lg last:rounded-r-lg first:dk-theme-card-square-left last:dk-theme-card-square-right text-right">
                            {{ translate('Actions') }}
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-dark-border-three">
                    @forelse ($certificates as $certificate)
                        @php
                            $student = $certificate->user?->userable;
                            $studentName = $student?->full_name ?? trim(($student->first_name ?? '') . ' ' . ($student->last_name ?? ''));
                            $studentName = $studentName !== '' ? $studentName : ($certificate->user?->name ?? '-');
                            $signatures = collect($certificate->signatures ?? []);
                            $hasInstructorSignature = $signatures->firstWhere('role', 'instructor');
                            $signaturesCount = $signatures->count();
                        @endphp
                        <tr class="hover:bg-primary-50/40 dark:hover:bg-dark-card-two transition">
                            <td class="px-4 py-4">
                                <div class="text-heading dark:text-white font-semibold">{{ $studentName }}</div>
                                <div class="text-xs text-gray-500 dark:text-dark-text mt-1">
                                    {{ $certificate->user?->email }}
                                </div>
                            </td>
                            <td class="px-4 py-4">
                                <div class="text-heading dark:text-white font-semibold">
                                    {{ $certificate->course->title ?? '-' }}
                                </div>
                            </td>
                            <td class="px-4 py-4">
                                <span class="badge bg-primary/10 text-primary-600 dark:bg-primary-900/40 dark:text-primary-200 px-2 py-1 rounded-md">
                                    {{ $certificate->certificate_id }}
                                </span>
                            </td>
                            <td class="px-4 py-4">
                                {{ optional($certificate->certificated_date)->format('d/m/Y') ?? '-' }}
                            </td>
                            <td class="px-4 py-4 space-x-1">
                                @if ($signaturesCount)
                                    @php
                                        $latestSignature = $signatures->last();
                                        $signatureUrl = !empty($latestSignature['signature_path'] ?? null)
                                            ? \Illuminate\Support\Facades\Storage::disk('public')->url($latestSignature['signature_path'])
                                            : null;
                                    @endphp
                                    @if($signatureUrl)
                                        <img src="{{ $signatureUrl }}" alt="Signature"
                                             class="inline-block max-h-16 border border-gray-200 dark:border-dark-border rounded shadow-sm">
                                    @else
                                        <span class="badge bg-primary text-white dk-theme-card-square">
                                            <i class="fas fa-pen-nib me-1"></i>
                                            {{ trans_choice(':count signature|:count signatures', $signaturesCount, ['count' => $signaturesCount]) }}
                                        </span>
                                    @endif
                                @else
                                    <span class="badge bg-gray-100 text-gray-500 dark:bg-dark-card dark:text-dark-text">
                                        {{ translate('Aucune') }}
                                    </span>
                                @endif

                                @if ($hasInstructorSignature)
                                    <span class="badge bg-success text-white dk-theme-card-square">
                                        <i class="fas fa-check-circle me-1"></i>{{ translate('Signé par vous') }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-4 text-right">
                                @if ($hasInstructorSignature)
                                    <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-success/10 text-success-700 dark:bg-success-900/30 dark:text-success-200 text-sm">
                                        <i class="fas fa-check-circle"></i>
                                        {{ translate('Déjà signé') }}
                                    </span>
                                @else
                                    <button type="button"
                                            class="btn b-solid btn-primary-solid rounded-full text-sm px-4 py-2 dk-theme-card-square open-signature-modal"
                                            data-cert-id="{{ $certificate->id }}"
                                            data-cert-course="{{ $certificate->course->title ?? '-' }}"
                                            data-student="{{ $studentName }}"
                                            data-cert-id-label="{{ $certificate->certificate_id }}"
                                            data-sign-route="{{ route('certificate.sign', $certificate->id) }}">
                                        <i class="fas fa-pen-nib me-1"></i>{{ translate('Signer') }}
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-6 text-gray-500 dark:text-dark-text">
                                <i class="fas fa-info-circle me-1"></i>
                                {{ translate("Aucun certificat n'a encore été généré pour vos cours.") }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-footer">
            {{ $certificates->links() }}
        </div>
    </div>

    <!-- Modal signature -->
    <div id="certificate-sign-modal"
         class="fixed inset-0 bg-black/50 hidden items-center justify-center z-[9999]">
        <div class="bg-white dark:bg-dark-card rounded-2xl shadow-xl w-full max-w-lg mx-4 p-6 relative">
            <button type="button" class="absolute top-3 right-3 text-gray-400 hover:text-gray-700 dark:hover:text-white close-signature-modal">
                <i class="fas fa-times text-lg"></i>
            </button>

            <div class="mb-4">
                <h4 class="text-xl font-semibold text-heading dark:text-white mb-1">
                    {{ translate('Signer le certificat') }}
                </h4>
                <p class="text-sm text-gray-500 dark:text-dark-text" id="signature-modal-subtitle"></p>
            </div>

            <div class="bg-primary-50/70 dark:bg-primary-900/30 border border-primary-100 dark:border-primary-900/60 rounded-xl p-4 mb-4 text-sm text-primary-700 dark:text-primary-200 space-y-1">
                <p class="font-semibold">{{ translate('Signature requise') }}</p>
                <p>{{ translate('Téléversez votre signature (image .png ou .jpg). Elle sera apposée sur le certificat.') }}</p>
                <p>{{ translate('Format recommandé : fond transparent, largeur 500 px minimum.') }}</p>
            </div>

            <label class="block text-sm font-medium text-heading dark:text-white mb-2">
                {{ translate('Image de signature') }} <span class="text-danger">*</span>
            </label>
            <input type="file"
                   id="signature-modal-file"
                   accept="image/*"
                   class="form-input w-full">
            <div id="signature-preview" class="mt-3 hidden">
                <p class="text-xs text-gray-500 dark:text-dark-text mb-2">{{ translate('Aperçu :') }}</p>
                <img src="" alt="Signature preview" class="max-h-32 rounded-md border border-gray-200 dark:border-dark-border" id="signature-preview-img">
            </div>

            <div class="flex justify-end gap-3 mt-6">
                <button type="button"
                        class="btn b-outline btn-primary-outline rounded-full close-signature-modal">
                    {{ translate('Annuler') }}
                </button>
                <button type="button"
                        id="signature-modal-confirm"
                        class="btn b-solid btn-primary-solid rounded-full">
                    <i class="fas fa-pen me-1"></i>{{ translate('Confirmer la signature') }}
                </button>
            </div>
        </div>
    </div>

    <script>
        console.log('[Certificat][Init] script chargé');
        const modal = document.getElementById('certificate-sign-modal');
        const modalSubtitle = document.getElementById('signature-modal-subtitle');
        const signatureFileInput = document.getElementById('signature-modal-file');
        const signaturePreview = document.getElementById('signature-preview');
        const signaturePreviewImg = document.getElementById('signature-preview-img');
        const confirmBtn = document.getElementById('signature-modal-confirm');
        const csrfToken = '{{ csrf_token() }}';

        let currentRoute = null;

        function openModal(courseTitle, studentName, certIdLabel, route) {
            console.log('[Certificat][Modal] open', { courseTitle, studentName, certIdLabel, route });
            currentRoute = route;
            modalSubtitle.textContent = `${studentName} · ${courseTitle} · #${certIdLabel}`;
            if (signatureFileInput) {
                signatureFileInput.value = '';
            }
            if (signaturePreview) {
                signaturePreview.classList.add('hidden');
                signaturePreviewImg.src = '';
            }
            modal.classList.remove('hidden', '!hidden');
            modal.classList.add('flex');
        }

        function closeModal() {
            console.log('[Certificat][Modal] close');
            modal.classList.remove('flex');
            modal.classList.add('hidden');
            currentRoute = null;
        }

        const openButtons = document.querySelectorAll('.open-signature-modal');
        if (!openButtons.length) {
            console.warn('[Certificat][Modal] aucun bouton .open-signature-modal trouvé');
        }

        openButtons.forEach((button) => {
            button.addEventListener('click', () => {
                console.log('[Certificat][Bouton] clic', {
                    certId: button.dataset.certId,
                    course: button.dataset.certCourse,
                    student: button.dataset.student,
                    route: button.dataset.signRoute
                });
                openModal(button.dataset.certCourse, button.dataset.student, button.dataset.certIdLabel, button.dataset.signRoute);
            });
        });

        modal.querySelectorAll('.close-signature-modal').forEach((button) => {
            button.addEventListener('click', closeModal);
        });

        if (signatureFileInput) {
            signatureFileInput.addEventListener('change', function () {
                if (this.files && this.files[0]) {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        signaturePreviewImg.src = e.target.result;
                        signaturePreview.classList.remove('hidden');
                    };
                    reader.readAsDataURL(this.files[0]);
                } else {
                    signaturePreviewImg.src = '';
                    signaturePreview.classList.add('hidden');
                }
            });
        }

        modal.addEventListener('click', (event) => {
            if (event.target === modal) {
                closeModal();
            }
        });

        if (confirmBtn) {
            const originalHtml = confirmBtn.innerHTML;
            confirmBtn.addEventListener('click', () => {
                if (!currentRoute || confirmBtn.dataset.loading === '1') {
                    return;
                }

                if (!signatureFileInput || !signatureFileInput.files.length) {
                    if (typeof toastr !== 'undefined') {
                        toastr.error('{{ translate('Veuillez téléverser une image de signature.') }}');
                    } else {
                        alert('{{ translate('Veuillez téléverser une image de signature.') }}');
                    }
                    return;
                }

                confirmBtn.dataset.loading = '1';
                confirmBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span>{{ translate('Signature en cours...') }}';

                const formData = new FormData();
                formData.append('signature', signatureFileInput.files[0]);

                fetch(currentRoute, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: formData,
                })
                    .then(async (response) => {
                        const data = await response.json();
                        if (!response.ok) {
                            throw data;
                        }
                        return data;
                    })
                    .then((data) => {
                        console.log('[Certificat][Modal] signature OK', data);
                        if (typeof toastr !== 'undefined') {
                            toastr.success(data.message || '{{ translate('Signature enregistrée avec succès.') }}');
                        }
                        window.location.reload();
                    })
                    .catch((error) => {
                        const message = (error && error.message) ? error.message : '{{ translate('Une erreur est survenue pendant la signature.') }}';
                        console.error('[Certificat][Modal] signature KO', error);
                        if (typeof toastr !== 'undefined') {
                            toastr.error(message);
                        } else {
                            alert(message);
                        }
                    })
                    .finally(() => {
                        confirmBtn.dataset.loading = '0';
                        confirmBtn.innerHTML = originalHtml;
                    });
            });
        }
    </script>
</x-dashboard-layout>

