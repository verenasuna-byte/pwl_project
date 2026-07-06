<?php

namespace App\Http\Controllers;

use App\Models\KRS;
use Illuminate\Http\Request;

class KRSController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('Krs.edit', [
            'krs' => KRS::all()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $krs = KRS::with([
            'mahasiswa',
            'detail',
            'detail.kelas',
            'detail.kelas.dosen',
            'detail.kelas.matakuliah'
        ])->findOrFail($id);

        return view('Krs.index', compact('krs'));
    }

    /**
     * Show the form for editing.
     */
    public function edit(KRS $kRS)
    {
        //
    }

    /**
     * Update.
     */
    public function update(Request $request, KRS $kRS)
    {
        //
    }

    /**
     * Delete.
     */
    public function destroy(KRS $kRS)
    {
        //
    }
}