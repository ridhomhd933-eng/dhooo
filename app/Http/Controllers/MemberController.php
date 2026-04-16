<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Pelanggan;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $members = Member::with('pelanggan')
            ->when($request->search, function ($query, $search) {
                // Cari berdasarkan level atau nama pelanggan di tabel relasi
                $query->where('level', 'like', "%{$search}%")
                      ->orWhereHas('pelanggan', function($q) use ($search) {
                          $q->where('nama_pelanggan', 'like', "%{$search}%");
                      });
            })
            ->paginate(10);

        return view('member.index', compact('members'));
    }

    public function create()
    {
        $pelanggans = Pelanggan::all(); // Untuk dropdown
        return view('member.create', compact('pelanggans'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'pelanggan_id'   => 'required|exists:pelanggans,id|unique:members,pelanggan_id',
            'level'          => 'required|in:Silver,Platinum,Gold',
            'status'         => 'required|in:Aktif,Tidak Aktif',
            'tanggal_daftar' => 'required|date',
            'masa_berlaku'   => 'required|date',
        ], [
            'pelanggan_id.unique' => 'Pelanggan ini sudah terdaftar sebagai member.'
        ]);

        Member::create($data);
        return redirect()->route('member.index')->with('success', 'Member berhasil ditambahkan.');
    }

    public function edit(Member $member)
    {
        $pelanggans = Pelanggan::all();
        return view('member.edit', compact('member', 'pelanggans'));
    }

    public function update(Request $request, Member $member)
    {
        $data = $request->validate([
            'level'          => 'required|in:Silver,Platinum,Gold',
            'status'         => 'required|in:Aktif,Tidak Aktif',
            'tanggal_daftar' => 'required|date',
            'masa_berlaku'   => 'required|date',
        ]);

        $member->update($data);
        return redirect()->route('member.index')->with('success', 'Data member diperbarui.');
    }

    public function show($id)
{
    // Menggunakan with('pelanggan') sangat penting!
    $member = Member::with('pelanggan')->findOrFail($id);
    return view('member.show', compact('member'));
}
    public function destroy(Member $member)
    {
        $member->delete();
        return redirect()->route('member.index')->with('success', 'Member berhasil dihapus.');
    }
}