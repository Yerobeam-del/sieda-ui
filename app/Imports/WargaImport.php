<?php

namespace App\Imports;

use App\Models\Warga;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\WithLimit;
use Illuminate\Support\Facades\Auth;

class WargaImport implements ToModel, WithHeadingRow, WithValidation, WithLimit
{
    protected $replaceData;

    public function __construct($replaceData = false)
    {
        $this->replaceData = $replaceData;
    }

    public function model(array $row)
    {
        $user = Auth::user();

        $data = [
            'nik' => $row['nik'],
            'no_registrasi' => $row['no_registrasi'] ?? null,
            'nama' => $row['nama'],
            'tempat_lahir' => $row['tempat_lahir'] ?? null,
            'tanggal_lahir' => $row['tanggal_lahir'] ?? null,
            'jenis_kelamin' => $row['jenis_kelamin'] ?? null,
            'id_agama' => $row['id_agama'] ?? null,
            'id_jenjang_pendidikan' => $row['id_jenjang_pendidikan'] ?? null,
            'id_pekerjaan' => $row['id_pekerjaan'] ?? null,
            'id_status_perkawinan' => $row['id_status_perkawinan'] ?? null,
            'id_peran_keluarga' => $row['id_peran_keluarga'] ?? null,
            'id_status_keluarga' => $row['id_status_keluarga'] ?? null,
            'alamat' => $row['alamat'] ?? null,
            'status_akseptor' => $row['status_akseptor'] ?? 'Tidak',
            'status_posyandu' => $row['status_posyandu'] ?? 'Tidak',
            'status_pbkb' => $row['status_pbkb'] ?? 'Tidak',
            'status_tabungan' => $row['status_tabungan'] ?? 'Tidak',
            'status_kelompok_belajar' => $row['status_kelompok_belajar'] ?? 'Tidak',
            'status_paud' => $row['status_paud'] ?? 'Tidak',
            'status_kegiatan_koperasi' => $row['status_kegiatan_koperasi'] ?? 'Tidak',
            'status_kebutuhan_khusus' => $row['status_kebutuhan_khusus'] ?? 'Tidak',
            'id_jabatan_tp_pkk' => $row['id_jabatan_tp_pkk'] ?? null,
            'id_jenis_akseptor' => $row['id_jenis_akseptor'] ?? null,
            'frekuensi_posyandu' => $row['frekuensi_posyandu'] ?? null,
            'satuan_frekuensi_volume' => $row['satuan_frekuensi_volume'] ?? null,
            'id_jenis_kelompok_belajar' => $row['id_jenis_kelompok_belajar'] ?? null,
            'id_jenis_koperasi' => $row['id_jenis_koperasi'] ?? null,
            'id_kebutuhan_khusus' => $row['id_kebutuhan_khusus'] ?? null,
            'created_by' => $user->id,
            'updated_by' => $user->id,
        ];

        if ($this->replaceData) {
            // Update or Create based on NIK
            Warga::updateOrCreate(
                ['nik' => $row['nik']],
                $data
            );
        } else {
            // Only create if not exists
            Warga::firstOrCreate(
                ['nik' => $row['nik']],
                $data
            );
        }

        return null;
    }

    public function rules(): array
    {
        return [
            'nik' => 'required|numeric|digits:16',
            'nama' => 'required|string|max:255',
            'no_registrasi' => 'nullable|string|max:100',
            'tempat_lahir' => 'nullable|string|max:255',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'nullable|in:L,P',
            'id_agama' => 'nullable|exists:ref_agama,id',
            'id_jenjang_pendidikan' => 'nullable|exists:ref_jenjang_pendidikan,id',
            'id_pekerjaan' => 'nullable|exists:ref_pekerjaan,id',
            'id_status_perkawinan' => 'nullable|exists:ref_status_perkawinan,id',
            'id_peran_keluarga' => 'nullable|exists:ref_peran_keluarga,id',
            'id_status_keluarga' => 'nullable|exists:ref_status_keluarga,id',
            'id_jabatan_tp_pkk' => 'nullable|exists:ref_jabatan_p_k_k_s,id',
            'status_akseptor' => 'nullable|in:Ya,Tidak',
            'status_posyandu' => 'nullable|in:Ya,Tidak',
            'status_pbkb' => 'nullable|in:Ya,Tidak',
            'status_tabungan' => 'nullable|in:Ya,Tidak',
            'status_kelompok_belajar' => 'nullable|in:Ya,Tidak',
            'status_paud' => 'nullable|in:Ya,Tidak',
            'status_kegiatan_koperasi' => 'nullable|in:Ya,Tidak',
            'status_kebutuhan_khusus' => 'nullable|in:Ya,Tidak',
        ];
    }

    public function limit(): int
    {
        return 500;
    }
}
