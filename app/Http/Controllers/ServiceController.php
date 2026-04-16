<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;

class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //Filter search
        $services = Service::query()
            ->when($request->search, function ($query, $search) {
                $query->where('layanan', 'like', "%{$search}%");
                })
            ->paginate(10); 

        return view('service.index', compact('services'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('service.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'layanan' => 'required|string|max:255',
            'harga' => 'required|string|unique:services|max:15',
            'unit' => 'required|string|max:255',            
        ]);

        Service::create($data);

        return redirect()->route('service.index')->with('success', 'Data service berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Service $service)
    {
        return view('service.show', compact('service'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Service $service)
    {
        return view('service.edit', compact('service'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Service $service)
    {
        $data = $request->validate([
            'layanan' => 'required|string|max:255',
            'harga' => 'required|string|max:15|unique:services,harga,'.$service->id,
            'unit' => 'required|string|max:255',
        ]);

        // Update data langsung
        $service->update($data);

        return redirect()->route('service.index')->with('success', 'Data service berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Service $service)
    {
        $service->delete();

        return redirect()->route('service.index')->with('success', 'Data service berhasil dihapus.');
    }
}
