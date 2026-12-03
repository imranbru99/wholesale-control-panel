<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\WholesaleControlPanelRecord;
use App\Models\WholesaleControlPanelParty;
use App\Models\WholesaleControlPanelCash;
use App\Models\WholesaleControlPanelCrew;
use App\Models\WholesaleControlPanelSupply;
use App\Models\WholesaleControlPanelDiary;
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
                'name' => 'Brightdock Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+9000000806',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@wholesale-control-panel.test'],
            [
                'name' => 'Omar Qureshi Brightdock',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+90000008061',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@wholesale-control-panel.test'],
            [
                'name' => 'Layla Haddad Brightdock',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+90000008062',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Brightdock',
            'legal_name' => 'Brightdock Wholesale Control Panel',
            'tagline' => 'Wholesale Control Panel in Istanbul',
            'brand_color' => '#14532d',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Turkey',
            'city' => 'Istanbul',
            'currency' => 'TRY',
            'address' => '906 Istiklal Caddesi, Istanbul, Turkey',
            'timezone' => 'Europe/Istanbul',
            'locale' => 'tr_TR',
            'company_phone' => '+9000000806',
            'company_email' => 'hello@wholesale-control-panel.test',
            'whatsapp' => '9000000806',
            'service_area' => 'Istanbul, Turkey',
            'tax_name' => 'KDV',
            'tax_rate' => '20',
            'invoice_prefix' => 'BRIG-0806',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                WholesaleControlPanelRecord::query()->updateOrCreate(
            ['order_no' => 'Wholesale Control Panel record 1 · Omar Qureshi Brightdock · Brightdock'],
            [
                'order_no' => 'Wholesale Control Panel record 1 · Omar Qureshi Brightdock · Brightdock',
                'account_name' => 'Omar Qureshi Brightdock',
                'channel_name' => 'Omar Qureshi Brightdock',
                'quantity_count' => 88,
                'window_start' => '2026-12-24 08:15:00',
                'tax_amount' => 954.00
            ]
        );
        WholesaleControlPanelRecord::query()->updateOrCreate(
            ['order_no' => 'Wholesale Control Panel record 2 · Layla Haddad Brightdock · Brightdock'],
            [
                'order_no' => 'Wholesale Control Panel record 2 · Layla Haddad Brightdock · Brightdock',
                'account_name' => 'Layla Haddad Brightdock',
                'channel_name' => 'Layla Haddad Brightdock',
                'quantity_count' => 3,
                'window_start' => '2026-12-25 09:15:00',
                'tax_amount' => 978.00
            ]
        );
        WholesaleControlPanelRecord::query()->updateOrCreate(
            ['order_no' => 'Wholesale Control Panel record 3 · Hassan Qureshi Brightdock · Brightdock'],
            [
                'order_no' => 'Wholesale Control Panel record 3 · Hassan Qureshi Brightdock · Brightdock',
                'account_name' => 'Hassan Qureshi Brightdock',
                'channel_name' => 'Hassan Qureshi Brightdock',
                'quantity_count' => 8,
                'window_start' => '2026-12-26 10:15:00',
                'tax_amount' => 1002.00
            ]
        );
        WholesaleControlPanelRecord::query()->updateOrCreate(
            ['order_no' => 'Wholesale Control Panel record 4 · Yara Haddad Brightdock · Brightdock'],
            [
                'order_no' => 'Wholesale Control Panel record 4 · Yara Haddad Brightdock · Brightdock',
                'account_name' => 'Yara Haddad Brightdock',
                'channel_name' => 'Yara Haddad Brightdock',
                'quantity_count' => 13,
                'window_start' => '2026-12-27 11:15:00',
                'tax_amount' => 1026.00
            ]
        );
        WholesaleControlPanelParty::query()->updateOrCreate(
            ['account_name' => 'Wholesale Control Panel party 1 · Karim Qureshi Brightdock · Brightdock'],
            [
                'account_name' => 'Wholesale Control Panel party 1 · Karim Qureshi Brightdock · Brightdock',
                'contact_name' => 'Karim Qureshi Brightdock',
                'channel_name' => 'Karim Qureshi Brightdock',
                'handler_name' => 'Karim Qureshi Brightdock',
                'approved_flag' => true,
                'renewal_on' => '2026-12-24'
            ]
        );
        WholesaleControlPanelParty::query()->updateOrCreate(
            ['account_name' => 'Wholesale Control Panel party 2 · Hiba Haddad Brightdock · Brightdock'],
            [
                'account_name' => 'Wholesale Control Panel party 2 · Hiba Haddad Brightdock · Brightdock',
                'contact_name' => 'Hiba Haddad Brightdock',
                'channel_name' => 'Hiba Haddad Brightdock',
                'handler_name' => 'Hiba Haddad Brightdock',
                'approved_flag' => false,
                'renewal_on' => '2026-12-25'
            ]
        );
        WholesaleControlPanelParty::query()->updateOrCreate(
            ['account_name' => 'Wholesale Control Panel party 3 · Samir Qureshi Brightdock · Brightdock'],
            [
                'account_name' => 'Wholesale Control Panel party 3 · Samir Qureshi Brightdock · Brightdock',
                'contact_name' => 'Samir Qureshi Brightdock',
                'channel_name' => 'Samir Qureshi Brightdock',
                'handler_name' => 'Samir Qureshi Brightdock',
                'approved_flag' => true,
                'renewal_on' => '2026-12-26'
            ]
        );
        WholesaleControlPanelParty::query()->updateOrCreate(
            ['account_name' => 'Wholesale Control Panel party 4 · Dina Haddad Brightdock · Brightdock'],
            [
                'account_name' => 'Wholesale Control Panel party 4 · Dina Haddad Brightdock · Brightdock',
                'contact_name' => 'Dina Haddad Brightdock',
                'channel_name' => 'Dina Haddad Brightdock',
                'handler_name' => 'Dina Haddad Brightdock',
                'approved_flag' => false,
                'renewal_on' => '2026-12-27'
            ]
        );
        WholesaleControlPanelCash::query()->updateOrCreate(
            ['reference_code' => 'Wholesale Control Panel cash 1 · Rashid Qureshi Brightdock · Brightdock'],
            [
                'reference_code' => 'Wholesale Control Panel cash 1 · Rashid Qureshi Brightdock · Brightdock',
                'chase_on' => '2026-12-24',
                'money_note' => 'Wholesale Control Panel cash 1 · Rashid Qureshi Brightdock · Brightdock is a wholesale row for Brightdock in Istanbul, Turkey. The amount on this row is 976.00 TRY. It belongs on the Money · Brightdock book and is not reused by another application.',
                'issued_on' => '2026-12-24',
                'tax_amount' => 976.00,
                'method_name' => 'cash'
            ]
        );
        WholesaleControlPanelCash::query()->updateOrCreate(
            ['reference_code' => 'Wholesale Control Panel cash 2 · Salma Haddad Brightdock · Brightdock'],
            [
                'reference_code' => 'Wholesale Control Panel cash 2 · Salma Haddad Brightdock · Brightdock',
                'chase_on' => '2026-12-25',
                'money_note' => 'Wholesale Control Panel cash 2 · Salma Haddad Brightdock · Brightdock is a wholesale row for Brightdock in Istanbul, Turkey. The amount on this row is 1000.00 TRY. It belongs on the Money · Brightdock book and is not reused by another application.',
                'issued_on' => '2026-12-25',
                'tax_amount' => 1000.00,
                'method_name' => 'card'
            ]
        );
        WholesaleControlPanelCash::query()->updateOrCreate(
            ['reference_code' => 'Wholesale Control Panel cash 3 · Farid Qureshi Brightdock · Brightdock'],
            [
                'reference_code' => 'Wholesale Control Panel cash 3 · Farid Qureshi Brightdock · Brightdock',
                'chase_on' => '2026-12-26',
                'money_note' => 'Wholesale Control Panel cash 3 · Farid Qureshi Brightdock · Brightdock is a wholesale row for Brightdock in Istanbul, Turkey. The amount on this row is 1024.00 TRY. It belongs on the Money · Brightdock book and is not reused by another application.',
                'issued_on' => '2026-12-26',
                'tax_amount' => 1024.00,
                'method_name' => 'transfer'
            ]
        );
        WholesaleControlPanelCash::query()->updateOrCreate(
            ['reference_code' => 'Wholesale Control Panel cash 4 · Amira Haddad Brightdock · Brightdock'],
            [
                'reference_code' => 'Wholesale Control Panel cash 4 · Amira Haddad Brightdock · Brightdock',
                'chase_on' => '2026-12-27',
                'money_note' => 'Wholesale Control Panel cash 4 · Amira Haddad Brightdock · Brightdock is a wholesale row for Brightdock in Istanbul, Turkey. The amount on this row is 1048.00 TRY. It belongs on the Money · Brightdock book and is not reused by another application.',
                'issued_on' => '2026-12-27',
                'tax_amount' => 1048.00,
                'method_name' => 'credit'
            ]
        );
        WholesaleControlPanelCrew::query()->updateOrCreate(
            ['skill_name' => 'Wholesale Control Panel crew 1 · Omar Qureshi Brightdock · Brightdock'],
            [
                'skill_name' => 'Wholesale Control Panel crew 1 · Omar Qureshi Brightdock · Brightdock',
                'badge_code' => 'Istanbul Badge 1',
                'crew_note' => 'Wholesale Control Panel crew 1 · Omar Qureshi Brightdock · Brightdock is a wholesale row for Brightdock in Istanbul, Turkey. The amount on this row is 987.00 TRY. It belongs on the Crew · Istanbul book and is not reused by another application.',
                'shift_name' => 'open',
                'hours_week' => 88,
                'active_crew' => true
            ]
        );
        WholesaleControlPanelCrew::query()->updateOrCreate(
            ['skill_name' => 'Wholesale Control Panel crew 2 · Layla Haddad Brightdock · Brightdock'],
            [
                'skill_name' => 'Wholesale Control Panel crew 2 · Layla Haddad Brightdock · Brightdock',
                'badge_code' => 'Istanbul Badge 2',
                'crew_note' => 'Wholesale Control Panel crew 2 · Layla Haddad Brightdock · Brightdock is a wholesale row for Brightdock in Istanbul, Turkey. The amount on this row is 1011.00 TRY. It belongs on the Crew · Istanbul book and is not reused by another application.',
                'shift_name' => 'mid',
                'hours_week' => 3,
                'active_crew' => false
            ]
        );
        WholesaleControlPanelCrew::query()->updateOrCreate(
            ['skill_name' => 'Wholesale Control Panel crew 3 · Hassan Qureshi Brightdock · Brightdock'],
            [
                'skill_name' => 'Wholesale Control Panel crew 3 · Hassan Qureshi Brightdock · Brightdock',
                'badge_code' => 'Istanbul Badge 3',
                'crew_note' => 'Wholesale Control Panel crew 3 · Hassan Qureshi Brightdock · Brightdock is a wholesale row for Brightdock in Istanbul, Turkey. The amount on this row is 1035.00 TRY. It belongs on the Crew · Istanbul book and is not reused by another application.',
                'shift_name' => 'close',
                'hours_week' => 8,
                'active_crew' => true
            ]
        );
        WholesaleControlPanelCrew::query()->updateOrCreate(
            ['skill_name' => 'Wholesale Control Panel crew 4 · Yara Haddad Brightdock · Brightdock'],
            [
                'skill_name' => 'Wholesale Control Panel crew 4 · Yara Haddad Brightdock · Brightdock',
                'badge_code' => 'Istanbul Badge 4',
                'crew_note' => 'Wholesale Control Panel crew 4 · Yara Haddad Brightdock · Brightdock is a wholesale row for Brightdock in Istanbul, Turkey. The amount on this row is 1059.00 TRY. It belongs on the Crew · Istanbul book and is not reused by another application.',
                'shift_name' => 'night',
                'hours_week' => 13,
                'active_crew' => false
            ]
        );
        WholesaleControlPanelSupply::query()->updateOrCreate(
            ['sku_code' => 'Wholesale Control Panel supply 1 · Karim Qureshi Brightdock · Brightdock'],
            [
                'sku_code' => 'Wholesale Control Panel supply 1 · Karim Qureshi Brightdock · Brightdock',
                'preferred' => true,
                'min_order' => 88,
                'contract_until' => '2026-12-24',
                'quality_ok' => true,
                'warehouse_name' => 'Karim Qureshi Brightdock'
            ]
        );
        WholesaleControlPanelSupply::query()->updateOrCreate(
            ['sku_code' => 'Wholesale Control Panel supply 2 · Hiba Haddad Brightdock · Brightdock'],
            [
                'sku_code' => 'Wholesale Control Panel supply 2 · Hiba Haddad Brightdock · Brightdock',
                'preferred' => false,
                'min_order' => 3,
                'contract_until' => '2026-12-25',
                'quality_ok' => false,
                'warehouse_name' => 'Hiba Haddad Brightdock'
            ]
        );
        WholesaleControlPanelSupply::query()->updateOrCreate(
            ['sku_code' => 'Wholesale Control Panel supply 3 · Samir Qureshi Brightdock · Brightdock'],
            [
                'sku_code' => 'Wholesale Control Panel supply 3 · Samir Qureshi Brightdock · Brightdock',
                'preferred' => true,
                'min_order' => 8,
                'contract_until' => '2026-12-26',
                'quality_ok' => true,
                'warehouse_name' => 'Samir Qureshi Brightdock'
            ]
        );
        WholesaleControlPanelSupply::query()->updateOrCreate(
            ['sku_code' => 'Wholesale Control Panel supply 4 · Dina Haddad Brightdock · Brightdock'],
            [
                'sku_code' => 'Wholesale Control Panel supply 4 · Dina Haddad Brightdock · Brightdock',
                'preferred' => false,
                'min_order' => 13,
                'contract_until' => '2026-12-27',
                'quality_ok' => false,
                'warehouse_name' => 'Dina Haddad Brightdock'
            ]
        );
        WholesaleControlPanelDiary::query()->updateOrCreate(
            ['owner_name' => 'Wholesale Control Panel diary 1 · Rashid Qureshi Brightdock · Brightdock'],
            [
                'owner_name' => 'Wholesale Control Panel diary 1 · Rashid Qureshi Brightdock · Brightdock',
                'location_name' => 'Rashid Qureshi Brightdock',
                'follow_up_on' => '2026-12-24',
                'entry_body' => 'Wholesale Control Panel diary 1 · Rashid Qureshi Brightdock · Brightdock is a wholesale row for Brightdock in Istanbul, Turkey. The amount on this row is 1009.00 TRY. It belongs on the Diary · Brightdock book and is not reused by another application.',
                'severity' => 'info',
                'public_flag' => true
            ]
        );
        WholesaleControlPanelDiary::query()->updateOrCreate(
            ['owner_name' => 'Wholesale Control Panel diary 2 · Salma Haddad Brightdock · Brightdock'],
            [
                'owner_name' => 'Wholesale Control Panel diary 2 · Salma Haddad Brightdock · Brightdock',
                'location_name' => 'Salma Haddad Brightdock',
                'follow_up_on' => '2026-12-25',
                'entry_body' => 'Wholesale Control Panel diary 2 · Salma Haddad Brightdock · Brightdock is a wholesale row for Brightdock in Istanbul, Turkey. The amount on this row is 1033.00 TRY. It belongs on the Diary · Brightdock book and is not reused by another application.',
                'severity' => 'watch',
                'public_flag' => false
            ]
        );
        WholesaleControlPanelDiary::query()->updateOrCreate(
            ['owner_name' => 'Wholesale Control Panel diary 3 · Farid Qureshi Brightdock · Brightdock'],
            [
                'owner_name' => 'Wholesale Control Panel diary 3 · Farid Qureshi Brightdock · Brightdock',
                'location_name' => 'Farid Qureshi Brightdock',
                'follow_up_on' => '2026-12-26',
                'entry_body' => 'Wholesale Control Panel diary 3 · Farid Qureshi Brightdock · Brightdock is a wholesale row for Brightdock in Istanbul, Turkey. The amount on this row is 1057.00 TRY. It belongs on the Diary · Brightdock book and is not reused by another application.',
                'severity' => 'act',
                'public_flag' => true
            ]
        );
        WholesaleControlPanelDiary::query()->updateOrCreate(
            ['owner_name' => 'Wholesale Control Panel diary 4 · Amira Haddad Brightdock · Brightdock'],
            [
                'owner_name' => 'Wholesale Control Panel diary 4 · Amira Haddad Brightdock · Brightdock',
                'location_name' => 'Amira Haddad Brightdock',
                'follow_up_on' => '2026-12-27',
                'entry_body' => 'Wholesale Control Panel diary 4 · Amira Haddad Brightdock · Brightdock is a wholesale row for Brightdock in Istanbul, Turkey. The amount on this row is 1081.00 TRY. It belongs on the Diary · Brightdock book and is not reused by another application.',
                'severity' => 'stop',
                'public_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'wholesale-control-panel-open'],
            [
                'title' => 'How Brightdock opens Wholesale Control Panel',
                'excerpt' => 'Istanbul is where Brightdock put Wholesale Control Panel. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Brightdock in Istanbul runs Wholesale Control Panel from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'wholesale-control-panel-monday'],
            [
                'title' => 'Wholesale Control Panel Monday checklist',
                'category' => 'wholesale',
                'body' => 'Open Wholesale Control Panel, then Money · Brightdock, then Diary · Brightdock. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
