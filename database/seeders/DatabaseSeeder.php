<?php

namespace Database\Seeders;

use App\Models\Aspiration;
use App\Models\Category;
use App\Models\Complaint;
use App\Models\ComplaintHistory;
use App\Models\ComplaintResponse;
use App\Models\Department;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Data Instansi (Departments)
        $dpupr = Department::create([
            'name' => 'Dinas Pekerjaan Umum dan Penataan Ruang',
            'code' => 'DPUPR',
            'description' => 'Bertanggung jawab atas infrastruktur jalan, jembatan, drainase, dan penataan ruang daerah.',
            'phone' => '(021) 87654321',
            'email' => 'dpupr@daerah.go.id',
            'address' => 'Jl. Pahlawan No. 10, Kompleks Perkantoran Pemda',
        ]);

        $dlh = Department::create([
            'name' => 'Dinas Lingkungan Hidup',
            'code' => 'DLH',
            'description' => 'Bertanggung jawab atas pengelolaan persampahan, kebersihan lingkungan, dan pertamanan.',
            'phone' => '(021) 87654322',
            'email' => 'dlh@daerah.go.id',
            'address' => 'Jl. Pemuda No. 15, Kompleks Perkantoran Pemda',
        ]);

        $dishub = Department::create([
            'name' => 'Dinas Perhubungan',
            'code' => 'DISHUB',
            'description' => 'Bertanggung jawab atas lalu lintas, rambu jalan, lampu penerangan jalan (PJU), dan transportasi publik.',
            'phone' => '(021) 87654323',
            'email' => 'dishub@daerah.go.id',
            'address' => 'Jl. Lingkar Luar No. 8',
        ]);

        $satpolpp = Department::create([
            'name' => 'Satuan Polisi Pamong Praja',
            'code' => 'SATPOLPP',
            'description' => 'Menegakkan peraturan daerah dan memelihara ketertiban serta ketenteraman umum.',
            'phone' => '(021) 87654324',
            'email' => 'satpolpp@daerah.go.id',
            'address' => 'Jl. Pemda Raya No. 1',
        ]);

        $dinkes = Department::create([
            'name' => 'Dinas Kesehatan',
            'code' => 'DINKES',
            'description' => 'Bertanggung jawab atas pelayanan kesehatan masyarakat, puskesmas, dan fasilitas kesehatan daerah.',
            'phone' => '(021) 87654325',
            'email' => 'dinkes@daerah.go.id',
            'address' => 'Jl. Sehat No. 3',
        ]);

        // 2. Data Kategori (Categories)
        $catJalan = Category::create([
            'name' => 'Jalan & Jembatan Rusak',
            'slug' => 'jalan-dan-jembatan-rusak',
            'description' => 'Pengaduan jalan berlubang, aspal terkelupas, jembatan rusak, atau trotoar jebol.',
            'department_id' => $dpupr->id,
            'is_active' => true,
        ]);

        $catSampah = Category::create([
            'name' => 'Sampah & Kebersihan Lingkungan',
            'slug' => 'sampah-dan-kebersihan-lingkungan',
            'description' => 'Pengaduan tumpukan sampah liar, TPS overload, dan pembersihan saluran tersumbat.',
            'department_id' => $dlh->id,
            'is_active' => true,
        ]);

        $catPJU = Category::create([
            'name' => 'Penerangan Jalan Umum (PJU)',
            'slug' => 'penerangan-jalan-umum',
            'description' => 'Lampu jalan padam, tiang PJU roboh, atau korsleting kelistrikan lampu jalan.',
            'department_id' => $dishub->id,
            'is_active' => true,
        ]);

        $catKetertiban = Category::create([
            'name' => 'Ketertiban Umum & PKL',
            'slug' => 'ketertiban-umum-dan-pkl',
            'description' => 'Pelanggaran fasilitas umum, kebisingan larut malam, PKL mengganggu jalan/trotoar.',
            'department_id' => $satpolpp->id,
            'is_active' => true,
        ]);

        $catDrainase = Category::create([
            'name' => 'Saluran Air & Banjir',
            'slug' => 'saluran-air-dan-banjir',
            'description' => 'Drainase mampet, tanggul jebol, atau genangan air saat hujan.',
            'department_id' => $dpupr->id,
            'is_active' => true,
        ]);

        $catKesehatan = Category::create([
            'name' => 'Pelayanan Kesehatan',
            'slug' => 'pelayanan-kesehatan',
            'description' => 'Keluhan pelayanan puskesmas/RSUD, fogging nyamuk, obat-obatan daerah.',
            'department_id' => $dinkes->id,
            'is_active' => true,
        ]);

        // 3. Data Pengguna (Users)
        // Admin
        $admin = User::create([
            'name' => 'Administrator SIPAM',
            'email' => 'admin@sipam.go.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '081234567890',
            'address' => 'Gedung Pusat Pengaduan Pemda Lt. 2',
        ]);

        // Petugas DPUPR
        $petugas1 = User::create([
            'name' => 'Budi Santoso, S.T.',
            'email' => 'petugas@sipam.go.id',
            'password' => Hash::make('password'),
            'role' => 'petugas',
            'phone' => '081234567891',
            'address' => 'Kantor DPUPR Bidang Bina Marga',
            'department_id' => $dpupr->id,
        ]);

        // Petugas DLH
        $petugas2 = User::create([
            'name' => 'Siti Rahmawati, S.Si.',
            'email' => 'petugas.dlh@sipam.go.id',
            'password' => Hash::make('password'),
            'role' => 'petugas',
            'phone' => '081234567892',
            'address' => 'Kantor Dinas Lingkungan Hidup',
            'department_id' => $dlh->id,
        ]);

        // Petugas Dishub
        $petugas3 = User::create([
            'name' => 'Agus Pratama, S.Tr.Tra.',
            'email' => 'petugas.dishub@sipam.go.id',
            'password' => Hash::make('password'),
            'role' => 'petugas',
            'phone' => '081234567893',
            'address' => 'Kantor Dinas Perhubungan',
            'department_id' => $dishub->id,
        ]);

        // Masyarakat 1
        $masyarakat1 = User::create([
            'name' => 'Ahmad Hidayat',
            'email' => 'masyarakat@sipam.go.id',
            'password' => Hash::make('password'),
            'role' => 'masyarakat',
            'nik' => '3201012304950001',
            'phone' => '081234567894',
            'address' => 'Jl. Merdeka No. 45, RT 02/RW 05, Kelurahan Sukamaju',
        ]);

        // Masyarakat 2
        $masyarakat2 = User::create([
            'name' => 'Dewi Lestari',
            'email' => 'dewi@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'masyarakat',
            'nik' => '3201016508980002',
            'phone' => '081234567895',
            'address' => 'Perumahan Indah Asri Blok C-12, Kelurahan Melati',
        ]);

        // 4. Data Contoh Pengaduan (Complaints) & Histories & Responses
        $year = date('Y');

        // Pengaduan 1: Menunggu Verifikasi
        $comp1 = Complaint::create([
            'ticket_number' => "SIPAM-{$year}-000001",
            'user_id' => $masyarakat1->id,
            'category_id' => $catDrainase->id,
            'department_id' => null,
            'assigned_to' => null,
            'title' => 'Saluran drainase mampet menyebabkan air meluap ke pekarangan',
            'description' => 'Saluran pembuangan air di depan gang Rt 02 mampet akibat sedimen lumpur dan sampah plastik, setiap hujan lebat air langsung menggenang setinggi 20 cm.',
            'location' => 'Jl. Melati Gang 3 RT 02/RW 04, Kelurahan Sukamaju',
            'incident_date' => now()->subDays(2)->format('Y-m-d'),
            'status' => 'Menunggu Verifikasi',
        ]);
        ComplaintHistory::create([
            'complaint_id' => $comp1->id,
            'user_id' => $masyarakat1->id,
            'action' => 'Pengaduan Dibuat',
            'status' => 'Menunggu Verifikasi',
            'notes' => 'Pengaduan berhasil diajukan oleh masyarakat dan menunggu verifikasi dari admin.',
        ]);

        // Pengaduan 2: Diproses (ditugaskan ke Budi Santoso / DPUPR)
        $comp2 = Complaint::create([
            'ticket_number' => "SIPAM-{$year}-000002",
            'user_id' => $masyarakat1->id,
            'category_id' => $catJalan->id,
            'department_id' => $dpupr->id,
            'assigned_to' => $petugas1->id,
            'title' => 'Jalan berlubang cukup dalam membahayakan pengendara motor',
            'description' => 'Terdapat lubang besar dengan kedalaman sekitar 15 cm di dekat tikungan jembatan. Sudah ada 2 pengendara motor yang terjatuh saat malam hari.',
            'location' => 'Jl. Raya Sudirman Km 4, depan Alfamart Sukajaya',
            'incident_date' => now()->subDays(4)->format('Y-m-d'),
            'status' => 'Diproses',
            'verified_at' => now()->subDays(3),
        ]);
        ComplaintHistory::create([
            'complaint_id' => $comp2->id,
            'user_id' => $masyarakat1->id,
            'action' => 'Pengaduan Dibuat',
            'status' => 'Menunggu Verifikasi',
            'notes' => 'Pengaduan didaftarkan ke sistem.',
        ]);
        ComplaintHistory::create([
            'complaint_id' => $comp2->id,
            'user_id' => $admin->id,
            'action' => 'Diverifikasi & Ditugaskan',
            'status' => 'Diproses',
            'notes' => 'Pengaduan valid. Diteruskan ke Dinas PUPR dan ditugaskan kepada Budi Santoso, S.T. untuk inspeksi lapangan.',
        ]);
        ComplaintResponse::create([
            'complaint_id' => $comp2->id,
            'user_id' => $petugas1->id,
            'response' => 'Halo Bapak Ahmad, tim teknis DPUPR sudah melakukan survei lokasi pagi ini. Pengaspalan tambal sulam (patching) dijadwalkan besok lusa bersama tim pemeliharaan jalan.',
        ]);

        // Pengaduan 3: Menunggu Informasi
        $comp3 = Complaint::create([
            'ticket_number' => "SIPAM-{$year}-000003",
            'user_id' => $masyarakat2->id,
            'category_id' => $catKetertiban->id,
            'department_id' => $satpolpp->id,
            'assigned_to' => null,
            'title' => 'Pedagang gerobak berjualan di trotoar depan sekolah',
            'description' => 'Pedagang memakai seluruh badan trotoar sehingga anak sekolah terpaksa berjalan di aspal.',
            'location' => 'Depan SDN 01 Kota',
            'incident_date' => now()->subDays(5)->format('Y-m-d'),
            'status' => 'Menunggu Informasi',
            'verified_at' => now()->subDays(4),
        ]);
        ComplaintHistory::create([
            'complaint_id' => $comp3->id,
            'user_id' => $masyarakat2->id,
            'action' => 'Pengaduan Dibuat',
            'status' => 'Menunggu Verifikasi',
            'notes' => 'Pengaduan didaftarkan.',
        ]);
        ComplaintHistory::create([
            'complaint_id' => $comp3->id,
            'user_id' => $admin->id,
            'action' => 'Menunggu Informasi Tambahan',
            'status' => 'Menunggu Informasi',
            'notes' => 'Mohon sertakan waktu kejadian/jam berdagang yang spesifik agar petugas Satpol PP dapat melakukan penertiban pada jam operasional tersebut.',
        ]);

        // Pengaduan 4: Selesai (DLH)
        $comp4 = Complaint::create([
            'ticket_number' => "SIPAM-{$year}-000004",
            'user_id' => $masyarakat1->id,
            'category_id' => $catSampah->id,
            'department_id' => $dlh->id,
            'assigned_to' => $petugas2->id,
            'title' => 'Tumpukan sampah liar di lahan kosong jalan lingkar',
            'description' => 'Tumpukan sampah plastik dan limbah rumah tangga menimbulkan bau menyengat hingga ke pemukiman warga sekitar.',
            'location' => 'Lahan kosong simpang empat Jl. Lingkar Barat',
            'incident_date' => now()->subDays(7)->format('Y-m-d'),
            'status' => 'Selesai',
            'resolution_notes' => 'Petugas DLH bersama 1 unit armada truk sampah telah mengangkut seluruh tumpukan sampah dan membersihkan area tersebut. Area kini telah dipasangi papan larangan membuang sampah.',
            'verified_at' => now()->subDays(6),
            'resolved_at' => now()->subDays(1),
        ]);
        ComplaintHistory::create([
            'complaint_id' => $comp4->id,
            'user_id' => $masyarakat1->id,
            'action' => 'Pengaduan Dibuat',
            'status' => 'Menunggu Verifikasi',
            'notes' => 'Pengaduan didaftarkan masyarakat.',
        ]);
        ComplaintHistory::create([
            'complaint_id' => $comp4->id,
            'user_id' => $admin->id,
            'action' => 'Diverifikasi & Ditugaskan',
            'status' => 'Diproses',
            'notes' => 'Diverifikasi dan dialokasikan ke Dinas Lingkungan Hidup (Petugas: Siti Rahmawati).',
        ]);
        ComplaintHistory::create([
            'complaint_id' => $comp4->id,
            'user_id' => $petugas2->id,
            'action' => 'Penyelesaian Pengaduan',
            'status' => 'Selesai',
            'notes' => 'Pembersihan tuntas dilakukan menggunakan armada truk sampah DLH. Papan larangan membuang sampah liar telah terpasang.',
        ]);
        ComplaintResponse::create([
            'complaint_id' => $comp4->id,
            'user_id' => $petugas2->id,
            'response' => 'Terima kasih atas laporannya. Lokasi sudah dibersihkan total pada pagi ini pukul 09:00 WIB oleh tim kebersihan wilayah barat.',
        ]);

        // Pengaduan 5: Ditolak
        $comp5 = Complaint::create([
            'ticket_number' => "SIPAM-{$year}-000005",
            'user_id' => $masyarakat2->id,
            'category_id' => $catJalan->id,
            'department_id' => null,
            'assigned_to' => null,
            'title' => 'Permintaan perbaikan jalan di dalam kompleks perumahan swasta',
            'description' => 'Mohon jalan di perumahan kami diperbaiki oleh pemda.',
            'location' => 'Perumahan Grand Residence Blok A',
            'incident_date' => now()->subDays(8)->format('Y-m-d'),
            'status' => 'Ditolak',
            'rejection_reason' => 'Prasarana jalan perumahan tersebut belum diserahterimakan (PSU) dari pengembang perumahan kepada pemerintah daerah, sehingga pemeliharaan masih merupakan tanggung jawab pihak pengembang.',
        ]);
        ComplaintHistory::create([
            'complaint_id' => $comp5->id,
            'user_id' => $masyarakat2->id,
            'action' => 'Pengaduan Dibuat',
            'status' => 'Menunggu Verifikasi',
            'notes' => 'Pengaduan diajukan.',
        ]);
        ComplaintHistory::create([
            'complaint_id' => $comp5->id,
            'user_id' => $admin->id,
            'action' => 'Pengaduan Ditolak',
            'status' => 'Ditolak',
            'notes' => 'Status PSU perumahan belum diserahkan ke Pemda. Silakan hubungi paguyuban/developer pengembang setempat.',
        ]);

        // 5. Data Contoh Aspirasi (Aspirations)
        Aspiration::create([
            'user_id' => $masyarakat1->id,
            'category_id' => $catPJU->id,
            'department_id' => $dishub->id,
            'title' => 'Usulan penambahan lampu penerangan jalan di sepanjang jalur rawan kriminalitas',
            'content' => 'Kami mengusulkan penambahan 5 titik lampu jalan LED di sepanjang jalur perbatasan desa yang saat ini sangat gelap di malam hari agar meminimalisir tindak kejahatan.',
            'status' => 'Direspon',
            'response' => 'Terima kasih atas usulan yang sangat membangun. Usulan penambahan PJU di lokasi ini telah dicatat dan dimasukkan dalam rencana program pengadaan PJU APBD TA berjalan.',
            'responded_by' => $petugas3->id,
            'responded_at' => now()->subDay(),
        ]);

        Aspiration::create([
            'user_id' => $masyarakat2->id,
            'category_id' => $catSampah->id,
            'department_id' => $dlh->id,
            'title' => 'Penyediaan tempat sampah pilah (organik & anorganik) di area publik alun-alun',
            'content' => 'Alangkah baiknya bila di alun-alun disediakan tempat sampah pilah 3 warna (organik, anorganik, B3) disertai poster edukasi daur ulang agar pengunjung lebih tertib membuang sampah.',
            'status' => 'Ditinjau',
        ]);

        Aspiration::create([
            'user_id' => $masyarakat1->id,
            'category_id' => $catKetertiban->id,
            'department_id' => $satpolpp->id,
            'title' => 'Peningkatan patroli keamanan lingkungan saat malam akhir pekan',
            'content' => 'Diharapkan adanya patroli terpadu Satpol PP bersama kepolisian di titik kumpul pemuda saat malam Minggu untuk mencegah aksi balap liar.',
            'status' => 'Terkirim',
        ]);
    }
}
