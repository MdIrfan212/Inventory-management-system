<?php

namespace Database\Seeders;

use App\Enums\LocationCategory;
use App\Models\Location;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Mirrors backend/prisma/seed.ts: an Administration Office with an admin user,
 * one location per operational category with a user each, and sample products.
 * Safe to run more than once.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $adminUsername = env('DEFAULT_ADMIN_USERNAME', 'admin');
        $adminPassword = env('DEFAULT_ADMIN_PASSWORD', 'himu');
        $adminName = env('DEFAULT_ADMIN_NAME', 'Super Admin');

        $adminLocation = Location::firstOrCreate(
            ['name' => 'Administration Office', 'category' => LocationCategory::ADMINISTRATION],
            ['is_active' => true],
        );

        $locations = [
            'STORE' => Location::firstOrCreate(['name' => 'Central Warehouse Store'], ['category' => LocationCategory::STORE]),
            'PHARMACY' => Location::firstOrCreate(['name' => 'Main Hospital Pharmacy'], ['category' => LocationCategory::PHARMACY]),
            'LAB' => Location::firstOrCreate(['name' => 'Clinical Laboratory'], ['category' => LocationCategory::LAB]),
            'WARD' => Location::firstOrCreate(['name' => 'General Ward'], ['category' => LocationCategory::WARD]),
        ];

        foreach ([
            ['code' => 'MED-001', 'name' => 'Paracetamol 500mg Tab', 'unit' => 'Box'],
            ['code' => 'MED-002', 'name' => 'Amoxicillin 250mg Cap', 'unit' => 'Strip'],
            ['code' => 'EQP-001', 'name' => 'Surgical Gloves (L)', 'unit' => 'Pair'],
        ] as $product) {
            Product::firstOrCreate(['code' => $product['code']], $product);
        }

        User::updateOrCreate(
            ['username' => $adminUsername],
            ['name' => $adminName, 'password' => $adminPassword, 'location_id' => $adminLocation->id, 'is_active' => true],
        );
        $this->command?->info("Admin user ready ({$adminUsername} / {$adminPassword})");

        // Like the original seed, the department users share the admin password.
        foreach ([
            ['name' => 'Store Manager', 'username' => 'store_user', 'category' => 'STORE'],
            ['name' => 'Lead Pharmacist', 'username' => 'pharmacy_user', 'category' => 'PHARMACY'],
            ['name' => 'Lab Tech', 'username' => 'lab_user', 'category' => 'LAB'],
            ['name' => 'Ward Nurse', 'username' => 'ward_user', 'category' => 'WARD'],
        ] as $u) {
            User::updateOrCreate(
                ['username' => $u['username']],
                ['name' => $u['name'], 'password' => $adminPassword, 'location_id' => $locations[$u['category']]->id, 'is_active' => true],
            );
            $this->command?->info("User ready: {$u['username']} ({$u['category']})");
        }
    }
}
