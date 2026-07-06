<?php

namespace App\Http\Controllers;

use App\Models\Matakuliah;
use Illuminate\Http\Request;

class MatakuliahController extends Controller
{
    public function index()
    {
        $mata_kuliah = Matakuliah::all();

        return view('Matakuliah.index', compact('mata_kuliah'));
    }

    public function create()
    {
        return view('Matakuliah.create');
    }

    public function store(Request $request)
    {
        $data = $request->except('_token');

        Matakuliah::create($data);

        return redirect()->route('mata_kuliah.index');
    }

    public function show($id)
    {
        return Matakuliah::findOrFail($id);
    }

    public function edit($id)
    {
        return view('Matakuliah.edit', [
            'mata_kuliah' => Matakuliah::findOrFail($id)
        ]);
    }

    public function update(Request $request, $id)
    {
        $data = $request->except('_token');

        Matakuliah::findOrFail($id)->update($data);

        return redirect()->route('mata_kuliah.index');
    }

    public function destroy($id)
    {
        Matakuliah::findOrFail($id)->delete();

        return redirect()->route('mata_kuliah.index');
    }
}