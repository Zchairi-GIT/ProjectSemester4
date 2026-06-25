<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;
use App\Models\Jurusan;
use App\Models\Prodi;

class HomeController extends Controller
{
    public function index()
    {
        $jumlahMahasiswa = Mahasiswa::count();
        $jumlahJurusan = Jurusan::count();
        $jumlahProdi = Prodi::count();

        $jurusanData = Jurusan::withCount('mahasiswa')->get();
        
        $labelJurusan = [];
        $totalMahasiswaPerJurusan = [];

        foreach ($jurusanData as $j) {
            $labelJurusan[] = $j->nama_jurusan;
            $totalMahasiswaPerJurusan[] = $j->mahasiswa_count;
        }

        return view('dashboard', compact(
            'jumlahMahasiswa',
            'jumlahJurusan',
            'jumlahProdi',
            'labelJurusan',
            'totalMahasiswaPerJurusan'
        ));
    }

    public function publik()
    {
        $mahasiswa = Mahasiswa::with([
            'relasiJurusan',
            'relasiProdi'
        ])->get();

        return view(
            'mahasiswa.dashboard',
            compact('mahasiswa')
        );
    }

    public function show($id)
    {
        $mahasiswa = Mahasiswa::with([
            'relasiJurusan',
            'relasiProdi'
        ])->find($id);

        if(!$mahasiswa){
            return response()->json([
                'message' =>
                'Data tidak ditemukan'
            ],404);
        }

        return response()->json(
            $mahasiswa
        );
    }
}