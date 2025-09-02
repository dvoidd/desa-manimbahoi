@extends('layouts.app')

@section('title', 'Sejarah - Desa Manimbahoi')

@section('content')
    <header class="relative h-[50vh] flex items-center justify-center text-center text-white">
        <div class="absolute inset-0 bg-black/50"></div>
        <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('{{ asset('images/hero.jpg') }}')"></div>
        <div class="relative z-10 px-4">
            <h1 class="text-4xl md:text-5xl font-bold">Sejarah Desa Manimbahoi</h1>
            <p class="text-lg md:text-xl font-light mt-2">
                Menelusuri Akar dan Perjalanan Desa
            </p>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <section id="sejarah-content" class="py-16">
            <div class="max-w-4xl mx-auto">
                <h3 class="text-center text-4xl font-bold text-dark mb-3">
                    Sketsa Desa Manimbahoi
                </h3>
                <div class="mb-12">
                    <img src="{{ asset('images/hero.jpg') }}" alt="Sketsa Desa" class="rounded-lg w-full h-auto object-cover sketch-image" />
                </div>
                <div class="text-gray-700 leading-relaxed space-y-6 text-justify">
                    <p>
                        Dalam sejarah, Manimbahoi dulunya adalah bagian dari wilayah
                        Kerajaan Longka. Namun cerita berubah setelah adanya perjanjian
                        pembagian kekuasaan antara Kerajaan Gowa dan Kerajaan Bone pada
                        Tahun 1565. Perjanjian tersebut dinamakan Perjanjian Caleppa,
                        karena diadakan di Kampung Caleppa Sinjai. Pada akhirnya,
                        perjanjian tersebut dikenal dengan nama Sinjai atau sama banyak.
                    </p>
                    <p>
                        Setelah perjanjian tersebut, tidak ada lagi perang saudara
                        antara Kerajaan Gowa dan Kerajaan Sinjai. Rakyat Bone dapat
                        dengan bebas memasuki wilayah Kerajaan Gowa, begitupun
                        sebaliknya.
                    </p>
                    <p>
                        Dengan adanya kebijakan dari kedua Kerajaan tersebut pula, maka
                        banyak warga Sinjai yang berhijrah ke wilayah Gowa. Dari sekian
                        perkampungan di Sinjai, warga dari kampung Manimpahoi (dekat
                        Manipi) telah banyak memanfaat kesempatan untuk masuk wilayah
                        Gowa.
                    </p>
                    <p>
                        Salah satu tempat tujuan mereka adalah Kerajaan Longka. Karena
                        merasa senang dengan tempat tersebut, maka warga Manimpahoi
                        memohon kepada Karaeng Longka agar kiranya dapat tinggal dan
                        bercocok tanam di daerah ini.
                    </p>
                    <p>
                        Pada akhirnya, kampung yang diberikan Karaeng Longka kepada
                        warga Manimpahoi yaitu kampung yang diberi nama Sampeang (Tempat
                        Berhenti dan Menetap). Pada perkembangan selanjutnya, wilayah
                        warga Sampeang terus meluas disekitar longka. Begitulah
                        seterusnya, hingga warga Manimbahoi berasimilasi dengan penduduk
                        asli Longka. Mereka pun lebih banyak menggunakan bahasa Makassar
                        dari pada bahasa Bugis. Dari pengaruh penggunaan bahasa
                        tersebut, maka warga setempat lebih memilih menggunakan kata
                        Manimbahoi dari pada Manimpahoi untuk nama kampung tersebut.
                    </p>
                    <p>
                        Dalam pemekaran wilayah Kerajaan, ada empat perkampungan yang
                        masuk dalam wilayah Manimbahoi yaitu kampung Barombong, Kampung
                        Raulo, dan Kampung Sampeang. Para pejabat yang memerintah
                        perkampungan tersebut disebut kepala kampung, sedangkan Raja
                        yang memerintah di Kerajaan Manimbahoi begelar Karaeng
                        Manimbahoi.
                    </p>
                </div>
            </div>
        </section>
    </main>
@endsection
