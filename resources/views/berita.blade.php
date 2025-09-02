@extends('layouts.app')

@section('title', 'Berita - Desa Manimbahoi')

@section('content')
    <header class="relative h-[50vh] flex items-center justify-center text-center text-white">
        <div class="absolute inset-0 bg-black/50"></div>
        <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('{{ asset('images/hero.jpg') }}')"></div>
        <div class="relative z-10 px-4">
            <h1 class="text-4xl md:text-5xl font-bold">Berita & Informasi Desa</h1>
            <p class="text-lg md:text-xl font-light mt-2">
                Ikuti Perkembangan Terbaru dari Desa Manimbahoi
            </p>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        @if($semuaBerita->isEmpty())
            <div class="text-center py-12">
                <p class="text-gray-500">Belum ada berita yang dipublikasikan.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach ($semuaBerita as $berita)
                    <div class="berita-card bg-white rounded-lg shadow-lg overflow-hidden flex flex-col transition-all duration-300 ease-in-out hover:-translate-y-2 hover:shadow-xl">
                        <img src="{{ Storage::url($berita->gambar) }}" alt="{{ $berita->judul }}" class="w-full h-48 object-cover" />
                        <div class="p-6 flex flex-col flex-grow">
                            <div class="flex items-center text-sm text-gray-500 mb-2">
                                <span class="flex items-center mr-4"><i class="fas fa-calendar-alt mr-2"></i>{{ \Carbon\Carbon::parse($berita->tanggal_terbit)->translatedFormat('d F Y') }}</span>
                                <span class="flex items-center"><i class="fas fa-user mr-2"></i>{{ $berita->penulis }}</span>
                            </div>
                            <h3 class="font-bold text-xl mb-2 text-dark">
                                {{ $berita->judul }}
                            </h3>
                            <div class="text-gray-600 text-sm flex-grow">
                                {{-- Menampilkan ringkasan deskripsi --}}
                                {!! \Illuminate\Support\Str::limit(strip_tags($berita->deskripsi), 150) !!}
                            </div>
                            <button class="mt-4 self-start bg-primary text-white font-semibold px-4 py-2 rounded-lg hover:bg-green-600 transition"
                                onclick="openBeritaModal(this)"
                                data-title="{{ $berita->judul }}"
                                data-img="{{ Storage::url($berita->gambar) }}"
                                data-tanggal="{{ \Carbon\Carbon::parse($berita->tanggal_terbit)->translatedFormat('d F Y') }}"
                                data-penulis="{{ $berita->penulis }}"
                                data-info="{{ strip_tags($berita->deskripsi) }}">
                                Baca Selengkapnya
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </main>

    <div id="berita-modal" class="hidden fixed inset-0 bg-black/70 z-50 flex items-center justify-center p-4">
        <div id="modal-content" class="bg-white rounded-lg shadow-2xl w-full max-w-4xl max-h-[90vh] flex flex-col md:flex-row overflow-hidden">
            <img id="modal-img" src="" alt="Detail Berita" class="w-full md:w-1/2 h-64 md:h-auto object-cover" />
            <div class="p-8 flex flex-col flex-grow overflow-y-auto">
                <div class="flex items-center text-sm text-gray-500 mb-4">
                    <span id="modal-tanggal" class="flex items-center mr-4"></span>
                    <span id="modal-penulis" class="flex items-center"></span>
                </div>
                <h2 id="modal-title" class="text-3xl font-bold text-dark mb-4"></h2>
                <div id="modal-info" class="text-gray-600 text-justify flex-grow leading-relaxed prose"></div>
                <button id="close-modal-button" class="mt-6 self-start bg-primary text-white px-6 py-2 rounded-lg hover:bg-green-600 transition">
                    Tutup
                </button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // --- SCRIPT UNTUK MODAL BERITA ---
        const modal = document.getElementById("berita-modal");
        const closeModalButton = document.getElementById("close-modal-button");

        window.openBeritaModal = function (buttonElement) {
            const title = buttonElement.dataset.title;
            const img = buttonElement.dataset.img;
            const tanggal = buttonElement.dataset.tanggal;
            const penulis = buttonElement.dataset.penulis;
            const info = buttonElement.dataset.info;

            document.getElementById("modal-title").textContent = title;
            document.getElementById("modal-img").src = img;
            document.getElementById("modal-tanggal").innerHTML = `<i class="fas fa-calendar-alt mr-2"></i>${tanggal}`;
            document.getElementById("modal-penulis").innerHTML = `<i class="fas fa-user mr-2"></i>${penulis}`;
            // Menggunakan innerHTML agar format dari RichEditor bisa tampil
            document.getElementById("modal-info").innerHTML = info.replace(/\n/g, '<br>');

            modal.classList.remove("hidden");
            document.body.classList.add("overflow-hidden");
        };

        function closeModal() {
            modal.classList.add("hidden");
            document.body.classList.remove("overflow-hidden");
        }

        closeModalButton.addEventListener("click", closeModal);
        modal.addEventListener("click", function (event) {
            if (event.target === modal) {
                closeModal();
            }
        });
    </script>
@endpush
