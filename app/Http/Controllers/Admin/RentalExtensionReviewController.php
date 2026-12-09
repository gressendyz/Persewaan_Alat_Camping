<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RentalExtension;
use App\Services\RentalExtensionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RentalExtensionReviewController extends Controller
{
    // Daftar pengajuan: yang menunggu diputuskan tampil paling atas
    public function index(): View
    {
        $extensions = RentalExtension::query()
            ->with(['rental', 'requester', 'paymentMethod', 'processor'])
            ->orderByRaw("CASE WHEN status = 'diajukan' THEN 0 ELSE 1 END")
            ->latest('id')
            ->paginate(10);

        return view('admin.rental-extensions.index', compact('extensions'));
    }

    // Setujui atau tolak
    public function updateDecision(
        Request $request,
        RentalExtension $extension,
        RentalExtensionService $service
    ): RedirectResponse {
        $validated = $request->validate([
            'keputusan' => ['required', 'string', 'in:disetujui,ditolak'],
        ]);

        $service->decide($extension->id, $request->user()->id, $validated['keputusan']);

        return redirect()
            ->route('admin.rental-extensions.index')
            ->with('status', 'Pengajuan perpanjangan berhasil ' . $validated['keputusan'] . '.');
    }
}
