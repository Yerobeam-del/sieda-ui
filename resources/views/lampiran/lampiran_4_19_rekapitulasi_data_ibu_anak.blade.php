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
                        <td>BULAN</td>
                        <td>:</td>
                        <td>-----------------------------------</td>
                    </tr>
                    <tr>
                        <td>TAHUN</td>
                        <td>:</td>
                        <td>-----------------------------------</td>
                    </tr>
                    
                </thead>
            </table>
        </div>
        <div class="right-col">
            <table class="table-no-border">
               <thead>
                    <tr>
                        <td>DESA/KELURAHAN</td>
                        <td>:</td>
                        <td>-----------------------------------</td>
                    </tr>
                    <tr>
                        <td>KESAMATAN</td>
                        <td>:</td>
                        <td>-----------------------------------</td>
                    </tr>
                  
                    <tr>
                        <td>KAB/KOTA</td>
                        <td>:</td>
                        <td>-----------------------------------</td>
                    </tr>
                    <tr>
                        <td>PROVINSI</td>
                        <td>:</td>
                        <td>-----------------------------------</td>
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
      <th rowspan="3">NAMA DUSUN/ <br> LINGKUNGAN</th>
      <th colspan="3">JUMLAH </th>
      <th colspan="4">JUMLAH IBU</th>
      <th colspan="6">JUMLAH BAYI</th>
      <th colspan="2">JUMLAH BALITA <br> MENINGGAL</th>
      <th rowspan="3">KETERANGAN</th>
      
    </tr>
    <tr>
      <th rowspan="2">RT</th>
      <th rowspan="2">RW</th>
      <th rowspan="2">DASAWISMA</th>
      
      <th rowspan="2">HAMIL</th>
      <th rowspan="2">MELAHIRKAN</th>
      <th rowspan="2">NIFAS</th>
      <th rowspan="2">MENINGGAL</th>
      
      <th colspan="2">LAHIR</th>
      <th colspan="2">AKTE KELAHIRAN</th>
      <th colspan="2">MENINGGAL</th>
      
      <th rowspan="2">L</th>
      <th rowspan="2">P</th>
    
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
    <tr>
      <!-- Isi baris data sesuai urutan kolom -->
      <td>1</td>
      <td>2</td>
      <td>3</td>
      <td>4</td>
      <td>5</td>
      <td>6</td>
      <td>7</td>
      <td>8</td>
      <td>9</td>
      <td>10</td>
      <td>11</td>
      <td>12</td>
      <td>13</td>
      <td>14</td>
      <td>15</td>
      <td>16</td>
      <td>17</td>
      <td>18</td>
      
    </tr>
    <tr>
      <td>---- </td>
      <td></td>
      <td></td>
      <td></td>
      <td></td>
      <td></td>
      <td></td>
      <td></td>
      <td></td>
      <td></td>
      <td></td>
      <td></td>
      <td></td>
      <td></td>
      <td></td>
      <td></td>
      <td></td>
      <td></td>
      
      
    </tr>
  </tbody>
  <tfoot>
    <tr>
      <td>1</td>
      <td>JUMLAH</td>
      <td>3</td>
      <td>4</td>
      <td>5</td>
      <td>6</td>
      <td>7</td>
      <td>8</td>
      <td>9</td>
      <td>10</td>
      <td>11</td>
      <td>12</td>
      <td>13</td>
      <td>14</td>
      <td>15</td>
       <td>16</td>
      <td>17</td>
      <td>18</td>
      
    </tr>
  </tfoot>
</table>
</body>
</html>
