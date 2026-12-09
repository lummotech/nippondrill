<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ModuleSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ModuleSettingController extends Controller
{
    public function updateStatus(Request $request, string $slug): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in([ModuleSetting::STATUS_ACTIVE, ModuleSetting::STATUS_MAINTENANCE])],
        ]);

        $module = ModuleSetting::where('slug', $slug)->firstOrFail();
        $module->update(['status' => $validated['status']]);

        $label = $module->status === ModuleSetting::STATUS_MAINTENANCE ? 'Maintenance' : 'Aktif';
        $message = "Status modul {$module->name} diubah menjadi {$label}.";

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'slug' => $module->slug,
                'name' => $module->name,
                'status' => $module->status,
                'message' => $message,
            ]);
        }

        return back()->with('status', $message);
    }
}
