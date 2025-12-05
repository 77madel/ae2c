<?php

namespace Modules\LMS\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Redirect;

class LicenseActivationMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle($request, Closure $next)
    {
        // Autoriser les routes d'installation et de licence sans interception
        $currentRouteName = optional($request->route())->getName();
        $currentPath = $request->path();

        $whitelistedRouteNames = [
            'install',
            'install.requirement',
            'install.permission',
            'install.environment.form',
            'install.environment',
            'install.database.form',
            'install.database',
            'install.import-demo',
            'install.demo',
            'install.final',
            'license.form',
            'license.verify.form',
            'license.verify',
        ];

        $isInstallerPath = str_starts_with($currentPath, 'install');
        $isWhitelisted = in_array($currentRouteName, $whitelistedRouteNames, true) || $isInstallerPath;

        if (!$isWhitelisted) {
            $licenseKey = get_theme_option('license');
            $status = $licenseKey['status'] ?? [];
            if ($status !== true) {
                return Redirect::route('license.verify.form')->with('error', ' License not active');
            }
        }

        return $next($request);
    }
}
