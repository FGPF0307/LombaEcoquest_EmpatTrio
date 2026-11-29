<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use Illuminate\Http\Request;

class AgendaController extends Controller
{
    public function index()
    {
        return view('admin.agenda.index', [
            // agenda biasa (urut tanggal) dulu, lalu kegiatan rutin
            'agenda' => Agenda::orderBy('is_rutin')->orderBy('tanggal_mulai')->orderBy('id')->paginate(20),
        ]);
    }

    public function create()
    {
        return view('admin.agenda.create', ['agenda' => new Agenda(['is_rutin' => request()->boolean('rutin')])]);
    }

    public function store(Request $request)
    {
        Agenda::create($this->validasi($request));
        return redirect()->route('admin.agenda.index')->with('sukses', 'Agenda disimpan.');
    }

    public function edit(Agenda $agenda)
    {
        return view('admin.agenda.edit', compact('agenda'));
    }

    public function update(Request $request, Agenda $agenda)
    {
        $agenda->update($this->validasi($request));
        return redirect()->route('admin.agenda.index')->with('sukses', 'Agenda diperbarui.');
    }

    public function destroy(Agenda $agenda)
    {
        $agenda->delete();
        return back()->with('sukses', 'Agenda dihapus.');
    }

    /**
     * Agenda biasa  → wajib tanggal mulai.
     * Kegiatan rutin → wajib pola jadwal (mis. "Setiap tanggal 10"); tanggal boleh kosong.
     */
    private function validasi(Request $request): array
    {
        $request->merge(['is_rutin' => $request->input('is_rutin') === '1']);

        $data = $request->validate([
            'judul'           => 'required|string|max:200',
            'penyelenggara'   => 'nullable|string|max:150',
            'is_rutin'        => 'boolean',
            'pola_rutin'      => 'nullable|required_if:is_rutin,true|string|max:100',
            'tanggal_mulai'   => 'nullable|required_unless:is_rutin,true|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'waktu'           => 'nullable|date_format:H:i',
            'lokasi'          => 'nullable|string|max:200',
            'deskripsi'       => 'nullable|string',
        ], [
            'pola_rutin.required_if'        => 'Jadwal rutin wajib diisi, mis. "Setiap tanggal 10" atau "Setiap Minggu".',
            'tanggal_mulai.required_unless' => 'Tanggal wajib diisi untuk agenda biasa.',
            'tanggal_selesai.after_or_equal'=> 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
            'waktu.date_format'             => 'Format waktu harus JJ:MM, mis. 08:00.',
        ]);

        if ($data['is_rutin']) {
            // kolom tanggal_mulai wajib ada di database; untuk kegiatan rutin cukup tanggal mulai berlaku
            $data['tanggal_mulai'] ??= now()->toDateString();
            $data['tanggal_selesai'] = null;
        } else {
            $data['pola_rutin'] = null;
        }

        return $data;
    }
}
