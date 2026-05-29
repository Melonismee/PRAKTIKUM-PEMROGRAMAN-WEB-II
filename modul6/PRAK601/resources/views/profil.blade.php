@extends('layouts.app')

@section('content')
    <div class="flex justify-center mb-16">
        <div class="bg-white rounded-[2rem] shadow-xl shadow-blue-100/40 p-8 md:p-10 flex flex-col md:flex-row items-center gap-8 border border-blue-50 w-full max-w-3xl hover:shadow-2xl transition-shadow duration-300">

            <img src="{{ asset('images/' . $profile->gambar) }}" alt="Foto Profil" class="w-32 h-32 md:w-40 md:h-40 rounded-full object-cover shadow-sm border-4 border-blue-50">

            <div class="flex-1 text-center md:text-left">
                <h2 class="text-2xl md:text-3xl font-extrabold text-gray-700 mb-1">{{ $profile->nama }}</h2>
                <p class="text-gray-400 font-medium mb-6">{{ $profile->nim }} • {{ $profile->asal_prodi }}</p>

                <div class="flex flex-wrap justify-center md:justify-start gap-3">
                    <div class="px-5 py-2 border-2 border-blue-200 text-blue-400 rounded-full text-sm font-semibold">
                        Hobi: {{ $profile->hobi }}
                    </div>
                    <div class="px-5 py-2 border-2 border-blue-200 text-blue-400 rounded-full text-sm font-semibold">
                        Skill: {{ $profile->skill }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mb-8 flex items-center gap-3">
        <h3 class="text-2xl font-bold text-gray-700">Pengalaman</h3>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        @foreach($profile->experiences as $exp)
            <a href="{{ route('pengalaman.detail', $exp->id) }}" class="group bg-white rounded-[2rem] p-3 shadow-sm hover:shadow-xl shadow-blue-100/50 transition-all duration-300 border border-blue-50 flex flex-col sm:flex-row gap-6 items-stretch">

                <div class="w-full sm:w-2/5 h-48 sm:h-auto min-h-[180px] rounded-[1.5rem] overflow-hidden relative flex-shrink-0">
                    <img src="{{ asset('images/' . $exp->gambar) }}" alt="{{ $exp->judul }}" class="absolute inset-0 w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700">
                    <div class="absolute inset-0 bg-blue-900/10 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </div>

                <div class="w-full sm:w-3/5 py-3 pr-4 flex flex-col justify-center">

            <span class="inline-block px-3 py-1 bg-blue-50 text-blue-400 text-[10px] font-bold rounded-full mb-3 w-max tracking-widest uppercase">
                {{ $exp->waktu }}
            </span>

                    <h4 class="text-xl font-bold text-gray-700 group-hover:text-blue-400 transition-colors mb-2 leading-snug">{{ $exp->judul }}</h4>

                    <p class="text-sm text-gray-400 line-clamp-2 mb-4 leading-relaxed">{{ $exp->deskripsi }}</p>

                    <div class="mt-auto flex items-center text-blue-300 font-semibold text-sm group-hover:text-blue-500 transition-colors">
                        <span class="group-hover:mr-2 transition-all duration-300">Lihat detail</span>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </div>

                </div>
            </a>
        @endforeach
    </div>
@endsection
