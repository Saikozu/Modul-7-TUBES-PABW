<?php

namespace App\Http\Controllers;
use App\Models\Kontak;
use Illuminate\Http\Request;

class KontakController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kontaks = Kontak::latest()->paginate(5); // data yang ditampilkanmaksimal sebelum ada info next.
        return view('kontaks.index', compact('kontaks')); // memanggil viewsuntuk tampilan
    }
        
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('kontaks.create');// memanggil views
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([// sesuaikan nama kolom yang mau diisi
        'nama' => 'required',
        'alamat' => 'required',
        'no_hp' => 'required',
    ]);
        Kontak::create($request->all());// menghubugnkan ke Models
        return redirect()->route('kontaks.index')->with('success', 'Kontak berhasil ditambahkan.'); // jika sukses akan di redirect ke halaman index
    }


    /**
     * Display the specified resource.
     */
    public function show(Kontak $kontak)
    {
        return view('kontaks.show', compact('kontak')); //memanggil ke views
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Kontak $kontak)
    {
        return view('kontaks.edit', compact('kontak')); //memanggil ke views
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Kontak $kontak)
    {
        $request->validate([// sesuaikan nama kolom yang mau diedit
        'nama' => 'required',
        'alamat' => 'required',
        'no_hp' => 'required',
        ]);

        $kontak->update($request->all()); // menghubugnkan ke Models
        return redirect()->route('kontaks.index')->with('success', 'Kontak berhasil diperbarui.'); // jika sukses akan di redirect ke halaman index
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Kontak $kontak)
    {
        $kontak->delete(); // Fungsi Hapus by Id dari DB
        return redirect()->route('kontaks.index')->with('success', 'Kontak berhasil dihapus.'); // jika sukses akan di redirect ke halaman index
    }
}
