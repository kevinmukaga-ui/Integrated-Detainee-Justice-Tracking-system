<?php

namespace Database\Seeders;

use App\Models\AuditLog;
use App\Models\CourtAppearance;
use App\Models\CourtCase;
use App\Models\Detainee;
use App\Models\Notification;
use App\Models\Release;
use App\Models\Station;
use App\Models\Transfer;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create the 3 Luzira Complex Stations
        $upperPrison = Station::create([
            'name' => 'Luzira Upper Prison (Maximum Security)',
            'code' => 'LUP',
            'capacity' => 1000,
            'security_level' => 'Maximum',
            'officer_in_charge' => 'Senior Superintendent of Prisons (SSP) Moses Okello',
            'phone_contact' => '+256 414 221 001',
            'location' => 'Luzira Complex, Nakawa Division, Kampala',
            'notes' => 'Houses high-security, capital remand detainees and long-term convicts.',
        ]);

        $murchisonBay = Station::create([
            'name' => 'Murchison Bay Prison',
            'code' => 'MBP',
            'capacity' => 600,
            'security_level' => 'Medium',
            'officer_in_charge' => 'Superintendent of Prisons (SP) Grace Nabukeera',
            'phone_contact' => '+256 414 221 002',
            'location' => 'Luzira Complex, Nakawa Division, Kampala',
            'notes' => 'Primary reception and medical referral center for male pre-trial detainees.',
        ]);

        $womensPrison = Station::create([
            'name' => "Luzira Women's Prison",
            'code' => 'LWP',
            'capacity' => 323,
            'security_level' => 'Medium/Maximum',
            'officer_in_charge' => 'Superintendent of Prisons (SP) Betty Kyomugisha',
            'phone_contact' => '+256 414 221 003',
            'location' => 'Luzira Complex, Nakawa Division, Kampala',
            'notes' => "Only dedicated female maximum & remand facility in the central region.",
        ]);

        // 2. Create Users for all 7 key stakeholder roles (named after the project team & real roles)
        $users = [
            [
                'name' => 'Mukaga Kevin Wanyama',
                'email' => 'admin@luzira.go.ug',
                'role' => 'admin',
                'station_id' => $upperPrison->id,
                'badge_number' => 'UPS-08241',
                'phone_number' => '0782496128',
                'institution' => 'Uganda Prisons Service - Administration',
            ],
            [
                'name' => 'Ainebyoona Mary Bridget',
                'email' => 'records@luzira.go.ug',
                'role' => 'records_officer',
                'station_id' => $upperPrison->id,
                'badge_number' => 'UPS-11042',
                'phone_number' => '0752822651',
                'institution' => 'Uganda Prisons Service - Records Unit',
            ],
            [
                'name' => 'Mutesi Susan',
                'email' => 'court@luzira.go.ug',
                'role' => 'court_liaison',
                'station_id' => $murchisonBay->id,
                'badge_number' => 'UPS-14529',
                'phone_number' => '0778688391',
                'institution' => 'Uganda Prisons Service - Court Escort Unit',
            ],
            [
                'name' => 'Ishimwe Patience Allen',
                'email' => 'it@luzira.go.ug',
                'role' => 'it_officer',
                'station_id' => $upperPrison->id,
                'badge_number' => 'UPS-IT-004',
                'phone_number' => '0705805288',
                'institution' => 'Uganda Prisons Service - ICT & PMIS Desk',
            ],
            [
                'name' => 'Byamukama Kagame Tom',
                'email' => 'registry@judiciary.go.ug',
                'role' => 'court_registry',
                'station_id' => null,
                'badge_number' => 'JUD-CR-904',
                'phone_number' => '0764046567',
                'institution' => 'Judiciary of Uganda (ECCMIS Registry)',
            ],
            [
                'name' => 'State Attorney Joseph Kigozi',
                'email' => 'prosecution@odpp.go.ug',
                'role' => 'state_attorney',
                'station_id' => null,
                'badge_number' => 'ODPP-AT-112',
                'phone_number' => '0772110224',
                'institution' => 'Office of the Director of Public Prosecutions (ODPP)',
            ],
            [
                'name' => 'Counsel Diana Namakula',
                'email' => 'legalaid@justice.org',
                'role' => 'legal_aid',
                'station_id' => null,
                'badge_number' => 'LAP-UG-309',
                'phone_number' => '0701889944',
                'institution' => 'Legal Aid Project (Uganda Law Society)',
            ],
        ];

        $createdUsers = [];
        foreach ($users as $userData) {
            $createdUsers[$userData['role']] = User::create([
                'name' => $userData['name'],
                'email' => $userData['email'],
                'password' => Hash::make('password123'),
                'role' => $userData['role'],
                'station_id' => $userData['station_id'],
                'badge_number' => $userData['badge_number'],
                'phone_number' => $userData['phone_number'],
                'institution' => $userData['institution'],
                'is_active' => true,
            ]);
        }

        $adminUser = $createdUsers['admin'];
        $recordsUser = $createdUsers['records_officer'];

        // 3. Create Court Cases (Both Capital and Non-Capital across Ugandan Courts)
        $case1 = CourtCase::create([
            'case_number' => 'HCT-00-CR-SC-0145/2026',
            'police_file_number' => 'CRB 412/2026 Jinja Road',
            'court_name' => 'High Court of Uganda (Criminal Division, Kampala)',
            'presiding_officer' => 'Hon. Justice Isaac Muwata',
            'offense_category' => 'Capital',
            'charge_title' => 'Aggravated Robbery c/s 285 & 286(2) of Penal Code Act',
            'charge_particulars' => 'The accused on or about 12th February 2026 at Banda, Nakawa Division, while armed with a dangerous weapon, robbed cash 14,000,000 UGX.',
            'prosecution_station' => 'ODPP Headquarters Criminal Department',
            'prosecutor_name' => 'Senior State Attorney Joseph Kigozi',
            'defense_counsel' => 'Counsel Diana Namakula (Legal Aid)',
            'has_legal_aid' => true,
            'filing_date' => Carbon::now()->subDays(195),
            'case_status' => 'Pre-Trial Remand',
            'created_by' => $adminUser->id,
        ]);

        $case2 = CourtCase::create([
            'case_number' => 'CR-CO-0524/2026',
            'police_file_number' => 'CRB 188/2026 Central Police Station (CPS)',
            'court_name' => "Buganda Road Chief Magistrate's Court",
            'presiding_officer' => 'Her Worship Sarah Namusoke',
            'offense_category' => 'Non-Capital',
            'charge_title' => 'Obtaining Money by False Pretences c/s 305 Penal Code Act',
            'charge_particulars' => 'The accused between January and March 2026 obtained UGX 8,500,000 falsely pretending to sell prime land in Kira Municipality.',
            'prosecution_station' => 'ODPP Buganda Road Station',
            'prosecutor_name' => 'Resident State Attorney Allan Ssebugwawo',
            'defense_counsel' => 'Counsel David Otim & Co. Advocates',
            'has_legal_aid' => false,
            'filing_date' => Carbon::now()->subDays(68),
            'case_status' => 'Hearing in Progress',
            'created_by' => $adminUser->id,
        ]);

        $case3 = CourtCase::create([
            'case_number' => 'HCT-00-CR-SC-0312/2026',
            'police_file_number' => 'CRB 602/2026 Kiira Road',
            'court_name' => 'High Court of Uganda (Criminal Division, Kampala)',
            'presiding_officer' => 'Hon. Justice Jane Frances Abodo',
            'offense_category' => 'Capital',
            'charge_title' => 'Murder c/s 188 & 189 of Penal Code Act',
            'charge_particulars' => 'Unlawfully caused the death of one Ronald Kato on 20th May 2026 at Kamwokya, Kampala.',
            'prosecution_station' => 'ODPP High Court Division',
            'prosecutor_name' => 'Senior State Attorney Joan Kagezi Desk',
            'defense_counsel' => 'Counsel Diana Namakula',
            'has_legal_aid' => true,
            'filing_date' => Carbon::now()->subDays(135),
            'case_status' => 'Pre-Trial Remand',
            'created_by' => $adminUser->id,
        ]);

        $case4 = CourtCase::create([
            'case_number' => 'NKW-00-CR-CO-0210/2026',
            'police_file_number' => 'CRB 89/2026 Nakawa Division',
            'court_name' => "Nakawa Chief Magistrate's Court",
            'presiding_officer' => 'His Worship Erias Kakooza',
            'offense_category' => 'Non-Capital',
            'charge_title' => 'Theft of Motor Vehicle c/s 254 Penal Code Act',
            'charge_particulars' => 'The accused stole a Toyota Premio UBD 219K parked at Kyambogo University gate.',
            'prosecution_station' => 'ODPP Nakawa Court Station',
            'prosecutor_name' => 'State Attorney Mary Tusiime',
            'defense_counsel' => 'Self-represented',
            'has_legal_aid' => false,
            'filing_date' => Carbon::now()->subDays(35),
            'case_status' => 'Plea Taking & Mention',
            'created_by' => $adminUser->id,
        ]);

        $case5 = CourtCase::create([
            'case_number' => 'CR-CO-0991/2026',
            'police_file_number' => 'CRB 301/2026 CPS Kampala',
            'court_name' => "Buganda Road Chief Magistrate's Court",
            'presiding_officer' => 'Her Worship Marion Mangeni',
            'offense_category' => 'Non-Capital',
            'charge_title' => 'Embezzlement c/s 268 Penal Code Act',
            'charge_particulars' => 'Embezzled funds belonging to Makerere University Business School SACCO.',
            'prosecution_station' => 'ODPP Buganda Road Station',
            'prosecutor_name' => 'Senior State Attorney Joseph Kigozi',
            'defense_counsel' => 'Counsel Andrew Kasirye',
            'has_legal_aid' => false,
            'filing_date' => Carbon::now()->subDays(12),
            'case_status' => 'Bail Application Pending',
            'created_by' => $adminUser->id,
        ]);

        // 4. Create Realistic Detainees demonstrating Uganda Remand Constitutional Watch:
        // Detainee 1: Overdue Capital Remand (195 days on remand - OVER 180-day limit!)
        $detainee1 = Detainee::create([
            'prison_number' => 'LUP/0412/2026',
            'national_id_nin' => 'CM920191028KLM',
            'first_name' => 'Ronald',
            'last_name' => 'Ssemwogerere',
            'other_names' => 'Brian',
            'gender' => 'Male',
            'date_of_birth' => '1992-06-15',
            'nationality' => 'Ugandan',
            'district_of_origin' => 'Wakiso',
            'next_of_kin_name' => 'Annet Nanyanzi (Sister)',
            'next_of_kin_phone' => '0772983741',
            'admission_date' => Carbon::now()->subDays(195)->toDateString(),
            'remand_start_date' => Carbon::now()->subDays(195)->toDateString(),
            'station_id' => $upperPrison->id,
            'cell_block' => 'Ward C-4 (Capital Remand)',
            'custody_status' => 'Remand',
            'special_category' => 'Ordinary',
            'health_notes' => 'Treated for mild hypertension. Medically fit for court.',
            'biometric_reference' => 'PMIS-BIO-LUP-9921',
            'created_by' => $recordsUser->id,
        ]);
        $detainee1->courtCases()->attach($case1->id, [
            'plea' => 'Not Guilty',
            'remand_warrant_number' => 'WAR-LUP-2026-081',
            'remand_date' => Carbon::now()->subDays(195)->toDateString(),
            'remand_expiry_review_date' => Carbon::now()->subDays(15)->toDateString(),
        ]);

        // Detainee 2: Overdue Non-Capital Remand (68 days on remand - OVER 60-day limit!)
        $detainee2 = Detainee::create([
            'prison_number' => 'MBP/0891/2026',
            'national_id_nin' => 'CM880291044ABC',
            'first_name' => 'Patrick',
            'last_name' => 'Mugisha',
            'other_names' => 'Kato',
            'gender' => 'Male',
            'date_of_birth' => '1988-11-03',
            'nationality' => 'Ugandan',
            'district_of_origin' => 'Mbarara',
            'next_of_kin_name' => 'Julius Tumusiime (Brother)',
            'next_of_kin_phone' => '0754231998',
            'admission_date' => Carbon::now()->subDays(68)->toDateString(),
            'remand_start_date' => Carbon::now()->subDays(68)->toDateString(),
            'station_id' => $murchisonBay->id,
            'cell_block' => 'Ward B-2',
            'custody_status' => 'Remand',
            'special_category' => 'Ordinary',
            'health_notes' => 'No medical complaints recorded.',
            'biometric_reference' => 'PMIS-BIO-MBP-1402',
            'created_by' => $recordsUser->id,
        ]);
        $detainee2->courtCases()->attach($case2->id, [
            'plea' => 'Not Guilty',
            'remand_warrant_number' => 'WAR-BGR-2026-302',
            'remand_date' => Carbon::now()->subDays(68)->toDateString(),
            'remand_expiry_review_date' => Carbon::now()->subDays(8)->toDateString(),
        ]);

        // Detainee 3: Critical Capital Remand (135 days on remand - warning threshold >= 120 days)
        $detainee3 = Detainee::create([
            'prison_number' => 'LUP/0598/2026',
            'national_id_nin' => 'CM950481023XYZ',
            'first_name' => 'Moses',
            'last_name' => 'Kibirige',
            'other_names' => 'Paul',
            'gender' => 'Male',
            'date_of_birth' => '1995-04-20',
            'nationality' => 'Ugandan',
            'district_of_origin' => 'Mukono',
            'next_of_kin_name' => 'Prossy Namutebi (Mother)',
            'next_of_kin_phone' => '0788334411',
            'admission_date' => Carbon::now()->subDays(135)->toDateString(),
            'remand_start_date' => Carbon::now()->subDays(135)->toDateString(),
            'station_id' => $upperPrison->id,
            'cell_block' => 'Ward A-1',
            'custody_status' => 'Remand',
            'special_category' => 'Ordinary',
            'health_notes' => 'Asthmatic, inhaler in prison pharmacy store.',
            'biometric_reference' => 'PMIS-BIO-LUP-8841',
            'created_by' => $recordsUser->id,
        ]);
        $detainee3->courtCases()->attach($case3->id, [
            'plea' => 'Not Taken',
            'remand_warrant_number' => 'WAR-HCT-2026-449',
            'remand_date' => Carbon::now()->subDays(135)->toDateString(),
            'remand_expiry_review_date' => Carbon::now()->addDays(45)->toDateString(),
        ]);

        // Detainee 4: Normal Non-Capital Remand (35 days on remand - within statutory limits)
        $detainee4 = Detainee::create([
            'prison_number' => 'MBP/1120/2026',
            'national_id_nin' => 'CM990310245BBA',
            'first_name' => 'Geoffrey',
            'last_name' => 'Kawesi',
            'other_names' => null,
            'gender' => 'Male',
            'date_of_birth' => '1999-08-12',
            'nationality' => 'Ugandan',
            'district_of_origin' => 'Masaka',
            'next_of_kin_name' => 'Florence Nakalema (Aunt)',
            'next_of_kin_phone' => '0702987112',
            'admission_date' => Carbon::now()->subDays(35)->toDateString(),
            'remand_start_date' => Carbon::now()->subDays(35)->toDateString(),
            'station_id' => $murchisonBay->id,
            'cell_block' => 'Ward D-1',
            'custody_status' => 'Remand',
            'special_category' => 'Ordinary',
            'health_notes' => 'Normal health status.',
            'biometric_reference' => 'PMIS-BIO-MBP-3310',
            'created_by' => $recordsUser->id,
        ]);
        $detainee4->courtCases()->attach($case4->id, [
            'plea' => 'Not Guilty',
            'remand_warrant_number' => 'WAR-NKW-2026-092',
            'remand_date' => Carbon::now()->subDays(35)->toDateString(),
            'remand_expiry_review_date' => Carbon::now()->addDays(25)->toDateString(),
        ]);

        // Detainee 5: Female Detainee at Luzira Women's Prison (12 days on remand)
        $detainee5 = Detainee::create([
            'prison_number' => 'LWP/0188/2026',
            'national_id_nin' => 'CF940291033WPU',
            'first_name' => 'Sarah',
            'last_name' => 'Akello',
            'other_names' => 'Mercy',
            'gender' => 'Female',
            'date_of_birth' => '1994-02-18',
            'nationality' => 'Ugandan',
            'district_of_origin' => 'Gulu',
            'next_of_kin_name' => 'Dr. Martin Okello (Uncle)',
            'next_of_kin_phone' => '0774612903',
            'admission_date' => Carbon::now()->subDays(12)->toDateString(),
            'remand_start_date' => Carbon::now()->subDays(12)->toDateString(),
            'station_id' => $womensPrison->id,
            'cell_block' => 'Female Block A',
            'custody_status' => 'Remand',
            'special_category' => 'Ordinary',
            'health_notes' => 'Under routine medical review.',
            'biometric_reference' => 'PMIS-BIO-LWP-0422',
            'created_by' => $recordsUser->id,
        ]);
        $detainee5->courtCases()->attach($case5->id, [
            'plea' => 'Not Guilty',
            'remand_warrant_number' => 'WAR-BGR-2026-881',
            'remand_date' => Carbon::now()->subDays(12)->toDateString(),
            'remand_expiry_review_date' => Carbon::now()->addDays(48)->toDateString(),
        ]);

        // 5. Create Scheduled & Upcoming Court Appearances
        // Appearance 1: Tomorrow (Upcoming Alert)
        CourtAppearance::create([
            'court_case_id' => $case2->id,
            'detainee_id' => $detainee2->id,
            'appearance_date' => Carbon::now()->addDay()->toDateString(),
            'appearance_time' => '09:00:00',
            'hearing_type' => 'Prosecution Witness Hearing',
            'appearance_status' => 'Scheduled',
            'courtroom' => 'Courtroom 2 (Chief Magistrate)',
            'escort_officer_name' => 'Corporal John Odongo',
            'production_notes' => 'Production warrant signed. Escort vehicle Van #2 assigned.',
            'next_appearance_date' => Carbon::now()->addDays(14)->toDateString(),
            'created_by' => $createdUsers['court_liaison']->id,
        ]);

        // Appearance 2: In 3 days (Upcoming Alert)
        CourtAppearance::create([
            'court_case_id' => $case1->id,
            'detainee_id' => $detainee1->id,
            'appearance_date' => Carbon::now()->addDays(3)->toDateString(),
            'appearance_time' => '10:00:00',
            'hearing_type' => 'Mandatory Bail Hearing / Remand Committal Review',
            'appearance_status' => 'Scheduled',
            'courtroom' => 'High Court Criminal Division Room 4',
            'escort_officer_name' => 'Sergeant Peter Ssenyonjo',
            'production_notes' => 'Accused overdue on remand. Defense counsel filed Section 23(6) application.',
            'created_by' => $createdUsers['court_liaison']->id,
        ]);

        // Appearance 3: In 5 days
        CourtAppearance::create([
            'court_case_id' => $case4->id,
            'detainee_id' => $detainee4->id,
            'appearance_date' => Carbon::now()->addDays(5)->toDateString(),
            'appearance_time' => '09:30:00',
            'hearing_type' => 'Bail Ruling & Mention',
            'appearance_status' => 'Scheduled',
            'courtroom' => 'Court 1 Nakawa',
            'escort_officer_name' => 'Corporal Samuel Lwanga',
            'production_notes' => 'Two sureties presented required documents.',
            'created_by' => $createdUsers['court_liaison']->id,
        ]);

        // Appearance 4: Past Appearance with Adjournment Log
        CourtAppearance::create([
            'court_case_id' => $case1->id,
            'detainee_id' => $detainee1->id,
            'appearance_date' => Carbon::now()->subDays(14)->toDateString(),
            'appearance_time' => '09:30:00',
            'hearing_type' => 'Mention & Trial Preparation',
            'appearance_status' => 'Adjourned',
            'courtroom' => 'High Court Criminal Division Room 4',
            'escort_officer_name' => 'Sergeant Peter Ssenyonjo',
            'adjournment_reason' => 'State Attorney requested adjournment; Investigating Officer was testifying in another court.',
            'next_appearance_date' => Carbon::now()->addDays(3)->toDateString(),
            'outcome_notes' => 'Detainee returned to Luzira Upper Prison on remand extension.',
            'created_by' => $createdUsers['court_liaison']->id,
        ]);

        // 6. Create Inter-Station Transfer Record
        Transfer::create([
            'detainee_id' => $detainee1->id,
            'from_station_id' => $murchisonBay->id,
            'to_station_id' => $upperPrison->id,
            'transfer_date' => Carbon::now()->subDays(90)->toDateString(),
            'transfer_reason' => 'Re-classified from Medium to Maximum Security following capital committal warrant.',
            'status' => 'Completed',
            'authorized_by' => 'Commissioner of Prisons (Custodial)',
            'escort_officer_name' => 'Principal Officer II James Mukasa',
            'notes' => 'Transfer completed safely with physical custody records handover.',
            'created_by' => $adminUser->id,
        ]);

        // 7. Create Released Detainee (Discharge Demonstration)
        $dischargedDetainee = Detainee::create([
            'prison_number' => 'MBP/0642/2026',
            'national_id_nin' => 'CM870191882KLJ',
            'first_name' => 'David',
            'last_name' => 'Okot',
            'other_names' => 'James',
            'gender' => 'Male',
            'date_of_birth' => '1987-03-10',
            'nationality' => 'Ugandan',
            'district_of_origin' => 'Amuru',
            'next_of_kin_name' => 'Rose Auma (Wife)',
            'next_of_kin_phone' => '0772091283',
            'admission_date' => Carbon::now()->subDays(80)->toDateString(),
            'remand_start_date' => Carbon::now()->subDays(80)->toDateString(),
            'station_id' => $murchisonBay->id,
            'cell_block' => 'Discharged',
            'custody_status' => 'Discharged',
            'special_category' => 'Ordinary',
            'health_notes' => 'Fit upon discharge.',
            'biometric_reference' => 'PMIS-BIO-MBP-0914',
            'created_by' => $recordsUser->id,
        ]);

        Release::create([
            'detainee_id' => $dischargedDetainee->id,
            'court_case_id' => $case2->id,
            'release_date' => Carbon::now()->subDays(3)->toDateString(),
            'release_type' => 'Bail Granted',
            'release_warrant_number' => 'REL-BGR-2026-192',
            'issuing_court' => "Buganda Road Chief Magistrate's Court",
            'verified_by_officer' => 'Superintendent Grace Nabukeera',
            'discharge_notes' => 'Release order verified with court registry; cash bail 1,000,000 UGX deposited.',
            'created_by' => $recordsUser->id,
        ]);

        // 8. Create System Notifications & Remand Alerts
        Notification::create([
            'user_id' => $adminUser->id,
            'target_role' => 'admin',
            'title' => 'Constitutional Remand Overdue Alert: LUP/0412/2026',
            'message' => 'Detainee Ronald Ssemwogerere has been on capital remand for 195 days (exceeds 180-day constitutional limit under Article 23(6)). Hearing in 3 days.',
            'category' => 'remand_alert',
            'priority' => 'critical',
            'link_url' => '/detainees/' . $detainee1->id,
            'is_read' => false,
        ]);

        Notification::create([
            'user_id' => $createdUsers['court_liaison']->id,
            'target_role' => 'court_liaison',
            'title' => 'Upcoming Court Production Tomorrow (Buganda Road)',
            'message' => 'Detainee Patrick Mugisha (MBP/0891/2026) is scheduled for Buganda Road Courtroom 2 tomorrow at 09:00 AM.',
            'category' => 'court_reminder',
            'priority' => 'warning',
            'link_url' => '/court-appearances',
            'is_read' => false,
        ]);

        Notification::create([
            'user_id' => $createdUsers['state_attorney']->id,
            'target_role' => 'state_attorney',
            'title' => 'Non-Capital Remand Alert (60 Days Exceeded)',
            'message' => 'Patrick Mugisha has spent 68 days on remand without trial completion. Mandatory right to bail applies under Section 23(6)(b).',
            'category' => 'remand_alert',
            'priority' => 'warning',
            'link_url' => '/detainees/' . $detainee2->id,
            'is_read' => false,
        ]);

        // 9. Initial Audit Logs for system transparency
        AuditLog::create([
            'user_id' => $adminUser->id,
            'user_name' => $adminUser->name,
            'user_role' => 'admin',
            'action' => 'SYSTEM_INIT',
            'module' => 'System',
            'record_id' => 1,
            'description' => 'Integrated Detainee Justice Tracking System initialized with Luzira Prison stations and baseline records.',
            'ip_address' => '127.0.0.1',
            'created_at' => Carbon::now()->subDays(5),
        ]);

        AuditLog::create([
            'user_id' => $recordsUser->id,
            'user_name' => $recordsUser->name,
            'user_role' => 'records_officer',
            'action' => 'CREATE',
            'module' => 'Detainees',
            'record_id' => $detainee1->id,
            'description' => 'Admitted capital remand detainee Ronald Ssemwogerere into Luzira Upper Prison.',
            'ip_address' => '127.0.0.1',
            'created_at' => Carbon::now()->subDays(195),
        ]);
    }
}
