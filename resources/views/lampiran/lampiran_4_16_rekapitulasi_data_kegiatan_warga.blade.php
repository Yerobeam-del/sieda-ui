<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>REKAPITULASI CATATAN DATA DAN KEGIATAN WARGA KELOMPOK DASA WISMA</title>
    <link href="{{ URL::asset('backend/assets/fonts/inter/inter.css') }}" rel="stylesheet" type="text/css">
	<link href="{{ URL::asset('backend/assets/icons/phosphor/styles.min.css') }}" rel="stylesheet" type="text/css">
	<link href="{{ URL::asset('backend/assets/css/ltr/all.min.css') }}" id="stylesheet" rel="stylesheet" type="text/css">
	<link href="{{ URL::asset('backend/assets/icons/icomoon/styles.min.css') }}" rel="stylesheet" type="text/css">
	<link href="{{ URL::asset('backend/assets/icons/fontawesome/styles.min.css') }}" rel="stylesheet" type="text/css">
	<link href="{{ URL::asset('backend/assets/icons/material/styles.min.css') }}" rel="stylesheet" type="text/css">
  <style>
    body {
      font-family: Arial, sans-serif;
      font-size: 9px; /* kecilkan ukuran font */
    }
    .table {
      border-collapse: collapse;
      width: 100%;
      font-size: 9px;
      table-layout: fixed;
    }
    th {
      border: 1px solid #000;
        padding: 2px; /* minimal padding */
        text-align: center;
        word-wrap: break-word;
    }
    td {
      border: 1px solid #000;
        padding: 2px; /* minimal padding */
        text-align: left;
        word-wrap: break-word;
    }
    th {
        font-weight: bold;
    }
    td {
        font-weight: bold;
    }
    .text-left {
      text-align: left;
    }
    .no-border {
      border: none;
    }
    .mb-2 {
      margin-bottom: 10px;
    }
    .table-no-border td,
    .table-no-border th {
        border: none;
        padding: 2px;
    }
    .center-col {
        float: left;
        width: 50%;
        padding: 2px;
        text-align: center;
    }
    .left-col {
        float: left;
        width: 32.5%;
        padding: 2px;
    }
    .right-col {
        float: left;
        width: 32.5%;
        padding: 2px;
    }
    .clearfix {
        clear: both;
    }
  </style>
