@extends('layouts.app')

@section('content')

<div class="max-w-6xl mx-auto">

    <div class="mb-12">

        <span class="inline-block rounded-full border border-violet-700 bg-violet-900/20 px-5 py-2 text-sm text-violet-300">
            Hasil Analisis AI
        </span>

        <h1 class="mt-6 text-5xl font-bold text-white">
            Hasil Rekomendasi Komputer
        </h1>

        <p class="mt-5 text-lg leading-8 text-gray-400">

            Aktivitas :
            <span class="text-violet-400">{{ implode(', ', $input['aktivitas']) }}</span>

            <br>

            Budget :
            <span class="text-violet-400">{{ $input['budget'] }}</span>

            |

            Performa :
            <span class="text-violet-400">{{ $input['performa'] }}</span>

            |

            Durasi :
            <span class="text-violet-400">{{ $input['durasi'] }}</span>

        </p>

    </div>

    @if(session('success'))

        <div class="mb-8 rounded-2xl border border-green-700 bg-green-900/30 p-5 text-green-300">

            {{ session('success') }}

        </div>

    @endif

    @if(session('error'))

        <div class="mb-8 rounded-2xl border border-red-700 bg-red-900/30 p-5 text-red-300">

            {{ session('error') }}

        </div>

    @endif

    @if(empty($rekomendasi))

        <div class="rounded-3xl border border-yellow-700 bg-yellow-900/20 p-8">

            <h2 class="text-2xl font-bold text-yellow-300">

                Tidak Ada Rekomendasi

            </h2>

            <p class="mt-4 text-yellow-200">

                Belum ada rule yang sesuai dengan kombinasi input yang Anda pilih.
                Silakan coba mengubah budget, performa, atau durasi bermain.

            </p>

        </div>

    @else

        <div class="space-y-8">

            @foreach($rekomendasi as $index => $r)

                <div class="rounded-3xl border border-violet-900/40 bg-[#171717]/80 p-8 backdrop-blur-xl shadow-xl">

                    <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">

                        <div>

                            <h2 class="text-3xl font-bold text-white">

                                {{ $r['pc'] }}

                            </h2>

                            <p class="mt-2 text-violet-400">

                                Ruang {{ $r['ruang'] }}

                            </p>

                        </div>

                        <div class="text-right">

                            <div class="text-5xl font-bold text-violet-400">

                                {{ $r['persentase'] }}%

                            </div>

                            <p class="text-gray-400">

                                Tingkat Kecocokan

                            </p>

                        </div>

                    </div>

                    <div class="mt-8">

                        <div class="h-3 w-full overflow-hidden rounded-full bg-gray-800">

                            <div
                                class="h-3 rounded-full bg-gradient-to-r from-violet-500 to-fuchsia-500"
                                style="width: {{ $r['persentase'] }}%">
                            </div>

                        </div>

                    </div>

                    <div class="mt-8">

                        <h3 class="text-xl font-semibold text-white">

                            Alasan Rekomendasi

                        </h3>

                        <p class="mt-3 leading-8 text-gray-400">

                            {{ $r['alasan'] }}

                        </p>

                    </div>

                    <div class="mt-8">

                        <h3 class="mb-5 text-xl font-semibold text-white">

                            Spesifikasi Komputer

                        </h3>

                        <div class="grid gap-4 md:grid-cols-3">

                            @foreach($r['spek'] as $spek)

                                <div class="rounded-2xl border border-violet-900/40 bg-[#111111] p-5 text-center">

                                    <p class="text-gray-300">

                                        {{ $spek }}

                                    </p>

                                </div>

                            @endforeach

                        </div>

                    </div>

                    <form
                        action="{{ route('ai-rekomendasi.ajukan') }}"
                        method="POST"
                        class="mt-10">

                        @csrf

                        <input type="hidden" name="cpu" value="{{ $r['spek'][0] }}">
                        <input type="hidden" name="ram" value="{{ $r['spek'][1] }}">
                        <input type="hidden" name="gpu" value="{{ $r['spek'][2] }}">

                        <button
                            type="submit"
                            class="rounded-2xl bg-violet-600 px-8 py-4 text-lg font-semibold text-white transition hover:bg-violet-700 hover:shadow-xl hover:shadow-violet-700/30">

                            Ajukan Rekomendasi

                        </button>

                    </form>

                </div>

            @endforeach

        </div>

    @endif

    <div class="mt-10">

        <a
            href="{{ route('ai-rekomendasi.index') }}"
            class="inline-flex items-center rounded-2xl border border-violet-700 px-6 py-3 text-violet-300 transition hover:bg-violet-900/20 hover:text-white">

            ← Kembali ke Form

        </a>

    </div>

</div>

@endsection