@extends('layouts.app')

@section('content')

<div class="max-w-5xl mx-auto">

    <div class="mb-12">

        <span class="inline-block rounded-full border border-violet-700 bg-violet-900/20 px-5 py-2 text-sm text-violet-300">
            Sistem Pakar
        </span>

        <h1 class="mt-6 text-5xl font-bold text-white">
            AI Rekomendasi Komputer
        </h1>

        <p class="mt-5 text-lg leading-8 text-gray-400">
            Sistem akan menganalisis kebutuhan bermain Anda menggunakan metode
            <span class="font-semibold text-violet-400">
                Forward Chaining
            </span>
            dan
            <span class="font-semibold text-violet-400">
                Certainty Factor
            </span>
            untuk menentukan spesifikasi komputer yang paling sesuai.
        </p>

    </div>

    @if ($errors->any())

        <div class="mb-8 rounded-2xl border border-red-700 bg-red-900/30 p-6">

            <h3 class="mb-3 text-lg font-semibold text-red-300">
                Terjadi Kesalahan
            </h3>

            <ul class="space-y-2 text-red-200">

                @foreach ($errors->all() as $error)

                    <li>• {{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    <form method="POST"
        action="{{ route('ai-rekomendasi.proses') }}"
        class="rounded-3xl border border-violet-900/40 bg-[#171717]/80 p-10 backdrop-blur-xl shadow-2xl">

        @csrf

        <div class="space-y-10">

            <div>

                <label class="mb-5 block text-xl font-semibold text-white">
                    Aktivitas yang ingin dilakukan
                </label>

                <p class="mb-6 text-gray-400">
                    Anda dapat memilih lebih dari satu aktivitas.
                </p>

                <div class="grid gap-4 md:grid-cols-2">

                    @foreach ($daftarAktivitas as $aktivitas)

                        <label
                            class="flex cursor-pointer items-center gap-4 rounded-2xl border border-violet-900/40 bg-[#111111] p-5 transition hover:border-violet-500 hover:bg-violet-900/20">

                            <input
                                type="checkbox"
                                name="aktivitas[]"
                                value="{{ $aktivitas }}"
                                class="h-5 w-5 rounded border-violet-600 bg-gray-900 text-violet-600 focus:ring-violet-500"
                                {{ in_array($aktivitas, old('aktivitas', [])) ? 'checked' : '' }}>

                            <span class="text-gray-200">
                                {{ $aktivitas }}
                            </span>

                        </label>

                    @endforeach

                </div>

            </div>

            <div>

                <label class="mb-3 block text-lg font-semibold text-white">
                    Budget yang tersedia
                </label>

                <select
                    name="budget"
                    required
                    class="w-full rounded-2xl border border-violet-900/40 bg-[#111111] px-5 py-4 text-white outline-none transition focus:border-violet-500">

                    <option value="">
                        -- Pilih Budget --
                    </option>

                    @foreach ($daftarBudget as $budget)

                        <option
                            value="{{ $budget }}"
                            {{ old('budget') === $budget ? 'selected' : '' }}>

                            {{ $budget }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div>

                <label class="mb-3 block text-lg font-semibold text-white">
                    Tingkat Performa
                </label>

                <select
                    name="performa"
                    required
                    class="w-full rounded-2xl border border-violet-900/40 bg-[#111111] px-5 py-4 text-white outline-none transition focus:border-violet-500">

                    <option value="">
                        -- Pilih Tingkat Performa --
                    </option>

                    @foreach ($daftarPerforma as $performa)

                        <option
                            value="{{ $performa }}"
                            {{ old('performa') === $performa ? 'selected' : '' }}>

                            {{ $performa }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div>

                <label class="mb-3 block text-lg font-semibold text-white">
                    Durasi Bermain
                </label>

                <select
                    name="durasi"
                    required
                    class="w-full rounded-2xl border border-violet-900/40 bg-[#111111] px-5 py-4 text-white outline-none transition focus:border-violet-500">

                    <option value="">
                        -- Pilih Durasi --
                    </option>

                    @foreach ($daftarDurasi as $durasi)

                        <option
                            value="{{ $durasi }}"
                            {{ old('durasi') === $durasi ? 'selected' : '' }}>

                            {{ $durasi }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="border-t border-violet-900/40 pt-8">

                <button
                    type="submit"
                    class="rounded-2xl bg-violet-600 px-8 py-4 text-lg font-semibold text-white transition duration-300 hover:bg-violet-700 hover:shadow-xl hover:shadow-violet-700/30">

                    Lihat Rekomendasi

                </button>

            </div>

        </div>

    </form>

</div>

@endsection