</head>
<body>
    <h2 style="text-align: center;"><b>REKAPITULASI <br> CATATAN DATA DAN KEGIATAN WARGA <br> KELOMPOK DASA WISMA</b></h2>
    <div class="row">
        
        <div class="left-col">
            <table class="table-no-border">
                
            </table>
        </div>
        <div class="center-col">
            <table class="table-no-border">
                <thead>
                    <tr>
                        <td>Dasa Wisma</td>
                        <td>:</td>
                        <td>{{ $kelompok_dasawisma ? $kelompok_dasawisma->nama : '-' }}</td>
                    </tr>
                    <tr>
                        <td>RT</td>
                        <td>:</td>
                        <td>-</td>
                    </tr>
                    <tr>
                        <td>RW</td>
                        <td>:</td>
                        <td>-</td>
                    </tr>
                    <tr>
                        <td>DESA/KELURAHAN</td>
                        <td>:</td>
                        <td>{{ $nama_desa ? $nama_desa->value.',  Kec.'.$kecamatan->value.', Kab.'.$kabupaten->value : '-' }}</td>
                    </tr>
                    <tr>
                        <td>TAHUN</td>
                        <td>:</td>
                        <td>{{ $config ? $config->year : '-' }}</td>
                    </tr>
                </thead>
            </table>
        </div>
        <div class="right-col">
            <table class="table-no-border">
               
            </table>
        </div>
    </div>
    <div class="clearfix"></div>
  

  <table class="table">
  <thead>
    <tr>
      <th rowspan="3">NO</th>
      <th rowspan="3">NAMA KEPALA RUMAH TANGGA</th>
      <th rowspan="3">JML KK</th>
      <th colspan="11">JUMLAH ANGGOTA KELUARGA</th>
      <th colspan="6" rowspan="2">KRITERIA RUMAH</th>
      <th colspan="3" rowspan="2">SUMBER AIR KELUARGA</th>
      <th colspan="2" rowspan="2">MAKANAN POKOK</th>
      
      <th rowspan="3">KET</th>
    </tr>
    <tr>
      <th colspan="2">TOTAL</th>
      <th colspan="2">BALITA</th>
      <th rowspan="2">PUS</th>
      <th rowspan="2">WUS</th>
      <th rowspan="2">IBU HAMIL</th>
      <th rowspan="2">IBU MENYUSUI</th>
      <th rowspan="2">LANSIA</th>
      <th rowspan="2">3 BUTA</th>
      <th rowspan="2">BERKEBUTUHAN KHUSUS</th>
    </tr>
    <tr>
      <th>L</th>
      <th>P</th>
      <th>L</th>
      <th>P</th>
      <!-- kolom 7–30 menyusul -->
      <th>SEHAT LAYAK HUNI</th>
      <th>TIDAK SEHAT LAYAK HUNI</th>
      <th>MEMILIKI TMP. PEMB. SAMPAH</th>
      <th>MEMILIKI SPAL</th>
      <th>MEMILIKI JAMBAN KELUARGA</th>
      <th>MENEMPEL STIKER PAK</th>
      <th>PDAM</th>
      <th>SUMUR</th>
      <th>DLL</th>
      <th>BERAS</th>
      <th>NON BERAS</th>
      
      
    </tr>
  </thead>
  <tbody>
    <tr style="text-align: center;">
      <!-- Isi baris data sesuai urutan kolom -->
      <td style="text-align: center;">1</td>
      <td style="text-align: center;">2</td>
      <td style="text-align: center;">3</td>
      <td style="text-align: center;">4</td>
      <td style="text-align: center;">5</td>
      <td style="text-align: center;">6</td>
      <td style="text-align: center;">7</td>
      <td style="text-align: center;">8</td>
      <td style="text-align: center;">9</td>
      <td style="text-align: center;">10</td>
      <td style="text-align: center;">11</td>
      <td style="text-align: center;">12</td>
      <td style="text-align: center;">13</td>
      <td style="text-align: center;">14</td>
      <td style="text-align: center;">15</td>
      <td style="text-align: center;">16</td>
      <td style="text-align: center;">17</td>
      <td style="text-align: center;">18</td>
      <td style="text-align: center;">19</td>
      <td style="text-align: center;">20</td>
      <td style="text-align: center;">21</td>
      <td style="text-align: center;">22</td>
      <td style="text-align: center;">23</td>
      <td style="text-align: center;">24</td>
      <td style="text-align: center;">25</td>
      <td style="text-align: center;">26</td>
      
    </tr>
    @php
      $i = 1;
      $array_sum = [];
      $array_sum['jumlah_kk'] = 0;
      $array_sum['jumlah_laki_laki'] = 0;
      $array_sum['jumlah_perempuan'] = 0;
      $array_sum['jumlah_balita_laki_laki'] = 0;
      $array_sum['jumlah_balita_perempuan'] = 0;
      $array_sum['jumlah_pus'] = 0;
      $array_sum['jumlah_wus'] = 0;
      $array_sum['jumlah_ibu_hamil'] = 0;
      $array_sum['jumlah_ibu_menyusui'] = 0;
      $array_sum['jumlah_lansia'] = 0;
      $array_sum['jumlah_buta'] = 0;
      $array_sum['jumlah_disabilitas'] = 0;
      $array_sum['kriteria_rumah_sehat'] = 0;
      $array_sum['kriteria_rumah_kurang_sehat'] = 0;
      $array_sum['status_tempat_pembuangan_sampah'] = 0;
      $array_sum['status_saluran_pembuangan'] = 0;
      $array_sum['status_jamban'] = 0;
      $array_sum['status_sticker_p4k'] = 0;
      $array_sum['sumber_air_pdam'] = 0;
      $array_sum['sumber_air_sumur'] = 0;
      $array_sum['sumber_air_lainnya'] = 0;
      $array_sum['makanan_pokok_beras'] = 0;
      $array_sum['makanan_pokok_non_beras'] = 0;
      $array_sum['kegiatan_up2k'] = 0;
      $array_sum['kegiatan_pemanfaatan_tanah_pekarangan'] = 0;
      $array_sum['kegiatan_industri_rumah_tangga'] = 0;
      $array_sum['kegiatan_kerja_bakti'] = 0;
      $array_sum['keterangan'] = 0;
      
      
    @endphp
    @foreach ($keluarga as $value)
      <tr>
        <td style="text-align: center;">{{$i}}</td>
        <td>{{ $value->id_kepala_keluarga && $value->warga ? $value->warga->nama : '-' }}</td>
        <td style="text-align: center;">
          {{ $value->dasawismaKeluarga ? $value->dasawismaKeluarga->jumlah_kk : '-' }}
          @php 
            if($value->dasawismaKeluarga){
              $array_sum['jumlah_kk'] = $array_sum['jumlah_kk'] + $value->dasawismaKeluarga->jumlah_kk;
            }else{
              $array_sum['jumlah_kk'] = $array_sum['jumlah_kk'] + 0;
            }   
          @endphp
        </td>
        <td style="text-align: center;">
          @if ($value->anggotaKeluarga)
            {{ $value->anggotaKeluarga->where('warga.jenis_kelamin', 'L')->count() }}
            @php $array_sum['jumlah_laki_laki'] = $array_sum['jumlah_laki_laki'] + $value->anggotaKeluarga->where('warga.jenis_kelamin', 'L')->count();   @endphp
          @else
            -
          @endif
        </td>

        <td style="text-align: center;">
          @if ($value->anggotaKeluarga)
            {{ $value->anggotaKeluarga->where('warga.jenis_kelamin', 'P')->count() }}
            @php 
              if($value->dasawismaKeluarga){
                $array_sum['jumlah_perempuan'] = $array_sum['jumlah_perempuan'] + $value->anggotaKeluarga->where('warga.jenis_kelamin', 'P')->count();
              }else{
                $array_sum['jumlah_perempuan'] = $array_sum['jumlah_perempuan'] + 0;
              }   
            @endphp
            
          @else
            -
          @endif
        </td>
        
        
        <td style="text-align: center;">
          {{ $value->dasawismaKeluarga ? $value->dasawismaKeluarga->jumlah_balita_laki_laki : '-' }}
          @php 
            if($value->dasawismaKeluarga){
              $array_sum['jumlah_balita_laki_laki'] = $array_sum['jumlah_balita_laki_laki'] + $value->dasawismaKeluarga->jumlah_balita_laki_laki;
            }else{
              $array_sum['jumlah_balita_laki_laki'] = $array_sum['jumlah_balita_laki_laki'] + 0;
            }   
          @endphp
          
        </td>
        <td style="text-align: center;">
          {{ $value->dasawismaKeluarga ? $value->dasawismaKeluarga->jumlah_balita_perempuan : '-' }}
          @php 
            if($value->dasawismaKeluarga){
              $array_sum['jumlah_balita_perempuan'] = $array_sum['jumlah_balita_perempuan'] + $value->dasawismaKeluarga->jumlah_balita_perempuan;
            }else{
              $array_sum['jumlah_balita_perempuan'] = $array_sum['jumlah_balita_perempuan'] + 0;
            }   
          @endphp
          

        </td>
        <td style="text-align: center;">
          {{ $value->dasawismaKeluarga ? $value->dasawismaKeluarga->jumlah_pus : '-' }}
          @php 
            if($value->dasawismaKeluarga){
              $array_sum['jumlah_pus'] = $array_sum['jumlah_pus'] + $value->dasawismaKeluarga->jumlah_pus;
            }else{
              $array_sum['jumlah_pus'] = $array_sum['jumlah_pus'] + 0;
            }   
          @endphp
          
        </td>
        <td style="text-align: center;">
          {{ $value->dasawismaKeluarga ? $value->dasawismaKeluarga->jumlah_wus : '-' }}
          @php 
            if($value->dasawismaKeluarga){
              $array_sum['jumlah_wus'] = $array_sum['jumlah_wus'] + $value->dasawismaKeluarga->jumlah_wus;
            }else{
              $array_sum['jumlah_wus'] = $array_sum['jumlah_wus'] + 0;
            }   
          @endphp
          
        </td>
        <td style="text-align: center;">
          {{ $value->dasawismaKeluarga ? $value->dasawismaKeluarga->jumlah_ibu_hamil : '-' }}
          @php 
            if($value->dasawismaKeluarga){
              $array_sum['jumlah_ibu_hamil'] = $array_sum['jumlah_ibu_hamil'] + $value->dasawismaKeluarga->jumlah_ibu_hamil;
            }else{
              $array_sum['jumlah_ibu_hamil'] = $array_sum['jumlah_ibu_hamil'] + 0;
            }   
          @endphp

          
        </td>
        <td style="text-align: center;">
          {{ $value->dasawismaKeluarga ? $value->dasawismaKeluarga->jumlah_ibu_menyusui : '-' }}
          @php 
            if($value->dasawismaKeluarga){
              $array_sum['jumlah_ibu_menyusui'] = $array_sum['jumlah_ibu_menyusui'] + $value->dasawismaKeluarga->jumlah_ibu_menyusui;
            }else{
              $array_sum['jumlah_ibu_menyusui'] = $array_sum['jumlah_ibu_menyusui'] + 0;
            }   
          @endphp
        </td>
        <td style="text-align: center;">
          {{ $value->dasawismaKeluarga ? $value->dasawismaKeluarga->jumlah_lansia : '-' }}
          @php 
            if($value->dasawismaKeluarga){
              $array_sum['jumlah_lansia'] = $array_sum['jumlah_lansia'] + $value->dasawismaKeluarga->jumlah_lansia;
            }else{
              $array_sum['jumlah_lansia'] = $array_sum['jumlah_lansia'] + 0;
            }   
          @endphp
        </td>
        <td style="text-align: center;">
          {{ $value->dasawismaKeluarga ? $value->dasawismaKeluarga->jumlah_buta : '-' }}
          @php 
            if($value->dasawismaKeluarga){
              $array_sum['jumlah_buta'] = $array_sum['jumlah_buta'] + $value->dasawismaKeluarga->jumlah_buta;
            }else{
              $array_sum['jumlah_buta'] = $array_sum['jumlah_buta'] + 0;
            }   
          @endphp
        </td>
        <td style="text-align: center;">
          {{ $value->dasawismaKeluarga ? $value->dasawismaKeluarga->jumlah_disabilitas : '-' }}
          @php 
            if($value->dasawismaKeluarga){
              $array_sum['jumlah_disabilitas'] = $array_sum['jumlah_disabilitas'] + $value->dasawismaKeluarga->jumlah_disabilitas;
            }else{
              $array_sum['jumlah_disabilitas'] = $array_sum['jumlah_disabilitas'] + 0;
            }   
          @endphp
        </td>
        <td style="text-align: center; font-family: DejaVu Sans, sans-serif;">
          @if ($value->dasawismaKeluarga)
            @if ($value->dasawismaKeluarga->kriteria_rumah == 'Sehat')
                &#10004;
                @php
                  $array_sum['kriteria_rumah_sehat'] = $array_sum['kriteria_rumah_sehat'] + 1;
                @endphp
            @else
                -
            @endif
          @else
            -
          @endif
        </td>

        <td style="text-align: center; font-family: DejaVu Sans, sans-serif;">
          @if ($value->dasawismaKeluarga)
            @if ($value->dasawismaKeluarga->kriteria_rumah == 'Kurang Sehat')
                &#10004;
                @php
                  $array_sum['kriteria_rumah_kurang_sehat'] = $array_sum['kriteria_rumah_kurang_sehat'] + 1;
                @endphp
            @else
                -
            @endif
          @else
            -
          @endif
        </td>

        <td style="text-align: center; font-family: DejaVu Sans, sans-serif;">
          @if ($value->dasawismaKeluarga)
            @if ($value->dasawismaKeluarga->status_tempat_pembuangan_sampah == 'Ya')
                &#10004;
                @php
                  $array_sum['status_tempat_pembuangan_sampah'] = $array_sum['status_tempat_pembuangan_sampah'] + 1;
                @endphp
            @else
                -
            @endif
          @else
            -
          @endif
        </td>

        <td style="text-align: center; font-family: DejaVu Sans, sans-serif;">
          @if ($value->dasawismaKeluarga)
            @if ($value->dasawismaKeluarga->status_saluran_pembuangan == 'Ya')
                &#10004;
                @php
                  $array_sum['status_saluran_pembuangan'] = $array_sum['status_saluran_pembuangan'] + 1;
                @endphp
            @else
                -
            @endif
          @else
            -
          @endif
        </td>

        <td style="text-align: center; font-family: DejaVu Sans, sans-serif;">
          @if ($value->dasawismaKeluarga)
            @if ($value->dasawismaKeluarga->status_jamban == 'Ya')
                &#10004;
                @php
                  $array_sum['status_jamban'] = $array_sum['status_jamban'] + 1;
                @endphp
            @else
                -
            @endif
          @else
            -
          @endif
        </td>

        <td style="text-align: center; font-family: DejaVu Sans, sans-serif;">
          @if ($value->dasawismaKeluarga)
            @if ($value->dasawismaKeluarga->status_sticker_p4k == 'Ya')
                &#10004;
                @php
                  $array_sum['status_sticker_p4k'] = $array_sum['status_sticker_p4k'] + 1;
                @endphp
            @else
                -
            @endif
          @else
            -
          @endif
        </td>

        <td style="text-align: center; font-family: DejaVu Sans, sans-serif;">
          @if ($value->dasawismaKeluarga)
            @if ($value->dasawismaKeluarga->id_sumber_air == 1)
                &#10004;
                @php
                  $array_sum['sumber_air_pdam'] = $array_sum['sumber_air_pdam'] + 1;
                @endphp
            @else
                -
            @endif
          @else
            -
          @endif
        </td>

        <td style="text-align: center; font-family: DejaVu Sans, sans-serif;">
          @if ($value->dasawismaKeluarga)
            @if ($value->dasawismaKeluarga->id_sumber_air == 2)
                &#10004;
                @php
                  $array_sum['sumber_air_sumur'] = $array_sum['sumber_air_sumur'] + 1;
                @endphp
            @else
                -
            @endif
          @else
            -
          @endif
        </td>

        <td style="text-align: center; font-family: DejaVu Sans, sans-serif;">
          @if ($value->dasawismaKeluarga)
            @if ($value->dasawismaKeluarga->id_sumber_air != 1 && $value->dasawismaKeluarga->id_sumber_air != 2)
                &#10004;
                @php
                  $array_sum['sumber_air_lainnya'] = $array_sum['sumber_air_lainnya'] + 1;
                @endphp
            @else
                -
            @endif
          @else
            -
          @endif
        </td>

        <td style="text-align: center;">
          @if ($value->dasawismaKeluarga)
            @if ($value->dasawismaKeluarga->makanan_pokok == 'Beras')
                {{-- &#10004; --}}
                1
                @php
                  $array_sum['makanan_pokok_beras'] = $array_sum['makanan_pokok_beras'] + 1;
                @endphp
            @else
                0
            @endif
          @else
            -
          @endif
        </td>

        <td style="text-align: center;">
          @if ($value->dasawismaKeluarga)
            @if ($value->dasawismaKeluarga->makanan_pokok == 'Non Beras')
                {{-- &#10004; --}}
                1
                @php
                  $array_sum['makanan_pokok_non_beras'] = $array_sum['makanan_pokok_non_beras'] + 1;
                @endphp
            @else
                0
            @endif
          @else
            -
          @endif
        </td>

        <td style="text-align: center;">-</td>
        
      </tr>
      @php
        $i++;
      @endphp
    @endforeach
    
  </tbody>
  <tfoot>
    <tr>
      {{-- <td></td> --}}
      <td colspan="2">JUMLAH</td>
      <td style="text-align: center;">{{$array_sum['jumlah_kk']}}</td>
      <td style="text-align: center;">{{$array_sum['jumlah_laki_laki']}}</td>
      <td style="text-align: center;">{{$array_sum['jumlah_perempuan']}}</td>
      <td style="text-align: center;">{{$array_sum['jumlah_balita_laki_laki']}}</td>
      <td style="text-align: center;">{{$array_sum['jumlah_balita_perempuan']}}</td>
      <td style="text-align: center;">{{$array_sum['jumlah_pus']}}</td>
      <td style="text-align: center;">{{$array_sum['jumlah_wus']}}</td>
      <td style="text-align: center;">{{$array_sum['jumlah_ibu_hamil']}}</td>
      <td style="text-align: center;">{{$array_sum['jumlah_ibu_menyusui']}}</td>
      <td style="text-align: center;">{{$array_sum['jumlah_lansia']}}</td>
      <td style="text-align: center;">{{$array_sum['jumlah_buta']}}</td>
      <td style="text-align: center;">{{$array_sum['jumlah_disabilitas']}}</td>
      <td style="text-align: center;">{{$array_sum['kriteria_rumah_sehat']}}</td>
      <td style="text-align: center;">{{$array_sum['kriteria_rumah_kurang_sehat']}}</td>
      <td style="text-align: center;">{{$array_sum['status_tempat_pembuangan_sampah']}}</td>
      <td style="text-align: center;">{{$array_sum['status_saluran_pembuangan']}}</td>
      <td style="text-align: center;">{{$array_sum['status_jamban']}}</td>
      <td style="text-align: center;">{{$array_sum['status_sticker_p4k']}}</td>
      <td style="text-align: center;">{{$array_sum['sumber_air_pdam']}}</td>
      <td style="text-align: center;">{{$array_sum['sumber_air_sumur']}}</td>
      <td style="text-align: center;">{{$array_sum['sumber_air_lainnya']}}</td>
      <td style="text-align: center;">{{$array_sum['makanan_pokok_beras']}}</td>
      <td style="text-align: center;">{{$array_sum['makanan_pokok_non_beras']}}</td>      
      <td></td>
    </tr>
  </tfoot>
</table>


</body>
</html>
