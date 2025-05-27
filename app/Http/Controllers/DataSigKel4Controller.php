<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DataSigKel4Controller extends Controller
{
    /**
     * Menampilkan data dari tabel data_sig_kel4_num
     */
    public function index()
    {
        // Mengambil semua data dari tabel data_sig_kel4_num
        $data = DB::table('data_sig_kel4_num')->get();

        // Mengembalikan view dengan data yang diambil
        return view('data.index', ['data' => $data]);
    }

    /**
     * Menampilkan detail data berdasarkan ID
     *
     * @param int $id
     */
    public function show($id)
    {
        // Mengambil data berdasarkan ID
        $item = DB::table('data_sig_kel4_num')->where('id', $id)->first();

        // Jika data tidak ditemukan, kembalikan halaman 404
        if (!$item) {
            abort(404, 'Data tidak ditemukan');
        }

        // Mengembalikan view dengan data yang ditemukan
        return view('data.show', ['item' => $item]);
    }
}
