<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Donasi;
use App\Models\Program;
use App\Mail\DonasiOfflineMail;
use Carbon\Carbon;


class OfflineDonasiController extends Controller
{
    public function index()
{
    
    // DONASI OFFLINE
    $offline = Donasi::where('tipe', 'offline')->latest()->paginate(10);

    // DONASI ONLINE
    $online = Donasi::where('tipe', 'online')->latest()->paginate(10);

    $totalDonasi = Donasi::count();

    $totalNominal = Donasi::sum('nominal');

    $hariIni = Donasi::whereDate(
        'tanggal_transaksi',
        Carbon::today()
    )->sum('nominal');

    $cashCount = Donasi::where('metode', 'cash')->count();

    $donasis = Donasi::latest()->paginate(10);

    $programs = Program::withCount([
        'donasi as total_donasi' => function ($q) {
            $q->where('tipe', 'offline');
        }
    ])->get();

    return view('admin.donasi.offline-index', compact(
        'programs',
        'donasis',
        'totalDonasi',
        'totalNominal',
        'hariIni',
        'cashCount',
    ));
}

        public function create()
    {
        $programs = Program::orderBy('judul')->get();

        $contents = [
            '#Wakaf Quran Santri',
            '#Shodaqah Sumatra'
        ];

        $channels = [
            'ZAKAT',
            'INDAK',
            'SEDEKAH',
            'WAKAF'
        ];

        $totalDonasi = Donasi::count();

        $totalNominal = Donasi::sum('nominal');

        $hariIni = Donasi::whereDate(
            'tanggal_transaksi',
            Carbon::today()
        )->sum('nominal');

        $cashCount = Donasi::where('metode', 'cash')->count();

        $donasis = Donasi::latest()->paginate(10);

        return view('admin.donasi.offline', compact(
            'programs','contents','channels','totalDonasi','totalNominal','hariIni','cashCount','donasis'
        ));
    }

    // Submit (Donasi Online)
    public function store(Request $request)
    {
        $request->validate([
            "program_id" => "required|integer",
            "nama" => "required",
            "email" => "nullable|email",
            "telepon" => "required",
            "nominal" => "required|numeric",
            "metode" => "required",
            "tanggal_transaksi" => "nullable|date",
            "bukti_foto" => "nullable|image|mimes:jpg,jpeg,png|max:2048",
            "konten" => 'nullable|string|max:255',
            "kanal" => 'nullable|string|max:255',
            "akad" => 'nullable|string|max:255',
        ]);

        $pathFoto = null;
        if ($request->hasFile('bukti_foto')) {
            $pathFoto = $request->file('bukti_foto')
            ->store('donasi/offline', 'public');
        }

        // 🔔 Trigger Email
    if (in_array('email', $request->notifikasi ?? [])) {
        Mail::to($request->notif_email)
            ->send(new DonasiOfflineMail($donasi));
    }


        Donasi::create([
            'program_id' => $request->program_id,
            'user_id' => Auth::id(), // admin
            'nama_donatur' => $request->nama,
            'email' => $request->email,
            'telepon' => $request->telepon,
            'nominal' => $request->nominal,
            'metode' => 'cash',
            'tipe' => 'offline', // 🔥 PENTING
            'status' => 'pending',
            'tanggal_transaksi' => $request->auto_tanggal
                ? now()
                : $request->tanggal_transaksi,
            'bukti_foto' => $pathFoto,
            'konten' => $request->konten,
            'kanal' => $request->kanal,
            'akad' => $request->akad,
        ]);

        return redirect()
            ->route('admin.donasi.offline.index')
            ->with('success','Donasi offline berhasil ditambahkan');

        return back()->with('success', 'Donasi offline berhasil disimpan & email terkirim');
    }


    public function destroy($id)
    {
        Donasi::findOrFail($id)->delete();

        return back()->with("success","Donasi berhasil dihapus");
    }

    public function show($id)
    {
        $donasiOffline = Donasi::with('program')->findOrFail($id);
        return view('admin.donasi.offline-show', compact('donasiOffline'));
    }

    public function edit($id)
{
    $donasiOffline = Donasi::findOrFail($id);
    $programs = Program::orderBy('judul')->get(); // ✅ BENAR

    return view('admin.donasi.offline-edit', compact(
        'donasiOffline',
        'programs'
    ));
}

    public function update(Request $request, $id)
    {
        $donasiOffline = Donasi::findOrFail($id);

        $request->validate([
            "program_id" => "required|integer",
            "nama" => "required",
            "email" => "nullable|email",
            "telepon" => "required",
            "nominal" => "required|numeric",
            "tanggal_transaksi" => "nullable|date",
            "bukti_foto" => "nullable|image|mimes:jpg,jpeg,png|max:2048",
            "konten" => 'nullable|string|max:255',
            "kanal" => 'nullable|string|max:255',
            "akad" => 'nullable|string|max:255',
        ]);

        $data = [
            'program_id' => $request->program_id,
            'nama_donatur' => $request->nama,
            'email' => $request->email,
            'telepon' => $request->telepon,
            'nominal' => $request->nominal,
            'tanggal_transaksi' => $request->auto_tanggal
    ? now()
    : $request->tanggal_transaksi,

            'konten' => $request->konten,
            'kanal' => $request->kanal,
            'akad' => $request->akad,
        ];

        if ($request->hasFile('bukti_foto')) {
            $data['bukti_foto'] = $request->file('bukti_foto')
            ->store('donasi/offline', 'public');
        }

        $donasiOffline->update($data);

        return redirect()
            ->route('admin.donasi.offline.index')
            ->with('success','Donasi offline berhasil diperbarui');
    }

    public function program($programId)
{
    $donasis = Donasi::with('program')
        ->where('tipe', 'offline')
        ->where('program_id', $programId)
        ->latest()
        ->paginate(10);

    return view('admin.donasi.offline-list', compact('donasis'));
}
}
