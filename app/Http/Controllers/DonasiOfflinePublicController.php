<?php
namespace App\Http\Controllers;

use App\Models\Program;
use App\Models\Donasi;
use Illuminate\Http\Request;

class DonasiOfflinePublicController extends Controller
{
    public function show($slug)
    {
        $program = Program::where('slug', $slug)->firstOrFail();

        return view('donasi.offline.show', compact('program'));
    }

    public function store(Request $request, $slug)
    {
        $program = Program::where('slug', $slug)->firstOrFail();

        $data = $request->validate([
            'nama_donatur' => 'required|string|max:100',
            'nominal' => 'required|numeric|min:1000',
            'tanggal_transaksi' => 'required|date',
            'bukti_foto' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('bukti_foto')) {
            $data['bukti_foto'] = $request->file('bukti_foto')
                ->store('bukti-donasi', 'public');
        }

        $data['program_id'] = $program->id;
        $data['status'] = 'pending';

        Donasi::create([
            'program_id' => $program->id,
            'nama_donatur' => $data['nama_donatur'],
            'nominal' => $data['nominal'],
            'tanggal_transaksi' => $data['tanggal_transaksi'],
            'bukti_foto' => $data['bukti_foto'] ?? null,
            'tipe' => 'offline',
            'status' => 'pending',
        ]);

        return redirect()
            ->back()
            ->with('success', 'Terima kasih 🙏 Donasi Anda akan diverifikasi admin.');
    }
}