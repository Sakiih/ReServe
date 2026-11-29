<?php

namespace App\Services;

use App\Enums\SalesModel;
use App\Models\MerchantProfile;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class SalesModelSwitchService
{
    public function resolveActiveModel(MerchantProfile $merchant): MerchantProfile
    {
        if (! $merchant->pending_sales_model || ! $merchant->pending_model_effective_date) {
            return $merchant;
        }

        $todayPontianak = Carbon::today('Asia/Pontianak')->toDateString();
        $effectiveDate = $merchant->pending_model_effective_date->toDateString();

        if ($effectiveDate > $todayPontianak) {
            return $merchant;
        }

        return DB::transaction(function () use ($merchant): MerchantProfile {
            /** @var MerchantProfile $locked */
            $locked = MerchantProfile::whereKey($merchant->id)->lockForUpdate()->firstOrFail();

            if (! $locked->pending_sales_model || ! $locked->pending_model_effective_date) {
                return $locked;
            }

            $today = Carbon::today('Asia/Pontianak')->toDateString();
            if ($locked->pending_model_effective_date->toDateString() > $today) {
                return $locked;
            }

            $newModel = $locked->pending_sales_model;

            $locked->update([
                'active_sales_model' => $newModel,
                'pending_sales_model' => null,
                'pending_model_effective_date' => null,
            ]);

            // Nonaktifkan listing lama yang tidak sesuai model penjualan baru.
            $locked->listings()
                ->where('sales_model', '!=', $newModel->value)
                ->where('is_active', true)
                ->update(['is_active' => false]);

            return $locked->fresh();
        });
    }

    public function resolveAllDueSwitches(): void
    {
        $todayPontianak = Carbon::today('Asia/Pontianak')->toDateString();

        $dueMerchants = MerchantProfile::whereNotNull('pending_sales_model')
            ->whereDate('pending_model_effective_date', '<=', $todayPontianak)
            ->get();

        foreach ($dueMerchants as $merchant) {
            $this->resolveActiveModel($merchant);
        }
    }

    public function scheduleSwitch(MerchantProfile $merchant, SalesModel $newModel): MerchantProfile
    {
        $merchant = $this->resolveActiveModel($merchant);

        if ($merchant->active_sales_model === $newModel) {
            $merchant->update([
                'pending_sales_model' => null,
                'pending_model_effective_date' => null,
            ]);

            return $merchant->fresh();
        }

        $tomorrowPontianak = Carbon::tomorrow('Asia/Pontianak')->toDateString();

        $merchant->update([
            'pending_sales_model' => $newModel,
            'pending_model_effective_date' => $tomorrowPontianak,
        ]);

        return $merchant->fresh();
    }
}
