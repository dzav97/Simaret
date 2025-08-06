<?php

namespace App\Http\Controllers;

use App\Models\Material;
use Illuminate\Http\Request;

class MaterialController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $search = $request->input('search'); // baris ini untuk mengambil input pencarian
        $query = Material::query();

        $query->when($search, function ($query, $search) {
            return $query->where('kode_material', 'like', "%{$search}%")
                        ->orWhere('nama_material', 'like', "%{$search}%");
        }); // tutup kurung di sini

        $materials = $query->orderBy('nama_material')->paginate(10);
        return view('materials.index', compact('materials'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        if (auth()->user()->role !== 'admin') abort(403);
        return view('materials.create');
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
        if (auth()->user()->role !== 'admin') abort(403);

        $request->validate([
            'kode_material' => 'required|string|max:25',
            'nama_material' => 'required|string|max:100',
            'jumlah_stok' => 'required|integer|min:0',
            'satuan' => 'required|in:meter,pcs,batang',
            'keterangan' => 'nullable|string',
        ]);

        Material::create($request->all());

        return redirect()->route('materials.index')->with('success', 'Material berhasil ditambahkan.');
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
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Material $material)
    {
        //
        if (auth()->user()->role !== 'admin') abort(403);
        return view('materials.edit', compact('material'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Material $material)
    {
        //
        if (auth()->user()->role !== 'admin') abort(403);

        $request->validate([
            'kode_material' => 'required|string|max:25',
            'nama_material' => 'required|string|max:100',
            'jumlah_stok' => 'required|integer|min:0',
            'satuan' => 'required|in:meter,pcs,batang',
            'keterangan' => 'nullable|string',
        ]);

        $material->update($request->all());

        return redirect()->route('materials.index')->with('success', 'Material berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Material $material)
    {
        //
        if (auth()->user()->role !== 'admin') abort(403);
        $material->delete();

        return redirect()->route('materials.index')->with('success', 'Material berhasil dihapus.');
    }
}
