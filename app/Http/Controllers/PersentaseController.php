<?php

namespace App\Http\Controllers;

use App\Models\Bisnis;
use Illuminate\Http\Request;

class PersentaseController extends Controller
{
    // Menampilkan semua bisnis di halaman index
    public function index()
    {
        $items = Bisnis::all(); // Ambil semua data dari tabel
        return view('persentase.index', compact('items'));
    }

    // Menampilkan detail bisnis berdasarkan ID
    public function show($id)
    {
        $item = Bisnis::findOrFail($id); // Ambil data berdasarkan ID
        return view('persentase.show', compact('item'));
    }
}
