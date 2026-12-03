<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\FoodTruckTrackerRecord;
use App\Models\FoodTruckTrackerParty;
use App\Models\FoodTruckTrackerCash;
use App\Models\FoodTruckTrackerCrew;
use App\Models\FoodTruckTrackerSupply;
use App\Models\FoodTruckTrackerDiary;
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
                'name' => 'Juniperhall Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+5600000886',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@food-truck-tracker.test'],
            [
                'name' => 'Mateo Pereira Juniperhall',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+56000008861',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@food-truck-tracker.test'],
            [
                'name' => 'Sofia Silva Juniperhall',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+56000008862',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Juniperhall',
            'legal_name' => 'Juniperhall Food Truck Tracker',
            'tagline' => 'Food Truck Tracker in Santiago',
            'brand_color' => '#0e7490',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Chile',
            'city' => 'Santiago',
            'currency' => 'CLP',
            'address' => '986 Avenida Providencia, Santiago, Chile',
            'timezone' => 'America/Santiago',
            'locale' => 'es_CL',
            'company_phone' => '+5600000886',
            'company_email' => 'hello@food-truck-tracker.test',
            'whatsapp' => '5600000886',
            'service_area' => 'Santiago, Chile',
            'tax_name' => 'IVA',
            'tax_rate' => '19',
            'invoice_prefix' => 'JUNI-0886',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                FoodTruckTrackerRecord::query()->updateOrCreate(
            ['job_title' => 'Food Truck Tracker record 1 · Mateo Pereira Juniperhall · Juniperhall'],
            [
                'job_title' => 'Food Truck Tracker record 1 · Mateo Pereira Juniperhall · Juniperhall',
                'booked_for' => '2026-12-23 08:15:00',
                'charge_amt' => 2474.00,
                'reference_code' => 'Santiago Reference 1',
                'channel_name' => 'Mateo Pereira Juniperhall',
                'window_end' => '2026-12-23 08:15:00'
            ]
        );
        FoodTruckTrackerRecord::query()->updateOrCreate(
            ['job_title' => 'Food Truck Tracker record 2 · Sofia Silva Juniperhall · Juniperhall'],
            [
                'job_title' => 'Food Truck Tracker record 2 · Sofia Silva Juniperhall · Juniperhall',
                'booked_for' => '2026-12-24 09:15:00',
                'charge_amt' => 2498.00,
                'reference_code' => 'Santiago Reference 2',
                'channel_name' => 'Sofia Silva Juniperhall',
                'window_end' => '2026-12-24 09:15:00'
            ]
        );
        FoodTruckTrackerRecord::query()->updateOrCreate(
            ['job_title' => 'Food Truck Tracker record 3 · Camila Pereira Juniperhall · Juniperhall'],
            [
                'job_title' => 'Food Truck Tracker record 3 · Camila Pereira Juniperhall · Juniperhall',
                'booked_for' => '2026-12-25 10:15:00',
                'charge_amt' => 2522.00,
                'reference_code' => 'Santiago Reference 3',
                'channel_name' => 'Camila Pereira Juniperhall',
                'window_end' => '2026-12-25 10:15:00'
            ]
        );
        FoodTruckTrackerRecord::query()->updateOrCreate(
            ['job_title' => 'Food Truck Tracker record 4 · Andre Silva Juniperhall · Juniperhall'],
            [
                'job_title' => 'Food Truck Tracker record 4 · Andre Silva Juniperhall · Juniperhall',
                'booked_for' => '2026-12-26 11:15:00',
                'charge_amt' => 2546.00,
                'reference_code' => 'Santiago Reference 4',
                'channel_name' => 'Andre Silva Juniperhall',
                'window_end' => '2026-12-26 11:15:00'
            ]
        );
        FoodTruckTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Food Truck Tracker party 1 · Lucia Pereira Juniperhall · Juniperhall'],
            [
                'account_name' => 'Food Truck Tracker party 1 · Lucia Pereira Juniperhall · Juniperhall',
                'phone_no' => 'Santiago Phone 1',
                'city_name' => 'Lucia Pereira Juniperhall',
                'open_balance' => 2485.00,
                'tax_amount' => 2485.00,
                'approved_flag' => true
            ]
        );
        FoodTruckTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Food Truck Tracker party 2 · Diego Silva Juniperhall · Juniperhall'],
            [
                'account_name' => 'Food Truck Tracker party 2 · Diego Silva Juniperhall · Juniperhall',
                'phone_no' => 'Santiago Phone 2',
                'city_name' => 'Diego Silva Juniperhall',
                'open_balance' => 2509.00,
                'tax_amount' => 2509.00,
                'approved_flag' => false
            ]
        );
        FoodTruckTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Food Truck Tracker party 3 · Valentina Pereira Juniperhall · Juniperhall'],
            [
                'account_name' => 'Food Truck Tracker party 3 · Valentina Pereira Juniperhall · Juniperhall',
                'phone_no' => 'Santiago Phone 3',
                'city_name' => 'Valentina Pereira Juniperhall',
                'open_balance' => 2533.00,
                'tax_amount' => 2533.00,
                'approved_flag' => true
            ]
        );
        FoodTruckTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Food Truck Tracker party 4 · Noah Silva Juniperhall · Juniperhall'],
            [
                'account_name' => 'Food Truck Tracker party 4 · Noah Silva Juniperhall · Juniperhall',
                'phone_no' => 'Santiago Phone 4',
                'city_name' => 'Noah Silva Juniperhall',
                'open_balance' => 2557.00,
                'tax_amount' => 2557.00,
                'approved_flag' => false
            ]
        );
        FoodTruckTrackerCash::query()->updateOrCreate(
            ['reference_code' => 'Food Truck Tracker cash 1 · Isabella Pereira Juniperhall · Juniperhall'],
            [
                'reference_code' => 'Food Truck Tracker cash 1 · Isabella Pereira Juniperhall · Juniperhall',
                'money_note' => 'Food Truck Tracker cash 1 · Isabella Pereira Juniperhall · Juniperhall is a local business row for Juniperhall in Santiago, Chile. The amount on this row is 2496.00 CLP. It belongs on the Money · Juniperhall book and is not reused by another application.',
                'net_amount' => 2496.00,
                'paid_amount' => 2496.00,
                'method_name' => 'cash',
                'money_state' => 'draft'
            ]
        );
        FoodTruckTrackerCash::query()->updateOrCreate(
            ['reference_code' => 'Food Truck Tracker cash 2 · Leo Silva Juniperhall · Juniperhall'],
            [
                'reference_code' => 'Food Truck Tracker cash 2 · Leo Silva Juniperhall · Juniperhall',
                'money_note' => 'Food Truck Tracker cash 2 · Leo Silva Juniperhall · Juniperhall is a local business row for Juniperhall in Santiago, Chile. The amount on this row is 2520.00 CLP. It belongs on the Money · Juniperhall book and is not reused by another application.',
                'net_amount' => 2520.00,
                'paid_amount' => 2520.00,
                'method_name' => 'card',
                'money_state' => 'sent'
            ]
        );
        FoodTruckTrackerCash::query()->updateOrCreate(
            ['reference_code' => 'Food Truck Tracker cash 3 · Maya Pereira Juniperhall · Juniperhall'],
            [
                'reference_code' => 'Food Truck Tracker cash 3 · Maya Pereira Juniperhall · Juniperhall',
                'money_note' => 'Food Truck Tracker cash 3 · Maya Pereira Juniperhall · Juniperhall is a local business row for Juniperhall in Santiago, Chile. The amount on this row is 2544.00 CLP. It belongs on the Money · Juniperhall book and is not reused by another application.',
                'net_amount' => 2544.00,
                'paid_amount' => 2544.00,
                'method_name' => 'transfer',
                'money_state' => 'partial'
            ]
        );
        FoodTruckTrackerCash::query()->updateOrCreate(
            ['reference_code' => 'Food Truck Tracker cash 4 · Owen Silva Juniperhall · Juniperhall'],
            [
                'reference_code' => 'Food Truck Tracker cash 4 · Owen Silva Juniperhall · Juniperhall',
                'money_note' => 'Food Truck Tracker cash 4 · Owen Silva Juniperhall · Juniperhall is a local business row for Juniperhall in Santiago, Chile. The amount on this row is 2568.00 CLP. It belongs on the Money · Juniperhall book and is not reused by another application.',
                'net_amount' => 2568.00,
                'paid_amount' => 2568.00,
                'method_name' => 'credit',
                'money_state' => 'paid'
            ]
        );
        FoodTruckTrackerCrew::query()->updateOrCreate(
            ['phone_no' => 'Food Truck Tracker crew 1 · Mateo Pereira Juniperhall · Juniperhall'],
            [
                'phone_no' => 'Food Truck Tracker crew 1 · Mateo Pereira Juniperhall · Juniperhall',
                'active_crew' => true,
                'station_name' => 'Mateo Pereira Juniperhall',
                'skill_name' => 'Mateo Pereira Juniperhall',
                'badge_code' => 'Santiago Badge 1',
                'emergency_name' => 'Mateo Pereira Juniperhall'
            ]
        );
        FoodTruckTrackerCrew::query()->updateOrCreate(
            ['phone_no' => 'Food Truck Tracker crew 2 · Sofia Silva Juniperhall · Juniperhall'],
            [
                'phone_no' => 'Food Truck Tracker crew 2 · Sofia Silva Juniperhall · Juniperhall',
                'active_crew' => false,
                'station_name' => 'Sofia Silva Juniperhall',
                'skill_name' => 'Sofia Silva Juniperhall',
                'badge_code' => 'Santiago Badge 2',
                'emergency_name' => 'Sofia Silva Juniperhall'
            ]
        );
        FoodTruckTrackerCrew::query()->updateOrCreate(
            ['phone_no' => 'Food Truck Tracker crew 3 · Camila Pereira Juniperhall · Juniperhall'],
            [
                'phone_no' => 'Food Truck Tracker crew 3 · Camila Pereira Juniperhall · Juniperhall',
                'active_crew' => true,
                'station_name' => 'Camila Pereira Juniperhall',
                'skill_name' => 'Camila Pereira Juniperhall',
                'badge_code' => 'Santiago Badge 3',
                'emergency_name' => 'Camila Pereira Juniperhall'
            ]
        );
        FoodTruckTrackerCrew::query()->updateOrCreate(
            ['phone_no' => 'Food Truck Tracker crew 4 · Andre Silva Juniperhall · Juniperhall'],
            [
                'phone_no' => 'Food Truck Tracker crew 4 · Andre Silva Juniperhall · Juniperhall',
                'active_crew' => false,
                'station_name' => 'Andre Silva Juniperhall',
                'skill_name' => 'Andre Silva Juniperhall',
                'badge_code' => 'Santiago Badge 4',
                'emergency_name' => 'Andre Silva Juniperhall'
            ]
        );
        FoodTruckTrackerSupply::query()->updateOrCreate(
            ['contact_name' => 'Food Truck Tracker supply 1 · Lucia Pereira Juniperhall · Juniperhall'],
            [
                'contact_name' => 'Food Truck Tracker supply 1 · Lucia Pereira Juniperhall · Juniperhall',
                'warehouse_name' => 'Lucia Pereira Juniperhall',
                'supply_note' => 'Food Truck Tracker supply 1 · Lucia Pereira Juniperhall · Juniperhall is a local business row for Juniperhall in Santiago, Chile. The amount on this row is 2518.00 CLP. It belongs on the Suppliers · Food Truck Tracker book and is not reused by another application.',
                'lead_days' => 78,
                'next_delivery' => '2026-12-23',
                'preferred' => true
            ]
        );
        FoodTruckTrackerSupply::query()->updateOrCreate(
            ['contact_name' => 'Food Truck Tracker supply 2 · Diego Silva Juniperhall · Juniperhall'],
            [
                'contact_name' => 'Food Truck Tracker supply 2 · Diego Silva Juniperhall · Juniperhall',
                'warehouse_name' => 'Diego Silva Juniperhall',
                'supply_note' => 'Food Truck Tracker supply 2 · Diego Silva Juniperhall · Juniperhall is a local business row for Juniperhall in Santiago, Chile. The amount on this row is 2542.00 CLP. It belongs on the Suppliers · Food Truck Tracker book and is not reused by another application.',
                'lead_days' => 83,
                'next_delivery' => '2026-12-24',
                'preferred' => false
            ]
        );
        FoodTruckTrackerSupply::query()->updateOrCreate(
            ['contact_name' => 'Food Truck Tracker supply 3 · Valentina Pereira Juniperhall · Juniperhall'],
            [
                'contact_name' => 'Food Truck Tracker supply 3 · Valentina Pereira Juniperhall · Juniperhall',
                'warehouse_name' => 'Valentina Pereira Juniperhall',
                'supply_note' => 'Food Truck Tracker supply 3 · Valentina Pereira Juniperhall · Juniperhall is a local business row for Juniperhall in Santiago, Chile. The amount on this row is 2566.00 CLP. It belongs on the Suppliers · Food Truck Tracker book and is not reused by another application.',
                'lead_days' => 88,
                'next_delivery' => '2026-12-25',
                'preferred' => true
            ]
        );
        FoodTruckTrackerSupply::query()->updateOrCreate(
            ['contact_name' => 'Food Truck Tracker supply 4 · Noah Silva Juniperhall · Juniperhall'],
            [
                'contact_name' => 'Food Truck Tracker supply 4 · Noah Silva Juniperhall · Juniperhall',
                'warehouse_name' => 'Noah Silva Juniperhall',
                'supply_note' => 'Food Truck Tracker supply 4 · Noah Silva Juniperhall · Juniperhall is a local business row for Juniperhall in Santiago, Chile. The amount on this row is 2590.00 CLP. It belongs on the Suppliers · Food Truck Tracker book and is not reused by another application.',
                'lead_days' => 3,
                'next_delivery' => '2026-12-26',
                'preferred' => false
            ]
        );
        FoodTruckTrackerDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Food Truck Tracker diary 1 · Isabella Pereira Juniperhall · Juniperhall'],
            [
                'attachment_ref' => 'Food Truck Tracker diary 1 · Isabella Pereira Juniperhall · Juniperhall',
                'cost_impact' => 2529.00,
                'next_step' => 'Santiago Next step 1',
                'follow_up_on' => '2026-12-23',
                'entry_body' => 'Food Truck Tracker diary 1 · Isabella Pereira Juniperhall · Juniperhall is a local business row for Juniperhall in Santiago, Chile. The amount on this row is 2529.00 CLP. It belongs on the Diary · Juniperhall book and is not reused by another application.',
                'severity' => 'info'
            ]
        );
        FoodTruckTrackerDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Food Truck Tracker diary 2 · Leo Silva Juniperhall · Juniperhall'],
            [
                'attachment_ref' => 'Food Truck Tracker diary 2 · Leo Silva Juniperhall · Juniperhall',
                'cost_impact' => 2553.00,
                'next_step' => 'Santiago Next step 2',
                'follow_up_on' => '2026-12-24',
                'entry_body' => 'Food Truck Tracker diary 2 · Leo Silva Juniperhall · Juniperhall is a local business row for Juniperhall in Santiago, Chile. The amount on this row is 2553.00 CLP. It belongs on the Diary · Juniperhall book and is not reused by another application.',
                'severity' => 'watch'
            ]
        );
        FoodTruckTrackerDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Food Truck Tracker diary 3 · Maya Pereira Juniperhall · Juniperhall'],
            [
                'attachment_ref' => 'Food Truck Tracker diary 3 · Maya Pereira Juniperhall · Juniperhall',
                'cost_impact' => 2577.00,
                'next_step' => 'Santiago Next step 3',
                'follow_up_on' => '2026-12-25',
                'entry_body' => 'Food Truck Tracker diary 3 · Maya Pereira Juniperhall · Juniperhall is a local business row for Juniperhall in Santiago, Chile. The amount on this row is 2577.00 CLP. It belongs on the Diary · Juniperhall book and is not reused by another application.',
                'severity' => 'act'
            ]
        );
        FoodTruckTrackerDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Food Truck Tracker diary 4 · Owen Silva Juniperhall · Juniperhall'],
            [
                'attachment_ref' => 'Food Truck Tracker diary 4 · Owen Silva Juniperhall · Juniperhall',
                'cost_impact' => 2601.00,
                'next_step' => 'Santiago Next step 4',
                'follow_up_on' => '2026-12-26',
                'entry_body' => 'Food Truck Tracker diary 4 · Owen Silva Juniperhall · Juniperhall is a local business row for Juniperhall in Santiago, Chile. The amount on this row is 2601.00 CLP. It belongs on the Diary · Juniperhall book and is not reused by another application.',
                'severity' => 'stop'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'food-truck-tracker-open'],
            [
                'title' => 'How Juniperhall opens Food Truck Tracker',
                'excerpt' => 'Santiago is where Juniperhall put Food Truck Tracker. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Juniperhall in Santiago runs Food Truck Tracker from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'food-truck-tracker-monday'],
            [
                'title' => 'Food Truck Tracker Monday checklist',
                'category' => 'local business',
                'body' => 'Open Food Truck Tracker, then Money · Juniperhall, then Diary · Juniperhall. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
