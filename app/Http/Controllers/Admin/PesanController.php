<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesan;

class PesanController extends Controller
{
    public function index()
    {
        return view('admin.pesan.index', ['pesan' => Pesan::latest()->paginate(20)]);
    }

    public function show(Pesan $pesan)
    {
        if (!$pesan->dibalas_at) {
            $pesan->update(['dibalas_at' => now()]);
        }
        return view('admin.pesan.show', compact('pesan'));
    }

    public function destroy(Pesan $pesan)
    {
        $pesan->delete();
        return back()->with('sukses', 'Pesan dihapus.');
    }
}
