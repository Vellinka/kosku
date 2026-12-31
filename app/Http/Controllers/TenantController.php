<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Tenant;
use Illuminate\Http\Request;

class TenantController extends Controller
{
    public function index()
    {
        $tenants = Tenant::with('room')->latest()->get();
        return view('tenants.index', compact('tenants'));
    }

    public function create()
    {
        // Cuma tampilin kamar yang statusnya masih 'kosong'
        $rooms = Room::where('status', 'kosong')->orderBy('room_number')->get();
        return view('tenants.create', compact('rooms'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_id'       => 'required|exists:rooms,id',
            'name'          => 'required|string|max:255',
            'phone'         => 'required|string|max:20',
            'check_in_date' => 'required|date',
        ]);

        // Simpan data penghuni
        Tenant::create($validated);

        // Otomatis ubah status kamar jadi 'terisi'
        Room::where('id', $validated['room_id'])->update(['status' => 'terisi']);

        return redirect()->route('tenants.index')->with('success', 'Penghuni berhasil ditambahkan & status kamar diubah menjadi terisi!');
    }

    public function edit(Tenant $tenant)
    {
        // Tampilin kamar kosong + kamar yang sedang ditempati penghuni ini
        $rooms = Room::where('status', 'kosong')
            ->orWhere('id', $tenant->room_id)
            ->orderBy('room_number')
            ->get();

        return view('tenants.edit', compact('tenant', 'rooms'));
    }

    public function update(Request $request, Tenant $tenant)
    {
        $validated = $request->validate([
            'room_id'       => 'required|exists:rooms,id',
            'name'          => 'required|string|max:255',
            'phone'         => 'required|string|max:20',
            'check_in_date' => 'required|date',
        ]);

        // Kalau penghuni pindah kamar, kosongkan kamar lama & isi kamar baru
        if ($tenant->room_id != $validated['room_id']) {
            Room::where('id', $tenant->room_id)->update(['status' => 'kosong']);
            Room::where('id', $validated['room_id'])->update(['status' => 'terisi']);
        }

        $tenant->update($validated);

        return redirect()->route('tenants.index')->with('success', 'Data penghuni berhasil diupdate!');
    }

    public function destroy(Tenant $tenant)
    {
        // Otomatis kosongkan kembali kamar sebelum data penghuni dihapus
        Room::where('id', $tenant->room_id)->update(['status' => 'kosong']);
        $tenant->delete();

        return redirect()->route('tenants.index')->with('success', 'Penghuni berhasil dihapus & kamar kembali kosong!');
    }
}