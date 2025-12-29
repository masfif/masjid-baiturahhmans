<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

use App\Traits\LogActivity;

use App\Models\User;
use App\Models\Program;
use App\Models\Donasi;
use App\Models\Berita;
use App\Models\BeritaDanKegiatan;
use App\Models\KontakInformasi;
use App\Models\Pemasukkan;
use App\Models\Pengeluaran;

use Carbon\Carbon;

class HomeController extends Controller
{
    use LogActivity;

    /* ===============================
     | HOMEPAGE
     =============================== */
    public function index(Request $request)
    {
        $this->logActivity($request, 'Akses Homepage');

        /* ===============================
        | AJAX SEARCH (PUNYA TEMAN)
        =============================== */
        if ($request->wantsJson() && $request->q) {
            $keyword = $request->q;

            $programs = Program::where('judul', 'like', "%{$keyword}%")
                ->limit(5)
                ->get()
                ->map(function ($p) {
                    return [
                        'judul' => $p->judul,
                        'type' => 'Program',
                        'url' => route('program.detail', [
                            'kategori' => strtolower($p->kategori),
                            'slug' => $p->slug,
                        ]),
                    ];
                });

            $berita = BeritaDanKegiatan::where('judul', 'like', "%{$keyword}%")
                ->limit(5)
                ->get()
                ->map(function ($b) {
                    return [
                        'judul' => $b->judul,
                        'type' => 'Berita & Kegiatan',
                        'url' => route('beritadankegiatan.detail', $b->slug),
                    ];
                });

            return response()->json(
                $programs->merge($berita)->values()
            );
        }

        /* ===============================
        | DATA BERITA
        =============================== */
        $berita = BeritaDanKegiatan::latest()->take(6)->get();

        /* ===============================
        | PROGRAM ONLINE (STATUS PAID)
        =============================== */
        $programs = Program::withSum(
            ['donasis as terkumpul' => function ($q) {
                $q->where('status', 'paid');
            }],
            'nominal'
        )
        ->withCount([
            'donasis as jumlah_donasi' => function ($q) {
                $q->where('status', 'paid');
            }
        ])
        ->latest()
        ->get();

        /* ===============================
        | PROGRAM DONASI OFFLINE (PUNYA KAMU)
        =============================== */
        $offlinePrograms = Program::withSum([
            'donasis as terkumpul' => function ($q) {
                $q->where('tipe', 'offline')
                  ->where('status', 'pending'); // bisa diganti paid
            }
        ], 'nominal')
        ->withCount([
            'donasis as jumlah_donasi' => function ($q) {
                $q->where('tipe', 'offline');
            }
        ])
        ->whereHas('donasis', function ($q) {
            $q->where('tipe', 'offline');
        })
        ->get();

        /* ===============================
        | REKAP KEUANGAN BULAN INI
        =============================== */
        $bulanIni = Carbon::now()->month;
        $tahunIni = Carbon::now()->year;

        $totalPemasukan = Pemasukkan::whereMonth('tanggal', $bulanIni)
            ->whereYear('tanggal', $tahunIni)
            ->sum('jumlah_dana');

        $totalPengeluaran = Pengeluaran::whereMonth('tanggal', $bulanIni)
            ->whereYear('tanggal', $tahunIni)
            ->sum('jumlah_dana');

        $saldoAkhir = $totalPemasukan - $totalPengeluaran;
        $periode = Carbon::now()->translatedFormat('F Y');

        /* ===============================
        | RINGKASAN PER KATEGORI
        =============================== */
        $kategoriSummary = Program::query()
            ->select(
                'programs.kategori',
                DB::raw('COALESCE(SUM(programs.target_dana), 0) as total_target'),
                DB::raw('COALESCE(SUM(donasis.nominal), 0) as total_terkumpul')
            )
            ->leftJoin('donasis', function ($join) {
                $join->on('programs.id', '=', 'donasis.program_id')
                     ->where('donasis.status', 'paid');
            })
            ->groupBy('programs.kategori')
            ->get()
            ->keyBy('kategori');

        /* ===============================
        | GRAND TOTAL DONASI
        =============================== */
        $grandTotal = Donasi::where('status', 'paid')->sum('nominal');

        /* ===============================
        | LOGO
        =============================== */
        $kontak = KontakInformasi::first();

        $logo = $kontak && $kontak->logo
            ? asset('storage/' . $kontak->logo)
            : asset('assets/img/logo1.png');

        return view('index', compact(
            'berita',
            'programs',
            'offlinePrograms',
            'logo',
            'kategoriSummary',
            'grandTotal',
            'totalPemasukan',
            'totalPengeluaran',
            'saldoAkhir',
            'periode'
        ));
    }

    /* ===============================
     | LAPORAN (PUNYA TEMAN)
     =============================== */
    public function laporan(Request $request)
    {
        $bulan = $request->bulan ?? now()->month;
        $tahun = $request->tahun ?? now()->year;

        $pemasukkans = Pemasukkan::whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->orderBy('tanggal')
            ->get();

        $pengeluarans = Pengeluaran::whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->orderBy('tanggal')
            ->get();

        $totalPemasukan = $pemasukkans->sum('jumlah_dana');
        $totalPengeluaran = $pengeluarans->sum('jumlah_dana');
        $saldoAkhir = $totalPemasukan - $totalPengeluaran;

        $grafikMasuk = DB::table('pemasukkans')
            ->select(DB::raw('DATE(tanggal) as tanggal'), DB::raw('SUM(jumlah_dana) as pemasukan'))
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->groupBy('tanggal')
            ->get()
            ->keyBy('tanggal');

        $grafikKeluar = DB::table('pengeluarans')
            ->select(DB::raw('DATE(tanggal) as tanggal'), DB::raw('SUM(jumlah_dana) as pengeluaran'))
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->groupBy('tanggal')
            ->get()
            ->keyBy('tanggal');

        $labels = [];
        $dataMasuk = [];
        $dataKeluar = [];

        foreach ($grafikMasuk as $tgl => $item) {
            $labels[] = Carbon::parse($tgl)->format('d M');
            $dataMasuk[] = $item->pemasukan;
            $dataKeluar[] = $grafikKeluar[$tgl]->pengeluaran ?? 0;
        }

        return view('laporan.index', compact(
            'pemasukkans',
            'pengeluarans',
            'totalPemasukan',
            'totalPengeluaran',
            'saldoAkhir',
            'labels',
            'dataMasuk',
            'dataKeluar',
            'bulan',
            'tahun'
        ));
    }

    /* ===============================
     | PROFILE (SAMA KALIAN)
     =============================== */
    public function profile(Request $request)
    {
        $this->logActivity($request, 'Lihat Profil');

        return view('pages.profile.show', [
            'user' => Auth::user(),
        ]);
    }

    public function editProfile(Request $request)
    {
        $this->logActivity($request, 'Buka Form Edit Profil');

        return view('pages.profile.edit', [
            'user' => Auth::user(),
        ]);
    }

    public function updateProfile(Request $request)
    {
        $this->logActivity($request, 'Update Profil');

        $user = Auth::user();
        if (!$user) abort(403);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'gender' => 'nullable|in:Laki-laki,Perempuan',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($user->image && Storage::disk('public')->exists($user->image)) {
                Storage::disk('public')->delete($user->image);
            }
            $user->image = $request->file('image')->store('profile', 'public');
        }

        $user->update($request->only('name','email','phone','gender'));

        return redirect()->route('profile')->with('success', 'Profil berhasil diperbarui');
    }
}
