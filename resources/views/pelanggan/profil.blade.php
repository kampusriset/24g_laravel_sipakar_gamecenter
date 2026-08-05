@extends('layouts.app')

@section('content')

<div class="max-w-4xl mx-auto">

    <div class="mb-12">

        <span class="inline-block rounded-full border border-violet-700 bg-violet-900/20 px-5 py-2 text-sm text-violet-300">
            Akun Pelanggan
        </span>

        <h1 class="mt-6 text-5xl font-bold text-white">
            Profil Saya
        </h1>

        <p class="mt-5 text-lg text-gray-400">
            Kelola informasi akun Anda dan lihat total waktu bermain yang telah tercatat oleh sistem.
        </p>

    </div>

    @if(session('success'))

        <div class="mb-8 rounded-2xl border border-green-700 bg-green-900/30 p-5 text-green-300">

            {{ session('success') }}

        </div>

    @endif

    @if($errors->any())

        <div class="mb-8 rounded-2xl border border-red-700 bg-red-900/30 p-5">

            <ul class="space-y-2 text-red-300">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    <form
        method="POST"
        action="{{ route('pelanggan.profil.update') }}"
        class="rounded-3xl border border-violet-900/40 bg-[#171717]/80 p-10 backdrop-blur-xl shadow-2xl">

        @csrf
        @method('PATCH')

        <div class="space-y-8">

            <div>

                <label class="mb-3 block text-lg font-semibold text-white">

                    Nama Lengkap

                </label>

                <input
                    type="text"
                    name="nama"
                    value="{{ old('nama', $pelanggan->nama) }}"
                    required
                    class="w-full rounded-2xl border border-violet-900/40 bg-[#111111] px-5 py-4 text-white outline-none transition focus:border-violet-500">

            </div>

            <div>

                <label class="mb-3 block text-lg font-semibold text-white">

                    Alamat

                </label>

                <textarea
                    name="alamat"
                    rows="5"
                    class="w-full rounded-2xl border border-violet-900/40 bg-[#111111] px-5 py-4 text-white outline-none transition focus:border-violet-500">{{ old('alamat', $pelanggan->alamat) }}</textarea>

            </div>

            <div>

                <label class="mb-3 block text-lg font-semibold text-white">

                    Total Waktu Bermain

                </label>

                <input
                    type="text"
                    value="{{ $totalWaktu }} Jam"
                    readonly
                    class="w-full rounded-2xl border border-violet-900/40 bg-[#0F0F0F] px-5 py-4 text-violet-300">

                <p class="mt-3 text-sm text-gray-500">

                    Nilai ini dihitung otomatis berdasarkan seluruh riwayat pembayaran yang telah selesai.

                </p>

            </div>

            <div class="border-t border-violet-900/40 pt-8">

                <button
                    type="submit"
                    class="rounded-2xl bg-violet-600 px-8 py-4 text-lg font-semibold text-white transition duration-300 hover:bg-violet-700 hover:shadow-xl hover:shadow-violet-700/30">

                    Simpan Perubahan

                </button>

            </div>

        </div>

    </form>

</div>

@endsection