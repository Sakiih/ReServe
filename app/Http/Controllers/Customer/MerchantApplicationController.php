<?php

namespace App\Http\Controllers\Customer;

use App\Enums\MerchantApplicationStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\MerchantApplication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MerchantApplicationController extends Controller
{
    public function index(Request $request): Response
    {
        $applications = $request->user()
            ->merchantApplications()
            ->latest()
            ->get()
            ->map(fn (MerchantApplication $app) => [
                'id' => $app->id,
                'business_name' => $app->business_name,
                'business_category' => $app->business_category,
                'owner_name' => $app->owner_name,
                'phone' => $app->phone,
                'address' => $app->address,
                'district' => $app->district,
                'operational_hours' => $app->operational_hours,
                'supporting_notes' => $app->supporting_notes,
                'has_document' => (bool) $app->supporting_document_path,
                'status' => $app->status->value,
                'status_label' => $app->status->label(),
                'survey_scheduled_at' => $app->survey_scheduled_at?->timezone('Asia/Pontianak')->format('d M Y H:i'),
                'survey_notes' => $app->survey_notes,
                'review_notes' => $app->review_notes,
                'created_at' => $app->created_at?->timezone('Asia/Pontianak')->format('d M Y H:i'),
            ]);

        return Inertia::render('Customer/MerchantApplication', [
            'applications' => $applications,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        $hasActivePending = $user->merchantApplications()
            ->whereIn('status', [
                MerchantApplicationStatus::PendingVerification,
                MerchantApplicationStatus::InSurvey,
                MerchantApplicationStatus::NeedsRevision,
            ])
            ->exists();

        if ($hasActivePending) {
            return back()->with('error', 'Anda masih memiliki pengajuan mitra yang sedang diproses.');
        }

        $validated = $this->validateApplication($request);

        $documentPath = null;
        if ($request->hasFile('supporting_document')) {
            $documentPath = $request->file('supporting_document')->store('merchant-documents', 'local');
        }

        MerchantApplication::create([
            'user_id' => $user->id,
            'business_name' => $validated['business_name'],
            'business_category' => $validated['business_category'],
            'owner_name' => $validated['owner_name'],
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'district' => $validated['district'],
            'operational_hours' => $validated['operational_hours'],
            'supporting_notes' => $validated['supporting_notes'] ?? null,
            'supporting_document_path' => $documentPath,
            'status' => MerchantApplicationStatus::PendingVerification,
        ]);

        return back()->with('success', 'Pengajuan pendaftaran mitra berhasil dikirim dan menunggu pemeriksaan Admin.');
    }

    public function update(Request $request, MerchantApplication $application): RedirectResponse
    {
        if ($application->user_id !== $request->user()->id) {
            abort(403);
        }

        if ($application->status !== MerchantApplicationStatus::NeedsRevision) {
            return back()->with('error', 'Pengajuan hanya dapat diperbarui jika berstatus Perlu Perbaikan.');
        }

        $validated = $this->validateApplication($request);

        $documentPath = $application->supporting_document_path;
        if ($request->hasFile('supporting_document')) {
            if ($documentPath) {
                Storage::disk('local')->delete($documentPath);
            }
            $documentPath = $request->file('supporting_document')->store('merchant-documents', 'local');
        }

        $application->update([
            'business_name' => $validated['business_name'],
            'business_category' => $validated['business_category'],
            'owner_name' => $validated['owner_name'],
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'district' => $validated['district'],
            'operational_hours' => $validated['operational_hours'],
            'supporting_notes' => $validated['supporting_notes'] ?? null,
            'supporting_document_path' => $documentPath,
            'status' => MerchantApplicationStatus::PendingVerification,
        ]);

        return back()->with('success', 'Perbaikan pengajuan mitra berhasil dikirim ulang untuk verifikasi.');
    }

    public function downloadDocument(Request $request, MerchantApplication $application): StreamedResponse
    {
        $user = $request->user();
        $isStaff = $user->hasRole(UserRole::Admin, UserRole::SuperAdmin);

        if (! $isStaff && $application->user_id !== $user->id) {
            abort(403);
        }

        if (! $application->supporting_document_path || ! Storage::disk('local')->exists($application->supporting_document_path)) {
            abort(404, 'Dokumen pendukung tidak ditemukan.');
        }

        return Storage::disk('local')->download($application->supporting_document_path);
    }

    /**
     * @return array<string, mixed>
     */
    private function validateApplication(Request $request): array
    {
        return $request->validate([
            'business_name' => ['required', 'string', 'max:150'],
            'business_category' => ['required', 'string', 'max:80'],
            'owner_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:255'],
            'district' => ['required', 'string', 'max:80'],
            'operational_hours' => ['required', 'string', 'max:120'],
            'supporting_notes' => ['nullable', 'string', 'max:1000'],
            'supporting_document' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
        ], [
            'business_name.required' => 'Nama usaha wajib diisi.',
            'business_category.required' => 'Kategori usaha wajib diisi.',
            'owner_name.required' => 'Nama pemilik usaha wajib diisi.',
            'phone.required' => 'Nomor telepon usaha wajib diisi.',
            'address.required' => 'Alamat lengkap lokasi pengambilan wajib diisi.',
            'district.required' => 'Kecamatan / area wajib diisi.',
            'operational_hours.required' => 'Jam operasional wajib diisi.',
            'supporting_document.mimes' => 'Dokumen pendukung harus berupa PDF, JPG, atau PNG.',
            'supporting_document.max' => 'Ukuran dokumen pendukung maksimal 2 MB.',
        ]);
    }
}
