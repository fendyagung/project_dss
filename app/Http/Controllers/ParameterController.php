<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Models\Parameter;
use Illuminate\Http\Request;

class ParameterController extends Controller
{
    public function index()
    {
        $parameter = Parameter::with('kriteria')
            ->orderBy('kriteria_id')
            ->orderBy('skor')
            ->get();

        return view('parameter.index', compact('parameter'));
    }

    public function create()
    {
        $kriteria = Kriteria::orderBy('kode')->get();

        return view('parameter.create', compact('kriteria'));
    }

    public function store(Request $request)
    {
        Parameter::create($this->validated($request));

        return redirect()->route('parameter.index')->with('success', 'Parameter berhasil ditambahkan.');
    }

    public function edit(Parameter $parameter)
    {
        $kriteria = Kriteria::orderBy('kode')->get();

        return view('parameter.edit', compact('parameter', 'kriteria'));
    }

    public function update(Request $request, Parameter $parameter)
    {
        $parameter->update($this->validated($request));

        return redirect()->route('parameter.index')->with('success', 'Parameter berhasil diubah.');
    }

    public function destroy(Parameter $parameter)
    {
        $parameter->delete();

        return redirect()->route('parameter.index')->with('success', 'Parameter berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'kriteria_id' => ['required', 'exists:kriteria,id'],
            'skor' => ['required', 'integer', 'between:1,5'],
            'batas_min' => ['nullable', 'numeric'],
            'batas_maks' => ['nullable', 'numeric'],
            'keterangan' => ['required', 'max:100'],
        ]);
    }
}
