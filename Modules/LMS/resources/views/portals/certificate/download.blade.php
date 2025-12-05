<x-dashboard-layout>
    @php
        use Illuminate\Support\Carbon;

        $rawSignatures = collect($certificate->signatures ?? []);
        $displaySignatures = $rawSignatures->map(function ($signature) {
            $signature['signed_at_human'] = isset($signature['signed_at'])
                ? Carbon::parse($signature['signed_at'])->translatedFormat('d/m/Y à H:i')
                : null;

            return $signature;
        });

        $instructorSignature = $rawSignatures->firstWhere('role', 'instructor');
        $studentUser = authCheck();
        $isStudentOwner = $studentUser && $studentUser->id === $certificate->user_id;
        $studentWaitingForSignature = $isStudentOwner && ! $instructorSignature;

        $signatureRole = null;
        $signatureLabel = null;
        $signerName = null;

        $adminGuardUser = null;
        if (config('auth.guards.admin')) {
            try {
                $adminGuardUser = auth('admin')->user();
            } catch (\Throwable $e) {
                $adminGuardUser = null;
            }
        }

        if ($adminGuardUser) {
            $adminRoles = $adminGuardUser->getRoleNames()->toArray();
            if (in_array('Super Admin', $adminRoles, true)) {
                $signatureRole = 'super_admin';
                $signatureLabel = 'Super Admin';
            } elseif (in_array('Admin', $adminRoles, true)) {
                $signatureRole = 'admin';
            }

            if ($signatureRole) {
                $signatureLabel = $signatureLabel ?? 'Admin';
                $signerName = $adminGuardUser->name;
            }
        }

        if (! $signatureRole && auth()->check()) {
            $authUser = auth()->user();
            $userRoles = $authUser->getRoleNames()->toArray();

            if (in_array('Super Admin', $userRoles, true)) {
                $signatureRole = 'super_admin';
                $signatureLabel = 'Super Admin';
            } elseif (in_array('Admin', $userRoles, true)) {
                $signatureRole = 'admin';
                $signatureLabel = 'Admin';
            } elseif (in_array('Instructor', $userRoles, true)) {
                $signatureRole = 'instructor';
                $signatureLabel = translate('Instructeur');
            }

            if ($signatureRole) {
                $userable = $authUser->userable ?? null;
                $nameCandidate = $userable?->full_name
                    ?? trim(($userable->first_name ?? '') . ' ' . ($userable->last_name ?? ''));
                $signerName = $nameCandidate !== '' ? $nameCandidate : ($authUser->name ?? $authUser->email);
            }
        }

        $canSignCertificate = $signatureRole !== null;
        $alreadySignedByMe = $signatureRole ? $rawSignatures->firstWhere('role', $signatureRole) : null;
    @endphp

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">Certificat de Formation</h4>
            <div class="btn-group">
                <a href="{{ route('certificate.view', $certificate->id) }}"
                   class="btn btn-info btn-sm"
                   target="_blank"
                   title="Aperçu du certificat">
                    <i class="fas fa-eye me-1"></i> Aperçu
                </a>
                @if($certificate->isDownloaded())
                    <button class="btn btn-secondary btn-sm" disabled title="Certificat déjà téléchargé">
                        <i class="fas fa-download me-1"></i> Déjà téléchargé
                    </button>
                    <small class="text-muted ms-2">
                        Téléchargé le {{ $certificate->downloaded_at->format('d/m/Y à H:i') }}
                    </small>
                @else
                    @if($studentWaitingForSignature)
                        <button class="btn btn-secondary btn-sm" disabled title="{{ translate('En attente de la signature de l\'instructeur') }}">
                            <i class="fas fa-lock me-1"></i> {{ translate('En attente de signature') }}
                        </button>
                    @else
                        <a href="{{ route('certificate.download', $certificate->id) }}"
                           class="btn btn-success btn-sm"
                           id="download-btn"
                           title="Télécharger le certificat en PDF">
                            <i class="fas fa-download me-1"></i> Télécharger PDF
                        </a>
                    @endif
                @endif
                @if($canSignCertificate ?? false)
                    @if($alreadySignedByMe)
                        <span class="badge bg-success ms-2">
                            <i class="fas fa-check-circle me-1"></i>
                            {{ translate('Certificat signé le') }} {{ Carbon::parse($alreadySignedByMe['signed_at'])->format('d/m/Y à H:i') }}
                        </span>
                    @else
                        <button type="button"
                                class="btn btn-primary btn-sm ms-2"
                                id="open-signature-modal"
                                data-signature-role="{{ $signatureRole }}"
                                data-cert-id="{{ $certificate->id }}">
                            <i class="fas fa-pen-nib me-1"></i> {{ translate('Signer le certificat') }}
                        </button>
                    @endif
                @endif
            </div>
        </div>

        <div class="card-body">
            @if($certificate->isDownloaded())
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Certificat déjà téléchargé</strong> - Ce certificat a été téléchargé le {{ $certificate->downloaded_at->format('d/m/Y à H:i') }}.
                    Vous pouvez toujours le visualiser, mais il ne peut plus être téléchargé.
                </div>
            @elseif($studentWaitingForSignature)
                <div class="alert alert-warning">
                    <i class="fas fa-lock me-2"></i>
                    {{ translate("Le certificat n'est pas encore signé par l'instructeur. Merci de patienter avant de le télécharger.") }}
                </div>
            @else
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Félicitations !</strong> Vous avez terminé avec succès cette formation.
                    Vous pouvez télécharger votre certificat au format PDF ou le visualiser directement dans votre navigateur.
                    <strong>Attention :</strong> Le téléchargement n'est autorisé qu'une seule fois.
                </div>
            @endif

        <div id="certificate-builder-area" class="certificate-builder-area text-align-justify !overflow-x-auto">
                @php
                    // Chemin absolu vers l'image du certificat (JPEG plus léger)
                    $imagePath = base_path('Modules/LMS/storage/app/public/lms/certificates/lms-7QwzBCiO2K.jpeg');
                    $imageData = '';

                    // Vérifier si le fichier existe
                    if (file_exists($imagePath)) {
                        // Lire le fichier et l'encoder en base64 pour l'affichage
                        $imageData = base64_encode(file_get_contents($imagePath));
                        $imageType = pathinfo($imagePath, PATHINFO_EXTENSION);
                        $imageData = "data:image/{$imageType};base64,{$imageData}";
                    }
                @endphp
                <div class="certificate-template-container" id="certificateImg" style="
                    background: url('{{ $imageData }}');
                    background-repeat: no-repeat;
                    background-size: 100% 100%;
                    width: 800px;
                    height: 600px;
                    margin: 0 auto;
                    position: relative;
                    font-family: 'Segoe UI', 'Trebuchet MS', sans-serif;
                    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
                ">

                    <!-- Texte "Ce certificat est décerné à" - Introduction -->
                    <div style="
                        position: absolute;
                        left: 50%;
                        top: 36%;
                        transform: translateX(-50%);
                        font-size: 12px;
                        letter-spacing: 1px;
                        color: #000000;
                        text-align: center;
                        font-style: italic;
                        font-weight: 400;
                        z-index: 10;
                    ">Ce certificat est décerné à</div>

                    <!-- Nom de l'Apprenant - Point focal principal -->
                    <div data-name="student" class="dragable-element" style="
                        position: absolute;
                        left: 50%;
                        top: 42%;
                        transform: translateX(-50%);
                        font-size: 42px;
                        font-weight: 700;
                        color: #1a3a52;
                        text-align: center;
                        text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.08);
                        z-index: 10;
                        letter-spacing: 0.5px;
                        max-width: 650px;
                    ">{{ $user->userable->first_name ?? 'Utilisateur' }} {{ $user->userable->last_name ?? '' }}</div>

                    <!-- Texte "pour avoir terminé avec succès" - Sous le nom -->
                    <div style="
                        position: absolute;
                        left: 50%;
                        top: 51%;
                        transform: translateX(-50%);
                        font-size: 13px;
                        color: #5a6c7d;
                        text-align: center;
                        font-style: italic;
                        font-weight: 400;
                        letter-spacing: 0.3px;
                        z-index: 10;
                    ">pour avoir terminé avec succès le cours</div>

                    <!-- Titre du cours - Accent secondaire -->
                    <div data-name="course-title" class="dragable-element" style="
                        position: absolute;
                        left: 50%;
                        top: 56%;
                        transform: translateX(-50%);
                        font-size: 22px;
                        font-weight: 600;
                        color: #2c5282;
                        text-align: center;
                        max-width: 550px;
                        line-height: 1.4;
                        z-index: 10;
                        letter-spacing: 0.2px;
                    ">{{ $certificate->subject ?? 'Formation' }}</div>

                    <!-- Séparateur visuel subtle -->
                    <div style="
                        position: absolute;
                        left: 50%;
                        top: 63%;
                        transform: translateX(-50%);
                        width: 120px;
                        height: 2px;
                        background: linear-gradient(to right, transparent, #2c5282, transparent);
                        z-index: 10;
                    "></div>

                    <!-- Plateforme - Bas gauche -->
                    <div data-name="platform-name" class="dragable-element" style="
                        position: absolute;
                        left: 110px;
                        bottom: 18%;
                        font-size: 14px;
                        font-weight: 600;
                        color: #2c3e50;
                        text-align: left;
                        z-index: 10;
                        letter-spacing: 0.3px;
                    ">MyLuc | Laboratoire Universel de Compétences'</div>

                    <!-- Date - Bas gauche -->
                    <div data-name="course-completed-date" class="dragable-element" style="
                        position: absolute;
                        left: 170px;
                        bottom: 10%;
                        font-size: 13px;
                        font-weight: 500;
                        color: #6b7280;
                        text-align: left;
                        z-index: 10;
                        letter-spacing: 0.2px;
                    ">Date: {{ $certificate->certificated_date ? $certificate->certificated_date->format('d/m/Y') : date('d/m/Y') }}</div>

                    <!-- Ligne de signature instructeur
                    <div style="
                        position: absolute;
                        right: 70px;
                        bottom: 18%;
                        width: 180px;
                        height: 1.5px;
                        background-color: #2c3e50;
                        z-index: 10;
                    "></div> -->

                    <!-- Nom de l'instructeur - Bas droit -->
                    <div data-name="instructor" class="dragable-element" style="
                        position: absolute;
                        right: 200px;
                        bottom: 18%;
                        font-size: 13px;
                        font-weight: 600;
                        color: #2c3e50;
                        text-align: center;
                        z-index: 10;
                        letter-spacing: 0.2px;
                    ">{{ $instructor_name ?? 'Instructeur' }}</div>

                    @php
                        // Charger les signatures statiques depuis le stockage
                        $staticSignatures = [];
                        
                        // Essayer plusieurs chemins possibles
                        $possiblePaths = [
                            storage_path('app/public/lms/certificates/signatures'), // Chemin correct avec 's'
                            storage_path('app/public/lms/certificate/signature'),
                            base_path('storage/app/public/lms/certificates/signatures'),
                            base_path('storage/app/public/lms/certificate/signature'),
                            base_path('Modules/LMS/storage/app/public/lms/certificate/signature'),
                            public_path('lms/certificate/signature'),
                        ];
                        
                        $signatureDir = null;
                        foreach ($possiblePaths as $testPath) {
                            if (is_dir($testPath)) {
                                $signatureDir = $testPath;
                                break;
                            }
                        }
                        
                        if ($signatureDir) {
                            // Charger bertinSignature (essayer différents noms et extensions)
                            $bertinNames = ['signatureBertin', 'bertinSignature', 'BertinSignature'];
                            $bertinExtensions = ['png', 'jpg', 'jpeg', 'PNG', 'JPG', 'JPEG'];
                            $bertinPath = null;
                            foreach ($bertinNames as $name) {
                                foreach ($bertinExtensions as $ext) {
                                    $fullPath = $signatureDir . '/' . $name . '.' . $ext;
                                    if (file_exists($fullPath)) {
                                        $bertinPath = $fullPath;
                                        break 2; // Sortir des deux boucles
                                    }
                                }
                            }
                            
                            if ($bertinPath && file_exists($bertinPath)) {
                                try {
                                    $contents = file_get_contents($bertinPath);
                                    if ($contents !== false) {
                                        $mime = mime_content_type($bertinPath) ?: 'image/png';
                                        $staticSignatures[] = [
                                            'image' => 'data:' . $mime . ';base64,' . base64_encode($contents),
                                            'name' => 'bertin',
                                            'left' => 30, // Position horizontale en % (0 = gauche, 100 = droite)
                                            'bottom' => 12, // Position verticale en % depuis le bas
                                        ];
                                    }
                                } catch (\Throwable $e) {
                                    \Log::warning('Erreur chargement bertinSignature: ' . $e->getMessage());
                                }
                            }
                            
                            // Charger leoSignature (essayer différentes extensions)
                            $leoExtensions = ['png', 'jpg', 'jpeg', 'PNG', 'JPG', 'JPEG'];
                            $leoPath = null;
                            foreach ($leoExtensions as $ext) {
                                $fullPath = $signatureDir . '/leoSignature.' . $ext;
                                if (file_exists($fullPath)) {
                                    $leoPath = $fullPath;
                                    break;
                                }
                            }
                            
                            if ($leoPath && file_exists($leoPath)) {
                                try {
                                    $contents = file_get_contents($leoPath);
                                    if ($contents !== false) {
                                        $mime = mime_content_type($leoPath) ?: 'image/png';
                                        $staticSignatures[] = [
                                            'image' => 'data:' . $mime . ';base64,' . base64_encode($contents),
                                            'name' => 'leo',
                                            'left' => 70, // Position horizontale en % (0 = gauche, 100 = droite)
                                            'bottom' => 12, // Position verticale en % depuis le bas
                                        ];
                                    }
                                } catch (\Throwable $e) {
                                    \Log::warning('Erreur chargement leoSignature: ' . $e->getMessage());
                                }
                            }
                        }
                    @endphp

                    @if(count($staticSignatures) > 0)
                        @foreach($staticSignatures as $signature)
                            @php
                                // Construire le style de positionnement
                                $positionStyle = 'position: absolute;';
                                
                                // Position horizontale (left ou right)
                                if (isset($signature['left'])) {
                                    $positionStyle .= ' left: ' . $signature['left'] . '%;';
                                } elseif (isset($signature['right'])) {
                                    $positionStyle .= ' right: ' . $signature['right'] . '%;';
                                }
                                
                                // Position verticale (top ou bottom)
                                if (isset($signature['top'])) {
                                    $positionStyle .= ' top: ' . $signature['top'] . '%;';
                                } elseif (isset($signature['bottom'])) {
                                    $positionStyle .= ' bottom: ' . $signature['bottom'] . '%;';
                                }
                                
                                // Centrage horizontal si left est défini
                                if (isset($signature['left'])) {
                                    $positionStyle .= ' transform: translateX(-50%);';
                                } elseif (isset($signature['right'])) {
                                    $positionStyle .= ' transform: translateX(50%);';
                                }
                            @endphp
                            <div style="
                                {{ $positionStyle }}
                                text-align: center;
                                z-index: 12;
                                width: 120px;
                            ">
                                <div style="margin-bottom: 5px;">
                                    <img src="{{ $signature['image'] }}" alt="Signature {{ $signature['name'] ?? '' }}" style="max-width: 100px; max-height: 80px; width: auto; height: auto; object-fit: contain; display: block; margin: 0 auto;">
                                </div>
                            </div>
                        @endforeach
                    @endif

                </div>
            </div>
        </div>

        <div class="mt-4" id="signature-section">
            <h5 class="mb-3">{{ translate('Signatures') }}</h5>
            @if($displaySignatures->isEmpty())
                <p class="text-muted" id="signature-empty">
                    {{ translate('Aucune signature enregistrée pour le moment.') }}
                </p>
                <ul class="list-group d-none" id="signature-list"></ul>
            @else
                <ul class="list-group" id="signature-list">
                    @foreach($displaySignatures as $signature)
                        <li class="list-group-item d-flex justify-content-between align-items-start flex-column flex-md-row">
                            <div>
                                <strong>{{ $signature['label'] ?? ucfirst(str_replace('_', ' ', $signature['role'] ?? '')) }}</strong>
                                <div>{{ $signature['name'] ?? '-' }}</div>
                                @php
                                    $signatureUrl = !empty($signature['signature_path'] ?? null)
                                        ? \Illuminate\Support\Facades\Storage::disk('public')->url($signature['signature_path'])
                                        : null;
                                @endphp
                                @if($signatureUrl)
                                    <img src="{{ $signatureUrl }}" alt="Signature" class="mt-2 rounded border" style="max-height: 100px;">
                                @endif
                            </div>
                            @if(!empty($signature['signed_at_human']))
                                <small class="text-muted mt-2 mt-md-0">
                                    <i class="far fa-clock me-1"></i>{{ $signature['signed_at_human'] }}
                                </small>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>

    @if(($canSignCertificate ?? false) && ! $alreadySignedByMe)
        <div id="signature-modal"
             style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.55); z-index: 1050; justify-content: center; align-items: center;">
            <div style="background: white; border-radius: 16px; max-width: 520px; width: 90%; padding: 24px;"
                 class="shadow-lg">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h5 class="mb-1">{{ translate('Signer le certificat') }}</h5>
                        <p class="text-muted mb-0">{{ translate('Confirmez votre signature pour valider ce certificat.') }}</p>
                    </div>
                    <button type="button" class="btn btn-light btn-sm" data-action="close">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <div class="mb-3">
                    <div class="alert alert-info d-flex align-items-center" role="alert">
                        <i class="fas fa-info-circle me-2"></i>
                        <div>
                            {{ translate('Téléversez votre signature (image PNG/JPG) qui sera apposée sur le certificat.') }}
                        </div>
                    </div>

                    <label class="form-label">{{ translate('Image de signature') }} <span class="text-danger">*</span></label>
                    <input type="file" id="signature-file" class="form-control" accept="image/*">
                    <div id="signature-preview-wrapper" class="mt-3 d-none">
                        <p class="text-muted small mb-2">{{ translate('Aperçu :') }}</p>
                        <img src="" id="signature-preview-img" alt="Signature preview" class="rounded border" style="max-height: 140px;">
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-outline-secondary" data-action="close">
                        {{ translate('Annuler') }}
                    </button>
                    <button type="button" class="btn btn-primary" data-action="confirm" id="signature-confirm-btn">
                        <i class="fas fa-pen me-1"></i> {{ translate('Signer maintenant') }}
                    </button>
                </div>
            </div>
        </div>
    @endif

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const downloadBtn = document.getElementById('download-btn');
                if (downloadBtn) {
                    downloadBtn.addEventListener('click', function () {
                        setTimeout(function () {
                            window.location.reload();
                        }, 2000);
                    });
                }

                const signatureButton = document.getElementById('open-signature-modal');
                const modal = document.getElementById('signature-modal');
                const signatureList = document.getElementById('signature-list');
                const signatureEmpty = document.getElementById('signature-empty');
                const confirmButton = document.getElementById('signature-confirm-btn');
                const fileField = document.getElementById('signature-file');
                const previewWrapper = document.getElementById('signature-preview-wrapper');
                const previewImg = document.getElementById('signature-preview-img');
                const csrfToken = '{{ csrf_token() }}';
                const signUrl = '{{ route('certificate.sign', $certificate->id) }}';

                function closeModal() {
                    if (modal) {
                        modal.style.display = 'none';
                        if (fileField) {
                            fileField.value = '';
                        }
                        if (previewWrapper) {
                            previewWrapper.classList.add('d-none');
                            if (previewImg) {
                                previewImg.src = '';
                            }
                        }
                    }
                }

                function openModal() {
                    if (modal) {
                        modal.style.display = 'flex';
                        if (fileField) {
                            fileField.value = '';
                            fileField.focus();
                        }
                        if (previewWrapper) {
                            previewWrapper.classList.add('d-none');
                        }
                    }
                }

                function renderSignatures(signatures) {
                    if (!signatureList) {
                        return;
                    }

                    if (!signatures || !signatures.length) {
                        if (signatureEmpty) {
                            signatureEmpty.classList.remove('d-none');
                            signatureEmpty.textContent = '{{ translate('Aucune signature enregistrée pour le moment.') }}';
                        }
                        signatureList.classList.add('d-none');
                        signatureList.innerHTML = '';
                        return;
                    }

                    let html = '';
                    signatures.forEach(function (signature) {
                        const label = signature.label ?? (signature.role ? signature.role.replace('_', ' ') : '');
                        const name = signature.name ?? '-';
                        const date = signature.signed_at_human ?? '';
                        const signatureImage = signature.signature_url
                            ? `<img src="${signature.signature_url}" alt="Signature" class="mt-2 rounded border" style="max-height: 100px;">`
                            : '';

                        html += `
                            <li class="list-group-item d-flex justify-content-between align-items-start flex-column flex-md-row">
                                <div>
                                    <strong>${label}</strong>
                                    <div>${name}</div>
                                    ${signatureImage}
                                </div>
                                ${date ? `<small class="text-muted mt-2 mt-md-0"><i class="far fa-clock me-1"></i>${date}</small>` : ''}
                            </li>
                        `;
                    });

                    signatureList.innerHTML = html;
                    signatureList.classList.remove('d-none');
                    if (signatureEmpty) {
                        signatureEmpty.classList.add('d-none');
                    }
                }

                if (modal) {
                    modal.querySelectorAll('[data-action="close"]').forEach(function (btn) {
                        btn.addEventListener('click', closeModal);
                    });

                    modal.addEventListener('click', function (event) {
                        if (event.target === modal) {
                            closeModal();
                        }
                    });
                }

                if (fileField) {
                    fileField.addEventListener('change', function () {
                        if (this.files && this.files[0]) {
                            const reader = new FileReader();
                            reader.onload = function (e) {
                                if (previewImg) {
                                    previewImg.src = e.target.result;
                                }
                                if (previewWrapper) {
                                    previewWrapper.classList.remove('d-none');
                                }
                            };
                            reader.readAsDataURL(this.files[0]);
                        } else {
                            if (previewWrapper) {
                                previewWrapper.classList.add('d-none');
                            }
                            if (previewImg) {
                                previewImg.src = '';
                            }
                        }
                    });
                }

                if (signatureButton) {
                    signatureButton.addEventListener('click', openModal);
                }

                if (confirmButton) {
                    const originalLabel = confirmButton.innerHTML;

                    confirmButton.addEventListener('click', function () {
                        if (confirmButton.dataset.loading === '1') {
                            return;
                        }

                        if (!fileField || !fileField.files.length) {
                            if (typeof toastr !== 'undefined') {
                                toastr.error('{{ translate('Veuillez téléverser une image de signature.') }}');
                            } else {
                                alert('{{ translate('Veuillez téléverser une image de signature.') }}');
                            }
                            return;
                        }

                        confirmButton.dataset.loading = '1';
                        confirmButton.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span>{{ translate('Signature en cours...') }}';

                        const formData = new FormData();
                        formData.append('signature', fileField.files[0]);

                        fetch(signUrl, {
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
                                renderSignatures(data.signatures || []);
                                closeModal();
                                if (signatureButton) {
                                    signatureButton.remove();
                                }
                                const badge = document.createElement('span');
                                badge.className = 'badge bg-success ms-2';
                                badge.innerHTML = '<i class="fas fa-check-circle me-1"></i>{{ translate('Certificat signé') }}';
                                const btnGroup = document.querySelector('.card-header .btn-group');
                                if (btnGroup) {
                                    btnGroup.appendChild(badge);
                                }
                                if (typeof toastr !== 'undefined') {
                                    toastr.success(data.message || '{{ translate('Signature enregistrée avec succès.') }}');
                                } else {
                                    alert(data.message || '{{ translate('Signature enregistrée avec succès.') }}');
                                }
                            })
                            .catch((error) => {
                                const message = (error && error.message) ? error.message : '{{ translate('Une erreur est survenue pendant la signature.') }}';
                                if (typeof toastr !== 'undefined') {
                                    toastr.error(message);
                                } else {
                                    alert(message);
                                }
                            })
                            .finally(() => {
                                confirmButton.dataset.loading = '0';
                                confirmButton.innerHTML = originalLabel;
                            });
                    });
                }
            });
        </script>
    @endpush
</x-dashboard-layout>

