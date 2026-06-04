<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Buku</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-emerald-50 min-h-screen">

<div class="max-w-6xl mx-auto px-6 py-10">

    <div class="bg-white rounded-xl shadow-sm border border-emerald-100 p-6">
        <div class="flex justify-between items-start mb-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-800 mb-3">Data Buku</h1>

            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="bg-red-500 text-white text-sm font-semibold px-4 py-2 rounded-md hover:bg-red-600">
                    Logout
                </button>
            </form>
        </div>

        @if (session('success'))
            <div class="bg-emerald-100 text-emerald-700 px-4 py-3 rounded-md mb-5 text-sm">
                {{ session('success') }}
            </div>
        @endif

        <div class="flex gap-3 mb-5">
            <a href="{{ route('buku.create') }}"
               class="bg-emerald-500 text-white text-sm font-semibold px-4 py-2 rounded-md hover:bg-emerald-600">
                Tambah Buku
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full border border-emerald-100 rounded-lg overflow-hidden">
                <thead>
                <tr class="text-slate-500 text-xs uppercase">
                    <th class="px-5 py-4 text-left border-b border-emerald-100">No</th>
                    <th class="px-5 py-4 text-left border-b border-emerald-100">Judul</th>
                    <th class="px-5 py-4 text-left border-b border-emerald-100">Penulis</th>
                    <th class="px-5 py-4 text-left border-b border-emerald-100">Penerbit</th>
                    <th class="px-5 py-4 text-left border-b border-emerald-100">Tahun Terbit</th>
                    <th class="px-5 py-4 text-left border-b border-emerald-100">Opsi</th>
                </tr>
                </thead>

                <tbody>
                @forelse ($bukus as $buku)
                    <tr class="text-slate-700 text-sm">
                        <td class="px-5 py-4 border-b border-emerald-100">{{ $loop->iteration }}</td>
                        <td class="px-5 py-4 border-b border-emerald-100 font-semibold">{{ $buku->judul }}</td>
                        <td class="px-5 py-4 border-b border-emerald-100">{{ $buku->penulis }}</td>
                        <td class="px-5 py-4 border-b border-emerald-100">{{ $buku->penerbit }}</td>
                        <td class="px-5 py-4 border-b border-emerald-100">
                                <span class="bg-lime-100 text-emerald-800 px-3 py-1 rounded-full text-xs font-semibold">
                                    {{ $buku->tahun_terbit }}
                                </span>
                        </td>
                        <td class="px-5 py-4 border-b border-emerald-100">
                            <div class="flex gap-2">
                                <a href="{{ route('buku.edit', $buku->id) }}"
                                   class="bg-emerald-500 text-white text-sm font-semibold px-3 py-2 rounded-md hover:bg-emerald-600">
                                    Edit
                                </a>

                                <form action="{{ route('buku.destroy', $buku->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button class="bg-red-500 text-white text-sm font-semibold px-3 py-2 rounded-md hover:bg-red-600">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-6 text-center text-slate-500 text-sm">
                            Data buku belum ada.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

</body>
</html>
