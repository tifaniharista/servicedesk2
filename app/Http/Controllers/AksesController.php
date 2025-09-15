<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AksesController extends Controller
{
    public function akses(){
        $data = array(
            "title"         =>      "HakAkses",
            "menuDashboard" =>      "active"
        );

        return view('akses', $data);
    }////

    public function create(){
        $data = array(
            "title"         =>      "Tambah Hak Akses",
            "menuDashboard" =>      "active"
        );

        return view('akses/create', $data);
    }

    public function store(Request $request){
        // Logika penyimpanan data akan ditambahkan nanti
        return redirect()->route('akses/create')->with('success', 'Hak akses berhasil ditambahkan');
    }
}
