<?php

namespace Database\Seeders;

use App\Enums\MerchantApplicationStatus;
use App\Enums\SalesModel;
use App\Enums\UserRole;
use App\Models\FoodCategory;
use App\Models\Listing;
use App\Models\MerchantApplication;
use App\Models\MerchantProfile;
use App\Models\SystemSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password');

        $superAdmin = User::updateOrCreate(
            ['email' => 'superadmin@reserve.local'],
            [
                'name' => 'Super Admin ReServe (Demo)',
                'password' => $password,
                'role' => UserRole::SuperAdmin,
                'phone' => '081100000001',
                'is_active' => true,
            ]
        );

        $admin = User::updateOrCreate(
            ['email' => 'admin@reserve.local'],
            [
                'name' => 'Admin Operasional (Demo)',
                'password' => $password,
                'role' => UserRole::Admin,
                'phone' => '081100000002',
                'is_active' => true,
            ]
        );

        $merchantOneUser = User::updateOrCreate(
            ['email' => 'mitra@reserve.local'],
            [
                'name' => 'Pengelola Roti Kapuas (Demo)',
                'password' => $password,
                'role' => UserRole::Merchant,
                'phone' => '081100000003',
                'is_active' => true,
            ]
        );

        $merchantTwoUser = User::updateOrCreate(
            ['email' => 'mitra2@reserve.local'],
            [
                'name' => 'Pengelola Dapur Khatulistiwa (Demo)',
                'password' => $password,
                'role' => UserRole::Merchant,
                'phone' => '081100000004',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'konsumen@reserve.local'],
            [
                'name' => 'Rina Konsumen (Demo)',
                'password' => $password,
                'role' => UserRole::Customer,
                'phone' => '081100000005',
                'is_active' => true,
            ]
        );

        $applicantUser = User::updateOrCreate(
            ['email' => 'calonmitra@reserve.local'],
            [
                'name' => 'Budi Calon Mitra (Demo)',
                'password' => $password,
                'role' => UserRole::Customer,
                'phone' => '081100000006',
                'is_active' => true,
            ]
        );

        $categories = [
            ['name' => 'Makanan Berat', 'slug' => 'makanan-berat', 'description' => 'Hidangan utama siap santap seperti nasi, lauk, dan olahan dapur.'],
            ['name' => 'Roti & Kue', 'slug' => 'roti-dan-kue', 'description' => 'Roti tawar, roti manis, dan kue produksi harian.'],
            ['name' => 'Kopi & Pastry', 'slug' => 'kopi-dan-pastry', 'description' => 'Pastry panggang dan minuman racikan kafe.'],
            ['name' => 'Minuman & Camilan', 'slug' => 'minuman-dan-camilan', 'description' => 'Minuman segar harian dan kudapan ringan.'],
            ['name' => 'Katering Harian', 'slug' => 'katering-harian', 'description' => 'Paket lauk atau kotak makanan dari katering terdaftar.'],
        ];

        $categoryMap = [];
        foreach ($categories as $cat) {
            $categoryMap[$cat['slug']] = FoodCategory::updateOrCreate(
                ['slug' => $cat['slug']],
                [
                    'name' => $cat['name'],
                    'description' => $cat['description'],
                    'is_active' => true,
                ]
            );
        }

        // Profil mitra sampel terverifikasi
        $appOne = MerchantApplication::updateOrCreate(
            ['user_id' => $merchantOneUser->id, 'business_name' => 'Toko Roti Kapuas'],
            [
                'business_category' => 'Bakery',
                'owner_name' => 'Siti Aisyah',
                'phone' => '081100000003',
                'address' => 'Jl. Gajah Mada No. 18',
                'district' => 'Pontianak Selatan',
                'operational_hours' => '08.00 - 21.00 WIB',
                'supporting_notes' => 'Mitra sampel untuk model Surprise Bag.',
                'status' => MerchantApplicationStatus::Approved,
                'reviewed_by' => $admin->id,
                'reviewed_at' => now('Asia/Pontianak'),
            ]
        );

        $merchantOne = MerchantProfile::updateOrCreate(
            ['user_id' => $merchantOneUser->id],
            [
                'merchant_application_id' => $appOne->id,
                'business_name' => 'Toko Roti Kapuas',
                'business_category' => 'Bakery',
                'phone' => '081100000003',
                'address' => 'Jl. Gajah Mada No. 18',
                'district' => 'Pontianak Selatan',
                'operational_hours' => '08.00 - 21.00 WIB',
                'description' => 'Bakery harian dengan penawaran paket roti dan pastry surplus.',
                'is_verified' => true,
                'is_open' => true,
                'active_sales_model' => SalesModel::SurpriseBag,
            ]
        );

        $appTwo = MerchantApplication::updateOrCreate(
            ['user_id' => $merchantTwoUser->id, 'business_name' => 'Dapur Khatulistiwa'],
            [
                'business_category' => 'Rumah Makan & Kafe',
                'owner_name' => 'Hendra Wijaya',
                'phone' => '081100000004',
                'address' => 'Jl. Ahmad Yani No. 42',
                'district' => 'Pontianak Tenggara',
                'operational_hours' => '10.00 - 21.30 WIB',
                'supporting_notes' => 'Mitra sampel untuk model Individual Listing.',
                'status' => MerchantApplicationStatus::Approved,
                'reviewed_by' => $admin->id,
                'reviewed_at' => now('Asia/Pontianak'),
            ]
        );

        $merchantTwo = MerchantProfile::updateOrCreate(
            ['user_id' => $merchantTwoUser->id],
            [
                'merchant_application_id' => $appTwo->id,
                'business_name' => 'Dapur Khatulistiwa',
                'business_category' => 'Rumah Makan & Kafe',
                'phone' => '081100000004',
                'address' => 'Jl. Ahmad Yani No. 42',
                'district' => 'Pontianak Tenggara',
                'operational_hours' => '10.00 - 21.30 WIB',
                'description' => 'Rumah makan dan kafe dengan menu satuan surplus siap santap.',
                'is_verified' => true,
                'is_open' => true,
                'active_sales_model' => SalesModel::IndividualListing,
            ]
        );

        // Pengajuan calon mitra menunggu verifikasi
        MerchantApplication::updateOrCreate(
            ['user_id' => $applicantUser->id, 'business_name' => 'Kedai Kopi & Kue Sungai'],
            [
                'business_category' => 'Kafe',
                'owner_name' => 'Budi Santoso',
                'phone' => '081100000006',
                'address' => 'Jl. Tanjungpura No. 77',
                'district' => 'Pontianak Kota',
                'operational_hours' => '09.00 - 22.00 WIB',
                'supporting_notes' => 'Pengajuan untuk pengujian alur survei dan verifikasi Admin.',
                'status' => MerchantApplicationStatus::PendingVerification,
            ]
        );

        // Listing sampel dengan foto WebP lokal sesuai jenis produk (is_demo = true)
        $demoListings = [
            [
                'merchant_profile_id' => $merchantOne->id,
                'food_category_id' => $categoryMap['roti-dan-kue']->id,
                'sales_model' => SalesModel::SurpriseBag,
                'title' => 'Paket Roti Sore',
                'description' => 'Paket Surprise Bag berisi pilihan roti manis atau tawar produksi hari yang sama. Komposisi isi ditentukan mitra saat pengemasan.',
                'price' => 25000,
                'stock' => 6,
                'pickup_start' => '18:00',
                'pickup_end' => '20:30',
                'allergy_info' => 'Berpotensi mengandung gluten, telur, dan susu.',
                'consume_before' => 'Hari yang sama, pukul 22.30 WIB',
                'image_path' => '/images/food/bakery-surprise-bag.webp',
                'is_active' => true,
                'is_demo' => true,
            ],
            [
                'merchant_profile_id' => $merchantOne->id,
                'food_category_id' => $categoryMap['katering-harian']->id,
                'sales_model' => SalesModel::SurpriseBag,
                'title' => 'Paket Kue & Kudapan Malam',
                'description' => 'Paket kejutan dalam kantong kertas ramah lingkungan berisi kudapan bakery layak konsumsi menjelang jam tutup toko.',
                'price' => 20000,
                'stock' => 4,
                'pickup_start' => '19:00',
                'pickup_end' => '21:00',
                'allergy_info' => 'Berpotensi mengandung susu, kacang, dan tepung terigu.',
                'consume_before' => 'Hari berikutnya, pukul 09.00 WIB',
                'image_path' => '/images/food/pastry-surprise-bag.webp',
                'is_active' => true,
                'is_demo' => true,
            ],
            [
                'merchant_profile_id' => $merchantTwo->id,
                'food_category_id' => $categoryMap['makanan-berat']->id,
                'sales_model' => SalesModel::IndividualListing,
                'title' => 'Nasi Ayam Panggang Sambal',
                'description' => 'Hidangan satuan porsi nasi hangat dengan ayam panggang berbumbu, sayuran segar, dan sambal pendamping.',
                'price' => 18000,
                'stock' => 8,
                'pickup_start' => '18:30',
                'pickup_end' => '21:00',
                'allergy_info' => 'Mengandung kedelai pada bumbu kecap.',
                'consume_before' => 'Hari yang sama, pukul 22.30 WIB',
                'image_path' => '/images/food/grilled-chicken-rice.webp',
                'is_active' => true,
                'is_demo' => true,
            ],
            [
                'merchant_profile_id' => $merchantTwo->id,
                'food_category_id' => $categoryMap['kopi-dan-pastry']->id,
                'sales_model' => SalesModel::IndividualListing,
                'title' => 'Croissant Almond Satuan',
                'description' => 'Pastry berlapis renyah dengan taburan irisan kacang almond panggang, dibuat pada hari yang sama.',
                'price' => 15000,
                'stock' => 5,
                'pickup_start' => '17:30',
                'pickup_end' => '20:30',
                'allergy_info' => 'Mengandung kacang almond, gluten, dan mentega susu.',
                'consume_before' => 'Hari berikutnya, pukul 09.00 WIB',
                'image_path' => '/images/food/almond-croissant.webp',
                'is_active' => true,
                'is_demo' => true,
            ],
        ];

        foreach ($demoListings as $listing) {
            Listing::updateOrCreate(
                [
                    'merchant_profile_id' => $listing['merchant_profile_id'],
                    'title' => $listing['title'],
                ],
                $listing
            );
        }

        $settings = [
            [
                'key' => 'operational_timezone',
                'label' => 'Zona Waktu Operasional',
                'value' => 'Asia/Pontianak (WIB)',
                'group' => 'operasional',
            ],
            [
                'key' => 'payment_mode',
                'label' => 'Mode Pembayaran Lokal',
                'value' => 'Simulasi Pembayaran Lokal (Demo)',
                'group' => 'pembayaran',
            ],
            [
                'key' => 'pickup_policy_note',
                'label' => 'Kebijakan Pengambilan Pesanan',
                'value' => 'Konsumen mengambil pesanan langsung di lokasi mitra sesuai jam pengambilan.',
                'group' => 'operasional',
            ],
            [
                'key' => 'commission_policy_status',
                'label' => 'Status Kebijakan Komisi Transaksi',
                'value' => 'Belum Final: persentase dan mekanisme komisi menunggu keputusan bisnis ReServe.',
                'group' => 'kebijakan',
            ],
        ];

        foreach ($settings as $setting) {
            SystemSetting::updateOrCreate(
                ['key' => $setting['key']],
                [
                    'label' => $setting['label'],
                    'value' => $setting['value'],
                    'group' => $setting['group'],
                    'updated_by' => $superAdmin->id,
                ]
            );
        }
    }
}
