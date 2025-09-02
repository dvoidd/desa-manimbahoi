@extends('layouts.app')

@section('title', 'Struktur Desa - Desa Manimbahoi')

@section('content')
    <header class="relative h-[50vh] flex items-center justify-center text-center text-white">
        <div class="absolute inset-0 bg-black/50"></div>
        <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('{{ asset('images/hero.jpg') }}')"></div>
        <div class="relative z-10 px-4">
            <h1 class="text-4xl md:text-5xl font-bold">Struktur Desa Manimbahoi</h1>
            <p class="text-lg md:text-xl font-light mt-2">
                Susunan Organisasi dan Tata Kerja Pemerintah Desa
            </p>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="max-w-5xl mx-auto text-center">
            <h2 class="text-3xl font-bold text-dark mb-4 fade-in-up">
                Bagan Struktur Organisasi
            </h2>
            <p class="text-gray-600 mb-12 fade-in-up" style="animation-delay: 0.2s">
                Berikut adalah bagan yang mengilustrasikan struktur organisasi dan
                tata kerja Pemerintah Desa Manimbahoi, yang mencakup Kepala Desa
                beserta jajaran perangkat desa lainnya.
            </p>
            <div class="bg-white p-6 rounded-lg shadow-2xl fade-in-up" style="animation-delay: 0.4s">
                <img src="{{ asset('images/hero.jpg') }}" alt="Bagan Struktur Organisasi Desa Manimbahoi"
                    class="w-full h-auto rounded-md object-contain" />
            </div>
        </div>
    </main>
@endsection
