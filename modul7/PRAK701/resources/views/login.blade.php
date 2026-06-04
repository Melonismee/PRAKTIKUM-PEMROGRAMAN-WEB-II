<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - PRAK701</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-emerald-50 min-h-screen">

<div class="min-h-screen flex items-center justify-center px-6">

    <div class="bg-white w-full max-w-md rounded-xl shadow-sm border border-emerald-100 p-8">
        <h1 class="text-2xl font-bold text-emerald-800 text-center mb-8">
            Login
        </h1>

        @if (request()->has('redirected'))
            <div class="bg-yellow-100 text-yellow-700 px-4 py-3 rounded-md mb-5 text-sm">
                Login terlebih dahulu!
            </div>
        @endif

        @if (session('success'))
            <div class="bg-emerald-100 text-emerald-700 px-4 py-3 rounded-md mb-5 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-100 text-red-700 px-4 py-3 rounded-md mb-5 text-sm">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 px-4 py-3 rounded-md mb-5 text-sm">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <div class="mb-5">
                <label class="block text-slate-700 font-semibold mb-2">
                    Email
                </label>
                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    class="w-full bg-emerald-50 border border-emerald-100 rounded-lg px-4 py-3 text-slate-700 focus:outline-none focus:ring-2 focus:ring-emerald-300"
                >
            </div>

            <div class="mb-6">
                <label class="block text-slate-700 font-semibold mb-2">
                    Password
                </label>
                <input
                    type="password"
                    name="password"
                    class="w-full bg-emerald-50 border border-emerald-100 rounded-lg px-4 py-3 text-slate-700 focus:outline-none focus:ring-2 focus:ring-emerald-300"
                >
            </div>

            <button
                type="submit"
                class="w-full bg-emerald-500 text-white font-semibold px-5 py-3 rounded-lg hover:bg-emerald-600"
            >
                Login
            </button>
        </form>
    </div>

</div>

</body>
</html>
