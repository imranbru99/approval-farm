<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ApprovalFarmRecord;
use App\Models\ApprovalFarmParty;
use App\Models\ApprovalFarmCash;
use App\Models\ApprovalFarmCrew;
use App\Models\ApprovalFarmSupply;
use App\Models\ApprovalFarmDiary;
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
                'name' => 'Anchorpost Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+4600000527',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@approval-farm.test'],
            [
                'name' => 'Elena Vogel Anchorpost',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+46000005271',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@approval-farm.test'],
            [
                'name' => 'Jonas Novak Anchorpost',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+46000005272',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Anchorpost',
            'legal_name' => 'Anchorpost Approval Farm',
            'tagline' => 'Approval Farm in Stockholm',
            'brand_color' => '#be123c',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Sweden',
            'city' => 'Stockholm',
            'currency' => 'SEK',
            'address' => '627 Drottninggatan, Stockholm, Sweden',
            'timezone' => 'Europe/Stockholm',
            'locale' => 'sv_SE',
            'company_phone' => '+4600000527',
            'company_email' => 'hello@approval-farm.test',
            'whatsapp' => '4600000527',
            'service_area' => 'Stockholm, Sweden',
            'tax_name' => 'Moms',
            'tax_rate' => '25',
            'invoice_prefix' => 'ANCH-0527',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ApprovalFarmRecord::query()->updateOrCreate(
            ['field_code' => 'Approval Farm record 1 · Elena Vogel Anchorpost · Anchorpost'],
            [
                'field_code' => 'Approval Farm record 1 · Elena Vogel Anchorpost · Anchorpost',
                'crop_name' => 'Elena Vogel Anchorpost',
                'irrigated' => true,
                'balance_due' => 453.00,
                'renewal_on' => '2026-12-15',
                'source_name' => 'Elena Vogel Anchorpost'
            ]
        );
        ApprovalFarmRecord::query()->updateOrCreate(
            ['field_code' => 'Approval Farm record 2 · Jonas Novak Anchorpost · Anchorpost'],
            [
                'field_code' => 'Approval Farm record 2 · Jonas Novak Anchorpost · Anchorpost',
                'crop_name' => 'Jonas Novak Anchorpost',
                'irrigated' => false,
                'balance_due' => 477.00,
                'renewal_on' => '2026-12-16',
                'source_name' => 'Jonas Novak Anchorpost'
            ]
        );
        ApprovalFarmRecord::query()->updateOrCreate(
            ['field_code' => 'Approval Farm record 3 · Ines Vogel Anchorpost · Anchorpost'],
            [
                'field_code' => 'Approval Farm record 3 · Ines Vogel Anchorpost · Anchorpost',
                'crop_name' => 'Ines Vogel Anchorpost',
                'irrigated' => true,
                'balance_due' => 501.00,
                'renewal_on' => '2026-12-17',
                'source_name' => 'Ines Vogel Anchorpost'
            ]
        );
        ApprovalFarmRecord::query()->updateOrCreate(
            ['field_code' => 'Approval Farm record 4 · Hugo Novak Anchorpost · Anchorpost'],
            [
                'field_code' => 'Approval Farm record 4 · Hugo Novak Anchorpost · Anchorpost',
                'crop_name' => 'Hugo Novak Anchorpost',
                'irrigated' => false,
                'balance_due' => 525.00,
                'renewal_on' => '2026-12-18',
                'source_name' => 'Hugo Novak Anchorpost'
            ]
        );
        ApprovalFarmParty::query()->updateOrCreate(
            ['account_name' => 'Approval Farm party 1 · Greta Vogel Anchorpost · Anchorpost'],
            [
                'account_name' => 'Approval Farm party 1 · Greta Vogel Anchorpost · Anchorpost',
                'contact_name' => 'Greta Vogel Anchorpost',
                'account_note' => 'Approval Farm party 1 · Greta Vogel Anchorpost · Anchorpost is a agriculture row for Anchorpost in Stockholm, Sweden. The amount on this row is 464.00 SEK. It belongs on the Accounts · Approval Farm book and is not reused by another application.',
                'reference_code' => 'Stockholm Reference 1',
                'money_amount' => 464.00,
                'tax_amount' => 464.00
            ]
        );
        ApprovalFarmParty::query()->updateOrCreate(
            ['account_name' => 'Approval Farm party 2 · Luca Novak Anchorpost · Anchorpost'],
            [
                'account_name' => 'Approval Farm party 2 · Luca Novak Anchorpost · Anchorpost',
                'contact_name' => 'Luca Novak Anchorpost',
                'account_note' => 'Approval Farm party 2 · Luca Novak Anchorpost · Anchorpost is a agriculture row for Anchorpost in Stockholm, Sweden. The amount on this row is 488.00 SEK. It belongs on the Accounts · Approval Farm book and is not reused by another application.',
                'reference_code' => 'Stockholm Reference 2',
                'money_amount' => 488.00,
                'tax_amount' => 488.00
            ]
        );
        ApprovalFarmParty::query()->updateOrCreate(
            ['account_name' => 'Approval Farm party 3 · Freya Vogel Anchorpost · Anchorpost'],
            [
                'account_name' => 'Approval Farm party 3 · Freya Vogel Anchorpost · Anchorpost',
                'contact_name' => 'Freya Vogel Anchorpost',
                'account_note' => 'Approval Farm party 3 · Freya Vogel Anchorpost · Anchorpost is a agriculture row for Anchorpost in Stockholm, Sweden. The amount on this row is 512.00 SEK. It belongs on the Accounts · Approval Farm book and is not reused by another application.',
                'reference_code' => 'Stockholm Reference 3',
                'money_amount' => 512.00,
                'tax_amount' => 512.00
            ]
        );
        ApprovalFarmParty::query()->updateOrCreate(
            ['account_name' => 'Approval Farm party 4 · Mateo Novak Anchorpost · Anchorpost'],
            [
                'account_name' => 'Approval Farm party 4 · Mateo Novak Anchorpost · Anchorpost',
                'contact_name' => 'Mateo Novak Anchorpost',
                'account_note' => 'Approval Farm party 4 · Mateo Novak Anchorpost · Anchorpost is a agriculture row for Anchorpost in Stockholm, Sweden. The amount on this row is 536.00 SEK. It belongs on the Accounts · Approval Farm book and is not reused by another application.',
                'reference_code' => 'Stockholm Reference 4',
                'money_amount' => 536.00,
                'tax_amount' => 536.00
            ]
        );
        ApprovalFarmCash::query()->updateOrCreate(
            ['money_title' => 'Approval Farm cash 1 · Clara Vogel Anchorpost · Anchorpost'],
            [
                'money_title' => 'Approval Farm cash 1 · Clara Vogel Anchorpost · Anchorpost',
                'issued_on' => '2026-12-15',
                'due_on' => '2026-12-15',
                'reference_code' => 'Stockholm Reference 1',
                'currency_code' => 'Stockholm Currency 1',
                'approved_flag' => true
            ]
        );
        ApprovalFarmCash::query()->updateOrCreate(
            ['money_title' => 'Approval Farm cash 2 · Soren Novak Anchorpost · Anchorpost'],
            [
                'money_title' => 'Approval Farm cash 2 · Soren Novak Anchorpost · Anchorpost',
                'issued_on' => '2026-12-16',
                'due_on' => '2026-12-16',
                'reference_code' => 'Stockholm Reference 2',
                'currency_code' => 'Stockholm Currency 2',
                'approved_flag' => false
            ]
        );
        ApprovalFarmCash::query()->updateOrCreate(
            ['money_title' => 'Approval Farm cash 3 · Petra Vogel Anchorpost · Anchorpost'],
            [
                'money_title' => 'Approval Farm cash 3 · Petra Vogel Anchorpost · Anchorpost',
                'issued_on' => '2026-12-17',
                'due_on' => '2026-12-17',
                'reference_code' => 'Stockholm Reference 3',
                'currency_code' => 'Stockholm Currency 3',
                'approved_flag' => true
            ]
        );
        ApprovalFarmCash::query()->updateOrCreate(
            ['money_title' => 'Approval Farm cash 4 · Nolan Novak Anchorpost · Anchorpost'],
            [
                'money_title' => 'Approval Farm cash 4 · Nolan Novak Anchorpost · Anchorpost',
                'issued_on' => '2026-12-18',
                'due_on' => '2026-12-18',
                'reference_code' => 'Stockholm Reference 4',
                'currency_code' => 'Stockholm Currency 4',
                'approved_flag' => false
            ]
        );
        ApprovalFarmCrew::query()->updateOrCreate(
            ['crew_name' => 'Approval Farm crew 1 · Elena Vogel Anchorpost · Anchorpost'],
            [
                'crew_name' => 'Approval Farm crew 1 · Elena Vogel Anchorpost · Anchorpost',
                'shift_name' => 'open',
                'phone_no' => 'Stockholm Phone 1',
                'active_crew' => true,
                'crew_note' => 'Approval Farm crew 1 · Elena Vogel Anchorpost · Anchorpost is a agriculture row for Anchorpost in Stockholm, Sweden. The amount on this row is 486.00 SEK. It belongs on the Crew · Stockholm book and is not reused by another application.',
                'emergency_name' => 'Elena Vogel Anchorpost'
            ]
        );
        ApprovalFarmCrew::query()->updateOrCreate(
            ['crew_name' => 'Approval Farm crew 2 · Jonas Novak Anchorpost · Anchorpost'],
            [
                'crew_name' => 'Approval Farm crew 2 · Jonas Novak Anchorpost · Anchorpost',
                'shift_name' => 'mid',
                'phone_no' => 'Stockholm Phone 2',
                'active_crew' => false,
                'crew_note' => 'Approval Farm crew 2 · Jonas Novak Anchorpost · Anchorpost is a agriculture row for Anchorpost in Stockholm, Sweden. The amount on this row is 510.00 SEK. It belongs on the Crew · Stockholm book and is not reused by another application.',
                'emergency_name' => 'Jonas Novak Anchorpost'
            ]
        );
        ApprovalFarmCrew::query()->updateOrCreate(
            ['crew_name' => 'Approval Farm crew 3 · Ines Vogel Anchorpost · Anchorpost'],
            [
                'crew_name' => 'Approval Farm crew 3 · Ines Vogel Anchorpost · Anchorpost',
                'shift_name' => 'close',
                'phone_no' => 'Stockholm Phone 3',
                'active_crew' => true,
                'crew_note' => 'Approval Farm crew 3 · Ines Vogel Anchorpost · Anchorpost is a agriculture row for Anchorpost in Stockholm, Sweden. The amount on this row is 534.00 SEK. It belongs on the Crew · Stockholm book and is not reused by another application.',
                'emergency_name' => 'Ines Vogel Anchorpost'
            ]
        );
        ApprovalFarmCrew::query()->updateOrCreate(
            ['crew_name' => 'Approval Farm crew 4 · Hugo Novak Anchorpost · Anchorpost'],
            [
                'crew_name' => 'Approval Farm crew 4 · Hugo Novak Anchorpost · Anchorpost',
                'shift_name' => 'night',
                'phone_no' => 'Stockholm Phone 4',
                'active_crew' => false,
                'crew_note' => 'Approval Farm crew 4 · Hugo Novak Anchorpost · Anchorpost is a agriculture row for Anchorpost in Stockholm, Sweden. The amount on this row is 558.00 SEK. It belongs on the Crew · Stockholm book and is not reused by another application.',
                'emergency_name' => 'Hugo Novak Anchorpost'
            ]
        );
        ApprovalFarmSupply::query()->updateOrCreate(
            ['supplier_name' => 'Approval Farm supply 1 · Greta Vogel Anchorpost · Anchorpost'],
            [
                'supplier_name' => 'Approval Farm supply 1 · Greta Vogel Anchorpost · Anchorpost',
                'sku_code' => 'Stockholm Supplier SKU 1',
                'lead_days' => 79,
                'contact_name' => 'Greta Vogel Anchorpost',
                'contract_until' => '2026-12-15',
                'supply_note' => 'Approval Farm supply 1 · Greta Vogel Anchorpost · Anchorpost is a agriculture row for Anchorpost in Stockholm, Sweden. The amount on this row is 497.00 SEK. It belongs on the Suppliers · Approval Farm book and is not reused by another application.'
            ]
        );
        ApprovalFarmSupply::query()->updateOrCreate(
            ['supplier_name' => 'Approval Farm supply 2 · Luca Novak Anchorpost · Anchorpost'],
            [
                'supplier_name' => 'Approval Farm supply 2 · Luca Novak Anchorpost · Anchorpost',
                'sku_code' => 'Stockholm Supplier SKU 2',
                'lead_days' => 84,
                'contact_name' => 'Luca Novak Anchorpost',
                'contract_until' => '2026-12-16',
                'supply_note' => 'Approval Farm supply 2 · Luca Novak Anchorpost · Anchorpost is a agriculture row for Anchorpost in Stockholm, Sweden. The amount on this row is 521.00 SEK. It belongs on the Suppliers · Approval Farm book and is not reused by another application.'
            ]
        );
        ApprovalFarmSupply::query()->updateOrCreate(
            ['supplier_name' => 'Approval Farm supply 3 · Freya Vogel Anchorpost · Anchorpost'],
            [
                'supplier_name' => 'Approval Farm supply 3 · Freya Vogel Anchorpost · Anchorpost',
                'sku_code' => 'Stockholm Supplier SKU 3',
                'lead_days' => 89,
                'contact_name' => 'Freya Vogel Anchorpost',
                'contract_until' => '2026-12-17',
                'supply_note' => 'Approval Farm supply 3 · Freya Vogel Anchorpost · Anchorpost is a agriculture row for Anchorpost in Stockholm, Sweden. The amount on this row is 545.00 SEK. It belongs on the Suppliers · Approval Farm book and is not reused by another application.'
            ]
        );
        ApprovalFarmSupply::query()->updateOrCreate(
            ['supplier_name' => 'Approval Farm supply 4 · Mateo Novak Anchorpost · Anchorpost'],
            [
                'supplier_name' => 'Approval Farm supply 4 · Mateo Novak Anchorpost · Anchorpost',
                'sku_code' => 'Stockholm Supplier SKU 4',
                'lead_days' => 4,
                'contact_name' => 'Mateo Novak Anchorpost',
                'contract_until' => '2026-12-18',
                'supply_note' => 'Approval Farm supply 4 · Mateo Novak Anchorpost · Anchorpost is a agriculture row for Anchorpost in Stockholm, Sweden. The amount on this row is 569.00 SEK. It belongs on the Suppliers · Approval Farm book and is not reused by another application.'
            ]
        );
        ApprovalFarmDiary::query()->updateOrCreate(
            ['entry_title' => 'Approval Farm diary 1 · Clara Vogel Anchorpost · Anchorpost'],
            [
                'entry_title' => 'Approval Farm diary 1 · Clara Vogel Anchorpost · Anchorpost',
                'happened_at' => '2026-12-15 08:15:00',
                'closed_flag' => true,
                'public_flag' => true,
                'next_step' => 'Stockholm Next step 1',
                'diary_note' => 'Approval Farm diary 1 · Clara Vogel Anchorpost · Anchorpost is a agriculture row for Anchorpost in Stockholm, Sweden. The amount on this row is 508.00 SEK. It belongs on the Diary · Anchorpost book and is not reused by another application.'
            ]
        );
        ApprovalFarmDiary::query()->updateOrCreate(
            ['entry_title' => 'Approval Farm diary 2 · Soren Novak Anchorpost · Anchorpost'],
            [
                'entry_title' => 'Approval Farm diary 2 · Soren Novak Anchorpost · Anchorpost',
                'happened_at' => '2026-12-16 09:15:00',
                'closed_flag' => false,
                'public_flag' => false,
                'next_step' => 'Stockholm Next step 2',
                'diary_note' => 'Approval Farm diary 2 · Soren Novak Anchorpost · Anchorpost is a agriculture row for Anchorpost in Stockholm, Sweden. The amount on this row is 532.00 SEK. It belongs on the Diary · Anchorpost book and is not reused by another application.'
            ]
        );
        ApprovalFarmDiary::query()->updateOrCreate(
            ['entry_title' => 'Approval Farm diary 3 · Petra Vogel Anchorpost · Anchorpost'],
            [
                'entry_title' => 'Approval Farm diary 3 · Petra Vogel Anchorpost · Anchorpost',
                'happened_at' => '2026-12-17 10:15:00',
                'closed_flag' => true,
                'public_flag' => true,
                'next_step' => 'Stockholm Next step 3',
                'diary_note' => 'Approval Farm diary 3 · Petra Vogel Anchorpost · Anchorpost is a agriculture row for Anchorpost in Stockholm, Sweden. The amount on this row is 556.00 SEK. It belongs on the Diary · Anchorpost book and is not reused by another application.'
            ]
        );
        ApprovalFarmDiary::query()->updateOrCreate(
            ['entry_title' => 'Approval Farm diary 4 · Nolan Novak Anchorpost · Anchorpost'],
            [
                'entry_title' => 'Approval Farm diary 4 · Nolan Novak Anchorpost · Anchorpost',
                'happened_at' => '2026-12-18 11:15:00',
                'closed_flag' => false,
                'public_flag' => false,
                'next_step' => 'Stockholm Next step 4',
                'diary_note' => 'Approval Farm diary 4 · Nolan Novak Anchorpost · Anchorpost is a agriculture row for Anchorpost in Stockholm, Sweden. The amount on this row is 580.00 SEK. It belongs on the Diary · Anchorpost book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'approval-farm-open'],
            [
                'title' => 'How Anchorpost opens Approval Farm',
                'excerpt' => 'Anchorpost\'s Approval Farm is the agriculture record: a customer, a job, a price, and the person who did the work.',
                'body' => 'Anchorpost in Stockholm runs Approval Farm from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'approval-farm-monday'],
            [
                'title' => 'Approval Farm Monday checklist',
                'category' => 'agriculture',
                'body' => 'Open Approval Farm, then Money · Anchorpost, then Diary · Anchorpost. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
