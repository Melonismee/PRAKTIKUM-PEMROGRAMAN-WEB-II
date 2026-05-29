@extends('layouts.app')

@section('content')
    <div class="mb-8">
        <a href="{{ route('profil') }}" class="inline-flex items-center text-blue-400 hover:text-blue-600 hover:bg-blue-50 font-bold transition-all duration-300 px-9 py-4.5 rounded-full">
            Kembali
        </a>
    </div>

    <div class="bg-white rounded-[2.5rem] shadow-xl shadow-blue-100/40 border border-blue-50 p-6 md:p-8 flex flex-col md:flex-row gap-8 lg:gap-12 items-start">

        <div class="w-full md:w-80 lg:w-1/3 rounded-[2rem] overflow-hidden relative shadow-sm flex-shrink-0">
            <img src="{{ asset('images/' . $experience->gambar) }}" alt="{{ $experience->judul }}" class="w-full h-auto object-cover">
        </div>

        <div class="flex-1 py-2 pr-2 md:pr-6">

        <span class="inline-block px-4 py-1.5 bg-blue-50 text-blue-400 text-2xs font-bold rounded-full mb-5 tracking-widest uppercase shadow-sm">
            {{ $experience->waktu }}
        </span>

            <h2 class="text-3xl font-extrabold text-gray-700 mb-8 leading-tight">{{ $experience->judul }}</h2>

            <div class="mb-8">
                <h3 class="text-2xs font-extrabold text-blue-300 uppercase tracking-widest mb-3">Deskripsi Kegiatan</h3>
                <p class="text-gray-500 leading-relaxed text-justify">{{ $experience->deskripsi }}</p>
            </div>

            <div>
                <h3 class="text-2xs font-extrabold text-blue-300 uppercase tracking-widest mb-3">Kesan & Pengalaman</h3>
                <div class="py-1">
                    <p class="text-gray-500 leading-relaxed text-justify">{{ $experience->kesan }}</p>
                </div>
            </div>

        </div>

    </div>
@endsection
