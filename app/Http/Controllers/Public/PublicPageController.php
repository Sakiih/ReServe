<?php

namespace App\Http\Controllers\Public;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\FoodCategory;
use App\Models\Listing;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\SalesModelSwitchService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class PublicPageController extends Controller
{
    public function home(SalesModelSwitchService $switchService): Response
    {
        $switchService->resolveAllDueSwitches();

        $listings = $this->availableListingsQuery()
            ->latest()
            ->take(4)
            ->get()
            ->map(fn (Listing $listing) => $this->serializeListing($listing))
            ->values()
            ->all();

        return Inertia::render('Public/Home', [
            'demoListings' => $listings,
        ]);
    }

    public function catalog(Request $request, SalesModelSwitchService $switchService): Response
    {
        $switchService->resolveAllDueSwitches();

        $search = trim((string) $request->query('q', ''));
        $model = (string) $request->query('model', 'all');
        $category = (string) $request->query('category', 'all');

        if (! in_array($model, ['all', 'surprise_bag', 'individual_listing'], true)) {
            $model = 'all';
        }

        $query = $this->availableListingsQuery()->latest();

        if ($model !== 'all') {
            $query->where('listings.sales_model', $model);
        }

        if ($category !== 'all' && $category !== '') {
            $query->whereHas('category', fn (Builder $q) => $q->where('slug', $category));
        }

        if ($search !== '') {
            $query->where(function (Builder $q) use ($search): void {
                $like = '%'.$search.'%';
                $q->where('listings.title', 'like', $like)
                    ->orWhere('listings.description', 'like', $like)
                    ->orWhereHas('merchantProfile', fn (Builder $mq) => $mq
                        ->where('business_name', 'like', $like)
                        ->orWhere('district', 'like', $like));
            });
        }

        $listings = $query->get()
            ->map(fn (Listing $listing) => $this->serializeListing($listing))
            ->values()
            ->all();

        $categories = FoodCategory::where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'slug']);

        return Inertia::render('Public/Catalog', [
            'listings' => $listings,
            'categories' => $categories,
            'filters' => [
                'q' => $search,
                'model' => $model,
                'category' => $category,
            ],
        ]);
    }

    public function listingDetail(Listing $listing, SalesModelSwitchService $switchService): Response
    {
        $switchService->resolveAllDueSwitches();
        $listing->load(['merchantProfile', 'category']);

        $merchant = $listing->merchantProfile;

        if (! $merchant
            || ! $merchant->is_verified
            || ! $merchant->is_open
            || ! $listing->is_active
            || $listing->sales_model !== $merchant->active_sales_model
        ) {
            abort(404, 'Penawaran makanan ini tidak tersedia saat ini.');
        }

        return Inertia::render('Public/ListingDetail', [
            'listing' => $this->serializeListing($listing),
        ]);
    }

    public function howItWorks(): Response
    {
        return Inertia::render('Public/HowItWorks');
    }

    public function partnerInfo(): Response
    {
        return Inertia::render('Public/PartnerInfo');
    }

    public function foodRescue(): Response
    {
        $completedStatus = OrderStatus::Completed->value;

        $completedOrdersCount = Order::where('status', $completedStatus)->count();

        $rescuedUnitsCount = (int) OrderItem::query()
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.status', $completedStatus)
            ->sum('order_items.quantity');

        $participatingMerchantsCount = (int) Order::where('status', $completedStatus)
            ->distinct('merchant_profile_id')
            ->count('merchant_profile_id');

        $leaderboard = Order::query()
            ->join('users', 'users.id', '=', 'orders.customer_id')
            ->leftJoin('order_items', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.status', $completedStatus)
            ->groupBy('users.id', 'users.name')
            ->select([
                'users.id',
                'users.name',
                DB::raw('COUNT(DISTINCT orders.id) as completed_orders'),
                DB::raw('COALESCE(SUM(order_items.quantity), 0) as rescued_units'),
            ])
            ->orderByDesc('completed_orders')
            ->orderByDesc('rescued_units')
            ->limit(20)
            ->get()
            ->values()
            ->map(fn ($row, int $index) => [
                'rank' => $index + 1,
                'name' => $row->name,
                'completed_orders' => (int) $row->completed_orders,
                'rescued_units' => (int) $row->rescued_units,
            ])
            ->all();

        return Inertia::render('Public/FoodRescue', [
            'impact' => [
                'completed_orders' => $completedOrdersCount,
                'rescued_units' => $rescuedUnitsCount,
                'participating_merchants' => $participatingMerchantsCount,
            ],
            'leaderboard' => $leaderboard,
        ]);
    }

    private function availableListingsQuery(): Builder
    {
        return Listing::query()
            ->with(['merchantProfile', 'category'])
            ->where('listings.is_active', true)
            ->where('listings.stock', '>', 0)
            ->whereHas('merchantProfile', function (Builder $query): void {
                $query->where('is_verified', true)
                    ->where('is_open', true)
                    ->whereColumn('listings.sales_model', 'merchant_profiles.active_sales_model');
            });
    }

    /**
     * @return array<string, mixed>
     */
    private function serializeListing(Listing $listing): array
    {
        $merchant = $listing->merchantProfile;

        return [
            'id' => $listing->id,
            'title' => $listing->title,
            'merchant_name' => $merchant?->business_name ?? 'Mitra ReServe',
            'merchant_address' => $merchant?->address ?? '-',
            'district' => $merchant?->district ?? '-',
            'operational_hours' => $merchant?->operational_hours ?? '-',
            'category' => $listing->category?->name ?? 'Umum',
            'category_slug' => $listing->category?->slug ?? '',
            'sales_model' => $listing->sales_model->value,
            'sales_model_label' => $listing->sales_model->label(),
            'price' => $listing->price,
            'stock' => $listing->stock,
            'pickup_window' => $listing->pickupWindow(),
            'image' => $listing->imageUrl(),
            'description' => $listing->description,
            'allergy_note' => $listing->allergy_info ?: 'Tidak ada catatan alergi khusus; konfirmasikan kepada mitra saat pengambilan jika diperlukan.',
            'consume_before' => $listing->consume_before ?: 'Disarankan dikonsumsi pada hari pengambilan.',
            'is_demo' => $listing->is_demo,
        ];
    }
}
