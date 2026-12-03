<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\CafeManagerRecord;
use App\Models\CafeManagerParty;
use App\Models\CafeManagerCash;
use App\Models\CafeManagerCrew;
use App\Models\CafeManagerSupply;
use App\Models\CafeManagerDiary;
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
                'name' => 'Ivoryhall Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+5400000885',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@cafe-manager.test'],
            [
                'name' => 'Mateo Duarte Ivoryhall',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+54000008851',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@cafe-manager.test'],
            [
                'name' => 'Sofia Cunha Ivoryhall',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+54000008852',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Ivoryhall',
            'legal_name' => 'Ivoryhall Cafe Manager',
            'tagline' => 'Cafe Manager in Buenos Aires',
            'brand_color' => '#6d28d9',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Argentina',
            'city' => 'Buenos Aires',
            'currency' => 'ARS',
            'address' => '985 Avenida Corrientes, Buenos Aires, Argentina',
            'timezone' => 'America/Argentina/Buenos_Aires',
            'locale' => 'es_AR',
            'company_phone' => '+5400000885',
            'company_email' => 'hello@cafe-manager.test',
            'whatsapp' => '5400000885',
            'service_area' => 'Buenos Aires, Argentina',
            'tax_name' => 'IVA',
            'tax_rate' => '21',
            'invoice_prefix' => 'IVOR-0885',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                CafeManagerRecord::query()->updateOrCreate(
            ['job_title' => 'Cafe Manager record 1 · Mateo Duarte Ivoryhall · Ivoryhall'],
            [
                'job_title' => 'Cafe Manager record 1 · Mateo Duarte Ivoryhall · Ivoryhall',
                'booked_for' => '2026-12-22 08:15:00',
                'charge_amt' => 2455.00,
                'reference_code' => 'Buenos Aires Reference 1',
                'priority_band' => 'low',
                'money_amount' => 2455.00
            ]
        );
        CafeManagerRecord::query()->updateOrCreate(
            ['job_title' => 'Cafe Manager record 2 · Sofia Cunha Ivoryhall · Ivoryhall'],
            [
                'job_title' => 'Cafe Manager record 2 · Sofia Cunha Ivoryhall · Ivoryhall',
                'booked_for' => '2026-12-23 09:15:00',
                'charge_amt' => 2479.00,
                'reference_code' => 'Buenos Aires Reference 2',
                'priority_band' => 'normal',
                'money_amount' => 2479.00
            ]
        );
        CafeManagerRecord::query()->updateOrCreate(
            ['job_title' => 'Cafe Manager record 3 · Camila Duarte Ivoryhall · Ivoryhall'],
            [
                'job_title' => 'Cafe Manager record 3 · Camila Duarte Ivoryhall · Ivoryhall',
                'booked_for' => '2026-12-24 10:15:00',
                'charge_amt' => 2503.00,
                'reference_code' => 'Buenos Aires Reference 3',
                'priority_band' => 'high',
                'money_amount' => 2503.00
            ]
        );
        CafeManagerRecord::query()->updateOrCreate(
            ['job_title' => 'Cafe Manager record 4 · Andre Cunha Ivoryhall · Ivoryhall'],
            [
                'job_title' => 'Cafe Manager record 4 · Andre Cunha Ivoryhall · Ivoryhall',
                'booked_for' => '2026-12-25 11:15:00',
                'charge_amt' => 2527.00,
                'reference_code' => 'Buenos Aires Reference 4',
                'priority_band' => 'urgent',
                'money_amount' => 2527.00
            ]
        );
        CafeManagerParty::query()->updateOrCreate(
            ['account_name' => 'Cafe Manager party 1 · Lucia Duarte Ivoryhall · Ivoryhall'],
            [
                'account_name' => 'Cafe Manager party 1 · Lucia Duarte Ivoryhall · Ivoryhall',
                'phone_no' => 'Buenos Aires Phone 1',
                'city_name' => 'Lucia Duarte Ivoryhall',
                'open_balance' => 2466.00,
                'window_start' => '2026-12-22 08:15:00',
                'tax_amount' => 2466.00
            ]
        );
        CafeManagerParty::query()->updateOrCreate(
            ['account_name' => 'Cafe Manager party 2 · Diego Cunha Ivoryhall · Ivoryhall'],
            [
                'account_name' => 'Cafe Manager party 2 · Diego Cunha Ivoryhall · Ivoryhall',
                'phone_no' => 'Buenos Aires Phone 2',
                'city_name' => 'Diego Cunha Ivoryhall',
                'open_balance' => 2490.00,
                'window_start' => '2026-12-23 09:15:00',
                'tax_amount' => 2490.00
            ]
        );
        CafeManagerParty::query()->updateOrCreate(
            ['account_name' => 'Cafe Manager party 3 · Valentina Duarte Ivoryhall · Ivoryhall'],
            [
                'account_name' => 'Cafe Manager party 3 · Valentina Duarte Ivoryhall · Ivoryhall',
                'phone_no' => 'Buenos Aires Phone 3',
                'city_name' => 'Valentina Duarte Ivoryhall',
                'open_balance' => 2514.00,
                'window_start' => '2026-12-24 10:15:00',
                'tax_amount' => 2514.00
            ]
        );
        CafeManagerParty::query()->updateOrCreate(
            ['account_name' => 'Cafe Manager party 4 · Noah Cunha Ivoryhall · Ivoryhall'],
            [
                'account_name' => 'Cafe Manager party 4 · Noah Cunha Ivoryhall · Ivoryhall',
                'phone_no' => 'Buenos Aires Phone 4',
                'city_name' => 'Noah Cunha Ivoryhall',
                'open_balance' => 2538.00,
                'window_start' => '2026-12-25 11:15:00',
                'tax_amount' => 2538.00
            ]
        );
        CafeManagerCash::query()->updateOrCreate(
            ['currency_code' => 'Cafe Manager cash 1 · Isabella Duarte Ivoryhall · Ivoryhall'],
            [
                'currency_code' => 'Cafe Manager cash 1 · Isabella Duarte Ivoryhall · Ivoryhall',
                'late_fee' => 2477.00,
                'approved_flag' => true,
                'net_amount' => 2477.00,
                'tax_amount' => 2477.00,
                'receipt_sent' => true
            ]
        );
        CafeManagerCash::query()->updateOrCreate(
            ['currency_code' => 'Cafe Manager cash 2 · Leo Cunha Ivoryhall · Ivoryhall'],
            [
                'currency_code' => 'Cafe Manager cash 2 · Leo Cunha Ivoryhall · Ivoryhall',
                'late_fee' => 2501.00,
                'approved_flag' => false,
                'net_amount' => 2501.00,
                'tax_amount' => 2501.00,
                'receipt_sent' => false
            ]
        );
        CafeManagerCash::query()->updateOrCreate(
            ['currency_code' => 'Cafe Manager cash 3 · Maya Duarte Ivoryhall · Ivoryhall'],
            [
                'currency_code' => 'Cafe Manager cash 3 · Maya Duarte Ivoryhall · Ivoryhall',
                'late_fee' => 2525.00,
                'approved_flag' => true,
                'net_amount' => 2525.00,
                'tax_amount' => 2525.00,
                'receipt_sent' => true
            ]
        );
        CafeManagerCash::query()->updateOrCreate(
            ['currency_code' => 'Cafe Manager cash 4 · Owen Cunha Ivoryhall · Ivoryhall'],
            [
                'currency_code' => 'Cafe Manager cash 4 · Owen Cunha Ivoryhall · Ivoryhall',
                'late_fee' => 2549.00,
                'approved_flag' => false,
                'net_amount' => 2549.00,
                'tax_amount' => 2549.00,
                'receipt_sent' => false
            ]
        );
        CafeManagerCrew::query()->updateOrCreate(
            ['phone_no' => 'Cafe Manager crew 1 · Mateo Duarte Ivoryhall · Ivoryhall'],
            [
                'phone_no' => 'Cafe Manager crew 1 · Mateo Duarte Ivoryhall · Ivoryhall',
                'hours_week' => 77,
                'review_on' => '2026-12-22',
                'badge_code' => 'Buenos Aires Badge 1',
                'emergency_name' => 'Mateo Duarte Ivoryhall',
                'language_name' => 'Mateo Duarte Ivoryhall'
            ]
        );
        CafeManagerCrew::query()->updateOrCreate(
            ['phone_no' => 'Cafe Manager crew 2 · Sofia Cunha Ivoryhall · Ivoryhall'],
            [
                'phone_no' => 'Cafe Manager crew 2 · Sofia Cunha Ivoryhall · Ivoryhall',
                'hours_week' => 82,
                'review_on' => '2026-12-23',
                'badge_code' => 'Buenos Aires Badge 2',
                'emergency_name' => 'Sofia Cunha Ivoryhall',
                'language_name' => 'Sofia Cunha Ivoryhall'
            ]
        );
        CafeManagerCrew::query()->updateOrCreate(
            ['phone_no' => 'Cafe Manager crew 3 · Camila Duarte Ivoryhall · Ivoryhall'],
            [
                'phone_no' => 'Cafe Manager crew 3 · Camila Duarte Ivoryhall · Ivoryhall',
                'hours_week' => 87,
                'review_on' => '2026-12-24',
                'badge_code' => 'Buenos Aires Badge 3',
                'emergency_name' => 'Camila Duarte Ivoryhall',
                'language_name' => 'Camila Duarte Ivoryhall'
            ]
        );
        CafeManagerCrew::query()->updateOrCreate(
            ['phone_no' => 'Cafe Manager crew 4 · Andre Cunha Ivoryhall · Ivoryhall'],
            [
                'phone_no' => 'Cafe Manager crew 4 · Andre Cunha Ivoryhall · Ivoryhall',
                'hours_week' => 2,
                'review_on' => '2026-12-25',
                'badge_code' => 'Buenos Aires Badge 4',
                'emergency_name' => 'Andre Cunha Ivoryhall',
                'language_name' => 'Andre Cunha Ivoryhall'
            ]
        );
        CafeManagerSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Cafe Manager supply 1 · Lucia Duarte Ivoryhall · Ivoryhall'],
            [
                'warehouse_name' => 'Cafe Manager supply 1 · Lucia Duarte Ivoryhall · Ivoryhall',
                'supply_note' => 'Cafe Manager supply 1 · Lucia Duarte Ivoryhall · Ivoryhall is a local business row for Ivoryhall in Buenos Aires, Argentina. The amount on this row is 2499.00 ARS. It belongs on the Suppliers · Cafe Manager book and is not reused by another application.',
                'tax_number' => 'Buenos Aires Tax number 1',
                'currency_code' => 'Buenos Aires Currency 1',
                'last_cost' => 2499.00,
                'contract_until' => '2026-12-22'
            ]
        );
        CafeManagerSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Cafe Manager supply 2 · Diego Cunha Ivoryhall · Ivoryhall'],
            [
                'warehouse_name' => 'Cafe Manager supply 2 · Diego Cunha Ivoryhall · Ivoryhall',
                'supply_note' => 'Cafe Manager supply 2 · Diego Cunha Ivoryhall · Ivoryhall is a local business row for Ivoryhall in Buenos Aires, Argentina. The amount on this row is 2523.00 ARS. It belongs on the Suppliers · Cafe Manager book and is not reused by another application.',
                'tax_number' => 'Buenos Aires Tax number 2',
                'currency_code' => 'Buenos Aires Currency 2',
                'last_cost' => 2523.00,
                'contract_until' => '2026-12-23'
            ]
        );
        CafeManagerSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Cafe Manager supply 3 · Valentina Duarte Ivoryhall · Ivoryhall'],
            [
                'warehouse_name' => 'Cafe Manager supply 3 · Valentina Duarte Ivoryhall · Ivoryhall',
                'supply_note' => 'Cafe Manager supply 3 · Valentina Duarte Ivoryhall · Ivoryhall is a local business row for Ivoryhall in Buenos Aires, Argentina. The amount on this row is 2547.00 ARS. It belongs on the Suppliers · Cafe Manager book and is not reused by another application.',
                'tax_number' => 'Buenos Aires Tax number 3',
                'currency_code' => 'Buenos Aires Currency 3',
                'last_cost' => 2547.00,
                'contract_until' => '2026-12-24'
            ]
        );
        CafeManagerSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Cafe Manager supply 4 · Noah Cunha Ivoryhall · Ivoryhall'],
            [
                'warehouse_name' => 'Cafe Manager supply 4 · Noah Cunha Ivoryhall · Ivoryhall',
                'supply_note' => 'Cafe Manager supply 4 · Noah Cunha Ivoryhall · Ivoryhall is a local business row for Ivoryhall in Buenos Aires, Argentina. The amount on this row is 2571.00 ARS. It belongs on the Suppliers · Cafe Manager book and is not reused by another application.',
                'tax_number' => 'Buenos Aires Tax number 4',
                'currency_code' => 'Buenos Aires Currency 4',
                'last_cost' => 2571.00,
                'contract_until' => '2026-12-25'
            ]
        );
        CafeManagerDiary::query()->updateOrCreate(
            ['witness_name' => 'Cafe Manager diary 1 · Isabella Duarte Ivoryhall · Ivoryhall'],
            [
                'witness_name' => 'Cafe Manager diary 1 · Isabella Duarte Ivoryhall · Ivoryhall',
                'attachment_ref' => 'Buenos Aires File reference 1',
                'next_step' => 'Buenos Aires Next step 1',
                'follow_up_on' => '2026-12-22',
                'entry_body' => 'Cafe Manager diary 1 · Isabella Duarte Ivoryhall · Ivoryhall is a local business row for Ivoryhall in Buenos Aires, Argentina. The amount on this row is 2510.00 ARS. It belongs on the Diary · Ivoryhall book and is not reused by another application.',
                'severity' => 'info'
            ]
        );
        CafeManagerDiary::query()->updateOrCreate(
            ['witness_name' => 'Cafe Manager diary 2 · Leo Cunha Ivoryhall · Ivoryhall'],
            [
                'witness_name' => 'Cafe Manager diary 2 · Leo Cunha Ivoryhall · Ivoryhall',
                'attachment_ref' => 'Buenos Aires File reference 2',
                'next_step' => 'Buenos Aires Next step 2',
                'follow_up_on' => '2026-12-23',
                'entry_body' => 'Cafe Manager diary 2 · Leo Cunha Ivoryhall · Ivoryhall is a local business row for Ivoryhall in Buenos Aires, Argentina. The amount on this row is 2534.00 ARS. It belongs on the Diary · Ivoryhall book and is not reused by another application.',
                'severity' => 'watch'
            ]
        );
        CafeManagerDiary::query()->updateOrCreate(
            ['witness_name' => 'Cafe Manager diary 3 · Maya Duarte Ivoryhall · Ivoryhall'],
            [
                'witness_name' => 'Cafe Manager diary 3 · Maya Duarte Ivoryhall · Ivoryhall',
                'attachment_ref' => 'Buenos Aires File reference 3',
                'next_step' => 'Buenos Aires Next step 3',
                'follow_up_on' => '2026-12-24',
                'entry_body' => 'Cafe Manager diary 3 · Maya Duarte Ivoryhall · Ivoryhall is a local business row for Ivoryhall in Buenos Aires, Argentina. The amount on this row is 2558.00 ARS. It belongs on the Diary · Ivoryhall book and is not reused by another application.',
                'severity' => 'act'
            ]
        );
        CafeManagerDiary::query()->updateOrCreate(
            ['witness_name' => 'Cafe Manager diary 4 · Owen Cunha Ivoryhall · Ivoryhall'],
            [
                'witness_name' => 'Cafe Manager diary 4 · Owen Cunha Ivoryhall · Ivoryhall',
                'attachment_ref' => 'Buenos Aires File reference 4',
                'next_step' => 'Buenos Aires Next step 4',
                'follow_up_on' => '2026-12-25',
                'entry_body' => 'Cafe Manager diary 4 · Owen Cunha Ivoryhall · Ivoryhall is a local business row for Ivoryhall in Buenos Aires, Argentina. The amount on this row is 2582.00 ARS. It belongs on the Diary · Ivoryhall book and is not reused by another application.',
                'severity' => 'stop'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'cafe-manager-open'],
            [
                'title' => 'How Ivoryhall opens Cafe Manager',
                'excerpt' => 'Open Ivoryhall when the desk in Buenos Aires needs Cafe Manager handled beside payroll, vendors, and the week\'s cash.',
                'body' => 'Ivoryhall in Buenos Aires runs Cafe Manager from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'cafe-manager-monday'],
            [
                'title' => 'Cafe Manager Monday checklist',
                'category' => 'local business',
                'body' => 'Open Cafe Manager, then Money · Ivoryhall, then Diary · Ivoryhall. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
