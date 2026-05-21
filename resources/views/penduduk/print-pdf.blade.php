<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Data Warga - {{ $warga->nama }}</title>
    <style>
        @page {
            margin: 1.5cm;
            size: A4;
        }

        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 11pt;
            line-height: 1.3;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 3px solid #000;
            padding-bottom: 10px;
        }

        .header h2 {
            margin: 5px 0;
            font-size: 14pt;
            font-weight: bold;
            text-transform: uppercase;
        }

        .header h3 {
            margin: 5px 0;
            font-size: 12pt;
            font-weight: bold;
        }

        .form-title {
            text-align: center;
            margin: 20px 0;
            font-size: 12pt;
            font-weight: bold;
            text-decoration: underline;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        table.bordered {
            border: 1px solid #000;
        }

        table.bordered td,
        table.bordered th {
            border: 1px solid #000;
            padding: 5px 8px;
        }

        .label {
            width: 35%;
            font-weight: normal;
        }

        .separator {
            width: 5%;
            text-align: center;
        }

        .value {
            width: 60%;
        }

        .checkbox-table {
            margin: 10px 0;
        }

        .checkbox-table td {
            padding: 3px 5px;
            vertical-align: top;
        }

        .check-item {
            display: inline-block;
            margin-right: 20px;
            margin-bottom: 5px;
        }

        .check-box {
            display: inline-block;
            width: 12px;
            height: 12px;
            border: 1px solid #000;
            margin-right: 5px;
            text-align: center;
            line-height: 11px;
        }

        .check-box.checked {
            background-color: #000;
        }

        .signature-section {
            margin-top: 30px;
            display: table;
            width: 100%;
        }

        .signature-box {
            display: table-cell;
            width: 50%;
            text-align: center;
            vertical-align: top;
        }

        .signature-space {
            height: 80px;
        }

        .section-title {
            font-weight: bold;
            margin: 15px 0 10px 0;
            background-color: #f0f0f0;
            padding: 5px;
        }

        .no-border {
            border: none !important;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }
    </style>
</head>

<body>
    <!-- Header -->
    <div class="header">
        <h2>PEMERINTAH KABUPATEN TOBA</h2>
        <h3>KECAMATAN {{ strtoupper($kecamatan->value ?? '') }}</h3>
        <h3>DESA {{ strtoupper($nama_desa->value ?? '') }}</h3>
        <div style="margin-top: 10px;">
            Alamat: {{ strtoupper($nama_desa->value ?? '') }} Kec. {{ strtoupper($kecamatan->value ?? '') }}
            Kab. {{ strtoupper($kabupaten->value ?? '') }} Prov. {{ strtoupper($provinsi->value ?? '') }}
        </div>
    </div>

    <!-- Form Title -->
    <div class="form-title">
        FORMULIR DATA DASAWISMA<br>
        (Keluarga Sejahtera)
    </div>

    <!-- Data Pribadi -->
    <table class="bordered">
        <tr>
            <td class="label">1. Nomor Registrasi</td>
            <td class="separator">:</td>
            <td class="value">{{ $warga->no_registrasi ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">2. NIK</td>
            <td class="separator">:</td>
            <td class="value">{{ $warga->nik }}</td>
        </tr>
        <tr>
            <td class="label">3. Nama Lengkap</td>
            <td class="separator">:</td>
            <td class="value">{{ strtoupper($warga->nama) }}</td>
        </tr>
        <tr>
            <td class="label">4. Tempat/Tanggal Lahir</td>
            <td class="separator">:</td>
            <td class="value">
                {{ strtoupper($warga->tempat_lahir ?? '-') }},
                {{ $warga->tanggal_lahir ? \Carbon\Carbon::parse($warga->tanggal_lahir)->format('d F Y') : '-' }}
            </td>
        </tr>
        <tr>
            <td class="label">5. Jenis Kelamin</td>
            <td class="separator">:</td>
            <td class="value">{{ $warga->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
        </tr>
        <tr>
            <td class="label">6. Agama</td>
            <td class="separator">:</td>
            <td class="value">{{ $warga->agama->nama ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">7. Pendidikan Terakhir</td>
            <td class="separator">:</td>
            <td class="value">{{ $warga->pendidikan->nama ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">8. Pekerjaan</td>
            <td class="separator">:</td>
            <td class="value">{{ $warga->pekerjaan->nama ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">9. Status Perkawinan</td>
            <td class="separator">:</td>
            <td class="value">{{ $warga->statusPerkawinan->nama ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">10. Status Dalam Keluarga</td>
            <td class="separator">:</td>
            <td class="value">{{ $warga->peranKeluarga->nama ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">11. Hubungan Dalam Keluarga</td>
            <td class="separator">:</td>
            <td class="value">{{ $warga->statusKeluarga->nama ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">12. Alamat Lengkap</td>
            <td class="separator">:</td>
            <td class="value">{{ strtoupper($warga->alamat ?? '-') }}</td>
        </tr>
        <tr>
            <td class="label">13. Nomor Telepon/HP</td>
            <td class="separator">:</td>
            <td class="value">{{ $warga->no_hp ?? '-' }}</td>
        </tr>
    </table>

    <!-- Status Program -->
    <div class="section-title">II. STATUS PROGRAM DAN KEGIATAN</div>

    <table class="bordered">
        <tr>
            <td class="label">14. Akseptor KB</td>
            <td class="separator">:</td>
            <td class="value">
                {{ $warga->status_akseptor ?? 'Tidak' }}
                @if ($warga->status_akseptor == 'Ya' && $warga->jenisAkseptor)
                    ({{ $warga->jenisAkseptor->nama ?? '-' }})
                @endif
            </td>
        </tr>
        <tr>
            <td class="label">15. Aktif Posyandu</td>
            <td class="separator">:</td>
            <td class="value">
                {{ $warga->status_posyandu ?? 'Tidak' }}
                @if ($warga->status_posyandu == 'Ya')
                    @if ($warga->frekuensi_posyandu && $warga->satuan_frekuensi_volume)
                        ({{ $warga->frekuensi_posyandu }} kali/{{ strtolower($warga->satuan_frekuensi_volume) }})
                    @endif
                @endif
            </td>
        </tr>
        <tr>
            <td class="label">16. Mengikuti BKB (Bina Keluarga Balita)</td>
            <td class="separator">:</td>
            <td class="value">{{ $warga->status_pbkb ?? 'Tidak' }}</td>
        </tr>
        <tr>
            <td class="label">17. Memiliki Tabungan</td>
            <td class="separator">:</td>
            <td class="value">{{ $warga->status_tabungan ?? 'Tidak' }}</td>
        </tr>
        <tr>
            <td class="label">18. Mengikuti Kelompok Belajar</td>
            <td class="separator">:</td>
            <td class="value">
                {{ $warga->status_kelompok_belajar ?? 'Tidak' }}
                @if ($warga->status_kelompok_belajar == 'Ya' && $warga->jenisKelompokBelajar)
                    ({{ $warga->jenisKelompokBelajar->nama ?? '-' }})
                @endif
            </td>
        </tr>
        <tr>
            <td class="label">19. Mengikuti PAUD/Sejenis</td>
            <td class="separator">:</td>
            <td class="value">{{ $warga->status_paud ?? 'Tidak' }}</td>
        </tr>
        <tr>
            <td class="label">20. Kegiatan Koperasi</td>
            <td class="separator">:</td>
            <td class="value">
                {{ $warga->status_kegiatan_koperasi ?? 'Tidak' }}
                @if ($warga->status_kegiatan_koperasi == 'Ya' && $warga->jenisKoperasi)
                    ({{ $warga->jenisKoperasi->nama ?? '-' }})
                @endif
            </td>
        </tr>
        <tr>
            <td class="label">21. Berkebutuhan Khusus</td>
            <td class="separator">:</td>
            <td class="value">
                {{ $warga->status_kebutuhan_khusus ?? 'Tidak' }}
                @if ($warga->status_kebutuhan_khusus == 'Ya' && $warga->kebutuhanKhusus)
                    ({{ $warga->kebutuhanKhusus->nama ?? '-' }})
                @endif
            </td>
        </tr>
    </table>

    <!-- Kegiatan PKK -->
    <div class="section-title">III. KEIKUTSERTAAN DALAM KEGIATAN PKK</div>

    <table class="bordered checkbox-table">
        <tr>
            <th style="width: 5%; border: 1px solid #000;">No</th>
            <th style="width: 60%; border: 1px solid #000;">Jenis Kegiatan</th>
            <th style="width: 15%; border: 1px solid #000; text-align: center;">Mengikuti</th>
            <th style="width: 20%; border: 1px solid #000;">Keterangan</th>
        </tr>
        @foreach ($kegiatan_pkk as $index => $kegiatan)
            @php
                $ikuti = isset($kegiatan_map[$kegiatan->id]) ? '✓' : '';
                $ket = isset($kegiatan_map[$kegiatan->id]) ? 'Aktif' : '-';
            @endphp
            <tr>
                <td style="border: 1px solid #000; text-align: center;">{{ $index + 1 }}</td>
                <td style="border: 1px solid #000;">{{ $kegiatan->nama }}</td>
                <td style="border: 1px solid #000; text-align: center;">{{ $ikuti }}</td>
                <td style="border: 1px solid #000;">{{ $ket }}</td>
            </tr>
        @endforeach
    </table>

    <!-- Tanda Tangan -->
    <div class="signature-section">
        <div class="signature-box">
            <div>Ketua Dasawisma,</div>
            <div class="signature-space"></div>
            <div style="border-bottom: 1px solid #000; display: inline-block; min-width: 200px;"></div>
            <div style="margin-top: 5px;">___________________</div>
        </div>
        <div class="signature-box">
            <div>{{ $nama_desa->value ?? 'Desa' }}, {{ \Carbon\Carbon::now()->format('d F Y') }}</div>
            <div>Ketua PKK Desa,</div>
            <div class="signature-space"></div>
            <div style="border-bottom: 1px solid #000; display: inline-block; min-width: 200px;"></div>
            <div style="margin-top: 5px;">___________________</div>
        </div>
    </div>

    <!-- Footer Info -->
    <div style="margin-top: 30px; font-size: 9pt; text-align: center; color: #666;">
        Formulir ini dicetak pada tanggal {{ \Carbon\Carbon::now()->format('d F Y') }}
    </div>
</body>

</html>
