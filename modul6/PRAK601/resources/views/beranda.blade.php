@extends('layouts.app')

@section('content')
    <div class="flex items-center justify-center min-h-[65vh]">

        <div class="w-full max-w-md bg-white rounded-3xl shadow-xl shadow-blue-100/50 border border-blue-50 p-12 text-center">

            <p class="text-sm font-bold text-blue-400 uppercase tracking-[0.2em] mb-4">Data Praktikan</p>

            <h1 class="text-3xl font-extrabold text-gray-800 mb-6 leading-tight">{{ $profile->nama }}</h1>

            <div class="inline-block bg-blue-50 px-6 py-2 rounded-full">
                <p class="text-lg font-semibold text-blue-600 tracking-wider">
                    {{ $profile->nim }}
                </p>
            </div>
        </div>
    </div>
@endsection
