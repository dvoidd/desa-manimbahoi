@extends('layouts.app')

@section('title', 'Wisata - Desa Manimbahoi')

@section('content')
    <header class="relative h-[50vh] flex items-center justify-center text-center text-white">
        <div class="absolute inset-0 bg-black/50"></div>
        <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('{{ asset('images/hero.jpg') }}')"></div>
        <div class="relative z-10 px-4">
            <h1 class="text-4xl md:text-5xl font-bold">Wisata Desa Manimbahoi</h1>
            <p class="text-lg md:text-xl font-light mt-2">
                Temukan Keindahan Tersembunyi di Desa Kami
            </p>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        @if($semuaWisata->isEmpty())
            <div class="text-center py-12">
                <p class="text-gray-500">Belum ada data wisata yang ditambahkan.</p>

            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach ($semuaWisata as $wisata)
                    <div class="wisata-card relative rounded-lg overflow-hidden shadow-lg cursor-pointer group"
                        onclick="openModal(this)"
                        data-title="{{ $wisata->nama }}"
                        data-img="{{ Storage::url($wisata->gambar) }}"
                        data-jalan="{{ $wisata->alamat }}"
                        data-info="{{ $wisata->deskripsi }}"
                        data-ticketable="{{ $wisata->bisa_pesan_tiket }}"
                        data-ticketlink="{{ $wisata->link_tiket }}">
                        <img src="{{ Storage::url($wisata->gambar) }}" alt="{{ $wisata->nama }}"
                            class="w-full h-72 object-cover transform group-hover:scale-110 transition-transform duration-300" />
                        <div class="overlay absolute inset-0 bg-black/60 flex items-center justify-center p-4 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <h3 class="text-white text-2xl font-bold text-center">
                                {{ $wisata->nama }}
                            </h3>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </main>

    <div id="wisata-modal" class="hidden fixed inset-0 bg-black/70 z-50 flex items-center justify-center p-4">
        <div id="modal-content" class="bg-white rounded-lg shadow-2xl w-full max-w-4xl max-h-[90vh] flex flex-col md:flex-row overflow-hidden">
            <img id="modal-img" src="" alt="Detail Wisata" class="w-full md:w-1/2 h-64 md:h-auto object-cover" />
            <div class="p-8 flex flex-col flex-grow overflow-y-auto">
                <h2 id="modal-title" class="text-3xl font-bold text-dark mb-2"></h2>
                <p id="modal-jalan" class="text-gray-500 mb-6 flex items-center">
                    <i class="fas fa-map-marker-alt mr-2 text-primary"></i><span></span>
                </p>
                <p id="modal-info" class="text-gray-600 text-justify flex-grow"></p>
                <div class="mt-6 flex items-center space-x-4">
                    {{-- Tombol tiket akan muncul di sini via JavaScript --}}
                    <div id="modal-ticket-button-container"></div>
                    <button id="close-modal-button" class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-300 transition">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const modal = document.getElementById("wisata-modal");
        const closeModalButton = document.getElementById("close-modal-button");
        const ticketButtonContainer = document.getElementById("modal-ticket-button-container");

        window.openModal = function (cardElement) {
            // Ambil data dari atribut data-*
            const title = cardElement.dataset.title;
            const img = cardElement.dataset.img;
            const jalan = cardElement.dataset.jalan;
            const info = cardElement.dataset.info;
            const isTicketable = cardElement.dataset.ticketable == '1';
            const ticketLink = cardElement.dataset.ticketlink;

            // Masukkan data ke dalam modal
            document.getElementById("modal-title").textContent = title;
            document.getElementById("modal-img").src = img;
            document.getElementById("modal-jalan").querySelector("span").textContent = jalan;
            document.getElementById("modal-info").textContent = info;

            // Logika untuk menampilkan tombol tiket
            ticketButtonContainer.innerHTML = ''; // Kosongkan dulu
            if(isTicketable && ticketLink) {
                const ticketButton = `
                    <a href="${ticketLink}" target="_blank" class="bg-accent text-white font-semibold px-6 py-2 rounded-lg hover:bg-yellow-500 transition">
                        Pesan Tiket
                    </a>
                `;
                ticketButtonContainer.innerHTML = ticketButton;
            }

            // Tampilkan modal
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
