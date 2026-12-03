<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ManufacturingSurveyRecord;
use App\Models\ManufacturingSurveyParty;
use App\Models\ManufacturingSurveyCash;
use App\Models\ManufacturingSurveyCrew;
use App\Models\ManufacturingSurveySupply;
use App\Models\ManufacturingSurveyDiary;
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
                'name' => 'Boldforge Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+23300000216',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@manufacturing-survey.test'],
            [
                'name' => 'Amara Mwangi Boldforge',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+233000002161',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@manufacturing-survey.test'],
            [
                'name' => 'Chika Okeke Boldforge',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+233000002162',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Boldforge',
            'legal_name' => 'Boldforge Manufacturing Survey',
            'tagline' => 'Manufacturing Survey in Accra',
            'brand_color' => '#3f6212',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Ghana',
            'city' => 'Accra',
            'currency' => 'GHS',
            'address' => '316 Oxford Street, Accra, Ghana',
            'timezone' => 'Africa/Accra',
            'locale' => 'en_GH',
            'company_phone' => '+23300000216',
            'company_email' => 'hello@manufacturing-survey.test',
            'whatsapp' => '23300000216',
            'service_area' => 'Accra, Ghana',
            'tax_name' => 'VAT',
            'tax_rate' => '15',
            'invoice_prefix' => 'BOLD-0216',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ManufacturingSurveyRecord::query()->updateOrCreate(
            ['work_order_no' => 'Manufacturing Survey record 1 · Amara Mwangi Boldforge · Boldforge'],
            [
                'work_order_no' => 'Manufacturing Survey record 1 · Amara Mwangi Boldforge · Boldforge',
                'batch_code' => 'Accra Batch 1',
                'qty_good' => 38,
                'due_on' => '2026-12-01',
                'priority_band' => 'low',
                'condition_note' => 'Manufacturing Survey record 1 · Amara Mwangi Boldforge · Boldforge is a manufacturing row for Boldforge in Accra, Ghana. The amount on this row is 4144.00 GHS. It belongs on the Manufacturing Survey book and is not reused by another application.'
            ]
        );
        ManufacturingSurveyRecord::query()->updateOrCreate(
            ['work_order_no' => 'Manufacturing Survey record 2 · Chika Okeke Boldforge · Boldforge'],
            [
                'work_order_no' => 'Manufacturing Survey record 2 · Chika Okeke Boldforge · Boldforge',
                'batch_code' => 'Accra Batch 2',
                'qty_good' => 43,
                'due_on' => '2026-12-02',
                'priority_band' => 'normal',
                'condition_note' => 'Manufacturing Survey record 2 · Chika Okeke Boldforge · Boldforge is a manufacturing row for Boldforge in Accra, Ghana. The amount on this row is 4168.00 GHS. It belongs on the Manufacturing Survey book and is not reused by another application.'
            ]
        );
        ManufacturingSurveyRecord::query()->updateOrCreate(
            ['work_order_no' => 'Manufacturing Survey record 3 · Kwame Mwangi Boldforge · Boldforge'],
            [
                'work_order_no' => 'Manufacturing Survey record 3 · Kwame Mwangi Boldforge · Boldforge',
                'batch_code' => 'Accra Batch 3',
                'qty_good' => 48,
                'due_on' => '2026-12-03',
                'priority_band' => 'high',
                'condition_note' => 'Manufacturing Survey record 3 · Kwame Mwangi Boldforge · Boldforge is a manufacturing row for Boldforge in Accra, Ghana. The amount on this row is 4192.00 GHS. It belongs on the Manufacturing Survey book and is not reused by another application.'
            ]
        );
        ManufacturingSurveyRecord::query()->updateOrCreate(
            ['work_order_no' => 'Manufacturing Survey record 4 · Amina Okeke Boldforge · Boldforge'],
            [
                'work_order_no' => 'Manufacturing Survey record 4 · Amina Okeke Boldforge · Boldforge',
                'batch_code' => 'Accra Batch 4',
                'qty_good' => 53,
                'due_on' => '2026-12-04',
                'priority_band' => 'urgent',
                'condition_note' => 'Manufacturing Survey record 4 · Amina Okeke Boldforge · Boldforge is a manufacturing row for Boldforge in Accra, Ghana. The amount on this row is 4216.00 GHS. It belongs on the Manufacturing Survey book and is not reused by another application.'
            ]
        );
        ManufacturingSurveyParty::query()->updateOrCreate(
            ['account_name' => 'Manufacturing Survey party 1 · Jelani Mwangi Boldforge · Boldforge'],
            [
                'account_name' => 'Manufacturing Survey party 1 · Jelani Mwangi Boldforge · Boldforge',
                'contact_name' => 'Jelani Mwangi Boldforge',
                'city_name' => 'Jelani Mwangi Boldforge',
                'priority_band' => 'low',
                'location_name' => 'Jelani Mwangi Boldforge',
                'external_ref' => 'Accra External reference 1'
            ]
        );
        ManufacturingSurveyParty::query()->updateOrCreate(
            ['account_name' => 'Manufacturing Survey party 2 · Zuri Okeke Boldforge · Boldforge'],
            [
                'account_name' => 'Manufacturing Survey party 2 · Zuri Okeke Boldforge · Boldforge',
                'contact_name' => 'Zuri Okeke Boldforge',
                'city_name' => 'Zuri Okeke Boldforge',
                'priority_band' => 'normal',
                'location_name' => 'Zuri Okeke Boldforge',
                'external_ref' => 'Accra External reference 2'
            ]
        );
        ManufacturingSurveyParty::query()->updateOrCreate(
            ['account_name' => 'Manufacturing Survey party 3 · Kofi Mwangi Boldforge · Boldforge'],
            [
                'account_name' => 'Manufacturing Survey party 3 · Kofi Mwangi Boldforge · Boldforge',
                'contact_name' => 'Kofi Mwangi Boldforge',
                'city_name' => 'Kofi Mwangi Boldforge',
                'priority_band' => 'high',
                'location_name' => 'Kofi Mwangi Boldforge',
                'external_ref' => 'Accra External reference 3'
            ]
        );
        ManufacturingSurveyParty::query()->updateOrCreate(
            ['account_name' => 'Manufacturing Survey party 4 · Ayo Okeke Boldforge · Boldforge'],
            [
                'account_name' => 'Manufacturing Survey party 4 · Ayo Okeke Boldforge · Boldforge',
                'contact_name' => 'Ayo Okeke Boldforge',
                'city_name' => 'Ayo Okeke Boldforge',
                'priority_band' => 'urgent',
                'location_name' => 'Ayo Okeke Boldforge',
                'external_ref' => 'Accra External reference 4'
            ]
        );
        ManufacturingSurveyCash::query()->updateOrCreate(
            ['payer_name' => 'Manufacturing Survey cash 1 · Imani Mwangi Boldforge · Boldforge'],
            [
                'payer_name' => 'Manufacturing Survey cash 1 · Imani Mwangi Boldforge · Boldforge',
                'due_on' => '2026-12-01',
                'tax_amount' => 4166.00,
                'paid_amount' => 4166.00,
                'late_fee' => 4166.00,
                'money_note' => 'Manufacturing Survey cash 1 · Imani Mwangi Boldforge · Boldforge is a manufacturing row for Boldforge in Accra, Ghana. The amount on this row is 4166.00 GHS. It belongs on the Money · Boldforge book and is not reused by another application.'
            ]
        );
        ManufacturingSurveyCash::query()->updateOrCreate(
            ['payer_name' => 'Manufacturing Survey cash 2 · Thabo Okeke Boldforge · Boldforge'],
            [
                'payer_name' => 'Manufacturing Survey cash 2 · Thabo Okeke Boldforge · Boldforge',
                'due_on' => '2026-12-02',
                'tax_amount' => 4190.00,
                'paid_amount' => 4190.00,
                'late_fee' => 4190.00,
                'money_note' => 'Manufacturing Survey cash 2 · Thabo Okeke Boldforge · Boldforge is a manufacturing row for Boldforge in Accra, Ghana. The amount on this row is 4190.00 GHS. It belongs on the Money · Boldforge book and is not reused by another application.'
            ]
        );
        ManufacturingSurveyCash::query()->updateOrCreate(
            ['payer_name' => 'Manufacturing Survey cash 3 · Nia Mwangi Boldforge · Boldforge'],
            [
                'payer_name' => 'Manufacturing Survey cash 3 · Nia Mwangi Boldforge · Boldforge',
                'due_on' => '2026-12-03',
                'tax_amount' => 4214.00,
                'paid_amount' => 4214.00,
                'late_fee' => 4214.00,
                'money_note' => 'Manufacturing Survey cash 3 · Nia Mwangi Boldforge · Boldforge is a manufacturing row for Boldforge in Accra, Ghana. The amount on this row is 4214.00 GHS. It belongs on the Money · Boldforge book and is not reused by another application.'
            ]
        );
        ManufacturingSurveyCash::query()->updateOrCreate(
            ['payer_name' => 'Manufacturing Survey cash 4 · Sefu Okeke Boldforge · Boldforge'],
            [
                'payer_name' => 'Manufacturing Survey cash 4 · Sefu Okeke Boldforge · Boldforge',
                'due_on' => '2026-12-04',
                'tax_amount' => 4238.00,
                'paid_amount' => 4238.00,
                'late_fee' => 4238.00,
                'money_note' => 'Manufacturing Survey cash 4 · Sefu Okeke Boldforge · Boldforge is a manufacturing row for Boldforge in Accra, Ghana. The amount on this row is 4238.00 GHS. It belongs on the Money · Boldforge book and is not reused by another application.'
            ]
        );
        ManufacturingSurveyCrew::query()->updateOrCreate(
            ['role_title' => 'Manufacturing Survey crew 1 · Amara Mwangi Boldforge · Boldforge'],
            [
                'role_title' => 'Manufacturing Survey crew 1 · Amara Mwangi Boldforge · Boldforge',
                'hourly_rate' => 4177.00,
                'hours_week' => 38,
                'station_name' => 'Amara Mwangi Boldforge',
                'badge_code' => 'Accra Badge 1',
                'language_name' => 'Amara Mwangi Boldforge'
            ]
        );
        ManufacturingSurveyCrew::query()->updateOrCreate(
            ['role_title' => 'Manufacturing Survey crew 2 · Chika Okeke Boldforge · Boldforge'],
            [
                'role_title' => 'Manufacturing Survey crew 2 · Chika Okeke Boldforge · Boldforge',
                'hourly_rate' => 4201.00,
                'hours_week' => 43,
                'station_name' => 'Chika Okeke Boldforge',
                'badge_code' => 'Accra Badge 2',
                'language_name' => 'Chika Okeke Boldforge'
            ]
        );
        ManufacturingSurveyCrew::query()->updateOrCreate(
            ['role_title' => 'Manufacturing Survey crew 3 · Kwame Mwangi Boldforge · Boldforge'],
            [
                'role_title' => 'Manufacturing Survey crew 3 · Kwame Mwangi Boldforge · Boldforge',
                'hourly_rate' => 4225.00,
                'hours_week' => 48,
                'station_name' => 'Kwame Mwangi Boldforge',
                'badge_code' => 'Accra Badge 3',
                'language_name' => 'Kwame Mwangi Boldforge'
            ]
        );
        ManufacturingSurveyCrew::query()->updateOrCreate(
            ['role_title' => 'Manufacturing Survey crew 4 · Amina Okeke Boldforge · Boldforge'],
            [
                'role_title' => 'Manufacturing Survey crew 4 · Amina Okeke Boldforge · Boldforge',
                'hourly_rate' => 4249.00,
                'hours_week' => 53,
                'station_name' => 'Amina Okeke Boldforge',
                'badge_code' => 'Accra Badge 4',
                'language_name' => 'Amina Okeke Boldforge'
            ]
        );
        ManufacturingSurveySupply::query()->updateOrCreate(
            ['item_name' => 'Manufacturing Survey supply 1 · Jelani Mwangi Boldforge · Boldforge'],
            [
                'item_name' => 'Manufacturing Survey supply 1 · Jelani Mwangi Boldforge · Boldforge',
                'pack_qty' => 38,
                'min_order' => 38,
                'contract_until' => '2026-12-01',
                'quality_ok' => true,
                'supply_note' => 'Manufacturing Survey supply 1 · Jelani Mwangi Boldforge · Boldforge is a manufacturing row for Boldforge in Accra, Ghana. The amount on this row is 4188.00 GHS. It belongs on the Suppliers · Manufacturing Survey book and is not reused by another application.'
            ]
        );
        ManufacturingSurveySupply::query()->updateOrCreate(
            ['item_name' => 'Manufacturing Survey supply 2 · Zuri Okeke Boldforge · Boldforge'],
            [
                'item_name' => 'Manufacturing Survey supply 2 · Zuri Okeke Boldforge · Boldforge',
                'pack_qty' => 43,
                'min_order' => 43,
                'contract_until' => '2026-12-02',
                'quality_ok' => false,
                'supply_note' => 'Manufacturing Survey supply 2 · Zuri Okeke Boldforge · Boldforge is a manufacturing row for Boldforge in Accra, Ghana. The amount on this row is 4212.00 GHS. It belongs on the Suppliers · Manufacturing Survey book and is not reused by another application.'
            ]
        );
        ManufacturingSurveySupply::query()->updateOrCreate(
            ['item_name' => 'Manufacturing Survey supply 3 · Kofi Mwangi Boldforge · Boldforge'],
            [
                'item_name' => 'Manufacturing Survey supply 3 · Kofi Mwangi Boldforge · Boldforge',
                'pack_qty' => 48,
                'min_order' => 48,
                'contract_until' => '2026-12-03',
                'quality_ok' => true,
                'supply_note' => 'Manufacturing Survey supply 3 · Kofi Mwangi Boldforge · Boldforge is a manufacturing row for Boldforge in Accra, Ghana. The amount on this row is 4236.00 GHS. It belongs on the Suppliers · Manufacturing Survey book and is not reused by another application.'
            ]
        );
        ManufacturingSurveySupply::query()->updateOrCreate(
            ['item_name' => 'Manufacturing Survey supply 4 · Ayo Okeke Boldforge · Boldforge'],
            [
                'item_name' => 'Manufacturing Survey supply 4 · Ayo Okeke Boldforge · Boldforge',
                'pack_qty' => 53,
                'min_order' => 53,
                'contract_until' => '2026-12-04',
                'quality_ok' => false,
                'supply_note' => 'Manufacturing Survey supply 4 · Ayo Okeke Boldforge · Boldforge is a manufacturing row for Boldforge in Accra, Ghana. The amount on this row is 4260.00 GHS. It belongs on the Suppliers · Manufacturing Survey book and is not reused by another application.'
            ]
        );
        ManufacturingSurveyDiary::query()->updateOrCreate(
            ['location_name' => 'Manufacturing Survey diary 1 · Imani Mwangi Boldforge · Boldforge'],
            [
                'location_name' => 'Manufacturing Survey diary 1 · Imani Mwangi Boldforge · Boldforge',
                'follow_up_on' => '2026-12-01',
                'witness_name' => 'Imani Mwangi Boldforge',
                'public_flag' => true,
                'next_step' => 'Accra Next step 1',
                'happened_on' => '2026-12-01'
            ]
        );
        ManufacturingSurveyDiary::query()->updateOrCreate(
            ['location_name' => 'Manufacturing Survey diary 2 · Thabo Okeke Boldforge · Boldforge'],
            [
                'location_name' => 'Manufacturing Survey diary 2 · Thabo Okeke Boldforge · Boldforge',
                'follow_up_on' => '2026-12-02',
                'witness_name' => 'Thabo Okeke Boldforge',
                'public_flag' => false,
                'next_step' => 'Accra Next step 2',
                'happened_on' => '2026-12-02'
            ]
        );
        ManufacturingSurveyDiary::query()->updateOrCreate(
            ['location_name' => 'Manufacturing Survey diary 3 · Nia Mwangi Boldforge · Boldforge'],
            [
                'location_name' => 'Manufacturing Survey diary 3 · Nia Mwangi Boldforge · Boldforge',
                'follow_up_on' => '2026-12-03',
                'witness_name' => 'Nia Mwangi Boldforge',
                'public_flag' => true,
                'next_step' => 'Accra Next step 3',
                'happened_on' => '2026-12-03'
            ]
        );
        ManufacturingSurveyDiary::query()->updateOrCreate(
            ['location_name' => 'Manufacturing Survey diary 4 · Sefu Okeke Boldforge · Boldforge'],
            [
                'location_name' => 'Manufacturing Survey diary 4 · Sefu Okeke Boldforge · Boldforge',
                'follow_up_on' => '2026-12-04',
                'witness_name' => 'Sefu Okeke Boldforge',
                'public_flag' => false,
                'next_step' => 'Accra Next step 4',
                'happened_on' => '2026-12-04'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'manufacturing-survey-open'],
            [
                'title' => 'How Boldforge opens Manufacturing Survey',
                'excerpt' => 'Boldforge in Accra: For manufacturing in Accra, Boldforge uses Manufacturing Survey instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Boldforge in Accra runs Manufacturing Survey from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'manufacturing-survey-monday'],
            [
                'title' => 'Manufacturing Survey Monday checklist',
                'category' => 'manufacturing',
                'body' => 'Open Manufacturing Survey, then Money · Boldforge, then Diary · Boldforge. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
