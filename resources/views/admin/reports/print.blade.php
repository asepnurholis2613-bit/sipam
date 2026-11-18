<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Rekapitulasi Pengaduan Masyarakat - SIPAM</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            color: #000;
            background: #fff;
            padding: 20px;
        }
        .header-kop {
            border-bottom: 3px double #000;
            padding-bottom: 15px;
            margin-bottom: 20px;
            text-align: center;
        }
        .table-print th {
            background-color: #f0f0f0 !important;
            border: 1px solid #000 !important;
            font-size: 11pt;
            text-align: center;
        }
        .table-print td {
            border: 1px solid #000 !important;
            font-size: 10.5pt;
            padding: 6px 8px;
        }
        @media print {
            .no-print { display: none !important; }
            body { padding: 0; }
        }
    </style>
</head>
<body>
    <div class="no-print mb-4 d-flex justify-content-between align-items-center bg-light p-3 border rounded">
        <div>
            <strong>Mode Pratinjau Cetak / Ekspor PDF</strong>
        </div>
        <div>
            <button onclick="window.print()" class="btn btn-primary btn-sm px-3">
                Cetak Dokumen Sekarang
            </button>
            <button onclick="window.close()" class="btn btn-secondary btn-sm">
                Tutup
            </button>
        </div>
    </div>

    <!-- Kop Surat -->
    <div class="header-kop">
        <h4 class="fw-bold mb-1 text-uppercase" style="letter-spacing: 1px;">PEMERINTAH KABUPATEN / KOTA</h4>
        <h5 class="fw-bold mb-1 text-uppercase">SISTEM INFORMASI PENGADUAN DAN ASPIRASI MASYARAKAT (SIPAM)</h5>
        <div class="small">Gedung Pusat Pelayanan Publik Terpadu Pemda Lt. 1 | Email: pengaduan@pemda.go.id | Telp: (021) 8899-7766</div>
    </div>

    <div class="text-center mb-4">
        <h5 class="fw-bold text-uppercase mb-1" style="text-decoration: underline;">REKAPITULASI LAPORAN PENGADUAN MASYARAKAT</h5>
        <div class="small">Dicetak pada: {{ now()->translatedFormat('d F Y, H:i') }} WIB</div>
    </div>

    <!-- Ringkasan Statistik -->
    <div class="row g-2 mb-3">
        <div class="col-2 border p-2 text-center">
            <div class="small fw-bold">TOTAL</div>
            <div class="fs-5 fw-bold">{{ $summary['total'] }}</div>
        </div>
        <div class="col-2 border p-2 text-center">
            <div class="small fw-bold">VERIFIKASI</div>
            <div class="fs-5 fw-bold">{{ $summary['pending'] }}</div>
        </div>
        <div class="col-2 border p-2 text-center">
            <div class="small fw-bold">DIPROSES</div>
            <div class="fs-5 fw-bold">{{ $summary['process'] }}</div>
        </div>
        <div class="col-2 border p-2 text-center">
            <div class="small fw-bold">MENUNGGU INFO</div>
            <div class="fs-5 fw-bold">{{ $summary['need_info'] }}</div>
        </div>
        <div class="col-2 border p-2 text-center">
            <div class="small fw-bold">SELESAI</div>
            <div class="fs-5 fw-bold">{{ $summary['resolved'] }}</div>
        </div>
        <div class="col-2 border p-2 text-center">
            <div class="small fw-bold">DITOLAK</div>
            <div class="fs-5 fw-bold">{{ $summary['rejected'] }}</div>
        </div>
    </div>

    <!-- Tabel Data Cetak -->
    <table class="table table-print mb-4">
        <thead>
            <tr>
                <th style="width: 30px;">No</th>
                <th>Nomor Tiket</th>
                <th>Tanggal</th>
                <th>Pelapor (NIK)</th>
                <th>Kategori</th>
                <th>Judul & Lokasi</th>
                <th>Instansi & Petugas</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($complaints as $i => $c)
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td class="fw-bold">{{ $c->ticket_number }}</td>
                    <td>{{ $c->created_at->translatedFormat('d/m/Y') }}</td>
                    <td>
                        <div>{{ $c->user ? $c->user->name : 'Anonim' }}</div>
                        <small>NIK: {{ $c->user && $c->user->nik ? $c->user->nik : '-' }}</small>
                    </td>
                    <td>{{ $c->category ? $c->category->name : '-' }}</td>
                    <td>
                        <div class="fw-semibold">{{ $c->title }}</div>
                        <small>Lokasi: {{ $c->location }}</small>
                    </td>
                    <td>
                        <div>{{ $c->department ? $c->department->code : '-' }}</div>
                        <small>{{ $c->assignedOfficer ? $c->assignedOfficer->name : 'Belum Ditugaskan' }}</small>
                    </td>
                    <td class="text-center">{{ $c->status }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center py-3">Tidak ada data laporan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Tanda Tangan -->
    <div class="d-flex justify-content-end mt-5 pt-3">
        <div class="text-center" style="width: 250px;">
            <div>Mengetahui,</div>
            <div class="mb-5">Kepala Pusat Pengaduan SIPAM</div>
            <div class="fw-bold" style="text-decoration: underline;">( Administrator SIPAM )</div>
            <div>NIP. 19850715 201001 1 002</div>
        </div>
    </div>
</body>
</html>
