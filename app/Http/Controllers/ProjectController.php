<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    // Menampilkan daftar proyek (dengan search)
    public function index(Request $request)
    {
        $search = $request->input('search'); // baris ini untuk mengambil input pencarian

        $projects = Project::query()
            ->when($search, function ($query, $search) {
                return $query->where('id_proyek', 'like', "%{$search}%")
                            ->orWhere('nama_proyek', 'like', "%{$search}%");
            })
            ->orderBy('created_at', 'asc')  // agar data lama di atas
            ->paginate(10); // <== ini pagination-nya

        return view('projects.index', compact('projects'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        // Form tambah proyek
        if (auth()->user()->role !== 'admin') abort(403);
        return view('projects.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // simpan proyek baru
        if (auth()->user()->role !== 'admin') abort(403);

        $request->validate([
            'id_proyek' => 'required|string|max:25|unique:projects,id_proyek',
            'nama_proyek' => 'required|string|max:255',
            'status' => 'required|in:Aktif,Selesai,Tertunda',
            'keterangan' => 'nullable|string|max:100',
        ]);

        Project::create($request->all());

        return redirect()->route('projects.index')->with('success', 'Proyek berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Project  $project
     * @return \Illuminate\Http\Response
     */
    public function show(Project $project)
    {
        // lihat detail proyek
        return view('projects.show', compact('project'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Project  $project
     * @return \Illuminate\Http\Response
     */
    public function edit(Project $project)
    {
        // form edit proyek
        if (auth()->user()->role !== 'admin') abort(403);
        return view('projects.edit', compact('project'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Project  $project
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Project $project)
    {
        // update proyek
        if (auth()->user()->role !== 'admin') abort(403);

        $request->validate([
            'nama_proyek' => 'required|string|max:255',
            'status' => 'required|in:Aktif,Selesai,Tertunda',
            'keterangan' => 'nullable|string|max:1000',
        ]);

        $project->update($request->all());

        return redirect()->route('projects.index')->with('success', 'Proyek berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Project  $project
     * @return \Illuminate\Http\Response
     */
    public function destroy(Project $project)
    {
        // hapus proyek
        if (auth()->user()->role !== 'admin') abort(403);

        $project->delete();

        return redirect()->route('projects.index')->with('success', 'Proyek berhasil dihapus.');
    }
}
