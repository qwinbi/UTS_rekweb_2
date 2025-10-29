<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use Illuminate\Http\Request;

class AdminPackageController extends Controller
{
    public function index()
    {
        $packages = Package::all();
        return view('admin.packages.index', compact('packages'));
    }

    public function create()
    {
        return view('admin.packages.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|unique:packages,slug',
            'description' => 'required',
            'price' => 'required|numeric',
            'status' => 'required|in:active,inactive',
        ]);

        Package::create($validated);

        return redirect()->route('admin.packages.index')->with('success', 'Paket wisata berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $package = Package::findOrFail($id);
        return view('admin.packages.edit', compact('package'));
    }

    public function update(Request $request, $id)
    {
        $package = Package::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|unique:packages,slug,' . $package->id,
            'description' => 'required',
            'price' => 'required|numeric',
            'status' => 'required|in:active,inactive',
        ]);

        $package->update($validated);

        return redirect()->route('admin.packages.index')->with('success', 'Paket wisata berhasil diperbarui!');
    }

    public function destroy($id)
    {
        Package::findOrFail($id)->delete();

        return redirect()->route('admin.packages.index')->with('success', 'Paket wisata berhasil dihapus!');
    }
}