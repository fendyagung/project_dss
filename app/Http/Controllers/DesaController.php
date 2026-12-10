<?php

namespace App\Http\Controllers;

use App\Models\Desa;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DesaController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');

        $desa = Desa::query()
            ->when($q, function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('nama', 'like', "%{$q}%")
                        ->orWhere('kecamatan', 'like', "%{$q}%");
                });
            })
            ->orderBy('id')
            ->paginate(15)
            ->withQueryString();

        return view('desa.index', compact('desa', 'q'));
    }

    public function create()
    {
        return view('desa.create');
    }

    public function store(Request $request)
    {
        Desa::create($this->validated($request));

        return redirect()->route('desa.index')->with('success', 'Data desa berhasil ditambahkan.');
    }

    public function edit(Desa $desa)
    {
        return view('desa.edit', compact('desa'));
    }

    public function update(Request $request, Desa $desa)
    {
        $desa->update($this->validated($request, $desa->id));

        return redirect()->route('desa.index')->with('success', 'Data desa berhasil diubah.');
    }

    public function destroy(Desa $desa)
    {
        $desa->delete();

        return redirect()->route('desa.index')->with('success', 'Data desa berhasil dihapus.');
    }

    private function validated(Request $request, ?int $id = null): array
    {
        $nilai = ['required', 'numeric', 'min:0', 'max:100'];

        return $request->validate([
            'kode' => ['required', 'max:10', Rule::unique('desa', 'kode')->ignore($id)],
            'kecamatan' => ['required', 'max:100'],
            'nama' => ['required', 'max:100'],
            'c1' => $nilai,
            'c2' => $nilai,
            'c3' => $nilai,
            'c4' => $nilai,
            'c5' => $nilai,
            'c6' => $nilai,
        ]);
    }
}
