@extends('layouts.app')

@section('title', 'Donasi Offline - ' . $program->judul)

@section('content')
    <div class="max-w-2xl mx-auto p-4">

        <h1 class="text-xl font-bold mb-2">
            Donasi Offline
        </h1>

        <p class="text-gray-600 mb-4">
            {{ $program->judul }}
        </p>

        {{-- INFO REKENING --}}
        <div class="bg-green-50 border rounded p-4 mb-6">
            <p class="font-semibold mb-1">Silakan transfer / serahkan secara cash ke:</p>
            <ul class="text-sm text-gray-700">
                <li>🏦 Bank BSI</li>
                <li>💳 1234567890</li>
                <li>👤 a.n Masjid Baiturrahman</li>
            </ul>
        </div>

        {{-- FORM KONFIRMASI --}}
        <form method="POST" action="{{ route('donasi.offline.store', $program->slug) }}" enctype="multipart/form-data"
            class="space-y-4 bg-white p-4 rounded shadow">

            @csrf

            <div>
                <label class="block font-semibold">Nama Donatur</label>
                <input type="text" name="nama_donatur" class="w-full border px-3 py-2 rounded" required>
            </div>

            <div>
                <label class="block font-semibold">Nominal Donasi</label>
                <input type="number" name="nominal" class="w-full border px-3 py-2 rounded" required>
            </div>

            <div>
                <label class="block font-semibold">Tanggal Transaksi</label>
                <input type="date" name="tanggal_transaksi" value="{{ date('Y-m-d') }}"
                    class="w-full border px-3 py-2 rounded">
            </div>

            <div>
                <label class="block font-semibold">Upload Bukti (Opsional)</label>
                <input type="file" name="bukti_foto" class="w-full border px-3 py-2 rounded">
            </div>

            <button class="w-full bg-green-600 text-white py-3 rounded font-semibold">
                Kirim Konfirmasi Donasi
            </button>
        </form>

    </div>
@endsection
