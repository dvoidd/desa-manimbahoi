@extends('layouts.app')

@section('title', 'Selamat Datang di Desa Manimbahoi')

@section('content')
    <header id="beranda" class="relative h-[100vh] md:h-[90vh] flex items-center justify-center text-center text-white">
        <div class="absolute inset-0 bg-black/50"></div>
        <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('{{ asset('images/hero.jpg') }}')"></div>
        <div class="relative z-10 px-4">
            <h1 class="text-4xl md:text-6xl font-bold leading-tight mb-4">
                Selamat Datang di Desa <span class="text-primary">Manimbahoi</span>
            </h1>
            <p class="text-xl md:text-2xl font-light">
                Desa Yang Memiliki Banyak Potensi Daerah dan Wisata
            </p>
        </div>
    </header>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <section id="profil" class="py-16 reveal-on-scroll">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                <div>
                    <h2 class="text-3xl font-bold text-dark mb-4 text-primary">
                        Desa Manimbahoi
                    </h2>
                    <p class="text-gray-600 mb-6">
                        Desa Manimbahoi adalah sebuah desa di Wilayah Kecamatan Pargi,
                        Kabupaten Gowa. Desa Manimbahoi secara umum merupakan daerah
                        dataran tinggi dan perbukitan yang berada pada ketinggian 900 m
                        dpl dan berjarak sekitar 65 km dari ibu kota kabupaten dan
                        ditempuh sekitar 2 jam untuk sampai di Desa tersebut.
                    </p>
                </div>
                <div class="order-first md:order-last">
                    <img
                        src="{{ asset('images/hero.jpg') }}"
                        alt="Kantor Desa"
                        class="object-cover shadow-xl w-full h-[400px] md:h-[650px] rounded-sm"
                    />
                </div>
            </div>
        </section>

        <section id="visi-misi" class="py-16 mb-12 bg-white rounded-lg shadow-lg reveal-on-scroll">
            <div class="text-center mb-12 px-4">
                <h2 class="text-3xl font-bold text-dark">Visi & Misi</h2>
                <p class="text-gray-500 mt-2">
                    Arah dan Tujuan Pembangunan Desa Manimbahoi
                </p>
            </div>
            <div class="max-w-5xl mx-auto grid grid-cols-1 gap-16 px-6">
                <div>
                    <h3 class="text-2xl font-bold text-dark mb-4 flex items-center">
                        <i class="fas fa-bullseye text-primary mr-3 text-2xl"></i>
                        Visi
                    </h3>
                    <div class="flex flex-col md:flex-row items-start gap-8 mt-4">
                        <p class="md:w-3/5 text-sm text-gray-600 text-justify">
                            Visi adalah suatu gambaran ideal tentang keadaan masa depan yang
                            diinginkan dengan melihat potensi dan kebutuhan desa. Penyusunan
                            Visi Desa Manimbahoi dilakukan dengan pendekatan partisipatif,
                            melibatkan pihak-pihak yang berkepentingan di desa seperti
                            pemerintah desa, BPD, Kader Pemberdayaan Desa (KPD) tokoh
                            masyarakat, tokoh agama, tokoh perempuan, tokoh pemuda dan
                            masyarakat desa pada umumnya. Berdasarkan hasil musyawarah
                            bersama maka ditetapkan Visi Desa Manimbahoi adalah :
                        </p>
                        <div class="w-full md:w-2/5 bg-green-50 border-l-4 border-primary p-6 rounded-r-lg flex-shrink-0">
                            <p class="text-gray-700 font-semibold italic text-center">
                                "TERWUJUDNYA MASYARAKAT MANIMBAHOI YANG BERKUALITAS, MANDIRI
                                DAN BERDAYA SAING DENGAN TATA KELOLA PEMERINTAH YANG BAIK"
                            </p>
                        </div>
                    </div>
                </div>
                <div>
                    <h3 class="text-2xl font-bold text-dark mb-4 flex items-center">
                        <i class="fas fa-list-check text-primary mr-3 text-2xl"></i>
                        Misi
                    </h3>
                    <ul class="space-y-3 text-gray-600">
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-primary mt-1 mr-2 flex-shrink-0"></i>
                            <span>Meningkatkan kualitas sumber daya manusia yang cerdas dan sehat.</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-primary mt-1 mr-2 flex-shrink-0"></i>
                            <span>Mengoptimalkan tata kelola pemerintahan desa yang baik, bersih, dan transparan.</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-primary mt-1 mr-2 flex-shrink-0"></i>
                            <span>Mengembangkan potensi ekonomi lokal, pertanian, dan UMKM secara kreatif.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </section>

        <section id="pimpinan" class="py-16 bg-white rounded-lg shadow-lg reveal-on-scroll">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-dark">Pimpinan Desa</h2>
                <p class="text-gray-500 mt-2">Perangkat Desa yang Berdedikasi</p>
            </div>
            <div class="flex justify-center">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-8 md:gap-12 text-center px-8">
                    <div>
                        <img src="https://placehold.co/150x150/333/fff?text=Foto" alt="Kepala Desa" class="w-36 h-36 mx-auto rounded-full object-cover border-4 border-primary/20 shadow-md hover:scale-105 transition-transform" />
                        <h4 class="mt-4 text-xl font-bold text-dark">Budi Santoso</h4>
                        <p class="text-primary font-medium">Kepala Desa</p>
                    </div>
                    <div>
                        <img src="https://placehold.co/150x150/555/fff?text=Foto" alt="Sekretaris Desa" class="w-36 h-36 mx-auto rounded-full object-cover border-4 border-primary/20 shadow-md hover:scale-105 transition-transform" />
                        <h4 class="mt-4 text-xl font-bold text-dark">Siti Aminah</h4>
                        <p class="text-primary font-medium">Sekretaris Desa</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="wisata" class="py-16 bg-gray-100 rounded-lg mt-8 reveal-on-scroll">
            <div class="text-center mb-12 px-4">
                <h2 class="text-3xl font-bold text-dark">Pesona Wisata Desa</h2>
                <p class="text-gray-500 mt-2">
                    Jelajahi Keindahan Tersembunyi di Desa Kami
                </p>
            </div>
            @if($semuaWisata->isNotEmpty())
                <div class="glide max-w-6xl mx-auto px-4">
                    <div class="glide__track" data-glide-el="track">
                        <ul class="glide__slides">
                            {{-- Looping Data Wisata --}}
                            @foreach ($semuaWisata as $wisata)
                                <li class="glide__slide pb-4">
                                    <div class="bg-white rounded-lg shadow-md overflow-hidden h-full flex flex-col">
                                        <img src="{{ Storage::url($wisata->gambar) }}" alt="{{ $wisata->nama }}"
                                            class="w-full h-48 object-cover" />
                                        <div class="p-6 flex-grow">
                                            <h4 class="font-bold text-lg mb-2">{{ $wisata->nama }}</h4>
                                            <p class="text-gray-600 text-sm">
                                                {{ \Illuminate\Support\Str::limit($wisata->deskripsi, 100) }}
                                            </p>
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="glide__arrows" data-glide-el="controls">
                        <button class="glide__arrow glide__arrow--left" data-glide-dir="<">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <button class="glide__arrow glide__arrow--right" data-glide-dir=">">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                </div>
            @else
                <p class="text-center text-gray-500">Data wisata akan segera ditambahkan.</p>
            @endif
        </section>

        <section id="berita" class="py-16 reveal-on-scroll">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-dark">Berita & Informasi</h2>
                <p class="text-gray-500 mt-2">Kabar Terkini dari Desa Manimbahoi</p>
            </div>
            @if($semuaBerita->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    {{-- Looping Data Berita --}}
                    @foreach ($semuaBerita as $berita)
                        <div class="bg-white rounded-lg shadow-lg overflow-hidden flex flex-col">
                            <img src="{{ Storage::url($berita->gambar) }}" alt="{{ $berita->judul }}"
                                class="w-full h-48 object-cover" />
                            <div class="p-6 flex flex-col flex-grow">
                                <h4 class="font-bold text-lg mb-2">
                                    {{ $berita->judul }}
                                </h4>
                                <div class="text-gray-600 text-sm flex-grow">
                                    {!! \Illuminate\Support\Str::limit(strip_tags($berita->deskripsi), 150) !!}
                                </div>
                                <div class="pt-4 mt-auto">
                                    <a href="{{ route('berita') }}" class="text-primary hover:underline font-semibold">
                                        Baca Selengkapnya →
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                 <p class="text-center text-gray-500">Belum ada berita yang dipublikasikan.</p>
            @endif
        </section>
    </div>
@endsection

@push('scripts')
    <script>
        // Inisialisasi Glide.js Carousel untuk halaman ini
        const glide = document.querySelector(".glide");
        if (glide) {
            new Glide(glide, {
                type: "carousel",
                startAt: 0,
                perView: 3,
                gap: 32,
                breakpoints: {
                    1024: {
                        perView: 2,
                    },
                    768: {
                        perView: 1,
                    },
                },
            }).mount();
        }
    </script>
@endpush
