<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::with('category')->latest()->get();
        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.services.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'base_price' => 'required|numeric|min:0',
            'estimated_days' => 'required|integer|min:1',
            'max_revisions' => 'required|integer|min:0',
            'sample_audio' => 'nullable|file|mimes:mp3,wav|max:15360',
        ]);

        if ($request->hasFile('sample_audio')) {
            $validated['sample_audio_path'] = $request->file('sample_audio')->store('samples', 'public');
        }

        Service::create($validated);

        return redirect()->route('admin.services.index')->with('success', 'Paket layanan berhasil ditambahkan!');
    }

    public function destroy(Service $service)
    {
        $service->delete();
        return back()->with('success', 'Paket layanan berhasil dihapus.');
    }
}