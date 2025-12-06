@php
    $logoOption = get_theme_option(key: 'logo', parent_key: 'theme_logo') ?? null;
    // Si c'est un tableau, extraire la valeur de 'logo', sinon utiliser directement
    $logo_name = is_array($logoOption) ? ($logoOption['logo'] ?? null) : $logoOption;
    $mainLogo =
        $logo_name && is_string($logo_name) && fileExists('lms/theme-options', $logo_name) == true
            ? asset("storage/lms/theme-options/{$logo_name}")
            : asset('lms/frontend/assets/images/logo/Logo.png');
    $logo = $defaultLogo ?? $mainLogo;
@endphp
<!-- LOGO -->
<a href="{{ route('home.index') }}" class="flex-center">
    <img data-src="{{ $logo }}" alt="LUC logo" class="max-w-24 sm:max-w-40">
</a>
