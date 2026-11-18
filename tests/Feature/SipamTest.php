<?php

namespace Tests\Feature;

use App\Models\Aspiration;
use App\Models\Category;
use App\Models\Complaint;
use App\Models\Department;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SipamTest extends TestCase
{
    public function test_landing_page_can_be_rendered(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('SIPAM');
        $response->assertSee('Suara Anda, Perubahan untuk Daerah Kita.');
    }

    public function test_tracking_page_can_be_rendered_and_search_ticket(): void
    {
        $response = $this->get('/tracking');
        $response->assertStatus(200);

        $complaint = Complaint::first();
        if ($complaint) {
            $searchResponse = $this->get('/tracking?ticket=' . $complaint->ticket_number);
            $searchResponse->assertStatus(200);
            $searchResponse->assertSee($complaint->ticket_number);
            $searchResponse->assertSee($complaint->title);
        }
    }

    public function test_admin_can_login_and_access_admin_dashboard(): void
    {
        $admin = User::where('role', 'admin')->first();

        $response = $this->actingAs($admin)->get('/admin/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Dashboard Administrator');
    }

    public function test_petugas_can_login_and_access_petugas_dashboard(): void
    {
        $petugas = User::where('role', 'petugas')->first();

        $response = $this->actingAs($petugas)->get('/petugas/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Dashboard Petugas');
    }

    public function test_masyarakat_cannot_access_admin_dashboard(): void
    {
        $masyarakat = User::where('role', 'masyarakat')->first();

        $response = $this->actingAs($masyarakat)->get('/admin/dashboard');
        $response->assertRedirect('/masyarakat/dashboard');
    }

    public function test_masyarakat_can_create_complaint_with_auto_ticket(): void
    {
        $masyarakat = User::where('role', 'masyarakat')->first();
        $category = Category::first();

        $response = $this->actingAs($masyarakat)->post('/masyarakat/complaints', [
            'title' => 'Pengaduan Tes Otomatisasi',
            'category_id' => $category->id,
            'description' => 'Ini adalah deskripsi pengaduan tes otomatisasi sistem pengaduan daerah.',
            'location' => 'Jl. Merdeka No. 12',
            'incident_date' => date('Y-m-d'),
        ]);

        $year = date('Y');
        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('complaints', [
            'title' => 'Pengaduan Tes Otomatisasi',
            'user_id' => $masyarakat->id,
            'status' => 'Menunggu Verifikasi',
        ]);

        $created = Complaint::where('title', 'Pengaduan Tes Otomatisasi')->first();
        $this->assertStringStartsWith("SIPAM-{$year}-", $created->ticket_number);
    }

    public function test_admin_can_verify_and_assign_complaint(): void
    {
        $admin = User::where('role', 'admin')->first();
        $petugas = User::where('role', 'petugas')->first();
        $dept = Department::first();

        $complaint = Complaint::where('status', 'Menunggu Verifikasi')->first();

        if ($complaint) {
            $response = $this->actingAs($admin)->post("/admin/complaints/{$complaint->id}/verify", [
                'department_id' => $dept->id,
                'assigned_to' => $petugas->id,
                'notes' => 'Telah diverifikasi valid dan dialokasikan ke dinas teknis.',
            ]);

            $response->assertSessionHasNoErrors();
            $this->assertDatabaseHas('complaints', [
                'id' => $complaint->id,
                'status' => 'Diproses',
                'assigned_to' => $petugas->id,
                'department_id' => $dept->id,
            ]);
        }
    }

    public function test_petugas_cannot_update_to_selesai_without_resolution_notes(): void
    {
        $petugas = User::where('role', 'petugas')->first();
        $complaint = Complaint::where('assigned_to', $petugas->id)->first();

        if ($complaint) {
            $response = $this->actingAs($petugas)->post("/petugas/complaints/{$complaint->id}/status", [
                'status' => 'Selesai',
                'notes' => 'Pengerjaan lapangan sudah selesai.',
                // resolution_notes sengaja dikosongkan
            ]);

            $response->assertSessionHasErrors(['resolution_notes']);
        }
    }

    public function test_masyarakat_can_create_aspiration(): void
    {
        $masyarakat = User::where('role', 'masyarakat')->first();
        $category = Category::first();

        $response = $this->actingAs($masyarakat)->post('/masyarakat/aspirations', [
            'title' => 'Aspirasi Usulan Jalur Sepeda',
            'category_id' => $category->id,
            'content' => 'Usulan pembuatan jalur khusus pesepeda di sepanjang jalan protokol demi keselamatan dan kesehatan warga.',
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('aspirations', [
            'title' => 'Aspirasi Usulan Jalur Sepeda',
            'user_id' => $masyarakat->id,
            'status' => 'Terkirim',
        ]);
    }
}
