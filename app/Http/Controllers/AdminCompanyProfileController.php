<?php

namespace App\Http\Controllers;

use App\Models\CompanyProfile;
use Illuminate\Http\Request;

class AdminCompanyProfileController extends Controller
{
    public function index()
    {
        $profiles = CompanyProfile::latest()->paginate(10);

        return view('admin.company-profile.index', compact('profiles'));
    }

    public function create()
    {
        return view('admin.company-profile.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_perusahaan' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'visi' => 'required|string',
            'misi' => 'required|string',
            'alamat' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'telepon' => 'required|string|max:20',
        ]);

        CompanyProfile::create($request->all());

        return redirect()->route('admin.company-profile.index')
            ->with('success', 'Company Profile berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $profile = CompanyProfile::findOrFail($id);

        return view('admin.company-profile.edit', compact('profile'));
    }

    public function update(Request $request, $id)
    {
        $profile = CompanyProfile::findOrFail($id);

        $request->validate([
            'nama_perusahaan' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'visi' => 'required|string',
            'misi' => 'required|string',
            'alamat' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'telepon' => 'required|string|max:20',
        ]);

        $profile->update($request->all());

        return redirect()->route('admin.company-profile.index')
            ->with('success', 'Company Profile berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $profile = CompanyProfile::findOrFail($id);

        $profile->delete();

        return redirect()->route('admin.company-profile.index')
            ->with('success', 'Company Profile berhasil dihapus.');
    }
}
