<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\BusinessProRecord;
use App\Models\BusinessProParty;
use App\Models\BusinessProCash;
use App\Models\BusinessProCrew;
use App\Models\BusinessProSupply;
use App\Models\BusinessProDiary;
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
                'name' => 'Fablewest Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+3300000982',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@business-pro.test'],
            [
                'name' => 'Elena Novak Fablewest',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+33000009821',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@business-pro.test'],
            [
                'name' => 'Jonas Vogel Fablewest',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+33000009822',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Fablewest',
            'legal_name' => 'Fablewest Business Pro',
            'tagline' => 'Business Pro in Paris',
            'brand_color' => '#0e7490',
            'logo_path' => 'brand/logo.svg',
            'country' => 'France',
            'city' => 'Paris',
            'currency' => 'EUR',
            'address' => '1082 Rue de Rivoli, Paris, France',
            'timezone' => 'Europe/Paris',
            'locale' => 'fr_FR',
            'company_phone' => '+3300000982',
            'company_email' => 'hello@business-pro.test',
            'whatsapp' => '3300000982',
            'service_area' => 'Paris, France',
            'tax_name' => 'TVA',
            'tax_rate' => '20',
            'invoice_prefix' => 'FABL-0982',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                BusinessProRecord::query()->updateOrCreate(
            ['job_title' => 'Business Pro record 1 · Elena Novak Fablewest · Fablewest'],
            [
                'job_title' => 'Business Pro record 1 · Elena Novak Fablewest · Fablewest',
                'booked_for' => '2026-12-11 08:15:00',
                'due_on' => '2026-12-11',
                'opened_on' => '2026-12-11',
                'handler_name' => 'Elena Novak Fablewest',
                'window_end' => '2026-12-11 08:15:00'
            ]
        );
        BusinessProRecord::query()->updateOrCreate(
            ['job_title' => 'Business Pro record 2 · Jonas Vogel Fablewest · Fablewest'],
            [
                'job_title' => 'Business Pro record 2 · Jonas Vogel Fablewest · Fablewest',
                'booked_for' => '2026-12-12 09:15:00',
                'due_on' => '2026-12-12',
                'opened_on' => '2026-12-12',
                'handler_name' => 'Jonas Vogel Fablewest',
                'window_end' => '2026-12-12 09:15:00'
            ]
        );
        BusinessProRecord::query()->updateOrCreate(
            ['job_title' => 'Business Pro record 3 · Ines Novak Fablewest · Fablewest'],
            [
                'job_title' => 'Business Pro record 3 · Ines Novak Fablewest · Fablewest',
                'booked_for' => '2026-12-13 10:15:00',
                'due_on' => '2026-12-13',
                'opened_on' => '2026-12-13',
                'handler_name' => 'Ines Novak Fablewest',
                'window_end' => '2026-12-13 10:15:00'
            ]
        );
        BusinessProRecord::query()->updateOrCreate(
            ['job_title' => 'Business Pro record 4 · Hugo Vogel Fablewest · Fablewest'],
            [
                'job_title' => 'Business Pro record 4 · Hugo Vogel Fablewest · Fablewest',
                'booked_for' => '2026-12-14 11:15:00',
                'due_on' => '2026-12-14',
                'opened_on' => '2026-12-14',
                'handler_name' => 'Hugo Vogel Fablewest',
                'window_end' => '2026-12-14 11:15:00'
            ]
        );
        BusinessProParty::query()->updateOrCreate(
            ['account_name' => 'Business Pro party 1 · Greta Novak Fablewest · Fablewest'],
            [
                'account_name' => 'Business Pro party 1 · Greta Novak Fablewest · Fablewest',
                'phone_no' => 'Paris Phone 1',
                'city_name' => 'Greta Novak Fablewest',
                'money_amount' => 4309.00,
                'source_name' => 'Greta Novak Fablewest',
                'sequence_no' => 84
            ]
        );
        BusinessProParty::query()->updateOrCreate(
            ['account_name' => 'Business Pro party 2 · Luca Vogel Fablewest · Fablewest'],
            [
                'account_name' => 'Business Pro party 2 · Luca Vogel Fablewest · Fablewest',
                'phone_no' => 'Paris Phone 2',
                'city_name' => 'Luca Vogel Fablewest',
                'money_amount' => 4333.00,
                'source_name' => 'Luca Vogel Fablewest',
                'sequence_no' => 89
            ]
        );
        BusinessProParty::query()->updateOrCreate(
            ['account_name' => 'Business Pro party 3 · Freya Novak Fablewest · Fablewest'],
            [
                'account_name' => 'Business Pro party 3 · Freya Novak Fablewest · Fablewest',
                'phone_no' => 'Paris Phone 3',
                'city_name' => 'Freya Novak Fablewest',
                'money_amount' => 4357.00,
                'source_name' => 'Freya Novak Fablewest',
                'sequence_no' => 4
            ]
        );
        BusinessProParty::query()->updateOrCreate(
            ['account_name' => 'Business Pro party 4 · Mateo Vogel Fablewest · Fablewest'],
            [
                'account_name' => 'Business Pro party 4 · Mateo Vogel Fablewest · Fablewest',
                'phone_no' => 'Paris Phone 4',
                'city_name' => 'Mateo Vogel Fablewest',
                'money_amount' => 4381.00,
                'source_name' => 'Mateo Vogel Fablewest',
                'sequence_no' => 9
            ]
        );
        BusinessProCash::query()->updateOrCreate(
            ['money_title' => 'Business Pro cash 1 · Clara Novak Fablewest · Fablewest'],
            [
                'money_title' => 'Business Pro cash 1 · Clara Novak Fablewest · Fablewest',
                'payer_name' => 'Clara Novak Fablewest',
                'method_name' => 'cash',
                'receipt_sent' => true,
                'currency_code' => 'Paris Currency 1',
                'money_note' => 'Business Pro cash 1 · Clara Novak Fablewest · Fablewest is a local business row for Fablewest in Paris, France. The amount on this row is 4320.00 EUR. It belongs on the Money · Fablewest book and is not reused by another application.'
            ]
        );
        BusinessProCash::query()->updateOrCreate(
            ['money_title' => 'Business Pro cash 2 · Soren Vogel Fablewest · Fablewest'],
            [
                'money_title' => 'Business Pro cash 2 · Soren Vogel Fablewest · Fablewest',
                'payer_name' => 'Soren Vogel Fablewest',
                'method_name' => 'card',
                'receipt_sent' => false,
                'currency_code' => 'Paris Currency 2',
                'money_note' => 'Business Pro cash 2 · Soren Vogel Fablewest · Fablewest is a local business row for Fablewest in Paris, France. The amount on this row is 4344.00 EUR. It belongs on the Money · Fablewest book and is not reused by another application.'
            ]
        );
        BusinessProCash::query()->updateOrCreate(
            ['money_title' => 'Business Pro cash 3 · Petra Novak Fablewest · Fablewest'],
            [
                'money_title' => 'Business Pro cash 3 · Petra Novak Fablewest · Fablewest',
                'payer_name' => 'Petra Novak Fablewest',
                'method_name' => 'transfer',
                'receipt_sent' => true,
                'currency_code' => 'Paris Currency 3',
                'money_note' => 'Business Pro cash 3 · Petra Novak Fablewest · Fablewest is a local business row for Fablewest in Paris, France. The amount on this row is 4368.00 EUR. It belongs on the Money · Fablewest book and is not reused by another application.'
            ]
        );
        BusinessProCash::query()->updateOrCreate(
            ['money_title' => 'Business Pro cash 4 · Nolan Vogel Fablewest · Fablewest'],
            [
                'money_title' => 'Business Pro cash 4 · Nolan Vogel Fablewest · Fablewest',
                'payer_name' => 'Nolan Vogel Fablewest',
                'method_name' => 'credit',
                'receipt_sent' => false,
                'currency_code' => 'Paris Currency 4',
                'money_note' => 'Business Pro cash 4 · Nolan Vogel Fablewest · Fablewest is a local business row for Fablewest in Paris, France. The amount on this row is 4392.00 EUR. It belongs on the Money · Fablewest book and is not reused by another application.'
            ]
        );
        BusinessProCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Pro crew 1 · Elena Novak Fablewest · Fablewest'],
            [
                'crew_name' => 'Business Pro crew 1 · Elena Novak Fablewest · Fablewest',
                'shift_name' => 'open',
                'hourly_rate' => 4331.00,
                'phone_no' => 'Paris Phone 1',
                'crew_note' => 'Business Pro crew 1 · Elena Novak Fablewest · Fablewest is a local business row for Fablewest in Paris, France. The amount on this row is 4331.00 EUR. It belongs on the Crew · Paris book and is not reused by another application.',
                'language_name' => 'Elena Novak Fablewest'
            ]
        );
        BusinessProCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Pro crew 2 · Jonas Vogel Fablewest · Fablewest'],
            [
                'crew_name' => 'Business Pro crew 2 · Jonas Vogel Fablewest · Fablewest',
                'shift_name' => 'mid',
                'hourly_rate' => 4355.00,
                'phone_no' => 'Paris Phone 2',
                'crew_note' => 'Business Pro crew 2 · Jonas Vogel Fablewest · Fablewest is a local business row for Fablewest in Paris, France. The amount on this row is 4355.00 EUR. It belongs on the Crew · Paris book and is not reused by another application.',
                'language_name' => 'Jonas Vogel Fablewest'
            ]
        );
        BusinessProCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Pro crew 3 · Ines Novak Fablewest · Fablewest'],
            [
                'crew_name' => 'Business Pro crew 3 · Ines Novak Fablewest · Fablewest',
                'shift_name' => 'close',
                'hourly_rate' => 4379.00,
                'phone_no' => 'Paris Phone 3',
                'crew_note' => 'Business Pro crew 3 · Ines Novak Fablewest · Fablewest is a local business row for Fablewest in Paris, France. The amount on this row is 4379.00 EUR. It belongs on the Crew · Paris book and is not reused by another application.',
                'language_name' => 'Ines Novak Fablewest'
            ]
        );
        BusinessProCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Pro crew 4 · Hugo Vogel Fablewest · Fablewest'],
            [
                'crew_name' => 'Business Pro crew 4 · Hugo Vogel Fablewest · Fablewest',
                'shift_name' => 'night',
                'hourly_rate' => 4403.00,
                'phone_no' => 'Paris Phone 4',
                'crew_note' => 'Business Pro crew 4 · Hugo Vogel Fablewest · Fablewest is a local business row for Fablewest in Paris, France. The amount on this row is 4403.00 EUR. It belongs on the Crew · Paris book and is not reused by another application.',
                'language_name' => 'Hugo Vogel Fablewest'
            ]
        );
        BusinessProSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Pro supply 1 · Greta Novak Fablewest · Fablewest'],
            [
                'supplier_name' => 'Business Pro supply 1 · Greta Novak Fablewest · Fablewest',
                'sku_code' => 'Paris Supplier SKU 1',
                'pack_qty' => 84,
                'contact_name' => 'Greta Novak Fablewest',
                'tax_number' => 'Paris Tax number 1',
                'currency_code' => 'Paris Currency 1'
            ]
        );
        BusinessProSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Pro supply 2 · Luca Vogel Fablewest · Fablewest'],
            [
                'supplier_name' => 'Business Pro supply 2 · Luca Vogel Fablewest · Fablewest',
                'sku_code' => 'Paris Supplier SKU 2',
                'pack_qty' => 89,
                'contact_name' => 'Luca Vogel Fablewest',
                'tax_number' => 'Paris Tax number 2',
                'currency_code' => 'Paris Currency 2'
            ]
        );
        BusinessProSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Pro supply 3 · Freya Novak Fablewest · Fablewest'],
            [
                'supplier_name' => 'Business Pro supply 3 · Freya Novak Fablewest · Fablewest',
                'sku_code' => 'Paris Supplier SKU 3',
                'pack_qty' => 4,
                'contact_name' => 'Freya Novak Fablewest',
                'tax_number' => 'Paris Tax number 3',
                'currency_code' => 'Paris Currency 3'
            ]
        );
        BusinessProSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Pro supply 4 · Mateo Vogel Fablewest · Fablewest'],
            [
                'supplier_name' => 'Business Pro supply 4 · Mateo Vogel Fablewest · Fablewest',
                'sku_code' => 'Paris Supplier SKU 4',
                'pack_qty' => 9,
                'contact_name' => 'Mateo Vogel Fablewest',
                'tax_number' => 'Paris Tax number 4',
                'currency_code' => 'Paris Currency 4'
            ]
        );
        BusinessProDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Pro diary 1 · Clara Novak Fablewest · Fablewest'],
            [
                'entry_title' => 'Business Pro diary 1 · Clara Novak Fablewest · Fablewest',
                'happened_at' => '2026-12-11 08:15:00',
                'location_name' => 'Clara Novak Fablewest',
                'entry_body' => 'Business Pro diary 1 · Clara Novak Fablewest · Fablewest is a local business row for Fablewest in Paris, France. The amount on this row is 4353.00 EUR. It belongs on the Diary · Fablewest book and is not reused by another application.',
                'attachment_ref' => 'Paris File reference 1',
                'cost_impact' => 4353.00
            ]
        );
        BusinessProDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Pro diary 2 · Soren Vogel Fablewest · Fablewest'],
            [
                'entry_title' => 'Business Pro diary 2 · Soren Vogel Fablewest · Fablewest',
                'happened_at' => '2026-12-12 09:15:00',
                'location_name' => 'Soren Vogel Fablewest',
                'entry_body' => 'Business Pro diary 2 · Soren Vogel Fablewest · Fablewest is a local business row for Fablewest in Paris, France. The amount on this row is 4377.00 EUR. It belongs on the Diary · Fablewest book and is not reused by another application.',
                'attachment_ref' => 'Paris File reference 2',
                'cost_impact' => 4377.00
            ]
        );
        BusinessProDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Pro diary 3 · Petra Novak Fablewest · Fablewest'],
            [
                'entry_title' => 'Business Pro diary 3 · Petra Novak Fablewest · Fablewest',
                'happened_at' => '2026-12-13 10:15:00',
                'location_name' => 'Petra Novak Fablewest',
                'entry_body' => 'Business Pro diary 3 · Petra Novak Fablewest · Fablewest is a local business row for Fablewest in Paris, France. The amount on this row is 4401.00 EUR. It belongs on the Diary · Fablewest book and is not reused by another application.',
                'attachment_ref' => 'Paris File reference 3',
                'cost_impact' => 4401.00
            ]
        );
        BusinessProDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Pro diary 4 · Nolan Vogel Fablewest · Fablewest'],
            [
                'entry_title' => 'Business Pro diary 4 · Nolan Vogel Fablewest · Fablewest',
                'happened_at' => '2026-12-14 11:15:00',
                'location_name' => 'Nolan Vogel Fablewest',
                'entry_body' => 'Business Pro diary 4 · Nolan Vogel Fablewest · Fablewest is a local business row for Fablewest in Paris, France. The amount on this row is 4425.00 EUR. It belongs on the Diary · Fablewest book and is not reused by another application.',
                'attachment_ref' => 'Paris File reference 4',
                'cost_impact' => 4425.00
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'business-pro-open'],
            [
                'title' => 'How Fablewest opens Business Pro',
                'excerpt' => 'Paris is where Fablewest put Business Pro. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Fablewest in Paris runs Business Pro from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'business-pro-monday'],
            [
                'title' => 'Business Pro Monday checklist',
                'category' => 'local business',
                'body' => 'Open Business Pro, then Money · Fablewest, then Diary · Fablewest. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
