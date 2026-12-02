<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\RetailBudgetRecord;
use App\Models\RetailBudgetParty;
use App\Models\RetailBudgetCash;
use App\Models\RetailBudgetCrew;
use App\Models\RetailBudgetSupply;
use App\Models\RetailBudgetDiary;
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
                'name' => 'Driftlane Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+25400000030',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@retail-budget.test'],
            [
                'name' => 'Amara Boateng Driftlane',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+254000000301',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@retail-budget.test'],
            [
                'name' => 'Chika Osei Driftlane',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+254000000302',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Driftlane',
            'legal_name' => 'Driftlane Retail Budget',
            'tagline' => 'Retail Budget in Nairobi',
            'brand_color' => '#1d4ed8',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Kenya',
            'city' => 'Nairobi',
            'currency' => 'KES',
            'address' => '130 Kenyatta Avenue, Nairobi, Kenya',
            'timezone' => 'Africa/Nairobi',
            'locale' => 'en_KE',
            'company_phone' => '+25400000030',
            'company_email' => 'hello@retail-budget.test',
            'whatsapp' => '25400000030',
            'service_area' => 'Nairobi, Kenya',
            'tax_name' => 'VAT',
            'tax_rate' => '16',
            'invoice_prefix' => 'DRIF-0030',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                RetailBudgetRecord::query()->updateOrCreate(
            ['budget_name' => 'Retail Budget record 1 · Amara Boateng · Driftlane'],
            [
                'budget_name' => 'Retail Budget record 1 · Amara Boateng · Driftlane',
                'period_label' => 'Nairobi Period 1',
                'planned_amt' => 610.00,
                'variance_amt' => 610.00,
                'owner_name' => 'Amara Boateng',
                'sequence_no' => 32
            ]
        );
        RetailBudgetRecord::query()->updateOrCreate(
            ['budget_name' => 'Retail Budget record 2 · Chika Osei · Driftlane'],
            [
                'budget_name' => 'Retail Budget record 2 · Chika Osei · Driftlane',
                'period_label' => 'Nairobi Period 2',
                'planned_amt' => 634.00,
                'variance_amt' => 634.00,
                'owner_name' => 'Chika Osei',
                'sequence_no' => 37
            ]
        );
        RetailBudgetRecord::query()->updateOrCreate(
            ['budget_name' => 'Retail Budget record 3 · Kwame Boateng · Driftlane'],
            [
                'budget_name' => 'Retail Budget record 3 · Kwame Boateng · Driftlane',
                'period_label' => 'Nairobi Period 3',
                'planned_amt' => 658.00,
                'variance_amt' => 658.00,
                'owner_name' => 'Kwame Boateng',
                'sequence_no' => 42
            ]
        );
        RetailBudgetRecord::query()->updateOrCreate(
            ['budget_name' => 'Retail Budget record 4 · Amina Osei · Driftlane'],
            [
                'budget_name' => 'Retail Budget record 4 · Amina Osei · Driftlane',
                'period_label' => 'Nairobi Period 4',
                'planned_amt' => 682.00,
                'variance_amt' => 682.00,
                'owner_name' => 'Amina Osei',
                'sequence_no' => 47
            ]
        );
        RetailBudgetParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Budget party 1 · Jelani Boateng · Driftlane'],
            [
                'shopper_name' => 'Retail Budget party 1 · Jelani Boateng · Driftlane',
                'loyalty_code' => 'Nairobi Loyalty code 1',
                'visit_count' => 32,
                'preferred_aisle' => 'Nairobi Preferred aisle 1',
                'contact_name' => 'Jelani Boateng',
                'money_amount' => 621.00
            ]
        );
        RetailBudgetParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Budget party 2 · Zuri Osei · Driftlane'],
            [
                'shopper_name' => 'Retail Budget party 2 · Zuri Osei · Driftlane',
                'loyalty_code' => 'Nairobi Loyalty code 2',
                'visit_count' => 37,
                'preferred_aisle' => 'Nairobi Preferred aisle 2',
                'contact_name' => 'Zuri Osei',
                'money_amount' => 645.00
            ]
        );
        RetailBudgetParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Budget party 3 · Kofi Boateng · Driftlane'],
            [
                'shopper_name' => 'Retail Budget party 3 · Kofi Boateng · Driftlane',
                'loyalty_code' => 'Nairobi Loyalty code 3',
                'visit_count' => 42,
                'preferred_aisle' => 'Nairobi Preferred aisle 3',
                'contact_name' => 'Kofi Boateng',
                'money_amount' => 669.00
            ]
        );
        RetailBudgetParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Budget party 4 · Ayo Osei · Driftlane'],
            [
                'shopper_name' => 'Retail Budget party 4 · Ayo Osei · Driftlane',
                'loyalty_code' => 'Nairobi Loyalty code 4',
                'visit_count' => 47,
                'preferred_aisle' => 'Nairobi Preferred aisle 4',
                'contact_name' => 'Ayo Osei',
                'money_amount' => 693.00
            ]
        );
        RetailBudgetCash::query()->updateOrCreate(
            ['money_title' => 'Retail Budget cash 1 · Imani Boateng · Driftlane'],
            [
                'money_title' => 'Retail Budget cash 1 · Imani Boateng · Driftlane',
                'payer_name' => 'Imani Boateng',
                'tax_amount' => 632.00,
                'money_state' => 'draft',
                'approved_flag' => true,
                'money_note' => 'Retail Budget cash 1 · Imani Boateng · Driftlane is a retail row for Driftlane in Nairobi, Kenya. The amount on this row is 632.00 KES. It belongs on the Money · Driftlane book and is not reused by another application.'
            ]
        );
        RetailBudgetCash::query()->updateOrCreate(
            ['money_title' => 'Retail Budget cash 2 · Thabo Osei · Driftlane'],
            [
                'money_title' => 'Retail Budget cash 2 · Thabo Osei · Driftlane',
                'payer_name' => 'Thabo Osei',
                'tax_amount' => 656.00,
                'money_state' => 'sent',
                'approved_flag' => false,
                'money_note' => 'Retail Budget cash 2 · Thabo Osei · Driftlane is a retail row for Driftlane in Nairobi, Kenya. The amount on this row is 656.00 KES. It belongs on the Money · Driftlane book and is not reused by another application.'
            ]
        );
        RetailBudgetCash::query()->updateOrCreate(
            ['money_title' => 'Retail Budget cash 3 · Nia Boateng · Driftlane'],
            [
                'money_title' => 'Retail Budget cash 3 · Nia Boateng · Driftlane',
                'payer_name' => 'Nia Boateng',
                'tax_amount' => 680.00,
                'money_state' => 'partial',
                'approved_flag' => true,
                'money_note' => 'Retail Budget cash 3 · Nia Boateng · Driftlane is a retail row for Driftlane in Nairobi, Kenya. The amount on this row is 680.00 KES. It belongs on the Money · Driftlane book and is not reused by another application.'
            ]
        );
        RetailBudgetCash::query()->updateOrCreate(
            ['money_title' => 'Retail Budget cash 4 · Sefu Osei · Driftlane'],
            [
                'money_title' => 'Retail Budget cash 4 · Sefu Osei · Driftlane',
                'payer_name' => 'Sefu Osei',
                'tax_amount' => 704.00,
                'money_state' => 'paid',
                'approved_flag' => false,
                'money_note' => 'Retail Budget cash 4 · Sefu Osei · Driftlane is a retail row for Driftlane in Nairobi, Kenya. The amount on this row is 704.00 KES. It belongs on the Money · Driftlane book and is not reused by another application.'
            ]
        );
        RetailBudgetCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Budget crew 1 · Amara Boateng Driftlane · Driftlane'],
            [
                'crew_name' => 'Retail Budget crew 1 · Amara Boateng Driftlane · Driftlane',
                'role_title' => 'Nairobi Role title 1',
                'active_crew' => true,
                'station_name' => 'Amara Boateng Driftlane',
                'overtime_ok' => true,
                'badge_code' => 'Nairobi Badge 1'
            ]
        );
        RetailBudgetCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Budget crew 2 · Chika Osei Driftlane · Driftlane'],
            [
                'crew_name' => 'Retail Budget crew 2 · Chika Osei Driftlane · Driftlane',
                'role_title' => 'Nairobi Role title 2',
                'active_crew' => false,
                'station_name' => 'Chika Osei Driftlane',
                'overtime_ok' => false,
                'badge_code' => 'Nairobi Badge 2'
            ]
        );
        RetailBudgetCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Budget crew 3 · Kwame Boateng Driftlane · Driftlane'],
            [
                'crew_name' => 'Retail Budget crew 3 · Kwame Boateng Driftlane · Driftlane',
                'role_title' => 'Nairobi Role title 3',
                'active_crew' => true,
                'station_name' => 'Kwame Boateng Driftlane',
                'overtime_ok' => true,
                'badge_code' => 'Nairobi Badge 3'
            ]
        );
        RetailBudgetCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Budget crew 4 · Amina Osei Driftlane · Driftlane'],
            [
                'crew_name' => 'Retail Budget crew 4 · Amina Osei Driftlane · Driftlane',
                'role_title' => 'Nairobi Role title 4',
                'active_crew' => false,
                'station_name' => 'Amina Osei Driftlane',
                'overtime_ok' => false,
                'badge_code' => 'Nairobi Badge 4'
            ]
        );
        RetailBudgetSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Budget supply 1 · Jelani Boateng Driftlane · Driftlane'],
            [
                'supplier_name' => 'Retail Budget supply 1 · Jelani Boateng Driftlane · Driftlane',
                'sku_code' => 'Nairobi Supplier SKU 1',
                'pack_qty' => 32,
                'last_cost' => 654.00,
                'next_delivery' => '2026-12-04',
                'supply_note' => 'Retail Budget supply 1 · Jelani Boateng Driftlane · Driftlane is a retail row for Driftlane in Nairobi, Kenya. The amount on this row is 654.00 KES. It belongs on the Suppliers · Retail Budget book and is not reused by another application.'
            ]
        );
        RetailBudgetSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Budget supply 2 · Zuri Osei Driftlane · Driftlane'],
            [
                'supplier_name' => 'Retail Budget supply 2 · Zuri Osei Driftlane · Driftlane',
                'sku_code' => 'Nairobi Supplier SKU 2',
                'pack_qty' => 37,
                'last_cost' => 678.00,
                'next_delivery' => '2026-12-05',
                'supply_note' => 'Retail Budget supply 2 · Zuri Osei Driftlane · Driftlane is a retail row for Driftlane in Nairobi, Kenya. The amount on this row is 678.00 KES. It belongs on the Suppliers · Retail Budget book and is not reused by another application.'
            ]
        );
        RetailBudgetSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Budget supply 3 · Kofi Boateng Driftlane · Driftlane'],
            [
                'supplier_name' => 'Retail Budget supply 3 · Kofi Boateng Driftlane · Driftlane',
                'sku_code' => 'Nairobi Supplier SKU 3',
                'pack_qty' => 42,
                'last_cost' => 702.00,
                'next_delivery' => '2026-12-06',
                'supply_note' => 'Retail Budget supply 3 · Kofi Boateng Driftlane · Driftlane is a retail row for Driftlane in Nairobi, Kenya. The amount on this row is 702.00 KES. It belongs on the Suppliers · Retail Budget book and is not reused by another application.'
            ]
        );
        RetailBudgetSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Budget supply 4 · Ayo Osei Driftlane · Driftlane'],
            [
                'supplier_name' => 'Retail Budget supply 4 · Ayo Osei Driftlane · Driftlane',
                'sku_code' => 'Nairobi Supplier SKU 4',
                'pack_qty' => 47,
                'last_cost' => 726.00,
                'next_delivery' => '2026-12-07',
                'supply_note' => 'Retail Budget supply 4 · Ayo Osei Driftlane · Driftlane is a retail row for Driftlane in Nairobi, Kenya. The amount on this row is 726.00 KES. It belongs on the Suppliers · Retail Budget book and is not reused by another application.'
            ]
        );
        RetailBudgetDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Budget diary 1 · Imani Boateng Driftlane · Driftlane'],
            [
                'entry_title' => 'Retail Budget diary 1 · Imani Boateng Driftlane · Driftlane',
                'happened_at' => '2026-12-04 08:15:00',
                'owner_name' => 'Imani Boateng Driftlane',
                'entry_body' => 'Retail Budget diary 1 · Imani Boateng Driftlane · Driftlane is a retail row for Driftlane in Nairobi, Kenya. The amount on this row is 665.00 KES. It belongs on the Diary · Driftlane book and is not reused by another application.',
                'witness_name' => 'Imani Boateng Driftlane',
                'next_step' => 'Nairobi Next step 1'
            ]
        );
        RetailBudgetDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Budget diary 2 · Thabo Osei Driftlane · Driftlane'],
            [
                'entry_title' => 'Retail Budget diary 2 · Thabo Osei Driftlane · Driftlane',
                'happened_at' => '2026-12-05 09:15:00',
                'owner_name' => 'Thabo Osei Driftlane',
                'entry_body' => 'Retail Budget diary 2 · Thabo Osei Driftlane · Driftlane is a retail row for Driftlane in Nairobi, Kenya. The amount on this row is 689.00 KES. It belongs on the Diary · Driftlane book and is not reused by another application.',
                'witness_name' => 'Thabo Osei Driftlane',
                'next_step' => 'Nairobi Next step 2'
            ]
        );
        RetailBudgetDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Budget diary 3 · Nia Boateng Driftlane · Driftlane'],
            [
                'entry_title' => 'Retail Budget diary 3 · Nia Boateng Driftlane · Driftlane',
                'happened_at' => '2026-12-06 10:15:00',
                'owner_name' => 'Nia Boateng Driftlane',
                'entry_body' => 'Retail Budget diary 3 · Nia Boateng Driftlane · Driftlane is a retail row for Driftlane in Nairobi, Kenya. The amount on this row is 713.00 KES. It belongs on the Diary · Driftlane book and is not reused by another application.',
                'witness_name' => 'Nia Boateng Driftlane',
                'next_step' => 'Nairobi Next step 3'
            ]
        );
        RetailBudgetDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Budget diary 4 · Sefu Osei Driftlane · Driftlane'],
            [
                'entry_title' => 'Retail Budget diary 4 · Sefu Osei Driftlane · Driftlane',
                'happened_at' => '2026-12-07 11:15:00',
                'owner_name' => 'Sefu Osei Driftlane',
                'entry_body' => 'Retail Budget diary 4 · Sefu Osei Driftlane · Driftlane is a retail row for Driftlane in Nairobi, Kenya. The amount on this row is 737.00 KES. It belongs on the Diary · Driftlane book and is not reused by another application.',
                'witness_name' => 'Sefu Osei Driftlane',
                'next_step' => 'Nairobi Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'retail-budget-open'],
            [
                'title' => 'How Driftlane opens Retail Budget',
                'excerpt' => 'Nairobi is where Driftlane put Retail Budget. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Driftlane in Nairobi runs Retail Budget from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'retail-budget-monday'],
            [
                'title' => 'Retail Budget Monday checklist',
                'category' => 'retail',
                'body' => 'Open Retail Budget, then Money · Driftlane, then Diary · Driftlane. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
