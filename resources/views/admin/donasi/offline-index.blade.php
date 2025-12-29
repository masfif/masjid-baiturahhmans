@extends('admin.components.app')

@section('title', 'Donasi Offline')

@section('content')
    <div>

        {{-- ================= BAGIAN 1 : STATISTIK ================= --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">

            <div class="bg-white shadow rounded-xl p-4">
                <p class="text-sm text-gray-500">Total Donasi</p>
                <p class="text-2xl font-bold text-gray-800">{{ $totalDonasi }}</p>
            </div>

            <div class="bg-white shadow rounded-xl p-4">
                <p class="text-sm text-gray-500">Total Nominal</p>
                <p class="text-2xl font-bold text-green-700">
                    Rp {{ number_format($totalNominal, 0, ',', '.') }}
                </p>
            </div>

            <div class="bg-white shadow rounded-xl p-4">
                <p class="text-sm text-gray-500">Hari Ini</p>
                <p class="text-2xl font-bold text-gray-800">
                    Rp {{ number_format($hariIni, 0, ',', '.') }}
                </p>
            </div>

            <div class="bg-white shadow rounded-xl p-4">
                <p class="text-sm text-gray-500">Cash (Offline)</p>
                <p class="text-2xl font-bold text-gray-800">{{ $cashCount }}</p>
            </div>

        </div>

        {{-- ================= BAGIAN 2 : HEADER + BREADCRUMB ================= --}}
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-green-700">
                Donasi Offline
            </h1>

            <nav class="text-sm text-gray-600">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-green-700 hover:underline">
                    Home
                </a>
                <span class="mx-1">›</span>
                <span class="font-semibold text-gray-800">
                    Donasi Offline
                </span>
            </nav>
        </div>

        {{-- ================= BAGIAN 3 : TOP BAR ================= --}}
        <div class="flex justify-between items-center mb-4">

            <a href="{{ route('admin.donasi.offline.create') }}"
                class="px-4 py-2 bg-green-600 text-white rounded-lg shadow hover:bg-green-800">
                + Tambah Donasi Offline
            </a>

            <form method="GET">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari donatur / program"
                    class="px-3 py-2 border rounded-lg shadow w-64">
            </form>

        </div>


        <!-- TABLE -->
        <div class="bg-white shadow-lg rounded-xl p-4">

            <table class="w-full">
                <thead>
                    <tr class="border-b bg-gray-50 text-gray-600 text-sm">
                        <th class="py-3 px-4 font-semibold">Gambar</th>
                        <th class="py-3 px-4 font-semibold">Program</th>
                        <th class="py-3 px-4 font-semibold">Donatur</th>
                        <th class="py-3 px-4 font-semibold">Jumlah Dana</th>
                        <th class="py-3 px-4 font-semibold">Status</th>
                        <th class="py-3 px-4 font-semibold">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($donasis as $item)
                        <tr class="border-b hover:bg-gray-50 transition">

                            <!-- GAMBAR (SAMA SEPERTI PROGRAM ONLINE) -->
                            <td class="py-4 px-4 align-middle">
                                <img src="{{ $item->bukti_foto ? asset('storage/' . $item->bukti_foto) : asset('build/assets/masjid.jpeg') }}"
                                    class="w-14 h-14 rounded-md object-cover shadow-sm">
                            </td>

                            <!-- PROGRAM -->
                            <td class="py-4 px-4 align-middle font-medium text-gray-800">
                                {{ $item->program->judul }}
                            </td>

                            <!-- Nama Donatur -->
                            <td class="py-4 px-4 align-middle font-semibold text-gray-800">
                                {{ $item->nama_donatur ?? '-' }}
                            </td>

                            <!-- TOTAL -->
                            <td class="py-4 px-4 align-middle font-semibold text-gray-800">
                                Rp {{ number_format($item->nominal, 0, ',', '.') }}
                            </td>

                            <!-- STATUSM -->
                            <td class = "py-4 px-4 align-middle">
                                <span class="px-3 py-1 text-xs rounded-full bg-blue-100 text-blue-700">
                                    {{ $item->status }}
                                </span>
                            </td>

                            <!-- AKSI -->
                            <td class="py-4 px-4 align-middle">
                                <div class="flex gap-2 justify-center">

                                    <a href="{{ route('admin.donasi.offline.show', $item->id) }}"
                                        class="px-3 py-1 bg-blue-600 text-white rounded-lg text-sm hover:bg-blue-800">
                                        Show
                                    </a>

                                    <a href="{{ route('admin.donasi.offline.edit', $item->id) }}"
                                        class="px-3 py-1 bg-yellow-500 text-white rounded-lg text-sm hover:bg-yellow-600">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.donasi.offline.destroy', $item->id) }}" method="POST"
                                        onsubmit="return confirm('Hapus donasi ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="px-3 py-1 bg-red-600 text-white rounded-lg text-sm hover:bg-red-700">
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-4 text-center text-gray-500">
                                Belum ada donasi offline
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-4">
                {{ $donasis->links() }}
            </div>

        </div>
    </div>
@endsection
