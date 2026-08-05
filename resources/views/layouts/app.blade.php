<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Gaming Center' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#0E0E12] text-white antialiased">

    <div class="fixed inset-0 -z-10 overflow-hidden">

        <div
            class="absolute -top-72 left-1/2 -translate-x-1/2 w-[1000px] h-[1000px] rounded-full bg-violet-700/10 blur-3xl">
        </div>

        <div
            class="absolute bottom-0 right-0 w-[500px] h-[500px] rounded-full bg-violet-600/5 blur-3xl">
        </div>

    </div>

    <nav
        class="sticky top-0 z-50 border-b border-violet-900/40 bg-gradient-to-r from-[#2D1760] via-[#47279C] to-[#2D1760] backdrop-blur-xl">

        <div class="max-w-7xl mx-auto h-24 px-8 flex items-center justify-between">

            <a href="{{ route('home') }}"
                class="text-4xl font-bold tracking-tight">

                Gaming Center

            </a>

            <div class="flex items-center gap-10 text-[17px]">

                <a href="{{ route('ai-rekomendasi.index') }}"
                    class="text-gray-200 transition duration-300 hover:text-white">

                    AI Rekomendasi PC

                </a>

                @auth

                    @if(!auth()->user()->isAdmin())

                        <a href="{{ route('pelanggan.profil') }}"
                            class="text-gray-200 transition duration-300 hover:text-white">

                            Profil Saya

                        </a>

                        <a href="{{ route('pelanggan.riwayat-pembayaran') }}"
                            class="text-gray-200 transition duration-300 hover:text-white">

                            Riwayat Pembayaran

                        </a>

                    @else

                        <a href="/admin"
                            class="text-gray-200 transition duration-300 hover:text-white">

                            Panel Admin

                        </a>

                    @endif

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button
                            class="rounded-xl bg-violet-600 px-7 py-3 font-medium transition duration-300 hover:bg-violet-700 hover:shadow-lg hover:shadow-violet-700/30">

                            Keluar

                        </button>

                    </form>

                @else

                    <a href="{{ route('login') }}"
                        class="text-gray-200 transition duration-300 hover:text-white">

                        Masuk

                    </a>

                    <a href="{{ route('register') }}"
                        class="text-gray-200 transition duration-300 hover:text-white">

                        Daftar

                    </a>

                    <a href="{{ route('auth.google') }}"
                        class="rounded-xl bg-violet-600 px-6 py-3 transition duration-300 hover:bg-violet-700">

                        Masuk dengan Google

                    </a>

                @endauth

            </div>

        </div>

    </nav>

    <main class="max-w-7xl mx-auto px-8 py-14">

        @if(session('status'))

            <div
                class="mb-8 rounded-xl border border-green-700 bg-green-900/30 px-5 py-4 text-green-300">

                {{ session('status') }}

            </div>

        @endif

        {{ $slot ?? '' }}

        @yield('content')

    </main>

</body>

</html>