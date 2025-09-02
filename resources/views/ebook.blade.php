@extends('layouts.app')

@section('title', 'Ebook - Desa Manimbahoi')

@section('content')
    <header class="relative h-[50vh] flex items-center justify-center text-center text-white">
        <div class="absolute inset-0 bg-black/50"></div>
        <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('{{ asset('images/hero.jpg') }}')"></div>
        <div class="relative z-10 px-4">
            <h1 class="text-4xl md:text-5xl font-bold">Pustaka Digital Desa</h1>
            <p class="text-lg md:text-xl font-light mt-2">
                Baca dan Unduh Dokumen Penting Desa Manimbahoi
            </p>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="ebook-card relative rounded-lg overflow-hidden shadow-lg cursor-pointer group h-[28rem]"
                onclick="openEbookModal(this)"
                data-pdf="{{ asset('ebook/ebook.pdf') }}">
                <img src="{{ asset('images/infografis.jpg') }}" alt="RPJMDes"
                    class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-300" />
                <div class="absolute inset-0 flex items-end bg-gradient-to-t from-black/80 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                    <div class="p-6 text-white w-full transform translate-y-8 group-hover:translate-y-0 transition-transform duration-300">
                        <h3 class="text-2xl font-bold">RPJMDes 2024-2029</h3>
                    </div>
                </div>
            </div>

            <div class="ebook-card relative rounded-lg overflow-hidden shadow-lg cursor-pointer group h-[28rem]"
                onclick="openEbookModal(this)"
                data-pdf="{{ asset('documents/dummy.pdf') }}">
                <img src="{{ asset('images/cover-profil-desa.jpg') }}" alt="Profil Desa"
                    class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-300" />
                <div class="absolute inset-0 flex items-end bg-gradient-to-t from-black/80 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                    <div class="p-6 text-white w-full transform translate-y-8 group-hover:translate-y-0 transition-transform duration-300">
                        <h3 class="text-2xl font-bold">Buku Profil Desa 2025</h3>
                    </div>
                </div>
            </div>

            <div class="ebook-card relative rounded-lg overflow-hidden shadow-lg cursor-pointer group h-[28rem]"
                onclick="openEbookModal(this)"
                data-pdf="{{ asset('documents/dummy.pdf') }}">
                <img src="{{ asset('images/cover-laporan.jpg') }}" alt="Laporan Keuangan"
                    class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-300" />
                <div class="absolute inset-0 flex items-end bg-gradient-to-t from-black/80 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                    <div class="p-6 text-white w-full transform translate-y-8 group-hover:translate-y-0 transition-transform duration-300">
                        <h3 class="text-2xl font-bold">Laporan Keuangan Desa</h3>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <div id="ebook-modal" class="hidden fixed inset-0 bg-black/80 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-lg shadow-2xl w-full max-w-4xl h-[90vh] flex flex-col overflow-hidden">
            <div class="p-4 flex justify-between items-center border-b bg-gray-50">
                <h3 id="modal-title" class="text-xl font-bold text-dark"></h3>
                <button id="close-modal-button" class="text-2xl text-gray-500 hover:text-dark transition">
                    &times;
                </button>
            </div>
            <div class="flex-grow">
                <iframe id="modal-pdf-viewer" src="" width="100%" height="100%" frameborder="0"></iframe>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // --- SCRIPT UNTUK MODAL EBOOK ---
        const modal = document.getElementById("ebook-modal");
        const closeModalButton = document.getElementById("close-modal-button");
        const modalPdfViewer = document.getElementById("modal-pdf-viewer");
        const modalTitle = document.getElementById("modal-title");

        window.openEbookModal = function (cardElement) {
            const pdfSrc = cardElement.dataset.pdf;
            const title = cardElement.querySelector("h3").textContent;

            modalTitle.textContent = title;
            modalPdfViewer.src = pdfSrc;
            modal.classList.remove("hidden");
            document.body.classList.add("overflow-hidden");
        };

        function closeModal() {
            modal.classList.add("hidden");
            document.body.classList.remove("overflow-hidden");
            modalPdfViewer.src = ""; // Kosongkan src untuk menghentikan loading PDF
        }

        closeModalButton.addEventListener("click", closeModal);
        modal.addEventListener("click", function (event) {
            if (event.target === modal) {
                closeModal();
            }
        });
    </script>
@endpush
