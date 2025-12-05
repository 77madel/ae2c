@php
    // Chemin absolu vers l'image du certificat (JPEG plus léger)
    $imagePath = base_path('Modules/LMS/storage/app/public/lms/certificates/lms-7QwzBCiO2K.jpeg');
    $imageData = '';

    // Vérifier si le fichier existe et l'encoder en base64
    if (file_exists($imagePath)) {
        $imageContent = file_get_contents($imagePath);
        $imageData = base64_encode($imageContent);
        $imageData = "data:image/jpeg;base64,{$imageData}";
    }
@endphp

<div class="certificate-template-container" id="certificateImg" style="
    width: 800px;
    height: 600px;
    margin: 0 auto;
    position: relative;
    font-family: 'Segoe UI', 'Trebuchet MS', sans-serif;
">
    <!-- Image de fond en tant que balise IMG (meilleur support TCPDF) -->
    <img src="{{ $imageData }}" style="
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 1;
    " />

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
        font-size: 150%;
        font-weight: 800;
        color: #1a3a52;
        text-align: center;
        text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.08);
        z-index: 10;
        letter-spacing: 0.5px;
        width: 100%;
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
        font-size: 14px;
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
        left: 40px;
        bottom: 18%;
        font-size: 10px;
        font-weight: 600;
        color: #2c3e50;
        text-align: left;
        z-index: 10;
        letter-spacing: 0.3px;
    ">MyLuc | Laboratoire Universel de Compétences</div>

    <!-- Date - Bas gauche -->
    <div data-name="course-completed-date" class="dragable-element" style="
        position: absolute;
        left: 100px;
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

    @php
        // Récupérer les signatures d'instructeur depuis la base de données
        $instructorSignature = collect($certificate->signatures ?? [])->firstWhere('role', 'instructor');
        $instructorSignatureImage = null;
        
        if ($instructorSignature) {
            // Récupérer le chemin de la signature (gérer tableau et objet)
            $signaturePath = is_array($instructorSignature) 
                ? ($instructorSignature['signature_path'] ?? null)
                : ($instructorSignature->signature_path ?? null);
            
            if (!empty($signaturePath)) {
                $signaturePathFull = storage_path('app/public/' . $signaturePath);
                if (file_exists($signaturePathFull)) {
                    $signatureContent = file_get_contents($signaturePathFull);
                    $instructorSignatureImage = base64_encode($signatureContent);
                    $mime = mime_content_type($signaturePathFull) ?: 'image/png';
                    $instructorSignatureImage = "data:{$mime};base64,{$instructorSignatureImage}";
                }
            }
        }
        
        // Les signatures sont passées depuis le contrôleur
        // Si elles ne sont pas définies, les charger ici (même chemin que l'image de fond)
        if (!isset($bertinImageSrc) || empty($bertinImageSrc)) {
            $bertinPath = base_path('Modules/LMS/storage/app/public/lms/certificates/signatures/signatureBertin.png');
            if (!file_exists($bertinPath)) {
                $bertinPath = base_path('storage/app/public/lms/certificates/signatures/signatureBertin.png');
            }
            if (file_exists($bertinPath)) {
                $bertinContent = file_get_contents($bertinPath);
                $bertinImageSrc = "data:image/png;base64," . base64_encode($bertinContent);
            }
        }
        
        if (!isset($leoImageSrc) || empty($leoImageSrc)) {
            $leoPath = base_path('Modules/LMS/storage/app/public/lms/certificates/signatures/leoSignature.png');
            if (!file_exists($leoPath)) {
                $leoPath = base_path('storage/app/public/lms/certificates/signatures/leoSignature.png');
            }
            if (file_exists($leoPath)) {
                $leoContent = file_get_contents($leoPath);
                $leoImageSrc = "data:image/png;base64," . base64_encode($leoContent);
            }
        }
    @endphp

    <!-- Nom de l'instructeur - Position fixe -->
    <div data-name="instructor" class="dragable-element" style="
        position: absolute;
        right: 130px;
        bottom: 18%;
        font-size: 13px;
        font-weight: 600;
        color: #2c3e50;
        text-align: center;
        z-index: 10;
        letter-spacing: 0.2px;
    ">{{ $instructorSignature['name'] ?? $instructor_name }}</div>

    @if($instructorSignatureImage)
        <!-- Signature d'instructeur (image) - Position plus basse, alignée avec la vue HTML -->
        <div style="
            position: absolute;
            right: 130px;
            bottom: 10%;
            text-align: center;
            z-index: 12;
        ">
            <img src="{{ $instructorSignatureImage }}" alt="Signature Instructeur" style="
                width: 100px;
                height: auto;
                max-height: 80px;
                display: block;
                margin: 0 auto;
            ">
        </div>
    @endif

    @if(!empty($bertinImageSrc))
    <!-- Signature Bertin - Bas droite (alignée avec la vue HTML: right: 178px, bottom: 21%) -->
    <img src="{{ $bertinImageSrc }}" style="
        position: absolute;
        right: 178px;
        bottom: 21%;
        width: 100px;
        height: auto;
        max-height: 80px;
        z-index: 12;
    " alt="Signature Bertin" />
    @endif

    @if(!empty($leoImageSrc))
    <!-- Signature Leo - Bas gauche (alignée avec la vue HTML: left: 130px, bottom: 18%) -->
    <img src="{{ $leoImageSrc }}" style="
        position: absolute;
        left: 130px;
        bottom: 18%;
        width: 100px;
        height: auto;
        max-height: 80px;
        z-index: 12;
    " alt="Signature Leo" />
    @endif
</div>

