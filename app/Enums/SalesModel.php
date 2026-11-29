<?php

namespace App\Enums;

enum SalesModel: string
{
    case SurpriseBag = 'surprise_bag';
    case IndividualListing = 'individual_listing';

    public function label(): string
    {
        return match ($this) {
            self::SurpriseBag => 'Surprise Bag',
            self::IndividualListing => 'Individual Listing',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::SurpriseBag => 'Paket makanan surplus dengan isi ditentukan oleh mitra saat pengemasan.',
            self::IndividualListing => 'Makanan surplus dijual satuan per produk dengan informasi detail menu.',
        };
    }
}
