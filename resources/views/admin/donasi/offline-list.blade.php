@extends('admin.components.app')

@section('title', 'Donasi Offline')

@section('content')
    <div class="p-6">

        <!-- HEADER -->
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-green-700">Donasi Offline</h1>

            <nav class="text-sm text-gray-600">
                <a href="{{ route('admin.dashboard') }}" class="hover:underline hover:text-green-700">
                    Dashboard
                </a>
                <span class="mx-1">›</span>
                <span class="font-semibold text-gray-800">Donasi Offline</span>
            </nav>
        </div>

        <!-- TOP BAR -->
        <div class="flex flex-wrap justify-between items-center gap-4 mb-6">

            <a href="{{ route('admin.donasi.offline.create') }}"
                class="px-4 py-2 bg-green-600 text-white rounded-lg shadow hover:bg-green-700 transition">
                + Tambah Donasi Cash
            </a>

            <form method="GET">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari donatur / program..."
                    class="px-4 py-2 border rounded-lg shadow w-64 focus:ring focus:ring-green-200">
            </form>

        </div>

        <!-- TABLE -->
        <div class="bg-white rounded-xl shadow-lg overflow-x-auto">

            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 border-b text-gray-600 text-sm">
                        <th class="px-4 py-3 text-left">ID</th>
                        <th class="px-4 py-3 text-left">Donatur</th>
                        <th class="px-4 py-3 text-left">Program</th>
                        <th class="px-4 py-3 text-left">Nominal</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-left">Tanggal</th>
                        <th class="px-4 py-3 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($donasis as $d)
                        <tr class="border-b hover:bg-gray-50 transition">
                            <td class="px-4 py-3">{{ $d->id }}</td>
                            <td class="px-4 py-3 font-medium text-gray-800">
                                {{ $d->nama_donatur }}
                            </td>
                            <td class="px-4 py-3">
                                {{ $d->program->judul ?? '-' }}
                            </td>
                            <td class="px-4 py-3 font-semibold text-green-700">
                                Rp {{ number_format($d->nominal, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3">
                                <span
                                    class="px-2 py-1 rounded-full text-xs
                                {{ $d->status === 'paid' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                    {{ ucfirst($d->status) }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                {{ $d->tanggal_transaksi ?? $d->created_at->format('d M Y') }}
                            </td>
                            <td class="px-4 py-3 text-center flex justify-center gap-2">

                                <a href="{{ route('admin.donasi.offline.show', $d->id) }}"
                                    class="px-3 py-1 bg-blue-600 text-white rounded-lg text-sm hover:bg-blue-700">
                                    Detail
                                </a>

                                <a href="{{ route('admin.donasi.offline.edit', $d->id) }}"
                                    class="px-3 py-1 bg-yellow-500 text-white rounded-lg text-sm hover:bg-yellow-600">
                                    Edit
                                </a>

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-6 text-gray-500">
                                Belum ada donasi offline.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>

        <!-- PAGINATION -->
        <div class="mt-6">
            {{ $donasis->links() }}
        </div>

    </div>
@endsection
