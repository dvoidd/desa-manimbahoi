@extends('layouts.app')

@section('title', 'Profil Desa - Desa Manimbahoi')

@section('content')
    <header class="relative h-[60vh]">
        <img src="{{ asset('images/hero.jpg') }}" class="w-full h-full object-cover" alt="Pemandangan Desa Manimbahoi">
        <div class="absolute inset-0 z-20 flex items-center justify-center text-center text-white">
            <div class="relative z-10 px-4">
                <h1 class="text-4xl md:text-5xl font-bold">Profil Desa Manimbahoi</h1>
                <p class="text-lg md:text-xl font-light mt-2">
                    Mengenal Lebih Dekat Desa Manimbahoi
                </p>
            </div>
        </div>
    </header>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <section id="penjelasan" class="py-16">
            <div class="max-w-4xl mx-auto text-center">
                <h2 class="text-3xl font-bold text-dark mb-4">
                    Tentang Desa Manimbahoi
                </h2>
                <p class="text-gray-600 text-justify mb-12">
                    Desa Manimbahoi adalah sebuah desa di Wilayah Kecamatan Pargi,
                    Kabupaten Gowa. Desa Manimbahoi secara umum merupakan daerah dataran
                    tinggi dan perbukitan yang berada pada ketinggian 900 m dpl dan
                    berjarak sekitar 65 km dari ibu kota kabupaten dan ditempuh sekitar
                    2 jam untuk sampai di Desa tersebut. Menurut wilayah administrasi
                    pemerintahan, batas-batas Desa Manimbahoi meliputi:
                </p>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                    <div class="batas-wilayah-card bg-white p-6 rounded-lg shadow-lg">
                        <div class="text-primary text-4xl mb-4">
                            <i class="fas fa-arrow-up"></i>
                        </div>
                        <h4 class="font-bold text-lg">Utara</h4>
                        <p class="text-gray-600 mt-2">Kecamatan Tinggimoncong</p>
                    </div>
                    <div class="batas-wilayah-card bg-white p-6 rounded-lg shadow-lg">
                        <div class="text-primary text-4xl mb-4">
                            <i class="fas fa-arrow-right"></i>
                        </div>
                        <h4 class="font-bold text-lg">Timur</h4>
                        <p class="text-gray-600 mt-2">Kabupaten Sinjai</p>
                    </div>
                    <div class="batas-wilayah-card bg-white p-6 rounded-lg shadow-lg">
                        <div class="text-primary text-4xl mb-4">
                            <i class="fas fa-arrow-down"></i>
                        </div>
                        <h4 class="font-bold text-lg">Selatan</h4>
                        <p class="text-gray-600 mt-2">Kecamatan Tompo Bulu</p>
                    </div>
                    <div class="batas-wilayah-card bg-white p-6 rounded-lg shadow-lg">
                        <div class="text-primary text-4xl mb-4">
                            <i class="fas fa-arrow-left"></i>
                        </div>
                        <h4 class="font-bold text-lg">Barat</h4>
                        <p class="text-gray-600 mt-2">Desa Majannang</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="geografis" class="py-16 bg-white rounded-lg shadow-lg">
            <div class="max-w-4xl mx-auto text-center">
                <h2 class="text-3xl font-bold text-dark mb-12">
                    Geografis & Demografi
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-8">
                    <div class="p-6 rounded-lg">
                        <i class="fas fa-map-marked-alt text-4xl text-primary mb-4"></i>
                        <h4 class="font-bold text-lg">Luas Wilayah</h4>
                        <p class="text-3xl font-bold text-dark mt-2">
                            <span class="counter" data-target="132.76">0</span> Km²
                        </p>
                    </div>
                    <div class="p-6 rounded-lg">
                        <i class="fas fa-users text-4xl text-primary mb-4"></i>
                        <h4 class="font-bold text-lg">Jumlah Penduduk</h4>
                        <p class="text-3xl font-bold text-dark mt-2">
                            <span class="counter" data-target="3000">0</span> Jiwa
                        </p>
                    </div>
                    <div class="p-6 rounded-lg">
                        <i class="fas fa-mountain text-4xl text-primary mb-4"></i>
                        <h4 class="font-bold text-lg">Ketinggian</h4>
                        <p class="text-3xl font-bold text-dark mt-2">
                            <span class="counter" data-target="900">0</span> MDPL
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <section id="visi-misi" class="py-16">
            <div class="max-w-5xl mx-auto grid grid-cols-1 gap-16 px-6">
                <div>
                    <h3 class="text-2xl font-bold text-dark mb-4 flex items-center">
                        <i class="fas fa-bullseye text-primary mr-3 text-2xl"></i>Visi
                    </h3>
                    <div class="flex flex-col md:flex-row items-start gap-8 mt-4">
                        <p class="md:w-3/5 text-gray-600 text-sm text-justify">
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
                        <i class="fas fa-list-check text-primary mr-3 text-2xl"></i>Misi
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
    </div>
@endsection

@push('scripts')
    <script>
        // Number Counting Animation
        const counters = document.querySelectorAll(".counter");
        const speed = 50;

        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        const counter = entry.target;
                        const updateCount = () => {
                            const target = +counter.getAttribute("data-target");
                            const count = +counter.innerText;
                            const inc = target / speed;

                            if (count < target) {
                                let newValue = Math.ceil(count + inc);
                                if (target.toString().includes('.')) {
                                    // handle desimal
                                    counter.innerText = (count + inc).toFixed(2);
                                } else {
                                    counter.innerText = Math.ceil(count + inc);
                                }
                                setTimeout(updateCount, 15);
                            } else {
                                counter.innerText = target;
                            }
                        };
                        updateCount();
                        observer.unobserve(counter); // Hentikan observasi setelah animasi berjalan
                    }
                });
            },
            {
                threshold: 0.5, // Mulai animasi saat 50% elemen terlihat
            }
        );

        counters.forEach((counter) => {
            observer.observe(counter);
        });
    </script>
@endpush
