<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gaming Center</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#0E0E12] text-white">

    <div class="fixed inset-0 -z-10 overflow-hidden">

        <div
            class="absolute -top-72 left-1/2 -translate-x-1/2 h-[900px] w-[900px] rounded-full bg-violet-700/10 blur-3xl">
        </div>

        <div
            class="absolute bottom-0 right-0 h-[500px] w-[500px] rounded-full bg-violet-600/5 blur-3xl">
        </div>

    </div>

    <nav
        class="sticky top-0 z-50 border-b border-violet-900/40 bg-gradient-to-r from-[#2D1760] via-[#47279C] to-[#2D1760] backdrop-blur-xl">

        <div class="mx-auto flex h-24 max-w-7xl items-center justify-between px-8">

            <a href="{{ route('home') }}"
                class="text-4xl font-bold tracking-tight">
                Gaming Center
            </a>

            <div class="flex items-center gap-10 text-[17px]">

                <a href="{{ route('ai-rekomendasi.index') }}"
                    class="text-gray-200 transition hover:text-white">
                    AI Rekomendasi PC
                </a>

                @auth

                    <a href="{{ route('dashboard') }}"
                        class="rounded-xl bg-violet-600 px-6 py-3 transition hover:bg-violet-700">
                        Dashboard
                    </a>

                @else

                    <a href="{{ route('login') }}"
                        class="text-gray-200 transition hover:text-white">
                        Masuk
                    </a>

                    <a href="{{ route('register') }}"
                        class="text-gray-200 transition hover:text-white">
                        Daftar
                    </a>

                    <a href="{{ route('auth.google') }}"
                        class="rounded-xl bg-violet-600 px-6 py-3 transition hover:bg-violet-700">
                        Masuk dengan Google
                    </a>

                @endauth

            </div>

        </div>

    </nav>

    <section class="mx-auto flex min-h-[calc(100vh-96px)] max-w-7xl items-center px-8">

        <div class="max-w-3xl">

            <span
                class="rounded-full border border-violet-700 bg-violet-900/20 px-5 py-2 text-sm text-violet-300">
                Sistem Pakar Gaming Center
            </span>

            <h1 class="mt-8 text-6xl font-bold leading-tight">
                Temukan Komputer Gaming Terbaik dengan AI
            </h1>

            <p class="mt-8 text-xl leading-9 text-gray-400">
                Website Gaming Center menggunakan metode
                <span class="font-semibold text-violet-400">
                    Forward Chaining
                </span>
                dan
                <span class="font-semibold text-violet-400">
                    Certainty Factor
                </span>
                untuk memberikan rekomendasi komputer gaming sesuai kebutuhan pengguna.
            </p>

            <div class="mt-12 flex gap-5">

                <a href="{{ route('ai-rekomendasi.index') }}"
                    class="rounded-xl bg-violet-600 px-8 py-4 text-lg font-semibold transition hover:bg-violet-700 hover:shadow-xl hover:shadow-violet-700/30">

                    Mulai AI Rekomendasi

                </a>

                @guest

                    <a href="{{ route('register') }}"
                        class="rounded-xl border border-violet-700 px-8 py-4 text-lg transition hover:border-violet-500 hover:bg-violet-900/20">

                        Daftar Sekarang

                    </a>

                @endguest

            </div>

        </div>

    </section>

</body>

</html>