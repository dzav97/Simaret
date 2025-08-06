<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MaterialRequest;

class RequestController extends Controller
{
    //

    public function edit($id)
    {
        $materialRequest = MaterialRequest::findOrFail($id);
        return view('requests.edit', compact('materialRequest'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string',
            'catatan' => 'nullable|string',
        ]);

        $materialRequest = MaterialRequest::findOrFail($id);
        $materialRequest->status = $request->status;
        $materialRequest->catatan = $request->catatan;
        $materialRequest->save();

        return redirect()->route('requests.index')->with('success', 'Status permintaan berhasil diperbarui.');
    }
}
