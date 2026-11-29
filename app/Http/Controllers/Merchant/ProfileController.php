<?php

namespace App\Http\Controllers\Merchant;

use App\Enums\SalesModel;
use App\Http\Controllers\Controller;
use App\Services\SalesModelSwitchService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
    public function edit(Request $request, SalesModelSwitchService $switchService): Response
    {
        $merchant = $request->user()->merchantProfile;
        if (! $merchant) {
            abort(404, 'Profil mitra tidak ditemukan.');
        }

        $merchant = $switchService->resolveActiveModel($merchant);

        return Inertia::render('Merchant/Profile', [
            'merchant' => [
                'business_name' => $merchant->business_name,
                'business_category' => $merchant->business_category,
                'phone' => $merchant->phone,
                'address' => $merchant->address,
                'district' => $merchant->district,
                'operational_hours' => $merchant->operational_hours,
                'description' => $merchant->description,
                'is_verified' => $merchant->is_verified,
                'is_open' => $merchant->is_open,
                'active_sales_model' => $merchant->active_sales_model->value,
                'active_sales_model_label' => $merchant->active_sales_model->label(),
                'pending_sales_model' => $merchant->pending_sales_model?->value,
                'pending_sales_model_label' => $merchant->pending_sales_model?->label(),
                'pending_model_effective_date' => $merchant->pending_model_effective_date?->format('d M Y'),
            ],
            'salesModels' => array_map(fn (SalesModel $m) => [
                'value' => $m->value,
                'label' => $m->label(),
                'description' => $m->description(),
            ], SalesModel::cases()),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $merchant = $request->user()->merchantProfile;
        if (! $merchant) {
            abort(404);
        }

        $validated = $request->validate([
            'business_name' => ['required', 'string', 'max:150'],
            'business_category' => ['required', 'string', 'max:80'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:255'],
            'district' => ['required', 'string', 'max:80'],
            'operational_hours' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_open' => ['required', 'boolean'],
        ], [
            'business_name.required' => 'Nama usaha wajib diisi.',
            'address.required' => 'Alamat lokasi pengambilan wajib diisi.',
        ]);

        $merchant->update($validated);

        return back()->with('success', 'Profil operasional mitra berhasil diperbarui.');
    }

    public function scheduleModelSwitch(Request $request, SalesModelSwitchService $switchService): RedirectResponse
    {
        $merchant = $request->user()->merchantProfile;
        if (! $merchant) {
            abort(404);
        }

        $validated = $request->validate([
            'sales_model' => ['required', Rule::in(array_map(fn (SalesModel $m) => $m->value, SalesModel::cases()))],
        ]);

        $targetModel = SalesModel::from($validated['sales_model']);
        $updated = $switchService->scheduleSwitch($merchant, $targetModel);

        if ($updated->pending_sales_model) {
            $dateLabel = $updated->pending_model_effective_date?->format('d M Y');

            return back()->with(
                'success',
                "Pergantian model ke {$updated->pending_sales_model->label()} dijadwalkan berlaku mulai {$dateLabel} (Asia/Pontianak)."
            );
        }

        return back()->with('success', "Model penjualan tetap {$updated->active_sales_model->label()} dan jadwal pergantian dibatalkan.");
    }
}
