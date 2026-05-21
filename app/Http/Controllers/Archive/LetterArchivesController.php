<?php

namespace App\Http\Controllers\Archive;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\LetterArchive;
use App\Providers\ConfigService;
use Yajra\DataTables\DataTables;

class LetterArchivesController extends Controller
{
    protected $configService;

    public function __construct(ConfigService $configService)
    {
        $this->configService = $configService;
    }
    
    /**
     * Display a listing of the resource.
     */
    public function index($config_year)
    {
        // Fetch the configuration for the given year
        $config = $this->configService->getSetting(1);

        return view('letter-archive.index', compact('config', 'config_year'));
    }

    /**
     * Display a listing of the resource.
     */
    public function dataIndex($config_year)
    {
        // Fetch the configuration for the given year
        $model = LetterArchive::whereYear('date', $config_year)->orderBy('date', 'DESC')->get();

        //datatable
        return Datatables()->of($model)
            ->addColumn('action', function ($model) {
                $actions = '<a href="javascript:void(0)" class="btn btn-primary btn-sm showData" data-id="'.$model->id.'"><i class="fa fa-eye fa-sm"></i></a>';
                $actions .= ' <a href="javascript:void(0)" class="btn btn-warning btn-sm editData" data-id="'.$model->id.'"><i class="fa fa-edit fa-sm"></i></a>';
                $actions .= ' <form action="' . route('letter-archive.destroy', $model->id) . '" method="POST" style="display:inline;">' .
                    csrf_field() .
                    method_field('DELETE') .
                    '<button type="submit" class="btn btn-sm btn-danger"><i class="fa fa-trash fa-sm"></i></button>' .
                    '</form>';
                return $actions;
                
            })
            ->editColumn('file', function ($model) {
                return '<a href="' . Storage::url($model->file) . '" target="_blank" class="btn btn-light btn-sm"><i class="ph-download-simple me-2"></i>Download</a>';
                
            })
            ->rawColumns(['action', 'file'])
            ->make(true);
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request,$config_year)
    {
        //store the letter archive
        $request->validate([
            'title' => 'required|string|max:255',
            'date' => 'required|date',
            'file' => 'required|file|mimes:pdf,doc,docx|max:2048',
            'status' => 'required',
            'letter_type' => 'required',
        ]);

        $filePath = $request->file('file')->store('letter_archives', 'public');
        LetterArchive::create([
            'title' => $request->title,
            'date' => $request->date,
            'file' => $filePath,
            'status' => $request->status,
            'letter_type' => $request->letter_type,
            'config_year' => $config_year,
        ]);
        return redirect()->back()->with('success', 'Letter Archive created successfully.');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return response()->json(LetterArchive::findOrFail($id));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return response()->json(LetterArchive::findOrFail($id));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $model = LetterArchive::findOrFail($id);

        $model->title = $request->title_edit;
        $model->letter_type = $request->letter_type_edit;
        $model->date = $request->date_edit;
        $model->status = $request->status_edit;

        if ($request->hasFile('file_edit')) {
            $filePath = $request->file('file_edit')->store('letter_archives', 'public');
            $model->file = $filePath;
        }

        $model->save();

        return response()->json(['message' => 'Data berhasil diperbarui']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //destroy the letter archive
        $letterArchive = LetterArchive::findOrFail($id);
        if ($letterArchive->file) {
            Storage::disk('public')->delete($letterArchive->file);  
            }
        $letterArchive->delete();
        return redirect()->back()->with('success', 'Letter Archive deleted successfully.');
    }
}
