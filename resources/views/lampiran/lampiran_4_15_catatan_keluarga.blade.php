<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Catatan Keluarga Dasawisma</title>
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
    .left-col {
        float: left;
        width: 80%;
        padding: 2px;
    }
    .right-col {
        float: right;
        width: 20%;
        padding: 2px;
    }
    .clearfix {
        clear: both;
    }
  </style>
</head>
<body>
    <h2 style="text-align: center;"><b>CATATAN KELUARGA</b></h2>
    <div class="row">
        <div class="left-col">
            <table class="table-no-border">
                <thead>
                    <tr>
                        <td>CATATAN KELUARGA DARI</td>
                        <td>:</td>
                        <td>{{ $kepala_keluarga ? $kepala_keluarga->nama : '-' }}</td>
                    </tr>
                    <tr>
                        <td>ANGGOTA KELOMPOK DASA WISMA</td>
                        <td>:</td>
                        <td>{{ $kelompok_dasawisma ? $kelompok_dasawisma->nama : '-' }}</td>
                    </tr>
                    <tr>
                        <td>TAHUN</td>
                        <td>:</td>
                        <td>{{ $dasawisma_keluarga ? $dasawisma_keluarga->config_year : '-' }}</td>
                    </tr>
                </thead>
            </table>
        </div>

        <div class="right-col">
            <table class="table-no-border">
                <thead>
                    <tr>
                        <td>KRITERIA RUMAH</td>
                        <td>:</td>
                        <td>{{ $dasawisma_keluarga->kriteria_rumah=="Sehat" ? 'Layak huni' : 'Tidak layak Huni' }}</td>
                    </tr>
                    <tr>
                        <td>JAMBAN KELUARGA</td>
                        <td>:</td>
                        <td>{{ $dasawisma_keluarga->status_saluran_pembuangan=="Ya" ? 'Ada' : 'Tidak' }}</td>
                    </tr>
                    <tr>
                        <td>SUMBER AIR</td>
                        <td>:</td>
                        <td>{{ $dasawisma_keluarga ? $dasawisma_keluarga->sumberAir->nama : '-' }}</td>
                    </tr>
                    <tr>
                        <td>TEMPAT SAMPAH</td>
                        <td>:</td>
                        <td>{{ $dasawisma_keluarga->status_tempat_pembuangan_sampah=="Ya" ? 'Ada' : 'Tidak' }}</td>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
    <div class="clearfix"></div>
  
    <br>
  <table class="table">
    <thead>
      <tr>
        <th>NO</th>
        <th>NAMA<br>ANGGOTA<br>KELUARGA</th>
        <th>STATUS<br>PERKAWINAN</th>
        <th>L/P</th>
        <th>TEMPAT<br>LAHIR</th>
        <th>TGL/BL/TH<br>LAHIR/UMUR</th>
        <th>AGAMA</th>
        <th>PENDIDIKAN</th>
        <th>PEKERJAAN</th>
        <th>BERKEBUTUHAN<br>KHUSUS</th>
        
      </tr>
      
      <tr>
        <th>1</th>
        <th>2</th>
        <th>3</th>
        <th>4</th>
        <th>5</th>
        <th>6</th>
        <th>7</th>
        <th>8</th>
        <th>9</th>
        <th>10</th>
       
      </tr>
    </thead>
    <tbody>
        @php $i = 1;@endphp
        @foreach ($anggota_keluarga as $value)
            <tr>
                <td style="text-align: center;">{{$i}}</td>
                <td>{{$value->warga->nama}}</td>
                <td style="text-align: center;">{{$value->warga->statusPerkawinan->nama}}</td>
                <td style="text-align: center;">{{$value->warga->jenis_kelamin}}</td>
                <td style="text-align: center;">{{$value->warga->tempat_lahir}}</td>
                <td style="text-align: center;">{{ \Carbon\Carbon::parse($value->warga->tanggal_lahir)->format('d-m-Y') }}</td>
                <td style="text-align: center;">{{$value->warga->agama->nama}}</td>
                <td style="text-align: center;">{{$value->warga->pendidikan->nama}}</td>
                <td style="text-align: center;">{{$value->warga->pekerjaan->nama}}</td>
                <td style="text-align: center;">{{$value->warga->id_kebutuhan_khusus ? $value->warga->kebutuhanKhusus->nama : '-' }}</td>
                
                
            </tr>
            @php $i++;@endphp
        @endforeach
      
    </tbody>
  </table>


</body>
</html>
