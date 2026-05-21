<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>REKAPITULASI DATA <br> IBU HAMIL, MELAHIRKAN, NIFAS, IBU MENINGGAL*, KELAHIRAN BAYI, BAYI MENINGGAL DAN KEMATIAN BALITA</title>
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
    <h2 style="text-align: center;"><b>REKAPITULASI DATA <br> IBU HAMIL, MELAHIRKAN, NIFAS, IBU MENINGGAL*, KELAHIRAN BAYI, BAYI MENINGGAL DAN KEMATIAN BALITA</b></h2>
    <div class="row">
        
        <div class="left-col">
            <table class="table-no-border">
                
            </table>
        </div>
        <div class="center-col">
            <table class="table-no-border">
                <thead>
                    <tr>
                        <td>KELOMPOK DASAWISMA</td>
                        <td>:</td>
                        <td>{{ $kelompok_dasawisma ? $kelompok_dasawisma->nama : '-' }}</td>
                    </tr>
                    <tr>
                        <td>KELOMPOK PKK RT</td>
                        <td>:</td>
                        <td>-----------------------------------</td>
                    </tr>
                    <tr>
                        <td>KELOMPOK PKK RW</td>
                        <td>:</td>
                        <td>-----------------------------------</td>
                    </tr>
                    <tr>
                        <td>DUSUN/LINGKUNGAN</td>
                        <td>:</td>
                        <td>{{ $dusun ? $dusun->nama : '-' }}</td>
                    </tr>
                    <tr>
                        <td>DESA/KELURAHAN</td>
                        <td>:</td>
                        <td>{{ $nama_desa ? $nama_desa->value.',  Kec.'.$kecamatan->value.', Kab.'.$kabupaten->value : '-' }}</td>
                    </tr>
                </thead>
            </table>
        </div>
        <div class="right-col">
            <table class="table-no-border">
               <thead>
                    <tr>
                        <td>BULAN</td>
                        <td>:</td>
                        <td>{{ date('F', mktime(0, 0, 0, $bulan, 1)) }}</td>
                    </tr>
                    <tr>
                        <td>TAHUN</td>
                        <td>:</td>
                        <td>{{ $tahun }}</td>
                    </tr>
                   
                </thead>
            </table>
        </div>
    </div>
    <div class="clearfix"></div>
  

  <table class="table">
  <thead>
    <tr>
      <th rowspan="3">NO</th>
      <th rowspan="3">NAMA IBU</th>
      <th rowspan="3">NAMA SUAMI</th>
      <th rowspan="3">STATUS (HAMIL/ <br> MELAHIRKAN/NIFAS)</th>
      <th colspan="6">CATATAN KELAHIRAN</th>
      <th colspan="7">CATATAN KEMATIAN</th>
      
    </tr>
    <tr>
      <th rowspan="2">NAMA BAYI</th>
      <th colspan="2">JENIS KELAMIN</th>
      <th rowspan="2">TGL.LAHIR</th>
      <th colspan="2">AKTE KELAHIRAN</th>
      
      <th rowspan="2">NAMA IBU/BALITA/BAYI</th>
      <th rowspan="2">STATUS IBU/BALITA/BAYI</th>
      <th colspan="2">JENIS KELAMIN</th>
      <th rowspan="2">TGL.MENINGGAL</th>
      <th rowspan="2">SEBAB MENINGGAL</th>
      <th rowspan="2">KETERANGAN</th>
    </tr>
    <tr>
      
      
      <!-- kolom 7–30 menyusul -->
      <th>L</th>
      <th>P</th>
      
      <th>ADA</th>
      <th>TIDAK</th>
      
      <th>L</th>
      <th>P</th>
      
      
    </tr>
  </thead>
  <tbody>
    <tr  style="text-align: center;">
      <!-- Isi baris data sesuai urutan kolom -->
      <td  style="text-align: center;">1</td>
      <td  style="text-align: center;">2</td>
      <td  style="text-align: center;">3</td>
      <td  style="text-align: center;">4</td>
      <td  style="text-align: center;">5</td>
      <td  style="text-align: center;">6</td>
      <td  style="text-align: center;">7</td>
      <td  style="text-align: center;">8</td>
      <td  style="text-align: center;">9</td>
      <td  style="text-align: center;">10</td>
      <td  style="text-align: center;">11</td>
      <td  style="text-align: center;">12</td>
      <td  style="text-align: center;">13</td>
      <td  style="text-align: center;">14</td>
      <td  style="text-align: center;">15</td>
      <td  style="text-align: center;">16</td>
      <td  style="text-align: center;">17</td>
      
    </tr>
    @php
      $i = 1;
      $array_sum = [];
      $array_sum['status_reproduksi'] = 0;
      $array_sum['kelahiran_nama_bayi'] = 0;
      $array_sum['kelahiran_jenis_kelamin_l'] = 0;
      $array_sum['kelahiran_jenis_kelamin_p'] = 0;
      $array_sum['kelahiran_tanggal'] = 0;
      $array_sum['kelahiran_status_akte_ada'] = 0;
      $array_sum['kelahiran_status_akte_tidak'] = 0;
      $array_sum['kematian_nama'] = 0;
      $array_sum['kematian_status'] = 0;
      $array_sum['kematian_jenis_kelamin_l'] = 0;
      $array_sum['kematian_jenis_kelamin_p'] = 0;
      $array_sum['kematian_tanggal'] = 0;
      $array_sum['kematian_sebab'] = 0;
      $array_sum['keterangan'] = 0;
     
      
      
    @endphp

    @foreach ($pasangan as $value)
      <tr>
        <td  style="text-align: center;">{{ $i }}</td>
        <td  style="text-align: left;">
          @if ($value->nama_istri)
            {{ $value->nama_istri }}
            
          @else
            -
          @endif
        </td>

        <td  style="text-align: left;">
          @if ($value->nama_suami)
            {{ $value->nama_suami }}
            
          @else
            -
          @endif
        </td>
        
        <td  style="text-align: center;">
          {{ $value->status_reproduksi }}
          @php 
            if($value->status_reproduksi != '-'){
              $array_sum['status_reproduksi'] = $array_sum['status_reproduksi'] + 1;
            }else{
              $array_sum['status_reproduksi'] = $array_sum['status_reproduksi'] + 0;
            }   
          @endphp
        </td>
        <td  style="text-align: center;">{{ $value->kelahiran_nama_bayi }}
          @php 
            if($value->kelahiran_nama_bayi != '-'){
              $array_sum['kelahiran_nama_bayi'] = $array_sum['kelahiran_nama_bayi'] + 1;
            }else{
              $array_sum['kelahiran_nama_bayi'] = $array_sum['kelahiran_nama_bayi'] + 0;
            }   
          @endphp
        </td>
        <td  style="text-align: center;">{{ $value->kelahiran_jenis_kelamin == 'L' ? 1 : 0 }}
          @php 
            if($value->kelahiran_jenis_kelamin == 'L'){
              $array_sum['kelahiran_jenis_kelamin_l'] = $array_sum['kelahiran_jenis_kelamin_l'] + 1;
            }else{
              $array_sum['kelahiran_jenis_kelamin_l'] = $array_sum['kelahiran_jenis_kelamin_l'] + 0;
            }   
          @endphp
        </td>
        <td  style="text-align: center;">{{ $value->kelahiran_jenis_kelamin == 'P' ? 1 : 0 }}
          @php 
            if($value->kelahiran_jenis_kelamin == 'P'){
              $array_sum['kelahiran_jenis_kelamin_p'] = $array_sum['kelahiran_jenis_kelamin_p'] + 1;
            }else{
              $array_sum['kelahiran_jenis_kelamin_p'] = $array_sum['kelahiran_jenis_kelamin_p'] + 0;
            }   
          @endphp
        </td>
        <td  style="text-align: center;">{{ $value->kelahiran_tanggal}}
          @php 
            if($value->kelahiran_tanggal != '-'){
              $array_sum['kelahiran_tanggal'] = $array_sum['kelahiran_tanggal'] + 1;
            }else{
              $array_sum['kelahiran_tanggal'] = $array_sum['kelahiran_tanggal'] + 0;
            }   
          @endphp
        </td>
        <td  style="text-align: center;">{{ $value->kelahiran_status_akte == 'ADA' ? 1 : 0 }}
          @php 
            if($value->kelahiran_status_akte == 'ADA'){
              $array_sum['kelahiran_status_akte_ada'] = $array_sum['kelahiran_status_akte_ada'] + 1;
            }else{
              $array_sum['kelahiran_status_akte_ada'] = $array_sum['kelahiran_status_akte_ada'] + 0;
            }   
          @endphp
        </td>
        <td  style="text-align: center;">{{ $value->kelahiran_status_akte == 'TIDAK' ? 1 : 0 }}
          @php 
            if($value->kelahiran_status_akte == 'TIDAK'){
              $array_sum['kelahiran_status_akte_tidak'] = $array_sum['kelahiran_status_akte_tidak'] + 1;
            }else{
              $array_sum['kelahiran_status_akte_tidak'] = $array_sum['kelahiran_status_akte_tidak'] + 0;
            }   
          @endphp
        </td>
        <td  style="text-align: center;">{{ $value->kematian_nama }}
          @php 
            if($value->kematian_nama != '-'){
              $array_sum['kematian_nama'] = $array_sum['kematian_nama'] + 1;
            }else{
              $array_sum['kematian_nama'] = $array_sum['kematian_nama'] + 0;
            }   
          @endphp
        </td>
        <td  style="text-align: center;">{{ $value->kematian_status }}
          @php 
            if($value->kematian_status != '-'){
              $array_sum['kematian_status'] = $array_sum['kematian_status'] + 1;
            }else{
              $array_sum['kematian_status'] = $array_sum['kematian_status'] + 0;
            }   
          @endphp
        </td>
        <td  style="text-align: center;">{{ $value->kematian_jenis_kelamin == 'L' ? 1 : 0 }}
          @php 
            if($value->kematian_jenis_kelamin == 'L'){
              $array_sum['kematian_jenis_kelamin_l'] = $array_sum['kematian_jenis_kelamin_l'] + 1;
            }else{
              $array_sum['kematian_jenis_kelamin_l'] = $array_sum['kematian_jenis_kelamin_l'] + 0;
            }   
          @endphp
        </td>
        <td  style="text-align: center;">{{ $value->kematian_jenis_kelamin == 'P' ? 1 : 0 }}
          @php 
            if($value->kematian_jenis_kelamin == 'P'){
              $array_sum['kematian_jenis_kelamin_p'] = $array_sum['kematian_jenis_kelamin_p'] + 1;
            }else{
              $array_sum['kematian_jenis_kelamin_p'] = $array_sum['kematian_jenis_kelamin_p'] + 0;
            }   
          @endphp
        </td>
        <td  style="text-align: center;">{{ $value->kematian_tanggal }}
          @php 
            if($value->kematian_tanggal != '-'){
              $array_sum['kematian_tanggal'] = $array_sum['kematian_tanggal'] + 1;
            }else{
              $array_sum['kematian_tanggal'] = $array_sum['kematian_tanggal'] + 0;
            }   
          @endphp
        </td>
        <td  style="text-align: center;">{{ $value->kematian_sebab }}
          @php 
            if($value->kematian_sebab != '-'){
              $array_sum['kematian_sebab'] = $array_sum['kematian_sebab'] + 1;
            }else{
              $array_sum['kematian_sebab'] = $array_sum['kematian_sebab'] + 0;
            }   
          @endphp
        </td>
        <td  style="text-align: center;">{{ $value->keterangan }}
          @php 
            if($value->keterangan != '-'){
              $array_sum['keterangan'] = $array_sum['keterangan'] + 1;
            }else{
              $array_sum['keterangan'] = $array_sum['keterangan'] + 0;
            }   
          @endphp
        </td>
        
      </tr>

      @php $i++; @endphp
    @endforeach
    
  </tbody>
  <tfoot>
    <tr>
      <td  style="text-align: center;"></td>
      <td  style="text-align: center;" colspan="2">JUMLAH</td>
      
      <td  style="text-align: center;">{{$array_sum['status_reproduksi']}}</td>
      <td  style="text-align: center;">{{$array_sum['kelahiran_nama_bayi']}}</td>
      <td  style="text-align: center;">{{$array_sum['kelahiran_jenis_kelamin_l']}}</td>
      <td  style="text-align: center;">{{$array_sum['kelahiran_jenis_kelamin_p']}}</td>
      <td  style="text-align: center;">{{$array_sum['kelahiran_tanggal']}}</td>
      <td  style="text-align: center;">{{$array_sum['kelahiran_status_akte_ada']}}</td>
      <td  style="text-align: center;">{{$array_sum['kelahiran_status_akte_tidak']}}</td>
      <td  style="text-align: center;">{{$array_sum['kematian_nama']}}</td>
      <td  style="text-align: center;">{{$array_sum['kematian_status']}}</td>
      <td  style="text-align: center;">{{$array_sum['kematian_jenis_kelamin_l']}}</td>
      <td  style="text-align: center;">{{$array_sum['kematian_jenis_kelamin_p']}}</td>
      <td  style="text-align: center;">{{$array_sum['kematian_tanggal']}}</td>
      <td  style="text-align: center;">{{$array_sum['kematian_sebab']}}</td>
      <td  style="text-align: center;">{{$array_sum['keterangan']}}</td>
      
     
    </tr>
  </tfoot>
</table>
<br>
<p><strong>CATATAN:</strong></p>
<ol style="font-size: 9px; padding-left: 5px; list-style-position: inside;">
  <li>Jumlah Ibu Hamil                 : <b>{{ $jumlah_ibu_hamil }} </b> Orang</li>
  <li>Jumlah Ibu Melahirkan            : <b>{{ $jumlah_ibu_melahirkan }}</b> Orang</li>
  <li>Jumlah Ibu Nifas                 : <b>{{ $jumlah_ibu_nifas }}</b> Orang</li>
  <li>Jumlah Ibu Meninggal<sup>*</sup> : <b>{{ $jumlah_ibu_meninggal }}</b> Orang</li>
  <li>Jumlah Bayi Lahir                : <b>{{ $jumlah_bayi_lahir }}</b> Orang</li>
  <li>Jumlah Bayi Meninggal            : <b>{{ $jumlah_bayi_meninggal }}</b> Orang</li>
  <li>Jumlah Balita Meninggal          : <b>{{ $jumlah_balita_meninggal }}</b> Orang</li>
</ol>
<p style="font-size: 9px;"><sup>*</sup> Ibu meninggal karena hamil/melahirkan/nifas</p>
</body>
</html>
