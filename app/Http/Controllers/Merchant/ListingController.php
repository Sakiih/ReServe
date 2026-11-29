<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Models\FoodCategory;
use App\Models\Listing;
use App\Models\MerchantProfile;
use App\Services\SalesModelSwitchService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class ListingController extends Controller
{
    public function index(Request $request, SalesModelSwitchService $switchService): Response
    {
        $merchant = $this->resolveMerchant($request, $switchService);

        $listings = $merchant->listings()
            ->with('category:id,name')
            ->latest()
            ->get()
            ->map(fn (Listing $listing) => [
                'id' => $listing->id,
                'food_category_id' => $listing->food_category_id,
                'category_name' => $listing->category?->name ?? 'Umum',
                'sales_model' => $listing->sales_model->value,
                'sales_model_label' => $listing->sales_model->label(),
                'matches_active_model' => $listing->sales_model === $merchant->active_sales_model,
                'title' => $listing->title,
                'description' => $listing->description,
                'price' => $listing->price,
                'stock' => $listing->stock,
                'pickup_start' => $listing->pickup_start,
                'pickup_end' => $listing->pickup_end,
                'allergy_info' => $listing->allergy_info,
                'consume_before' => $listing->consume_before,
                'image_url' => $listing->imageUrl(),
                'is_active' => $listing->is_active,
                'is_demo' => $listing->is_demo,
            ]);

        $categories = FoodCategory::where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name']);

        return Inertia::render('Merchant/Listings', [
            'merchant' => [
                'business_name' => $merchant->business_name,
                'active_sales_model' => $merchant->active_sales_model->value,
                'active_sales_model_label' => $merchant->active_sales_model->label(),
                'pending_sales_model_label' => $merchant->pending_sales_model?->label(),
                'pending_model_effective_date' => $merchant->pending_model_effective_date?->format('d M Y'),
            ],
            'listings' => $listings,
            'categories' => $categories,
        ]);
    }

    public function store(Request $request, SalesModelSwitchService $switchService): RedirectResponse
    {
        $merchant = $this->resolveMerchant($request, $switchService);
        $validated = $this->validateListing($request);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('listings', 'public');
        }

        $merchant->listings()->create([
            'food_category_id' => $validated['food_category_id'],
            'sales_model' => $merchant->active_sales_model,
            'title' => $validated['title'],
            'description' => $validated['description'],
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'pickup_start' => $validated['pickup_start'],
            'pickup_end' => $validated['pickup_end'],
            'allergy_info' => $validated['allergy_info'] ?? null,
            'consume_before' => $validated['consume_before'] ?? null,
            'image_path' => $imagePath,
            'is_active' => (bool) ($validated['is_active'] ?? true),
            'is_demo' => false,
        ]);

        return back()->with('success', "Listing {$merchant->active_sales_model->label()} berhasil ditambahkan.");
    }

    public function update(Request $request, Listing $listing, SalesModelSwitchService $switchService): RedirectResponse
    {
        $merchant = $this->resolveMerchant($request, $switchService);
        $this->ensureOwnsListing($merchant, $listing);

        $validated = $this->validateListing($request);

        $wantActive = (bool) ($validated['is_active'] ?? $listing->is_active);
        if ($wantActive && $listing->sales_model !== $merchant->active_sales_model) {
            return back()->withErrors([
                'is_active' => "Listing ini memakai model {$listing->sales_model->label()}, sedangkan model aktif toko saat ini adalah {$merchant->active_sales_model->label()}.",
            ]);
        }

        $imagePath = $listing->image_path;
        if ($request->hasFile('image')) {
            if ($imagePath && ! str_starts_with($imagePath, '/images/')) {
                Storage::disk('public')->delete($imagePath);
            }
            $imagePath = $request->file('image')->store('listings', 'public');
        }

        $listing->update([
            'food_category_id' => $validated['food_category_id'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'pickup_start' => $validated['pickup_start'],
            'pickup_end' => $validated['pickup_end'],
            'allergy_info' => $validated['allergy_info'] ?? null,
            'consume_before' => $validated['consume_before'] ?? null,
            'image_path' => $imagePath,
            'is_active' => $wantActive,
        ]);

        return back()->with('success', "Listing \"{$listing->title}\" berhasil diperbarui.");
    }

    public function toggleStatus(Request $request, Listing $listing, SalesModelSwitchService $switchService): RedirectResponse
    {
        $merchant = $this->resolveMerchant($request, $switchService);
        $this->ensureOwnsListing($merchant, $listing);

        $nextActive = ! $listing->is_active;
        if ($nextActive && $listing->sales_model !== $merchant->active_sales_model) {
            return back()->with('error', "Tidak dapat mengaktifkan listing {$listing->sales_model->label()} karena model aktif saat ini adalah {$merchant->active_sales_model->label()}.");
        }

        $listing->update(['is_active' => $nextActive]);

        return back()->with('success', $nextActive ? 'Listing diaktifkan kembali.' : 'Listing dinonaktifkan.');
    }

    public function destroy(Request $request, Listing $listing, SalesModelSwitchService $switchService): RedirectResponse
    {
        $merchant = $this->resolveMerchant($request, $switchService);
        $this->ensureOwnsListing($merchant, $listing);

        if ($listing->image_path && ! str_starts_with($listing->image_path, '/images/')) {
            Storage::disk('public')->delete($listing->image_path);
        }

        $listing->delete();

        return back()->with('success', 'Listing berhasil dihapus.');
    }

    private function resolveMerchant(Request $request, SalesModelSwitchService $switchService): MerchantProfile
    {
        $merchant = $request->user()->merchantProfile;
        if (! $merchant) {
            abort(404, 'Profil mitra tidak ditemukan.');
        }

        return $switchService->resolveActiveModel($merchant);
    }

    private function ensureOwnsListing(MerchantProfile $merchant, Listing $listing): void
    {
        if ($listing->merchant_profile_id !== $merchant->id) {
            abort(403, 'Anda tidak berwenang mengubah listing milik mitra lain.');
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function validateListing(Request $request): array
    {
        return $request->validate([
            'food_category_id' => ['required', 'exists:food_categories,id'],
            'title' => ['required', 'string', 'max:160'],
            'description' => ['required', 'string', 'max:1500'],
            'price' => ['required', 'integer', 'min:1000', 'max:5000000'],
            'stock' => ['required', 'integer', 'min:0', 'max:500'],
            'pickup_start' => ['required', 'date_format:H:i'],
            'pickup_end' => ['required', 'date_format:H:i', 'after:pickup_start'],
            'allergy_info' => ['nullable', 'string', 'max:500'],
            'consume_before' => ['nullable', 'string', 'max:120'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'food_category_id.required' => 'Kategori makanan wajib dipilih.',
            'title.required' => 'Nama paket/makanan wajib diisi.',
            'description.required' => 'Deskripsi singkat wajib diisi.',
            'price.min' => 'Harga minimal Rp 1.000.',
            'pickup_end.after' => 'Jam selesai pengambilan harus lebih akhir dari jam mulai.',
            'image.max' => 'Ukuran foto maksimal 2 MB.',
        ]);
    }
}
