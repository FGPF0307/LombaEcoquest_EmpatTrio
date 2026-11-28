<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use Illuminate\Http\Request;

class AgendaController extends Controller
{
    public function index()
    {
        return view('admin.agenda.index', ['agenda' => Agenda::orderBy('tanggal_mulai')->paginate(20)]);
    }

    public function create()
    {
        return view('admin.agenda.create');
    }

    public function store(Request $request)
    {
        Agenda::create($request->validate([
            'judul'           => 'required|string|max:200',
            'deskripsi'       => 'nullable|string',
            'lokasi'          => 'nullable|string|max:200',
            'tanggal_mulai'   => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'penyelenggara'   => 'nullable|string|max:150',
            'is_publik'       => 'boolean',
        ]));
        return redirect()->route('admin.agenda.index')->with('sukses', 'Agenda disimpan.');
    }

    public function edit(Agenda $agenda)
    {
        return view('admin.agenda.edit', compact('agenda'));
    }

    public function update(Request $request, Agenda $agenda)
    {
        $agenda->update($request->validate([
            'judul'           => 'required|string|max:200',
            'deskripsi'       => 'nullable|string',
            'lokasi'          => 'nullable|string|max:200',
            'tanggal_mulai'   => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'penyelenggara'   => 'nullable|string|max:150',
            'is_publik'       => 'boolean',
        ]));
        return redirect()->route('admin.agenda.index')->with('sukses', 'Agenda diperbarui.');
    }

    public function destroy(Agenda $agenda)
    {
        $agenda->delete();
        return back()->with('sukses', 'Agenda dihapus.');
    }
}
