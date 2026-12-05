<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pengumuman;
use App\Models\User;
use Illuminate\Http\Request;

class PengumumanApiController extends Controller
{
    public function index(Request $request)
    {
        $query = Pengumuman::with(['kategori:id,nama_kategori', 'user:id,name']);

        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }
        if ($request->filled('search')) {
            $query->where('judul', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal_terbit', $request->tanggal);
        }

        return response()->json([
            'status' => 'success',
            'total'  => $query->count(),
            'data'   => $query->orderByDesc('tanggal_terbit')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kategori_id'    => 'required|exists:kategoris,id',
            'judul'          => 'required|max:150',
            'isi'            => 'required',
            'tanggal_terbit' => 'required|date',
            'status'         => 'in:Terbit,Draft',
        ]);

        $validated['user_id'] = User::first()->id;
        $data = Pengumuman::create($validated);

        return response()->json([
            'status'  => 'created',
            'message' => 'Pengumuman ditambahkan via API',
            'data'    => $data,
        ], 201);
    }

    public function show($id)
    {
        $data = Pengumuman::with(['kategori', 'user'])->findOrFail($id);
        return response()->json(['status' => 'success', 'data' => $data]);
    }

    public function update(Request $request, $id)
    {
        $pengumuman = Pengumuman::findOrFail($id);
        $pengumuman->update($request->only(['kategori_id', 'judul', 'isi', 'tanggal_terbit', 'status']));

        return response()->json([
            'status'  => 'updated',
            'message' => 'Pengumuman diperbarui via API',
            'data'    => $pengumuman,
        ]);
    }

    public function destroy($id)
    {
        Pengumuman::findOrFail($id)->delete();
        return response()->json(['status' => 'deleted', 'message' => 'Pengumuman dihapus via API']);
    }
}