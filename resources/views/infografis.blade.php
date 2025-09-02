@extends('layouts.app')

@section('title', 'Infografis - Desa Manimbahoi')

@section('content')
    <header class="relative h-[50vh] flex items-center justify-center text-center text-white">
        <div class="absolute inset-0 bg-black/50"></div>
        <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('{{ asset('images/hero.jpg') }}')"></div>
        <div class="relative z-10 px-4">
            <h1 class="text-4xl md:text-5xl font-bold">Infografis Desa</h1>
            <p class="text-lg md:text-xl font-light mt-2">
                Data dan Informasi Desa dalam Tampilan Visual
            </p>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        @if($semuaInfografis->isEmpty())
            <div class="text-center py-12">
                <p class="text-gray-500">Belum ada data infografis yang ditambahkan.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach ($semuaInfografis as $infografis)
                    <div class="infografis-card relative rounded-lg overflow-hidden shadow-lg cursor-pointer group h-[30rem]"
                        onclick="openInfografisModal(this)"
                        data-img="{{ Storage::url($infografis->gambar) }}">
                        <img src="{{ Storage::url($infografis->gambar) }}" alt="{{ $infografis->nama }}"
                            class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-300" />
                        <div class="absolute inset-0 flex items-end bg-gradient-to-t from-black/80 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <div class="p-6 text-white w-full transform translate-y-8 group-hover:translate-y-0 transition-transform duration-300">
                                <h3 class="text-2xl font-bold">{{ $infografis->nama }}</h3>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </main>

    <div id="infografis-modal" class="hidden fixed inset-0 bg-black/80 z-50 flex items-center justify-center p-4">
        <div id="modal-image-container" class="relative max-w-3xl max-h-[90vh] overflow-auto">
            <img id="modal-img" src="" alt="Detail Infografis" class="w-auto h-auto max-w-full max-h-full rounded-lg" />
        </div>
        <button id="close-modal-button" class="absolute top-4 right-4 bg-white text-dark w-10 h-10 rounded-full text-xl hover:bg-gray-200 transition">
            &times;
        </button>
    </div>
@endsection

@push('scripts')
    <script>
        const modal = document.getElementById("infografis-modal");
        const closeModalButton = document.getElementById("close-modal-button");
        const modalImage = document.getElementById("modal-img");

        window.openInfografisModal = function (cardElement) {
            const img = cardElement.dataset.img;
            modalImage.src = img;
            modal.classList.remove("hidden");
            document.body.classList.add("overflow-hidden");
        };

        function closeModal() {
            modal.classList.add("hidden");
            document.body.classList.remove("overflow-hidden");
            modalImage.classList.remove("is-zoomed");
        }

        closeModalButton.addEventListener("click", closeModal);
        modal.addEventListener("click", function (event) {
            if (event.target === modal) {
                closeModal();
            }
        });

        modalImage.addEventListener("click", function (event) {
            event.stopPropagation();
            this.classList.toggle("is-zoomed");
        });
    </script>
@endpush
