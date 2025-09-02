@extends('layouts.app')

@section('title', 'UMKM - Desa Manimbahoi')

@section('content')
    <header class="relative h-[50vh] flex items-center justify-center text-center text-white">
        <div class="absolute inset-0 bg-black/50"></div>
        <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('{{ asset('images/hero.jpg') }}')"></div>
        <div class="relative z-10 px-4">
            <h1 class="text-4xl md:text-5xl font-bold">UMKM Desa Manimbahoi</h1>
            <p class="text-lg md:text-xl font-light mt-2">
                Dukung Ekonomi Lokal dengan Produk Unggulan Desa
            </p>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        @if($semuaUmkm->isEmpty())
            <div class="text-center py-12">
                <p class="text-gray-500">Belum ada data UMKM yang ditambahkan.</p>
                <a href="{{ url('/admin') }}" class="mt-4 inline-block text-primary hover:underline">Tambah Data di Dasbor Admin</a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach ($semuaUmkm as $umkm)
                    <div class="umkm-card relative rounded-lg overflow-hidden shadow-lg cursor-pointer group"
                        onclick="openUmkmModal(this)"
                        data-title="{{ $umkm->nama_usaha }}"
                        data-img="{{ Storage::url($umkm->gambar) }}"
                        data-info="{{ strip_tags($umkm->deskripsi) }}">
                        <img src="{{ Storage::url($umkm->gambar) }}" alt="{{ $umkm->nama_usaha }}"
                            class="w-full h-96 object-cover transform group-hover:scale-110 transition-transform duration-300" />
                        <div class="absolute inset-0 flex items-end bg-gradient-to-t from-black/80 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <div class="p-6 text-white w-full transform translate-y-8 group-hover:translate-y-0 transition-transform duration-300">
                                <h3 class="text-2xl font-bold">{{ $umkm->nama_usaha }}</h3>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </main>

    <div id="umkm-modal" class="hidden fixed inset-0 bg-black/70 z-50 flex items-center justify-center p-4">
        <div id="modal-content" class="bg-white rounded-lg shadow-2xl w-full max-w-4xl max-h-[90vh] flex flex-col md:flex-row overflow-hidden">
            <img id="modal-img" src="" alt="Detail UMKM" class="w-full md:w-1/2 h-64 md:h-auto object-cover" />
            <div class="p-8 flex flex-col flex-grow overflow-y-auto">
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
        const modal = document.getElementById("umkm-modal");
        const closeModalButton = document.getElementById("close-modal-button");

        window.openUmkmModal = function (cardElement) {
            const title = cardElement.dataset.title;
            const img = cardElement.dataset.img;
            const info = cardElement.dataset.info;

            document.getElementById("modal-title").textContent = title;
            document.getElementById("modal-img").src = img;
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
