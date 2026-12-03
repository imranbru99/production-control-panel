<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ProductionControlPanelRecord;
use App\Models\ProductionControlPanelParty;
use App\Models\ProductionControlPanelCash;
use App\Models\ProductionControlPanelCrew;
use App\Models\ProductionControlPanelSupply;
use App\Models\ProductionControlPanelDiary;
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
                'name' => 'Northforge Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+3400000201',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@production-control-panel.test'],
            [
                'name' => 'Elena Berg Northforge',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+34000002011',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@production-control-panel.test'],
            [
                'name' => 'Jonas Rossi Northforge',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+34000002012',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Northforge',
            'legal_name' => 'Northforge Production Control Panel',
            'tagline' => 'Production Control Panel in Madrid',
            'brand_color' => '#6d28d9',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Spain',
            'city' => 'Madrid',
            'currency' => 'EUR',
            'address' => '301 Calle Alcala, Madrid, Spain',
            'timezone' => 'Europe/Madrid',
            'locale' => 'es_ES',
            'company_phone' => '+3400000201',
            'company_email' => 'hello@production-control-panel.test',
            'whatsapp' => '3400000201',
            'service_area' => 'Madrid, Spain',
            'tax_name' => 'IVA',
            'tax_rate' => '21',
            'invoice_prefix' => 'NORT-0201',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ProductionControlPanelRecord::query()->updateOrCreate(
            ['work_order_no' => 'Production Control Panel record 1 · Elena Berg Northforge · Northforge'],
            [
                'work_order_no' => 'Production Control Panel record 1 · Elena Berg Northforge · Northforge',
                'batch_code' => 'Madrid Batch 1',
                'qty_good' => 23,
                'owner_name' => 'Elena Berg Northforge',
                'priority_band' => 'low',
                'renewal_on' => '2026-12-13'
            ]
        );
        ProductionControlPanelRecord::query()->updateOrCreate(
            ['work_order_no' => 'Production Control Panel record 2 · Jonas Rossi Northforge · Northforge'],
            [
                'work_order_no' => 'Production Control Panel record 2 · Jonas Rossi Northforge · Northforge',
                'batch_code' => 'Madrid Batch 2',
                'qty_good' => 28,
                'owner_name' => 'Jonas Rossi Northforge',
                'priority_band' => 'normal',
                'renewal_on' => '2026-12-14'
            ]
        );
        ProductionControlPanelRecord::query()->updateOrCreate(
            ['work_order_no' => 'Production Control Panel record 3 · Ines Berg Northforge · Northforge'],
            [
                'work_order_no' => 'Production Control Panel record 3 · Ines Berg Northforge · Northforge',
                'batch_code' => 'Madrid Batch 3',
                'qty_good' => 33,
                'owner_name' => 'Ines Berg Northforge',
                'priority_band' => 'high',
                'renewal_on' => '2026-12-15'
            ]
        );
        ProductionControlPanelRecord::query()->updateOrCreate(
            ['work_order_no' => 'Production Control Panel record 4 · Hugo Rossi Northforge · Northforge'],
            [
                'work_order_no' => 'Production Control Panel record 4 · Hugo Rossi Northforge · Northforge',
                'batch_code' => 'Madrid Batch 4',
                'qty_good' => 38,
                'owner_name' => 'Hugo Rossi Northforge',
                'priority_band' => 'urgent',
                'renewal_on' => '2026-12-16'
            ]
        );
        ProductionControlPanelParty::query()->updateOrCreate(
            ['account_name' => 'Production Control Panel party 1 · Greta Berg Northforge · Northforge'],
            [
                'account_name' => 'Production Control Panel party 1 · Greta Berg Northforge · Northforge',
                'contact_name' => 'Greta Berg Northforge',
                'city_name' => 'Greta Berg Northforge',
                'opened_on' => '2026-12-13',
                'priority_band' => 'low',
                'tax_amount' => 3870.00
            ]
        );
        ProductionControlPanelParty::query()->updateOrCreate(
            ['account_name' => 'Production Control Panel party 2 · Luca Rossi Northforge · Northforge'],
            [
                'account_name' => 'Production Control Panel party 2 · Luca Rossi Northforge · Northforge',
                'contact_name' => 'Luca Rossi Northforge',
                'city_name' => 'Luca Rossi Northforge',
                'opened_on' => '2026-12-14',
                'priority_band' => 'normal',
                'tax_amount' => 3894.00
            ]
        );
        ProductionControlPanelParty::query()->updateOrCreate(
            ['account_name' => 'Production Control Panel party 3 · Freya Berg Northforge · Northforge'],
            [
                'account_name' => 'Production Control Panel party 3 · Freya Berg Northforge · Northforge',
                'contact_name' => 'Freya Berg Northforge',
                'city_name' => 'Freya Berg Northforge',
                'opened_on' => '2026-12-15',
                'priority_band' => 'high',
                'tax_amount' => 3918.00
            ]
        );
        ProductionControlPanelParty::query()->updateOrCreate(
            ['account_name' => 'Production Control Panel party 4 · Mateo Rossi Northforge · Northforge'],
            [
                'account_name' => 'Production Control Panel party 4 · Mateo Rossi Northforge · Northforge',
                'contact_name' => 'Mateo Rossi Northforge',
                'city_name' => 'Mateo Rossi Northforge',
                'opened_on' => '2026-12-16',
                'priority_band' => 'urgent',
                'tax_amount' => 3942.00
            ]
        );
        ProductionControlPanelCash::query()->updateOrCreate(
            ['payer_name' => 'Production Control Panel cash 1 · Clara Berg Northforge · Northforge'],
            [
                'payer_name' => 'Production Control Panel cash 1 · Clara Berg Northforge · Northforge',
                'issued_on' => '2026-12-13',
                'money_state' => 'draft',
                'reference_code' => 'Madrid Reference 1',
                'approved_flag' => true,
                'money_note' => 'Production Control Panel cash 1 · Clara Berg Northforge · Northforge is a manufacturing row for Northforge in Madrid, Spain. The amount on this row is 3881.00 EUR. It belongs on the Money · Northforge book and is not reused by another application.'
            ]
        );
        ProductionControlPanelCash::query()->updateOrCreate(
            ['payer_name' => 'Production Control Panel cash 2 · Soren Rossi Northforge · Northforge'],
            [
                'payer_name' => 'Production Control Panel cash 2 · Soren Rossi Northforge · Northforge',
                'issued_on' => '2026-12-14',
                'money_state' => 'sent',
                'reference_code' => 'Madrid Reference 2',
                'approved_flag' => false,
                'money_note' => 'Production Control Panel cash 2 · Soren Rossi Northforge · Northforge is a manufacturing row for Northforge in Madrid, Spain. The amount on this row is 3905.00 EUR. It belongs on the Money · Northforge book and is not reused by another application.'
            ]
        );
        ProductionControlPanelCash::query()->updateOrCreate(
            ['payer_name' => 'Production Control Panel cash 3 · Petra Berg Northforge · Northforge'],
            [
                'payer_name' => 'Production Control Panel cash 3 · Petra Berg Northforge · Northforge',
                'issued_on' => '2026-12-15',
                'money_state' => 'partial',
                'reference_code' => 'Madrid Reference 3',
                'approved_flag' => true,
                'money_note' => 'Production Control Panel cash 3 · Petra Berg Northforge · Northforge is a manufacturing row for Northforge in Madrid, Spain. The amount on this row is 3929.00 EUR. It belongs on the Money · Northforge book and is not reused by another application.'
            ]
        );
        ProductionControlPanelCash::query()->updateOrCreate(
            ['payer_name' => 'Production Control Panel cash 4 · Nolan Rossi Northforge · Northforge'],
            [
                'payer_name' => 'Production Control Panel cash 4 · Nolan Rossi Northforge · Northforge',
                'issued_on' => '2026-12-16',
                'money_state' => 'paid',
                'reference_code' => 'Madrid Reference 4',
                'approved_flag' => false,
                'money_note' => 'Production Control Panel cash 4 · Nolan Rossi Northforge · Northforge is a manufacturing row for Northforge in Madrid, Spain. The amount on this row is 3953.00 EUR. It belongs on the Money · Northforge book and is not reused by another application.'
            ]
        );
        ProductionControlPanelCrew::query()->updateOrCreate(
            ['role_title' => 'Production Control Panel crew 1 · Elena Berg Northforge · Northforge'],
            [
                'role_title' => 'Production Control Panel crew 1 · Elena Berg Northforge · Northforge',
                'hourly_rate' => 3892.00,
                'phone_no' => 'Madrid Phone 1',
                'hours_week' => 23,
                'badge_code' => 'Madrid Badge 1',
                'crew_note' => 'Production Control Panel crew 1 · Elena Berg Northforge · Northforge is a manufacturing row for Northforge in Madrid, Spain. The amount on this row is 3892.00 EUR. It belongs on the Crew · Madrid book and is not reused by another application.'
            ]
        );
        ProductionControlPanelCrew::query()->updateOrCreate(
            ['role_title' => 'Production Control Panel crew 2 · Jonas Rossi Northforge · Northforge'],
            [
                'role_title' => 'Production Control Panel crew 2 · Jonas Rossi Northforge · Northforge',
                'hourly_rate' => 3916.00,
                'phone_no' => 'Madrid Phone 2',
                'hours_week' => 28,
                'badge_code' => 'Madrid Badge 2',
                'crew_note' => 'Production Control Panel crew 2 · Jonas Rossi Northforge · Northforge is a manufacturing row for Northforge in Madrid, Spain. The amount on this row is 3916.00 EUR. It belongs on the Crew · Madrid book and is not reused by another application.'
            ]
        );
        ProductionControlPanelCrew::query()->updateOrCreate(
            ['role_title' => 'Production Control Panel crew 3 · Ines Berg Northforge · Northforge'],
            [
                'role_title' => 'Production Control Panel crew 3 · Ines Berg Northforge · Northforge',
                'hourly_rate' => 3940.00,
                'phone_no' => 'Madrid Phone 3',
                'hours_week' => 33,
                'badge_code' => 'Madrid Badge 3',
                'crew_note' => 'Production Control Panel crew 3 · Ines Berg Northforge · Northforge is a manufacturing row for Northforge in Madrid, Spain. The amount on this row is 3940.00 EUR. It belongs on the Crew · Madrid book and is not reused by another application.'
            ]
        );
        ProductionControlPanelCrew::query()->updateOrCreate(
            ['role_title' => 'Production Control Panel crew 4 · Hugo Rossi Northforge · Northforge'],
            [
                'role_title' => 'Production Control Panel crew 4 · Hugo Rossi Northforge · Northforge',
                'hourly_rate' => 3964.00,
                'phone_no' => 'Madrid Phone 4',
                'hours_week' => 38,
                'badge_code' => 'Madrid Badge 4',
                'crew_note' => 'Production Control Panel crew 4 · Hugo Rossi Northforge · Northforge is a manufacturing row for Northforge in Madrid, Spain. The amount on this row is 3964.00 EUR. It belongs on the Crew · Madrid book and is not reused by another application.'
            ]
        );
        ProductionControlPanelSupply::query()->updateOrCreate(
            ['item_name' => 'Production Control Panel supply 1 · Greta Berg Northforge · Northforge'],
            [
                'item_name' => 'Production Control Panel supply 1 · Greta Berg Northforge · Northforge',
                'pack_qty' => 23,
                'lead_days' => 23,
                'preferred' => true,
                'contact_name' => 'Greta Berg Northforge',
                'tax_number' => 'Madrid Tax number 1'
            ]
        );
        ProductionControlPanelSupply::query()->updateOrCreate(
            ['item_name' => 'Production Control Panel supply 2 · Luca Rossi Northforge · Northforge'],
            [
                'item_name' => 'Production Control Panel supply 2 · Luca Rossi Northforge · Northforge',
                'pack_qty' => 28,
                'lead_days' => 28,
                'preferred' => false,
                'contact_name' => 'Luca Rossi Northforge',
                'tax_number' => 'Madrid Tax number 2'
            ]
        );
        ProductionControlPanelSupply::query()->updateOrCreate(
            ['item_name' => 'Production Control Panel supply 3 · Freya Berg Northforge · Northforge'],
            [
                'item_name' => 'Production Control Panel supply 3 · Freya Berg Northforge · Northforge',
                'pack_qty' => 33,
                'lead_days' => 33,
                'preferred' => true,
                'contact_name' => 'Freya Berg Northforge',
                'tax_number' => 'Madrid Tax number 3'
            ]
        );
        ProductionControlPanelSupply::query()->updateOrCreate(
            ['item_name' => 'Production Control Panel supply 4 · Mateo Rossi Northforge · Northforge'],
            [
                'item_name' => 'Production Control Panel supply 4 · Mateo Rossi Northforge · Northforge',
                'pack_qty' => 38,
                'lead_days' => 38,
                'preferred' => false,
                'contact_name' => 'Mateo Rossi Northforge',
                'tax_number' => 'Madrid Tax number 4'
            ]
        );
        ProductionControlPanelDiary::query()->updateOrCreate(
            ['owner_name' => 'Production Control Panel diary 1 · Clara Berg Northforge · Northforge'],
            [
                'owner_name' => 'Production Control Panel diary 1 · Clara Berg Northforge · Northforge',
                'closed_flag' => true,
                'witness_name' => 'Clara Berg Northforge',
                'attachment_ref' => 'Madrid File reference 1',
                'next_step' => 'Madrid Next step 1',
                'happened_on' => '2026-12-13'
            ]
        );
        ProductionControlPanelDiary::query()->updateOrCreate(
            ['owner_name' => 'Production Control Panel diary 2 · Soren Rossi Northforge · Northforge'],
            [
                'owner_name' => 'Production Control Panel diary 2 · Soren Rossi Northforge · Northforge',
                'closed_flag' => false,
                'witness_name' => 'Soren Rossi Northforge',
                'attachment_ref' => 'Madrid File reference 2',
                'next_step' => 'Madrid Next step 2',
                'happened_on' => '2026-12-14'
            ]
        );
        ProductionControlPanelDiary::query()->updateOrCreate(
            ['owner_name' => 'Production Control Panel diary 3 · Petra Berg Northforge · Northforge'],
            [
                'owner_name' => 'Production Control Panel diary 3 · Petra Berg Northforge · Northforge',
                'closed_flag' => true,
                'witness_name' => 'Petra Berg Northforge',
                'attachment_ref' => 'Madrid File reference 3',
                'next_step' => 'Madrid Next step 3',
                'happened_on' => '2026-12-15'
            ]
        );
        ProductionControlPanelDiary::query()->updateOrCreate(
            ['owner_name' => 'Production Control Panel diary 4 · Nolan Rossi Northforge · Northforge'],
            [
                'owner_name' => 'Production Control Panel diary 4 · Nolan Rossi Northforge · Northforge',
                'closed_flag' => false,
                'witness_name' => 'Nolan Rossi Northforge',
                'attachment_ref' => 'Madrid File reference 4',
                'next_step' => 'Madrid Next step 4',
                'happened_on' => '2026-12-16'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'production-control-panel-open'],
            [
                'title' => 'How Northforge opens Production Control Panel',
                'excerpt' => 'Production Control Panel is the operating desk Northforge uses in Madrid for manufacturing work: customers, stock, money, and the people on the plant.',
                'body' => 'Northforge in Madrid runs Production Control Panel from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'production-control-panel-monday'],
            [
                'title' => 'Production Control Panel Monday checklist',
                'category' => 'manufacturing',
                'body' => 'Open Production Control Panel, then Money · Northforge, then Diary · Northforge. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
