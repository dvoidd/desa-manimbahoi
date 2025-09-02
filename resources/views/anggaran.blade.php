@extends('layouts.app')

@section('title', 'Anggaran - Desa Manimbahoi')

@section('content')
    <header class="relative h-[50vh] flex items-center justify-center text-center text-white">
        <div class="absolute inset-0 bg-black/50"></div>
        <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('{{ asset('images/hero.jpg') }}')"></div>
        <div class="relative z-10 px-4">
            <h1 class="text-4xl md:text-5xl font-bold">Anggaran Desa Manimbahoi</h1>
            <p class="text-lg md:text-xl font-light mt-2">
                Wujud Transparansi Pengelolaan Dana Desa
            </p>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="bg-white p-6 md:p-8 rounded-lg shadow-lg">
            <div class="text-center mb-8">
                <h2 class="text-3xl font-bold text-dark">Infografis APBDes 2025</h2>
                <p class="text-gray-500 mt-2">
                    Berikut adalah rincian Anggaran Pendapatan dan Belanja Desa Manimbahoi untuk tahun 2025.
                </p>
            </div>
            <div class="flex justify-center">
                <img src="{{ asset('images/anggaran.jpg') }}" alt="Infografis Anggaran Desa"
                    class="w-full max-w-4xl h-auto rounded-md shadow-md border" />
            </div>
        </div>
    </main>
@endsection
