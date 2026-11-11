<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\CourtCase;
use App\Models\Detainee;
use App\Models\Station;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DetaineeJusticeTrackingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get('/');
        $response->assertRedirect(route('login'));
    }

    public function test_login_page_renders_successfully(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('IDJTS LUZIRA PRISON');
        $response->assertSee('admin@luzira.go.ug');
    }

    public function test_authenticated_user_can_access_dashboard(): void
    {
        $admin = User::where('email', 'admin@luzira.go.ug')->first();
        $this->actingAs($admin);

        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Luzira Complex Detainee Justice Dashboard', false);
        $response->assertSee('Luzira Upper Prison');
        $response->assertSee('Pre-Trial Remand Ratio');
    }

    public function test_quick_role_switch_works(): void
    {
        $stateAttorney = User::where('role', 'state_attorney')->first();

        $response = $this->post(route('quick.login'), [
            'user_id' => $stateAttorney->id,
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($stateAttorney);
    }

    public function test_detainee_register_lists_inmates(): void
    {
        $admin = User::where('email', 'admin@luzira.go.ug')->first();
        $this->actingAs($admin);

        $response = $this->get(route('detainees.index'));
        $response->assertStatus(200);
        $response->assertSee('Ronald');
        $response->assertSee('LUP/0412/2026');
    }

    public function test_can_admit_new_detainee_and_generate_audit_log(): void
    {
        $recordsOfficer = User::where('role', 'records_officer')->first();
        $this->actingAs($recordsOfficer);
        $station = Station::first();

        $payload = [
            'prison_number' => 'TEST/9999/26',
            'first_name' => 'John',
            'last_name' => 'Mukasa',
            'gender' => 'Male',
            'date_of_birth' => '1990-01-01',
            'nationality' => 'Ugandan',
            'district_of_origin' => 'Kampala',
            'admission_date' => Carbon::today()->toDateString(),
            'station_id' => $station->id,
            'custody_status' => 'Remand',
            'remand_start_date' => Carbon::today()->toDateString(),
            'cell_block' => 'Block T-1',
        ];

        $response = $this->post(route('detainees.store'), $payload);

        $detainee = Detainee::where('prison_number', 'TEST/9999/26')->first();
        $this->assertNotNull($detainee);
        $response->assertRedirect(route('detainees.show', $detainee));

        // Verify audit log
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'CREATE',
            'module' => 'Detainees',
            'record_id' => $detainee->id,
        ]);
    }

    public function test_constitutional_remand_limit_calculation(): void
    {
        $detainee = Detainee::where('prison_number', 'LUP/0412/2026')->first();
        $this->assertNotNull($detainee);

        // Ronald Ssemwogerere is capital remand with 195 days elapsed
        $this->assertTrue($detainee->isCapitalOffense());
        $alert = $detainee->remand_alert_level;
        $this->assertEquals('overdue', $alert['level']);
        $this->assertEquals(180, $alert['limit']);
    }

    public function test_remand_watch_page_renders_with_overdue_list(): void
    {
        $admin = User::where('email', 'admin@luzira.go.ug')->first();
        $this->actingAs($admin);

        $response = $this->get(route('remand-watch.index'));
        $response->assertStatus(200);
        $response->assertSee('Constitutional Remand Watch (Article 23(6))');
        $response->assertSee('Overdue Remand');
    }

    public function test_court_appearances_cause_list_renders_production_sheet(): void
    {
        $admin = User::where('email', 'admin@luzira.go.ug')->first();
        $this->actingAs($admin);

        $indexResponse = $this->get(route('appearances.index'));
        $indexResponse->assertStatus(200);

        $response = $this->get(route('appearances.sheet'));
        $response->assertStatus(200);
        $response->assertSee('COURT ESCORT', false);
    }

    public function test_can_view_and_edit_court_case(): void
    {
        $admin = User::where('email', 'admin@luzira.go.ug')->first();
        $this->actingAs($admin);
        $case = CourtCase::first();

        $showResponse = $this->get(route('cases.show', $case));
        $showResponse->assertStatus(200);
        $showResponse->assertSee($case->case_number);

        $editResponse = $this->get(route('cases.edit', $case));
        $editResponse->assertStatus(200);
        $editResponse->assertSee($case->case_number);
    }

    public function test_interoperability_simulation_executes_successfully(): void
    {
        $admin = User::where('email', 'admin@luzira.go.ug')->first();
        $this->actingAs($admin);

        $response = $this->post(route('interop.sync-eccmis'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('interop_logs', [
            'external_system' => 'ECCMIS',
            'direction' => 'INCOMING',
        ]);
    }

    public function test_sidebar_adapts_navigation_links_per_user_role(): void
    {
        // 1. State Attorney (ODPP) - Should see Prosecution Cases & Remand Watch, but NOT Prison Transfers or Discharges
        $stateAttorney = User::where('role', 'state_attorney')->first();
        $this->actingAs($stateAttorney);
        $res = $this->get('/');
        $res->assertStatus(200);
        $res->assertSee('Prosecution Desk');
        $res->assertSee('Remand Watch (Art. 23)');
        $res->assertSee('Court Cases');
        $res->assertDontSee('Transfers');
        $res->assertDontSee('Discharges');
        $res->assertDontSee('Audit Logs');

        // 2. Records Officer (Uganda Prisons Service) - Sees Custody, Transfers, Discharges, but NOT IT Audit Logs or Interop
        $recordsOfficer = User::where('role', 'records_officer')->first();
        $this->actingAs($recordsOfficer);
        $res = $this->get('/');
        $res->assertStatus(200);
        $res->assertSee('Inmate Custody');
        $res->assertSee('Detainees');
        $res->assertSee('Transfers');
        $res->assertSee('Discharges');
        $res->assertDontSee('Interoperability');
        $res->assertDontSee('Audit Logs');

        // 3. Court Registry (Judiciary) - Sees Judicial Registry & ECCMIS, but NOT Prison Transfers
        $courtRegistry = User::where('role', 'court_registry')->first();
        $this->actingAs($courtRegistry);
        $res = $this->get('/');
        $res->assertStatus(200);
        $res->assertSee('Judicial Registry');
        $res->assertSee('Court Cases');
        $res->assertSee('Court Calendar');
        $res->assertSee('Interoperability');
        $res->assertDontSee('Transfers');
    }
}
