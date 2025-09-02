@extends('layouts.app')

@section('title', 'Kritik dan Saran - Desa Manimbahoi')

@section('content')
    <header class="relative h-[50vh] flex items-center justify-center text-center text-white">
        <div class="absolute inset-0 bg-black/50"></div>
        <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('{{ asset('images/hero.jpg') }}')"></div>
        <div class="relative z-10 px-4">
            <h1 class="text-4xl md:text-5xl font-bold">Kritik dan Saran</h1>
            <p class="text-lg md:text-xl font-light mt-2">
                Sampaikan Masukan Anda untuk Desa Manimbahoi yang Lebih Baik
            </p>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="max-w-2xl mx-auto">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-dark">Formulir Aspirasi Warga</h2>
                <p class="text-gray-600 mt-2">
                    Kami sangat menghargai setiap masukan dari Anda. Silakan gunakan
                    formulir di bawah ini untuk menyampaikan kritik atau saran.
                </p>
            </div>

            {{-- GANTI URL DI BAWAH INI DENGAN URL UNIK ANDA DARI FORMSPREE --}}
            <form action="" method="POST" class="bg-white p-8 rounded-lg shadow-lg space-y-6">

                <div>
                    <label for="nama" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="nama" id="nama" placeholder="Masukkan nama lengkap Anda" required class="w-full p-3 border border-gray-300 rounded-md focus:ring-primary focus:border-primary transition" />
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Alamat Email</label>
                    <input type="email" name="email" id="email" placeholder="contoh: email@anda.com" required class="w-full p-3 border border-gray-300 rounded-md focus:ring-primary focus:border-primary transition" />
                </div>

                <div>
                    <label for="pesan" class="block text-sm font-medium text-gray-700 mb-1">Kritik & Saran</label>
                    <textarea name="pesan" id="pesan" rows="6" placeholder="Tuliskan kritik atau saran Anda di sini..." required class="w-full p-3 border border-gray-300 rounded-md focus:ring-primary focus:border-primary transition"></textarea>
                </div>

                <div>
                    <button type="submit" class="w-full flex justify-center py-3 px-8 border border-transparent shadow-sm text-base font-medium rounded-md text-white bg-primary hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition">
                        Kirim Pesan
                    </button>
                </div>
            </form>
        </div>
    </main>
@endsection
