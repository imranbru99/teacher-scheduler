<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\TeacherSchedulerRecord;
use App\Models\TeacherSchedulerParty;
use App\Models\TeacherSchedulerCash;
use App\Models\TeacherSchedulerCrew;
use App\Models\TeacherSchedulerSupply;
use App\Models\TeacherSchedulerDiary;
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
                'name' => 'Sableandco Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+4800000345',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@teacher-scheduler.test'],
            [
                'name' => 'Elena Silva Sableandco',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+48000003451',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@teacher-scheduler.test'],
            [
                'name' => 'Jonas Horvat Sableandco',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+48000003452',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Sableandco',
            'legal_name' => 'Sableandco Teacher Scheduler',
            'tagline' => 'Teacher Scheduler in Warsaw',
            'brand_color' => '#6d28d9',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Poland',
            'city' => 'Warsaw',
            'currency' => 'PLN',
            'address' => '445 Nowy Swiat, Warsaw, Poland',
            'timezone' => 'Europe/Warsaw',
            'locale' => 'pl_PL',
            'company_phone' => '+4800000345',
            'company_email' => 'hello@teacher-scheduler.test',
            'whatsapp' => '4800000345',
            'service_area' => 'Warsaw, Poland',
            'tax_name' => 'VAT',
            'tax_rate' => '23',
            'invoice_prefix' => 'SABL-0345',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                TeacherSchedulerRecord::query()->updateOrCreate(
            ['student_code' => 'Teacher Scheduler record 1 · Elena Silva Sableandco · Sableandco'],
            [
                'student_code' => 'Teacher Scheduler record 1 · Elena Silva Sableandco · Sableandco',
                'course_name' => 'Elena Silva Sableandco',
                'fee_balance' => 1795.00,
                'quantity_count' => 77,
                'tax_amount' => 1795.00,
                'approved_flag' => true
            ]
        );
        TeacherSchedulerRecord::query()->updateOrCreate(
            ['student_code' => 'Teacher Scheduler record 2 · Jonas Horvat Sableandco · Sableandco'],
            [
                'student_code' => 'Teacher Scheduler record 2 · Jonas Horvat Sableandco · Sableandco',
                'course_name' => 'Jonas Horvat Sableandco',
                'fee_balance' => 1819.00,
                'quantity_count' => 82,
                'tax_amount' => 1819.00,
                'approved_flag' => false
            ]
        );
        TeacherSchedulerRecord::query()->updateOrCreate(
            ['student_code' => 'Teacher Scheduler record 3 · Ines Silva Sableandco · Sableandco'],
            [
                'student_code' => 'Teacher Scheduler record 3 · Ines Silva Sableandco · Sableandco',
                'course_name' => 'Ines Silva Sableandco',
                'fee_balance' => 1843.00,
                'quantity_count' => 87,
                'tax_amount' => 1843.00,
                'approved_flag' => true
            ]
        );
        TeacherSchedulerRecord::query()->updateOrCreate(
            ['student_code' => 'Teacher Scheduler record 4 · Hugo Horvat Sableandco · Sableandco'],
            [
                'student_code' => 'Teacher Scheduler record 4 · Hugo Horvat Sableandco · Sableandco',
                'course_name' => 'Hugo Horvat Sableandco',
                'fee_balance' => 1867.00,
                'quantity_count' => 2,
                'tax_amount' => 1867.00,
                'approved_flag' => false
            ]
        );
        TeacherSchedulerParty::query()->updateOrCreate(
            ['learner_name' => 'Teacher Scheduler party 1 · Greta Silva Sableandco · Sableandco'],
            [
                'learner_name' => 'Teacher Scheduler party 1 · Greta Silva Sableandco · Sableandco',
                'guardian_name' => 'Greta Silva Sableandco',
                'attendance_pct' => 77,
                'enrolled_on' => '2026-12-22',
                'account_name' => 'Greta Silva Sableandco',
                'phone_no' => 'Warsaw Phone 1'
            ]
        );
        TeacherSchedulerParty::query()->updateOrCreate(
            ['learner_name' => 'Teacher Scheduler party 2 · Luca Horvat Sableandco · Sableandco'],
            [
                'learner_name' => 'Teacher Scheduler party 2 · Luca Horvat Sableandco · Sableandco',
                'guardian_name' => 'Luca Horvat Sableandco',
                'attendance_pct' => 82,
                'enrolled_on' => '2026-12-23',
                'account_name' => 'Luca Horvat Sableandco',
                'phone_no' => 'Warsaw Phone 2'
            ]
        );
        TeacherSchedulerParty::query()->updateOrCreate(
            ['learner_name' => 'Teacher Scheduler party 3 · Freya Silva Sableandco · Sableandco'],
            [
                'learner_name' => 'Teacher Scheduler party 3 · Freya Silva Sableandco · Sableandco',
                'guardian_name' => 'Freya Silva Sableandco',
                'attendance_pct' => 87,
                'enrolled_on' => '2026-12-24',
                'account_name' => 'Freya Silva Sableandco',
                'phone_no' => 'Warsaw Phone 3'
            ]
        );
        TeacherSchedulerParty::query()->updateOrCreate(
            ['learner_name' => 'Teacher Scheduler party 4 · Mateo Horvat Sableandco · Sableandco'],
            [
                'learner_name' => 'Teacher Scheduler party 4 · Mateo Horvat Sableandco · Sableandco',
                'guardian_name' => 'Mateo Horvat Sableandco',
                'attendance_pct' => 2,
                'enrolled_on' => '2026-12-25',
                'account_name' => 'Mateo Horvat Sableandco',
                'phone_no' => 'Warsaw Phone 4'
            ]
        );
        TeacherSchedulerCash::query()->updateOrCreate(
            ['reference_code' => 'Teacher Scheduler cash 1 · Clara Silva Sableandco · Sableandco'],
            [
                'reference_code' => 'Teacher Scheduler cash 1 · Clara Silva Sableandco · Sableandco',
                'approved_flag' => true,
                'money_note' => 'Teacher Scheduler cash 1 · Clara Silva Sableandco · Sableandco is a education row for Sableandco in Warsaw, Poland. The amount on this row is 1817.00 PLN. It belongs on the Money · Sableandco book and is not reused by another application.',
                'issued_on' => '2026-12-22',
                'paid_amount' => 1817.00,
                'money_state' => 'draft'
            ]
        );
        TeacherSchedulerCash::query()->updateOrCreate(
            ['reference_code' => 'Teacher Scheduler cash 2 · Soren Horvat Sableandco · Sableandco'],
            [
                'reference_code' => 'Teacher Scheduler cash 2 · Soren Horvat Sableandco · Sableandco',
                'approved_flag' => false,
                'money_note' => 'Teacher Scheduler cash 2 · Soren Horvat Sableandco · Sableandco is a education row for Sableandco in Warsaw, Poland. The amount on this row is 1841.00 PLN. It belongs on the Money · Sableandco book and is not reused by another application.',
                'issued_on' => '2026-12-23',
                'paid_amount' => 1841.00,
                'money_state' => 'sent'
            ]
        );
        TeacherSchedulerCash::query()->updateOrCreate(
            ['reference_code' => 'Teacher Scheduler cash 3 · Petra Silva Sableandco · Sableandco'],
            [
                'reference_code' => 'Teacher Scheduler cash 3 · Petra Silva Sableandco · Sableandco',
                'approved_flag' => true,
                'money_note' => 'Teacher Scheduler cash 3 · Petra Silva Sableandco · Sableandco is a education row for Sableandco in Warsaw, Poland. The amount on this row is 1865.00 PLN. It belongs on the Money · Sableandco book and is not reused by another application.',
                'issued_on' => '2026-12-24',
                'paid_amount' => 1865.00,
                'money_state' => 'partial'
            ]
        );
        TeacherSchedulerCash::query()->updateOrCreate(
            ['reference_code' => 'Teacher Scheduler cash 4 · Nolan Horvat Sableandco · Sableandco'],
            [
                'reference_code' => 'Teacher Scheduler cash 4 · Nolan Horvat Sableandco · Sableandco',
                'approved_flag' => false,
                'money_note' => 'Teacher Scheduler cash 4 · Nolan Horvat Sableandco · Sableandco is a education row for Sableandco in Warsaw, Poland. The amount on this row is 1889.00 PLN. It belongs on the Money · Sableandco book and is not reused by another application.',
                'issued_on' => '2026-12-25',
                'paid_amount' => 1889.00,
                'money_state' => 'paid'
            ]
        );
        TeacherSchedulerCrew::query()->updateOrCreate(
            ['station_name' => 'Teacher Scheduler crew 1 · Elena Silva Sableandco · Sableandco'],
            [
                'station_name' => 'Teacher Scheduler crew 1 · Elena Silva Sableandco · Sableandco',
                'skill_name' => 'Elena Silva Sableandco',
                'review_on' => '2026-12-22',
                'badge_code' => 'Warsaw Badge 1',
                'emergency_name' => 'Elena Silva Sableandco',
                'shift_name' => 'open'
            ]
        );
        TeacherSchedulerCrew::query()->updateOrCreate(
            ['station_name' => 'Teacher Scheduler crew 2 · Jonas Horvat Sableandco · Sableandco'],
            [
                'station_name' => 'Teacher Scheduler crew 2 · Jonas Horvat Sableandco · Sableandco',
                'skill_name' => 'Jonas Horvat Sableandco',
                'review_on' => '2026-12-23',
                'badge_code' => 'Warsaw Badge 2',
                'emergency_name' => 'Jonas Horvat Sableandco',
                'shift_name' => 'mid'
            ]
        );
        TeacherSchedulerCrew::query()->updateOrCreate(
            ['station_name' => 'Teacher Scheduler crew 3 · Ines Silva Sableandco · Sableandco'],
            [
                'station_name' => 'Teacher Scheduler crew 3 · Ines Silva Sableandco · Sableandco',
                'skill_name' => 'Ines Silva Sableandco',
                'review_on' => '2026-12-24',
                'badge_code' => 'Warsaw Badge 3',
                'emergency_name' => 'Ines Silva Sableandco',
                'shift_name' => 'close'
            ]
        );
        TeacherSchedulerCrew::query()->updateOrCreate(
            ['station_name' => 'Teacher Scheduler crew 4 · Hugo Horvat Sableandco · Sableandco'],
            [
                'station_name' => 'Teacher Scheduler crew 4 · Hugo Horvat Sableandco · Sableandco',
                'skill_name' => 'Hugo Horvat Sableandco',
                'review_on' => '2026-12-25',
                'badge_code' => 'Warsaw Badge 4',
                'emergency_name' => 'Hugo Horvat Sableandco',
                'shift_name' => 'night'
            ]
        );
        TeacherSchedulerSupply::query()->updateOrCreate(
            ['contact_name' => 'Teacher Scheduler supply 1 · Greta Silva Sableandco · Sableandco'],
            [
                'contact_name' => 'Teacher Scheduler supply 1 · Greta Silva Sableandco · Sableandco',
                'warehouse_name' => 'Greta Silva Sableandco',
                'tax_number' => 'Warsaw Tax number 1',
                'pack_qty' => 77,
                'last_cost' => 1839.00,
                'lead_days' => 77
            ]
        );
        TeacherSchedulerSupply::query()->updateOrCreate(
            ['contact_name' => 'Teacher Scheduler supply 2 · Luca Horvat Sableandco · Sableandco'],
            [
                'contact_name' => 'Teacher Scheduler supply 2 · Luca Horvat Sableandco · Sableandco',
                'warehouse_name' => 'Luca Horvat Sableandco',
                'tax_number' => 'Warsaw Tax number 2',
                'pack_qty' => 82,
                'last_cost' => 1863.00,
                'lead_days' => 82
            ]
        );
        TeacherSchedulerSupply::query()->updateOrCreate(
            ['contact_name' => 'Teacher Scheduler supply 3 · Freya Silva Sableandco · Sableandco'],
            [
                'contact_name' => 'Teacher Scheduler supply 3 · Freya Silva Sableandco · Sableandco',
                'warehouse_name' => 'Freya Silva Sableandco',
                'tax_number' => 'Warsaw Tax number 3',
                'pack_qty' => 87,
                'last_cost' => 1887.00,
                'lead_days' => 87
            ]
        );
        TeacherSchedulerSupply::query()->updateOrCreate(
            ['contact_name' => 'Teacher Scheduler supply 4 · Mateo Horvat Sableandco · Sableandco'],
            [
                'contact_name' => 'Teacher Scheduler supply 4 · Mateo Horvat Sableandco · Sableandco',
                'warehouse_name' => 'Mateo Horvat Sableandco',
                'tax_number' => 'Warsaw Tax number 4',
                'pack_qty' => 2,
                'last_cost' => 1911.00,
                'lead_days' => 2
            ]
        );
        TeacherSchedulerDiary::query()->updateOrCreate(
            ['owner_name' => 'Teacher Scheduler diary 1 · Clara Silva Sableandco · Sableandco'],
            [
                'owner_name' => 'Teacher Scheduler diary 1 · Clara Silva Sableandco · Sableandco',
                'location_name' => 'Clara Silva Sableandco',
                'entry_body' => 'Teacher Scheduler diary 1 · Clara Silva Sableandco · Sableandco is a education row for Sableandco in Warsaw, Poland. The amount on this row is 1850.00 PLN. It belongs on the Diary · Sableandco book and is not reused by another application.',
                'severity' => 'info',
                'attachment_ref' => 'Warsaw File reference 1',
                'cost_impact' => 1850.00
            ]
        );
        TeacherSchedulerDiary::query()->updateOrCreate(
            ['owner_name' => 'Teacher Scheduler diary 2 · Soren Horvat Sableandco · Sableandco'],
            [
                'owner_name' => 'Teacher Scheduler diary 2 · Soren Horvat Sableandco · Sableandco',
                'location_name' => 'Soren Horvat Sableandco',
                'entry_body' => 'Teacher Scheduler diary 2 · Soren Horvat Sableandco · Sableandco is a education row for Sableandco in Warsaw, Poland. The amount on this row is 1874.00 PLN. It belongs on the Diary · Sableandco book and is not reused by another application.',
                'severity' => 'watch',
                'attachment_ref' => 'Warsaw File reference 2',
                'cost_impact' => 1874.00
            ]
        );
        TeacherSchedulerDiary::query()->updateOrCreate(
            ['owner_name' => 'Teacher Scheduler diary 3 · Petra Silva Sableandco · Sableandco'],
            [
                'owner_name' => 'Teacher Scheduler diary 3 · Petra Silva Sableandco · Sableandco',
                'location_name' => 'Petra Silva Sableandco',
                'entry_body' => 'Teacher Scheduler diary 3 · Petra Silva Sableandco · Sableandco is a education row for Sableandco in Warsaw, Poland. The amount on this row is 1898.00 PLN. It belongs on the Diary · Sableandco book and is not reused by another application.',
                'severity' => 'act',
                'attachment_ref' => 'Warsaw File reference 3',
                'cost_impact' => 1898.00
            ]
        );
        TeacherSchedulerDiary::query()->updateOrCreate(
            ['owner_name' => 'Teacher Scheduler diary 4 · Nolan Horvat Sableandco · Sableandco'],
            [
                'owner_name' => 'Teacher Scheduler diary 4 · Nolan Horvat Sableandco · Sableandco',
                'location_name' => 'Nolan Horvat Sableandco',
                'entry_body' => 'Teacher Scheduler diary 4 · Nolan Horvat Sableandco · Sableandco is a education row for Sableandco in Warsaw, Poland. The amount on this row is 1922.00 PLN. It belongs on the Diary · Sableandco book and is not reused by another application.',
                'severity' => 'stop',
                'attachment_ref' => 'Warsaw File reference 4',
                'cost_impact' => 1922.00
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'teacher-scheduler-open'],
            [
                'title' => 'How Sableandco opens Teacher Scheduler',
                'excerpt' => 'Teacher Scheduler is the operating desk Sableandco uses in Warsaw for education work: customers, stock, money, and the people on the campus.',
                'body' => 'Sableandco in Warsaw runs Teacher Scheduler from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'teacher-scheduler-monday'],
            [
                'title' => 'Teacher Scheduler Monday checklist',
                'category' => 'education',
                'body' => 'Open Teacher Scheduler, then Money · Sableandco, then Diary · Sableandco. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
