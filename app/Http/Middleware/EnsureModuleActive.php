<?php

namespace App\Http\Middleware;

use App\Models\ModuleSetting;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureModuleActive
{
    public function handle(Request $request, Closure $next, string $slug): Response
    {
        if (ModuleSetting::isMaintenance($slug)) {
            $module = ModuleSetting::where('slug', $slug)->first();
            $moduleName = $module?->name ?? 'Modul Latihan';

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => "{$moduleName} sedang dalam maintenance.",
                    'maintenance' => true,
                ], 503);
            }

            return response()->view('errors.module-maintenance', [
                'moduleName' => $moduleName,
            ], 503);
        }

        return $next($request);
    }
}
