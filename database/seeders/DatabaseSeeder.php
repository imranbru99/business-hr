<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\BusinessHrRecord;
use App\Models\BusinessHrParty;
use App\Models\BusinessHrCash;
use App\Models\BusinessHrCrew;
use App\Models\BusinessHrSupply;
use App\Models\BusinessHrDiary;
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
                'name' => 'Swiftpoint Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+9400000925',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@business-hr.test'],
            [
                'name' => 'Amina Akter Swiftpoint',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+94000009251',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@business-hr.test'],
            [
                'name' => 'Yusuf Ali Swiftpoint',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+94000009252',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Swiftpoint',
            'legal_name' => 'Swiftpoint Business HR',
            'tagline' => 'Business HR in Colombo',
            'brand_color' => '#1e3a8a',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Sri Lanka',
            'city' => 'Colombo',
            'currency' => 'LKR',
            'address' => '1025 Galle Road, Colombo, Sri Lanka',
            'timezone' => 'Asia/Colombo',
            'locale' => 'en_LK',
            'company_phone' => '+9400000925',
            'company_email' => 'hello@business-hr.test',
            'whatsapp' => '9400000925',
            'service_area' => 'Colombo, Sri Lanka',
            'tax_name' => 'VAT',
            'tax_rate' => '18',
            'invoice_prefix' => 'SWIF-0925',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                BusinessHrRecord::query()->updateOrCreate(
            ['job_title' => 'Business HR record 1 · Amina Akter Swiftpoint · Swiftpoint'],
            [
                'job_title' => 'Business HR record 1 · Amina Akter Swiftpoint · Swiftpoint',
                'booked_for' => '2026-12-08 08:15:00',
                'charge_amt' => 3215.00,
                'quantity_count' => 27,
                'window_end' => '2026-12-08 08:15:00',
                'external_ref' => 'Colombo External reference 1'
            ]
        );
        BusinessHrRecord::query()->updateOrCreate(
            ['job_title' => 'Business HR record 2 · Yusuf Ali Swiftpoint · Swiftpoint'],
            [
                'job_title' => 'Business HR record 2 · Yusuf Ali Swiftpoint · Swiftpoint',
                'booked_for' => '2026-12-09 09:15:00',
                'charge_amt' => 3239.00,
                'quantity_count' => 32,
                'window_end' => '2026-12-09 09:15:00',
                'external_ref' => 'Colombo External reference 2'
            ]
        );
        BusinessHrRecord::query()->updateOrCreate(
            ['job_title' => 'Business HR record 3 · Noor Akter Swiftpoint · Swiftpoint'],
            [
                'job_title' => 'Business HR record 3 · Noor Akter Swiftpoint · Swiftpoint',
                'booked_for' => '2026-12-10 10:15:00',
                'charge_amt' => 3263.00,
                'quantity_count' => 37,
                'window_end' => '2026-12-10 10:15:00',
                'external_ref' => 'Colombo External reference 3'
            ]
        );
        BusinessHrRecord::query()->updateOrCreate(
            ['job_title' => 'Business HR record 4 · Farid Ali Swiftpoint · Swiftpoint'],
            [
                'job_title' => 'Business HR record 4 · Farid Ali Swiftpoint · Swiftpoint',
                'booked_for' => '2026-12-11 11:15:00',
                'charge_amt' => 3287.00,
                'quantity_count' => 42,
                'window_end' => '2026-12-11 11:15:00',
                'external_ref' => 'Colombo External reference 4'
            ]
        );
        BusinessHrParty::query()->updateOrCreate(
            ['account_name' => 'Business HR party 1 · Hana Akter Swiftpoint · Swiftpoint'],
            [
                'account_name' => 'Business HR party 1 · Hana Akter Swiftpoint · Swiftpoint',
                'phone_no' => 'Colombo Phone 1',
                'city_name' => 'Hana Akter Swiftpoint',
                'reference_code' => 'Colombo Reference 1',
                'owner_name' => 'Hana Akter Swiftpoint',
                'quantity_count' => 27
            ]
        );
        BusinessHrParty::query()->updateOrCreate(
            ['account_name' => 'Business HR party 2 · Imran Ali Swiftpoint · Swiftpoint'],
            [
                'account_name' => 'Business HR party 2 · Imran Ali Swiftpoint · Swiftpoint',
                'phone_no' => 'Colombo Phone 2',
                'city_name' => 'Imran Ali Swiftpoint',
                'reference_code' => 'Colombo Reference 2',
                'owner_name' => 'Imran Ali Swiftpoint',
                'quantity_count' => 32
            ]
        );
        BusinessHrParty::query()->updateOrCreate(
            ['account_name' => 'Business HR party 3 · Sadia Akter Swiftpoint · Swiftpoint'],
            [
                'account_name' => 'Business HR party 3 · Sadia Akter Swiftpoint · Swiftpoint',
                'phone_no' => 'Colombo Phone 3',
                'city_name' => 'Sadia Akter Swiftpoint',
                'reference_code' => 'Colombo Reference 3',
                'owner_name' => 'Sadia Akter Swiftpoint',
                'quantity_count' => 37
            ]
        );
        BusinessHrParty::query()->updateOrCreate(
            ['account_name' => 'Business HR party 4 · Rahim Ali Swiftpoint · Swiftpoint'],
            [
                'account_name' => 'Business HR party 4 · Rahim Ali Swiftpoint · Swiftpoint',
                'phone_no' => 'Colombo Phone 4',
                'city_name' => 'Rahim Ali Swiftpoint',
                'reference_code' => 'Colombo Reference 4',
                'owner_name' => 'Rahim Ali Swiftpoint',
                'quantity_count' => 42
            ]
        );
        BusinessHrCash::query()->updateOrCreate(
            ['reference_code' => 'Business HR cash 1 · Lamia Akter Swiftpoint · Swiftpoint'],
            [
                'reference_code' => 'Business HR cash 1 · Lamia Akter Swiftpoint · Swiftpoint',
                'chase_on' => '2026-12-08',
                'receipt_sent' => true,
                'late_fee' => 3237.00,
                'approved_flag' => true,
                'method_name' => 'cash'
            ]
        );
        BusinessHrCash::query()->updateOrCreate(
            ['reference_code' => 'Business HR cash 2 · Kabir Ali Swiftpoint · Swiftpoint'],
            [
                'reference_code' => 'Business HR cash 2 · Kabir Ali Swiftpoint · Swiftpoint',
                'chase_on' => '2026-12-09',
                'receipt_sent' => false,
                'late_fee' => 3261.00,
                'approved_flag' => false,
                'method_name' => 'card'
            ]
        );
        BusinessHrCash::query()->updateOrCreate(
            ['reference_code' => 'Business HR cash 3 · Nusrat Akter Swiftpoint · Swiftpoint'],
            [
                'reference_code' => 'Business HR cash 3 · Nusrat Akter Swiftpoint · Swiftpoint',
                'chase_on' => '2026-12-10',
                'receipt_sent' => true,
                'late_fee' => 3285.00,
                'approved_flag' => true,
                'method_name' => 'transfer'
            ]
        );
        BusinessHrCash::query()->updateOrCreate(
            ['reference_code' => 'Business HR cash 4 · Tariq Ali Swiftpoint · Swiftpoint'],
            [
                'reference_code' => 'Business HR cash 4 · Tariq Ali Swiftpoint · Swiftpoint',
                'chase_on' => '2026-12-11',
                'receipt_sent' => false,
                'late_fee' => 3309.00,
                'approved_flag' => false,
                'method_name' => 'credit'
            ]
        );
        BusinessHrCrew::query()->updateOrCreate(
            ['crew_name' => 'Business HR crew 1 · Amina Akter Swiftpoint · Swiftpoint'],
            [
                'crew_name' => 'Business HR crew 1 · Amina Akter Swiftpoint · Swiftpoint',
                'role_title' => 'Colombo Role title 1',
                'shift_name' => 'open',
                'phone_no' => 'Colombo Phone 1',
                'active_crew' => true,
                'station_name' => 'Amina Akter Swiftpoint'
            ]
        );
        BusinessHrCrew::query()->updateOrCreate(
            ['crew_name' => 'Business HR crew 2 · Yusuf Ali Swiftpoint · Swiftpoint'],
            [
                'crew_name' => 'Business HR crew 2 · Yusuf Ali Swiftpoint · Swiftpoint',
                'role_title' => 'Colombo Role title 2',
                'shift_name' => 'mid',
                'phone_no' => 'Colombo Phone 2',
                'active_crew' => false,
                'station_name' => 'Yusuf Ali Swiftpoint'
            ]
        );
        BusinessHrCrew::query()->updateOrCreate(
            ['crew_name' => 'Business HR crew 3 · Noor Akter Swiftpoint · Swiftpoint'],
            [
                'crew_name' => 'Business HR crew 3 · Noor Akter Swiftpoint · Swiftpoint',
                'role_title' => 'Colombo Role title 3',
                'shift_name' => 'close',
                'phone_no' => 'Colombo Phone 3',
                'active_crew' => true,
                'station_name' => 'Noor Akter Swiftpoint'
            ]
        );
        BusinessHrCrew::query()->updateOrCreate(
            ['crew_name' => 'Business HR crew 4 · Farid Ali Swiftpoint · Swiftpoint'],
            [
                'crew_name' => 'Business HR crew 4 · Farid Ali Swiftpoint · Swiftpoint',
                'role_title' => 'Colombo Role title 4',
                'shift_name' => 'night',
                'phone_no' => 'Colombo Phone 4',
                'active_crew' => false,
                'station_name' => 'Farid Ali Swiftpoint'
            ]
        );
        BusinessHrSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business HR supply 1 · Hana Akter Swiftpoint · Swiftpoint'],
            [
                'supplier_name' => 'Business HR supply 1 · Hana Akter Swiftpoint · Swiftpoint',
                'item_name' => 'Hana Akter Swiftpoint',
                'sku_code' => 'Colombo Supplier SKU 1',
                'preferred' => true,
                'contract_until' => '2026-12-08',
                'warehouse_name' => 'Hana Akter Swiftpoint'
            ]
        );
        BusinessHrSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business HR supply 2 · Imran Ali Swiftpoint · Swiftpoint'],
            [
                'supplier_name' => 'Business HR supply 2 · Imran Ali Swiftpoint · Swiftpoint',
                'item_name' => 'Imran Ali Swiftpoint',
                'sku_code' => 'Colombo Supplier SKU 2',
                'preferred' => false,
                'contract_until' => '2026-12-09',
                'warehouse_name' => 'Imran Ali Swiftpoint'
            ]
        );
        BusinessHrSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business HR supply 3 · Sadia Akter Swiftpoint · Swiftpoint'],
            [
                'supplier_name' => 'Business HR supply 3 · Sadia Akter Swiftpoint · Swiftpoint',
                'item_name' => 'Sadia Akter Swiftpoint',
                'sku_code' => 'Colombo Supplier SKU 3',
                'preferred' => true,
                'contract_until' => '2026-12-10',
                'warehouse_name' => 'Sadia Akter Swiftpoint'
            ]
        );
        BusinessHrSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business HR supply 4 · Rahim Ali Swiftpoint · Swiftpoint'],
            [
                'supplier_name' => 'Business HR supply 4 · Rahim Ali Swiftpoint · Swiftpoint',
                'item_name' => 'Rahim Ali Swiftpoint',
                'sku_code' => 'Colombo Supplier SKU 4',
                'preferred' => false,
                'contract_until' => '2026-12-11',
                'warehouse_name' => 'Rahim Ali Swiftpoint'
            ]
        );
        BusinessHrDiary::query()->updateOrCreate(
            ['entry_title' => 'Business HR diary 1 · Lamia Akter Swiftpoint · Swiftpoint'],
            [
                'entry_title' => 'Business HR diary 1 · Lamia Akter Swiftpoint · Swiftpoint',
                'happened_on' => '2026-12-08',
                'owner_name' => 'Lamia Akter Swiftpoint',
                'follow_up_on' => '2026-12-08',
                'closed_flag' => true,
                'public_flag' => true
            ]
        );
        BusinessHrDiary::query()->updateOrCreate(
            ['entry_title' => 'Business HR diary 2 · Kabir Ali Swiftpoint · Swiftpoint'],
            [
                'entry_title' => 'Business HR diary 2 · Kabir Ali Swiftpoint · Swiftpoint',
                'happened_on' => '2026-12-09',
                'owner_name' => 'Kabir Ali Swiftpoint',
                'follow_up_on' => '2026-12-09',
                'closed_flag' => false,
                'public_flag' => false
            ]
        );
        BusinessHrDiary::query()->updateOrCreate(
            ['entry_title' => 'Business HR diary 3 · Nusrat Akter Swiftpoint · Swiftpoint'],
            [
                'entry_title' => 'Business HR diary 3 · Nusrat Akter Swiftpoint · Swiftpoint',
                'happened_on' => '2026-12-10',
                'owner_name' => 'Nusrat Akter Swiftpoint',
                'follow_up_on' => '2026-12-10',
                'closed_flag' => true,
                'public_flag' => true
            ]
        );
        BusinessHrDiary::query()->updateOrCreate(
            ['entry_title' => 'Business HR diary 4 · Tariq Ali Swiftpoint · Swiftpoint'],
            [
                'entry_title' => 'Business HR diary 4 · Tariq Ali Swiftpoint · Swiftpoint',
                'happened_on' => '2026-12-11',
                'owner_name' => 'Tariq Ali Swiftpoint',
                'follow_up_on' => '2026-12-11',
                'closed_flag' => false,
                'public_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'business-hr-open'],
            [
                'title' => 'How Swiftpoint opens Business HR',
                'excerpt' => 'Open Swiftpoint when the desk in Colombo needs Business HR handled beside payroll, vendors, and the week\'s cash.',
                'body' => 'Swiftpoint in Colombo runs Business HR from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'business-hr-monday'],
            [
                'title' => 'Business HR Monday checklist',
                'category' => 'local business',
                'body' => 'Open Business HR, then Money · Swiftpoint, then Diary · Swiftpoint. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
