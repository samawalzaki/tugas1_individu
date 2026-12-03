<?php

namespace App\Http\Controllers;

use App\Models\Food;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminFoodController extends Controller
{
    // Menampilkan semua makanan
    public function index()
    {
        $foods = Food::latest()->paginate(10);

        return view('admin.food.index', compact('foods'));
    }

    // Menampilkan form tambah makanan
    public function create()
    {
        return view('admin.food.create');
    }

    // Menyimpan makanan baru
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'deskripsi' => 'required|string',
            'gambar' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|string|max:255',
        ]);

        $gambar = $request->file('gambar')->store('foods', 'public');

        Food::create([
            'nama' => $request->nama,
            'kategori' => $request->kategori,
            'harga' => $request->harga,
            'deskripsi' => $request->deskripsi,
            'gambar' => $gambar,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.food.index')
            ->with('success', 'Data makanan berhasil ditambahkan.');
    }

    // Menampilkan form edit
    public function edit($id)
    {
        $food = Food::findOrFail($id);

        return view('admin.food.edit', compact('food'));
    }

    // Memperbarui data makanan
    public function update(Request $request, $id)
    {
        $food = Food::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'deskripsi' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|string|max:255',
        ]);

        $data = $request->only([
            'nama',
            'kategori',
            'harga',
            'deskripsi',
            'status',
        ]);

        if ($request->hasFile('gambar')) {
            if ($food->gambar && Storage::disk('public')->exists($food->gambar)) {
                Storage::disk('public')->delete($food->gambar);
            }

            $data['gambar'] = $request->file('gambar')
                ->store('foods', 'public');
        }

        $food->update($data);

        return redirect()->route('admin.food.index')
            ->with('success', 'Data makanan berhasil diperbarui.');
    }

    // Menghapus makanan
    public function destroy($id)
    {
        $food = Food::findOrFail($id);

        if ($food->gambar && Storage::disk('public')->exists($food->gambar)) {
            Storage::disk('public')->delete($food->gambar);
        }

        $food->delete();

        return redirect()->route('admin.food.index')
            ->with('success', 'Data makanan berhasil dihapus.');
    }
}
