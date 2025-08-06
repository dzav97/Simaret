<?php

namespace App\Http\Controllers;

use App\Models\MaterialRequest;
use App\Models\Material;
use App\Models\Project;
use Illuminate\Http\Request;
use App\Models\MaterialRequestDetail;

class MaterialRequestController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // Ambil semua data permintaan material
        $requests = MaterialRequest::with('project', 'details.material')
            ->latest()
            ->paginate(10);

        return view('requests.index', compact('requests'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        // Ambil keyword proyek
        $search = $request->input('search');

        $projects = Project::when($search, function ($query, $search) {
                $query->where('id_proyek', 'like', "%$search%")
                    ->orWhere('nama_proyek', 'like', "%$search%");
            })
            ->orderBy('id_proyek')
            ->get(); // <--- hilangkan paginate

        // Ambil keyword material
        $searchMaterial = $request->input('search_material');

        $materials = Material::when($searchMaterial, function ($query, $searchMaterial) {
                $query->where('kode_material', 'like', "%$searchMaterial%")
                    ->orWhere('nama_material', 'like', "%$searchMaterial%");
            })
            ->orderBy('kode_material')
            ->get(); // <--- hilangkan paginate

        return view('requests.create', compact('projects', 'materials'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'project_id' => 'required|exists:projects,id',
            'tanggal_pengajuan' => 'required|date',
            'materials' => 'required|array|min:1',
            'materials.*.id' => 'required|exists:materials,id',
            'materials.*.jumlah' => 'required|integer|min:1',
            'keterangan' => 'nullable|string'
        ]);

        foreach ($request->materials as $item) {
        $material = Material::find($item['id']);
        if ($item['jumlah'] > $material->jumlah_stok) {
            return back()->withErrors([
                'materials' => "Jumlah material {$material->kode_material} melebihi stok tersedia ({$material->jumlah_stok})."
            ])->withInput();
            }   
        }   

        // Simpan permintaan utama
        $requestMain = MaterialRequest::create([
            'user_id' => auth()->id(),
            'project_id' => $request->project_id,
            'tanggal_pengajuan' => $request->tanggal_pengajuan,
            'keterangan' => $request->keterangan,
            'status' => 'Pengajuan',
        ]);

        // Simpan detail material
        foreach ($request->materials as $item) {
            MaterialRequestDetail::create([
                'material_request_id' => $requestMain->id,
                'material_id' => $item['id'],
                'jumlah' => $item['jumlah'],
            ]);
        }
        return redirect()->route('requests.index')->with('success', 'Permintaan berhasil diajukan.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
        $requestMaterial = MaterialRequest::with(['project', 'user', 'details.material'])->findOrFail($id);
        return view('requests.show', compact('requestMaterial'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(MaterialRequest $materialRequest)
    {
        //
        if (auth()->user()->role !== 'admin') abort(403);
        return view('requests.edit', compact('materialRequest'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, MaterialRequest $materialRequest)
    {
        //
        if (auth()->user()->role !== 'admin') abort(403);

        $request->validate([
            'status' => 'required|in:Pengajuan,Diterima,Ditolak,Ditunda,Proses,Selesai',
            'catatan' => 'nullable|string',
        ]);

        $materialRequest->update([
            'status' => $request->status,
            'catatan' => $request->catatan,
        ]);
        
        return redirect()->route('requests.index')->with('success', 'Status permintaan diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(MaterialRequest $materialRequest)
    {
        //
        if (auth()->user()->role !== 'admin') abort(403);
        $materialRequest->delete();
        return back()->with('success', 'Permintaan berhasil dihapus.');
    }
    
}
