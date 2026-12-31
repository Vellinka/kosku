<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\RoomImage;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index()
    {
        $rooms = Room::with('images')->latest()->get();
        return view('admin.rooms.index', compact('rooms'));
    }

    public function create()
    {
        return view('admin.rooms.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:100'],
            'room_number' => ['nullable', 'string', 'max:50'],
            'price'       => ['required', 'numeric', 'min:0'],
            'status'      => ['required', 'in:tersedia,terisi,perbaikan'],
            'description' => ['nullable', 'string'],
            'images'      => ['nullable', 'array', 'max:5'],
            'images.*'    => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        // Simpan data kamar (kecuali input images)
        $roomData = collect($validated)->except('images')->toArray();
        $room = Room::create($roomData);

        // Simpan maksimal 5 foto kamar dalam format Base64
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $file) {
                $mime = $file->getMimeType();
                $base64 = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($file->getRealPath()));

                RoomImage::create([
                    'room_id'    => $room->id,
                    'image_path' => $base64,
                    'is_cover'   => $index === 0, // foto pertama otomatis jadi cover
                ]);
            }
        }

        return redirect()->route('admin.rooms.index')
            ->with('success', 'Kamar berhasil ditambahkan!');
    }

    public function edit(Room $room)
    {
        $room->load('images');
        return view('admin.rooms.edit', compact('room'));
    }

    public function update(Request $request, Room $room)
    {
        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:100'],
            'room_number' => ['nullable', 'string', 'max:50'],
            'price'       => ['required', 'numeric', 'min:0'],
            'status'      => ['required', 'in:tersedia,terisi,perbaikan'],
            'description' => ['nullable', 'string'],
            'images'      => ['nullable', 'array', 'max:5'],
            'images.*'    => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        // Update data kamar
        $roomData = collect($validated)->except('images')->toArray();
        $room->update($roomData);

        // Tambah foto baru (total foto lama + baru maksimal 5)
        if ($request->hasFile('images')) {
            $existingCount = $room->images()->count();
            $allowedCount = max(0, 5 - $existingCount);

            foreach (array_slice($request->file('images'), 0, $allowedCount) as $file) {
                $mime = $file->getMimeType();
                $base64 = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($file->getRealPath()));

                RoomImage::create([
                    'room_id'    => $room->id,
                    'image_path' => $base64,
                    'is_cover'   => $existingCount === 0,
                ]);
                $existingCount++;
            }
        }

        return redirect()->route('admin.rooms.index')
            ->with('success', 'Data kamar berhasil diperbarui!');
    }

    public function destroy(Room $room)
    {
        $room->delete();
        return back()->with('success', 'Kamar berhasil dihapus.');
    }

    public function deleteImage(RoomImage $image)
    {
        $roomId = $image->room_id;
        $wasCover = $image->is_cover;
        $image->delete();

        // Jika foto cover yang dihapus, otomatis jadikan foto tersisa pertama sebagai cover baru
        if ($wasCover) {
            $nextImage = RoomImage::where('room_id', $roomId)->first();
            if ($nextImage) {
                $nextImage->update(['is_cover' => true]);
            }
        }

        return back()->with('success', 'Foto kamar berhasil dihapus.');
    }
}