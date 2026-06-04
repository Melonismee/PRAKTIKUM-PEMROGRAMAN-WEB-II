<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Buku</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-emerald-50 min-h-screen">

<div class="max-w-3xl mx-auto px-6 py-10">

    <div class="bg-white rounded-xl shadow-sm border border-emerald-100 p-8">
        <h1 class="text-2xl font-bold text-emerald-800 mb-6">Edit Buku</h1>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 px-4 py-3 rounded-md mb-5 text-sm">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('buku.update', $buku->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-5">
                <label class="block text-slate-700 font-semibold mb-2">Judul Buku</label>
                <input type="text" name="judul" value="{{ old('judul', $buku->judul) }}"
                       class="w-full bg-emerald-50 border border-emerald-100 rounded-lg px-4 py-3 text-slate-700 focus:outline-none focus:ring-2 focus:ring-emerald-300">
            </div>

            <div class="mb-5">
                <label class="block text-slate-700 font-semibold mb-2">Penulis</label>
                <input type="text" name="penulis" value="{{ old('penulis', $buku->penulis) }}"
                       class="w-full bg-emerald-50 border border-emerald-100 rounded-lg px-4 py-3 text-slate-700 focus:outline-none focus:ring-2 focus:ring-emerald-300">
            </div>

            <div class="mb-5">
                <label class="block text-slate-700 font-semibold mb-2">Penerbit</label>
                <input type="text" name="penerbit" value="{{ old('penerbit', $buku->penerbit) }}"
                       class="w-full bg-emerald-50 border border-emerald-100 rounded-lg px-4 py-3 text-slate-700 focus:outline-none focus:ring-2 focus:ring-emerald-300">
            </div>

            <div class="mb-6">
                <label class="block text-slate-700 font-semibold mb-2">Tahun Terbit</label>
                <input type="number" name="tahun_terbit" value="{{ old('tahun_terbit', $buku->tahun_terbit) }}"
                       class="w-full bg-emerald-50 border border-emerald-100 rounded-lg px-4 py-3 text-slate-700 focus:outline-none focus:ring-2 focus:ring-emerald-300">
            </div>

            <button class="bg-emerald-500 text-white font-semibold px-5 py-3 rounded-lg hover:bg-emerald-600">
                Update
            </button>

            <a href="{{ route('buku.index') }}"
               class="inline-block bg-emerald-100 text-emerald-700 font-semibold px-5 py-3 rounded-lg hover:bg-emerald-200 ml-2">
                Kembali
            </a>
        </form>
    </div>

</div>

</body>
</html>
