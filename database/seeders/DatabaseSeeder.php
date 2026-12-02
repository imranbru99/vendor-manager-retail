<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\VendorManagerRetailRecord;
use App\Models\VendorManagerRetailParty;
use App\Models\VendorManagerRetailCash;
use App\Models\VendorManagerRetailCrew;
use App\Models\VendorManagerRetailSupply;
use App\Models\VendorManagerRetailDiary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $owner = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Silverlane Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+4700000022',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@vendor-manager-retail.test'],
            [
                'name' => 'Elena Novak Silverlane',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+47000000221',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@vendor-manager-retail.test'],
            [
                'name' => 'Jonas Vogel Silverlane',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+47000000222',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Silverlane',
            'legal_name' => 'Silverlane Vendor Manager Retail',
            'tagline' => 'Vendor Manager Retail in Oslo',
            'brand_color' => '#0e7490',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Norway',
            'city' => 'Oslo',
            'currency' => 'NOK',
            'address' => '122 Karl Johans gate, Oslo, Norway',
            'timezone' => 'Europe/Oslo',
            'locale' => 'nb_NO',
            'company_phone' => '+4700000022',
            'company_email' => 'hello@vendor-manager-retail.test',
            'whatsapp' => '4700000022',
            'service_area' => 'Oslo, Norway',
            'tax_name' => 'MVA',
            'tax_rate' => '25',
            'invoice_prefix' => 'SILV-0022',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                VendorManagerRetailRecord::query()->updateOrCreate(
            ['counter_name' => 'Vendor Manager Retail record 1 · Elena Novak · Silverlane'],
            [
                'counter_name' => 'Vendor Manager Retail record 1 · Elena Novak · Silverlane',
                'sku_code' => 'Oslo SKU 1',
                'aisle_code' => 'Oslo Aisle 1',
                'shelf_price' => 458.00,
                'reference_code' => 'Oslo Reference 1',
                'sequence_no' => 24
            ]
        );
        VendorManagerRetailRecord::query()->updateOrCreate(
            ['counter_name' => 'Vendor Manager Retail record 2 · Jonas Vogel · Silverlane'],
            [
                'counter_name' => 'Vendor Manager Retail record 2 · Jonas Vogel · Silverlane',
                'sku_code' => 'Oslo SKU 2',
                'aisle_code' => 'Oslo Aisle 2',
                'shelf_price' => 482.00,
                'reference_code' => 'Oslo Reference 2',
                'sequence_no' => 29
            ]
        );
        VendorManagerRetailRecord::query()->updateOrCreate(
            ['counter_name' => 'Vendor Manager Retail record 3 · Ines Novak · Silverlane'],
            [
                'counter_name' => 'Vendor Manager Retail record 3 · Ines Novak · Silverlane',
                'sku_code' => 'Oslo SKU 3',
                'aisle_code' => 'Oslo Aisle 3',
                'shelf_price' => 506.00,
                'reference_code' => 'Oslo Reference 3',
                'sequence_no' => 34
            ]
        );
        VendorManagerRetailRecord::query()->updateOrCreate(
            ['counter_name' => 'Vendor Manager Retail record 4 · Hugo Vogel · Silverlane'],
            [
                'counter_name' => 'Vendor Manager Retail record 4 · Hugo Vogel · Silverlane',
                'sku_code' => 'Oslo SKU 4',
                'aisle_code' => 'Oslo Aisle 4',
                'shelf_price' => 530.00,
                'reference_code' => 'Oslo Reference 4',
                'sequence_no' => 39
            ]
        );
        VendorManagerRetailParty::query()->updateOrCreate(
            ['shopper_name' => 'Vendor Manager Retail party 1 · Greta Novak · Silverlane'],
            [
                'shopper_name' => 'Vendor Manager Retail party 1 · Greta Novak · Silverlane',
                'loyalty_code' => 'Oslo Loyalty code 1',
                'visit_count' => 24,
                'lifetime_spend' => 469.00,
                'external_ref' => 'Oslo External reference 1',
                'source_name' => 'Greta Novak'
            ]
        );
        VendorManagerRetailParty::query()->updateOrCreate(
            ['shopper_name' => 'Vendor Manager Retail party 2 · Luca Vogel · Silverlane'],
            [
                'shopper_name' => 'Vendor Manager Retail party 2 · Luca Vogel · Silverlane',
                'loyalty_code' => 'Oslo Loyalty code 2',
                'visit_count' => 29,
                'lifetime_spend' => 493.00,
                'external_ref' => 'Oslo External reference 2',
                'source_name' => 'Luca Vogel'
            ]
        );
        VendorManagerRetailParty::query()->updateOrCreate(
            ['shopper_name' => 'Vendor Manager Retail party 3 · Freya Novak · Silverlane'],
            [
                'shopper_name' => 'Vendor Manager Retail party 3 · Freya Novak · Silverlane',
                'loyalty_code' => 'Oslo Loyalty code 3',
                'visit_count' => 34,
                'lifetime_spend' => 517.00,
                'external_ref' => 'Oslo External reference 3',
                'source_name' => 'Freya Novak'
            ]
        );
        VendorManagerRetailParty::query()->updateOrCreate(
            ['shopper_name' => 'Vendor Manager Retail party 4 · Mateo Vogel · Silverlane'],
            [
                'shopper_name' => 'Vendor Manager Retail party 4 · Mateo Vogel · Silverlane',
                'loyalty_code' => 'Oslo Loyalty code 4',
                'visit_count' => 39,
                'lifetime_spend' => 541.00,
                'external_ref' => 'Oslo External reference 4',
                'source_name' => 'Mateo Vogel'
            ]
        );
        VendorManagerRetailCash::query()->updateOrCreate(
            ['money_title' => 'Vendor Manager Retail cash 1 · Clara Novak · Silverlane'],
            [
                'money_title' => 'Vendor Manager Retail cash 1 · Clara Novak · Silverlane',
                'payer_name' => 'Clara Novak',
                'net_amount' => 480.00,
                'money_state' => 'draft',
                'reference_code' => 'Oslo Reference 1',
                'approved_flag' => true
            ]
        );
        VendorManagerRetailCash::query()->updateOrCreate(
            ['money_title' => 'Vendor Manager Retail cash 2 · Soren Vogel · Silverlane'],
            [
                'money_title' => 'Vendor Manager Retail cash 2 · Soren Vogel · Silverlane',
                'payer_name' => 'Soren Vogel',
                'net_amount' => 504.00,
                'money_state' => 'sent',
                'reference_code' => 'Oslo Reference 2',
                'approved_flag' => false
            ]
        );
        VendorManagerRetailCash::query()->updateOrCreate(
            ['money_title' => 'Vendor Manager Retail cash 3 · Petra Novak · Silverlane'],
            [
                'money_title' => 'Vendor Manager Retail cash 3 · Petra Novak · Silverlane',
                'payer_name' => 'Petra Novak',
                'net_amount' => 528.00,
                'money_state' => 'partial',
                'reference_code' => 'Oslo Reference 3',
                'approved_flag' => true
            ]
        );
        VendorManagerRetailCash::query()->updateOrCreate(
            ['money_title' => 'Vendor Manager Retail cash 4 · Nolan Vogel · Silverlane'],
            [
                'money_title' => 'Vendor Manager Retail cash 4 · Nolan Vogel · Silverlane',
                'payer_name' => 'Nolan Vogel',
                'net_amount' => 552.00,
                'money_state' => 'paid',
                'reference_code' => 'Oslo Reference 4',
                'approved_flag' => false
            ]
        );
        VendorManagerRetailCrew::query()->updateOrCreate(
            ['crew_name' => 'Vendor Manager Retail crew 1 · Elena Novak Silverlane · Silverlane'],
            [
                'crew_name' => 'Vendor Manager Retail crew 1 · Elena Novak Silverlane · Silverlane',
                'role_title' => 'Oslo Role title 1',
                'hired_on' => '2026-12-23',
                'station_name' => 'Elena Novak Silverlane',
                'badge_code' => 'Oslo Badge 1',
                'crew_note' => 'Vendor Manager Retail crew 1 · Elena Novak Silverlane · Silverlane is a retail row for Silverlane in Oslo, Norway. The amount on this row is 491.00 NOK. It belongs on the Crew · Oslo book and is not reused by another application.'
            ]
        );
        VendorManagerRetailCrew::query()->updateOrCreate(
            ['crew_name' => 'Vendor Manager Retail crew 2 · Jonas Vogel Silverlane · Silverlane'],
            [
                'crew_name' => 'Vendor Manager Retail crew 2 · Jonas Vogel Silverlane · Silverlane',
                'role_title' => 'Oslo Role title 2',
                'hired_on' => '2026-12-24',
                'station_name' => 'Jonas Vogel Silverlane',
                'badge_code' => 'Oslo Badge 2',
                'crew_note' => 'Vendor Manager Retail crew 2 · Jonas Vogel Silverlane · Silverlane is a retail row for Silverlane in Oslo, Norway. The amount on this row is 515.00 NOK. It belongs on the Crew · Oslo book and is not reused by another application.'
            ]
        );
        VendorManagerRetailCrew::query()->updateOrCreate(
            ['crew_name' => 'Vendor Manager Retail crew 3 · Ines Novak Silverlane · Silverlane'],
            [
                'crew_name' => 'Vendor Manager Retail crew 3 · Ines Novak Silverlane · Silverlane',
                'role_title' => 'Oslo Role title 3',
                'hired_on' => '2026-12-25',
                'station_name' => 'Ines Novak Silverlane',
                'badge_code' => 'Oslo Badge 3',
                'crew_note' => 'Vendor Manager Retail crew 3 · Ines Novak Silverlane · Silverlane is a retail row for Silverlane in Oslo, Norway. The amount on this row is 539.00 NOK. It belongs on the Crew · Oslo book and is not reused by another application.'
            ]
        );
        VendorManagerRetailCrew::query()->updateOrCreate(
            ['crew_name' => 'Vendor Manager Retail crew 4 · Hugo Vogel Silverlane · Silverlane'],
            [
                'crew_name' => 'Vendor Manager Retail crew 4 · Hugo Vogel Silverlane · Silverlane',
                'role_title' => 'Oslo Role title 4',
                'hired_on' => '2026-12-26',
                'station_name' => 'Hugo Vogel Silverlane',
                'badge_code' => 'Oslo Badge 4',
                'crew_note' => 'Vendor Manager Retail crew 4 · Hugo Vogel Silverlane · Silverlane is a retail row for Silverlane in Oslo, Norway. The amount on this row is 563.00 NOK. It belongs on the Crew · Oslo book and is not reused by another application.'
            ]
        );
        VendorManagerRetailSupply::query()->updateOrCreate(
            ['supplier_name' => 'Vendor Manager Retail supply 1 · Greta Novak Silverlane · Silverlane'],
            [
                'supplier_name' => 'Vendor Manager Retail supply 1 · Greta Novak Silverlane · Silverlane',
                'item_name' => 'Greta Novak Silverlane',
                'preferred' => true,
                'contact_name' => 'Greta Novak Silverlane',
                'contract_until' => '2026-12-23',
                'quality_ok' => true
            ]
        );
        VendorManagerRetailSupply::query()->updateOrCreate(
            ['supplier_name' => 'Vendor Manager Retail supply 2 · Luca Vogel Silverlane · Silverlane'],
            [
                'supplier_name' => 'Vendor Manager Retail supply 2 · Luca Vogel Silverlane · Silverlane',
                'item_name' => 'Luca Vogel Silverlane',
                'preferred' => false,
                'contact_name' => 'Luca Vogel Silverlane',
                'contract_until' => '2026-12-24',
                'quality_ok' => false
            ]
        );
        VendorManagerRetailSupply::query()->updateOrCreate(
            ['supplier_name' => 'Vendor Manager Retail supply 3 · Freya Novak Silverlane · Silverlane'],
            [
                'supplier_name' => 'Vendor Manager Retail supply 3 · Freya Novak Silverlane · Silverlane',
                'item_name' => 'Freya Novak Silverlane',
                'preferred' => true,
                'contact_name' => 'Freya Novak Silverlane',
                'contract_until' => '2026-12-25',
                'quality_ok' => true
            ]
        );
        VendorManagerRetailSupply::query()->updateOrCreate(
            ['supplier_name' => 'Vendor Manager Retail supply 4 · Mateo Vogel Silverlane · Silverlane'],
            [
                'supplier_name' => 'Vendor Manager Retail supply 4 · Mateo Vogel Silverlane · Silverlane',
                'item_name' => 'Mateo Vogel Silverlane',
                'preferred' => false,
                'contact_name' => 'Mateo Vogel Silverlane',
                'contract_until' => '2026-12-26',
                'quality_ok' => false
            ]
        );
        VendorManagerRetailDiary::query()->updateOrCreate(
            ['entry_title' => 'Vendor Manager Retail diary 1 · Clara Novak Silverlane · Silverlane'],
            [
                'entry_title' => 'Vendor Manager Retail diary 1 · Clara Novak Silverlane · Silverlane',
                'happened_at' => '2026-12-23 08:15:00',
                'owner_name' => 'Clara Novak Silverlane',
                'location_name' => 'Clara Novak Silverlane',
                'closed_flag' => true,
                'severity' => 'info'
            ]
        );
        VendorManagerRetailDiary::query()->updateOrCreate(
            ['entry_title' => 'Vendor Manager Retail diary 2 · Soren Vogel Silverlane · Silverlane'],
            [
                'entry_title' => 'Vendor Manager Retail diary 2 · Soren Vogel Silverlane · Silverlane',
                'happened_at' => '2026-12-24 09:15:00',
                'owner_name' => 'Soren Vogel Silverlane',
                'location_name' => 'Soren Vogel Silverlane',
                'closed_flag' => false,
                'severity' => 'watch'
            ]
        );
        VendorManagerRetailDiary::query()->updateOrCreate(
            ['entry_title' => 'Vendor Manager Retail diary 3 · Petra Novak Silverlane · Silverlane'],
            [
                'entry_title' => 'Vendor Manager Retail diary 3 · Petra Novak Silverlane · Silverlane',
                'happened_at' => '2026-12-25 10:15:00',
                'owner_name' => 'Petra Novak Silverlane',
                'location_name' => 'Petra Novak Silverlane',
                'closed_flag' => true,
                'severity' => 'act'
            ]
        );
        VendorManagerRetailDiary::query()->updateOrCreate(
            ['entry_title' => 'Vendor Manager Retail diary 4 · Nolan Vogel Silverlane · Silverlane'],
            [
                'entry_title' => 'Vendor Manager Retail diary 4 · Nolan Vogel Silverlane · Silverlane',
                'happened_at' => '2026-12-26 11:15:00',
                'owner_name' => 'Nolan Vogel Silverlane',
                'location_name' => 'Nolan Vogel Silverlane',
                'closed_flag' => false,
                'severity' => 'stop'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'vendor-manager-retail-open'],
            [
                'title' => 'How Silverlane opens Vendor Manager Retail',
                'excerpt' => 'Oslo is where Silverlane put Vendor Manager Retail. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Silverlane in Oslo runs Vendor Manager Retail from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'vendor-manager-retail-monday'],
            [
                'title' => 'Vendor Manager Retail Monday checklist',
                'category' => 'retail',
                'body' => 'Open Vendor Manager Retail, then Money · Silverlane, then Diary · Silverlane. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
