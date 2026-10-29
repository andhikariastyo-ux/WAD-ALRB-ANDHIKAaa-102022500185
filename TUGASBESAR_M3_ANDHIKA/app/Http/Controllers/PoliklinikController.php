<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PoliklinikController
{
    private $buku_ruangan = [
        ['id' => 1, 'nama_poli' => 'Poli Umum', 'lokasi_gedung' => 'Gedung A', 'nomor_ruangan' => 'A-101', 'inventaris' => 'Stetoskop, Tensimeter'],
        ['id' => 2, 'nama_poli' => 'Poli Gigi', 'lokasi_gedung' => 'Gedung B', 'nomor_ruangan' => 'B-205', 'inventaris' => 'Kursi Gigi, Dental X-Ray']
    ];

    public function index()
    {
        return view('poliklinik', [
            'data_ruangan' => $this->buku_ruangan,
            'ruangan_edit' => null
        ]);
    }

    public function edit($id)
    {
        $ruangan_edit = collect($this->buku_ruangan)->firstWhere('id', (int)$id);

        return view('poliklinik', [
            'data_ruangan' => $this->buku_ruangan,
            'ruangan_edit' => $ruangan_edit
        ]);
    }
}
