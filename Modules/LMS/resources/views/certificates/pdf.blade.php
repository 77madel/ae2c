<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Certificat</title>
    <style>
        * {
            box-sizing: border-box;
        }
        html, body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', 'Trebuchet MS', sans-serif;
            color: #1f2937;
        }
        body {
            width: 100%;
            height: 100%;
        }
        .certificate {
            position: relative;
            width: 100%;
            height: 100%;
            min-height: 100vh;
        }
        .certificate img.background {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: 0;
        }
        .certificate-content {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 40px 60px;
            z-index: 1;
        }
        .intro {
            font-size: 14px;
            letter-spacing: 1px;
            color: #000000;
            font-style: italic;
            margin-bottom: 12px;
        }
        .student-name {
            font-size: 42px;
            font-weight: 700;
            color: #1a3a52;
            margin-bottom: 18px;
        }
        .subtitle {
            font-size: 14px;
            color: #5a6c7d;
            margin-bottom: 20px;
            font-style: italic;
        }
        .course-title {
            font-size: 24px;
            font-weight: 600;
            color: #2c5282;
            max-width: 75%;
            margin: 0 auto 24px auto;
            line-height: 1.4;
        }
        .separator {
            width: 140px;
            height: 2px;
            background: linear-gradient(to right, transparent, #2c5282, transparent);
            margin: 0 auto 30px auto;
        }
        .meta {
            font-size: 13px;
            color: #374151;
            margin-bottom: 8px;
        }
        .footer {
            position: absolute;
            left: 60px;
            right: 60px;
            bottom: 60px;
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            color: #2c3e50;
        }
        .footer .date {
            color: #6b7280;
        }
    </style>
</head>
<body>
<div class="certificate">
    @if($backgroundData)
        <img class="background" src="{{ $backgroundData }}" alt="Certificat">
    @endif

    <div class="certificate-content">
        <div class="intro">Ce certificat est décerné à</div>
        <div class="student-name">{{ $studentName }}</div>
        <div class="subtitle">pour avoir terminé avec succès le cours</div>
        <div class="course-title">{{ $courseTitle }}</div>
        <div class="separator"></div>
        <div class="meta">Certificat n° {{ $certificate->certificate_id }}</div>
        <div class="meta">Plateforme : {{ config('app.name', 'MyLuc | Laboratoire Universel de Compétences') }}</div>
    </div>

    <div class="footer">
        <div class="date">Fait à Bamako, le {{ $completionDate }}</div>
        <div class="instructor">{{ $instructorName }}</div>
    </div>
</div>
</body>
</html>

