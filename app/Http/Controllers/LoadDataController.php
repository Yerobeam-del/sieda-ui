<?php

namespace App\Http\Controllers;

use App\Models\GroupDasawisma;
use App\Models\KelompokDasawisma;
use Illuminate\Http\Request;
use App\Models\Warga;

class LoadDataController extends Controller
{
    //Load Data Kepala Keluarga
    public function kepalaKeluarga(Request $request)
    {
        if ($request->has('term')) {
            $search = $request->term;
            $data = Warga::where('id_peran_keluarga',1)->where('nama', 'LIKE', '%'.$search.'%')->get();
        }
        else{
            $data = Warga::select('nik', 'nama')->where('id_peran_keluarga',1)->offset(0)->limit(30)->get();
        }

        return response()->json($data);
    }

    //Load Data Dasawisma Warga
    public function kelompokDasawisma(Request $request)
    {
        if ($request->has('term')) {
            $search = $request->term;
            $data = GroupDasawisma::where('active',1)->where('nama', 'LIKE', '%'.$search.'%')->get();
        }
        else{
            $data = GroupDasawisma::select('id', 'nama')->where('active',1)->offset(0)->limit(10)->get();
        }

        return response()->json($data);
    }

    //Load Data Warga
    public function warga(Request $request)
    {
        if ($request->has('term')) {
            $search = $request->term;
            $data = Warga::where('nama', 'LIKE', '%'.$search.'%')->get();
        }
        else{
            $data = Warga::select('nik', 'nama')->offset(0)->limit(30)->get();
        }

        return response()->json($data);
    }

}
