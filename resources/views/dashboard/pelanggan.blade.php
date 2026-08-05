@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto">

    <div class="mb-16">

        <h1 class="text-5xl font-bold text-white">
            Halo, {{ auth()->user()->name }}
        </h1>

        <p class="mt-5 text-xl text-gray-400">
            Selamat datang di dashboard pelanggan Gaming Center.
        </p>

        <div class="mt-6 h-1 w-24 rounded-full bg-violet-600"></div>

    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <a href="{{ route('ai-rekomendasi.index') }}"
            class="group flex flex-col justify-between rounded-3xl border border-violet-900/40 bg-[#171717]/80 backdrop-blur-xl p-10 transition-all duration-300 hover:-translate-y-2 hover:border-violet-500 hover:shadow-[0_0_40px_rgba(124,58,237,.25)] min-h-[360px]">

            <div>

                <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-violet-500 to-violet-700 flex items-center justify-center shadow-lg shadow-violet-900/40">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-10 h-10 text-white"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.8">

                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M9.75 3v2.25m4.5-2.25v2.25M7.5 9h9m-11.25 0A2.25 2.25 0 013 6.75v-.75A2.25 2.25 0 015.25 3h13.5A2.25 2.25 0 0121 5.25v.75A2.25 2.25 0 0118.75 9M6 9v8.25A2.25 2.25 0 008.25 19.5h7.5A2.25 2.25 0 0018 17.25V9" />

                    </svg>

                </div>

                <h2 class="mt-8 text-3xl font-bold text-white">
                    AI Rekomendasi Komputer
                </h2>

                <p class="mt-5 text-lg leading-8 text-gray-400">
                    Dapatkan rekomendasi komputer gaming terbaik berdasarkan kebutuhan bermain kamu.
                </p>

            </div>

            <div class="flex items-center justify-between pt-8 border-t border-violet-900/40">

                <span class="font-semibold text-violet-400">
                    Lihat Rekomendasi
                </span>

                <span class="text-3xl text-violet-400 transition group-hover:translate-x-2">
                    →
                </span>

            </div>

        </a>

        <a href="{{ route('pelanggan.profil') }}"
            class="group flex flex-col justify-between rounded-3xl border border-violet-900/40 bg-[#171717]/80 backdrop-blur-xl p-10 transition-all duration-300 hover:-translate-y-2 hover:border-violet-500 hover:shadow-[0_0_40px_rgba(124,58,237,.25)] min-h-[360px]">

            <div>

                <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-violet-500 to-violet-700 flex items-center justify-center shadow-lg shadow-violet-900/40">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-10 h-10 text-white"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.8">

                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M15.75 6.75a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.25a7.5 7.5 0 0115 0"/>

                    </svg>

                </div>

                <h2 class="mt-8 text-3xl font-bold text-white">
                    Profil Saya
                </h2>

                <p class="mt-5 text-lg leading-8 text-gray-400">
                    Kelola informasi akun dan ubah data diri kapan saja melalui halaman profil.
                </p>

            </div>

            <div class="flex items-center justify-between pt-8 border-t border-violet-900/40">

                <span class="font-semibold text-violet-400">
                    Lihat Profil
                </span>

                <span class="text-3xl text-violet-400 transition group-hover:translate-x-2">
                    →
                </span>

            </div>

        </a>

        <a href="{{ route('pelanggan.riwayat-pembayaran') }}"
            class="group flex flex-col justify-between rounded-3xl border border-violet-900/40 bg-[#171717]/80 backdrop-blur-xl p-10 transition-all duration-300 hover:-translate-y-2 hover:border-violet-500 hover:shadow-[0_0_40px_rgba(124,58,237,.25)] min-h-[360px]">

            <div>

                <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-violet-500 to-violet-700 flex items-center justify-center shadow-lg shadow-violet-900/40">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-10 h-10 text-white"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.8">

                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M9 12h6m-6 4h6M7.5 4.5h9A1.5 1.5 0 0118 6v12a1.5 1.5 0 01-1.5 1.5h-9A1.5 1.5 0 016 18V6a1.5 1.5 0 011.5-1.5z"/>

                    </svg>

                </div>

                <h2 class="mt-8 text-3xl font-bold text-white">
                    Riwayat Pembayaran
                </h2>

                <p class="mt-5 text-lg leading-8 text-gray-400">
                    Lihat seluruh histori pembayaran serta detail transaksi yang pernah dilakukan.
                </p>

            </div>

            <div class="flex items-center justify-between pt-8 border-t border-violet-900/40">

                <span class="font-semibold text-violet-400">
                    Lihat Riwayat
                </span>

                <span class="text-3xl text-violet-400 transition group-hover:translate-x-2">
                    →
                </span>

            </div>

        </a>

    </div>

</div>

@endsection