@extends('layouts.app')

@section('title', 'Layanan Surat - Desa Manimbahoi')

@section('content')
    <header class="relative h-[50vh] flex items-center justify-center text-center text-white">
        <div class="absolute inset-0 bg-black/50"></div>
        <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('{{ asset('images/hero.jpg') }}')"></div>
        <div class="relative z-10 px-4">
            <h1 class="text-4xl md:text-5xl font-bold">
                Layanan Administrasi Surat
            </h1>
            <p class="text-lg md:text-xl font-light mt-2">
                Panduan Lengkap Pengurusan Surat di Desa Manimbahoi
            </p>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="max-w-3xl mx-auto">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-dark">Prosedur Layanan</h2>
                <p class="text-gray-600 mt-2">
                    Klik pada jenis surat di bawah ini untuk melihat langkah-langkah pengurusannya.
                </p>
            </div>

            <div id="accordion-container" class="space-y-4">
                <div class="bg-white rounded-lg shadow-md">
                    <button class="accordion-toggle w-full flex justify-between items-center p-5 text-left font-semibold text-lg text-dark">
                        <span>Surat Keterangan Usaha (SKU)</span>
                        <i class="fas fa-chevron-down transition-transform duration-300"></i>
                    </button>
                    <div class="accordion-content hidden px-5 pb-5 text-gray-600">
                        <ol class="list-decimal list-inside space-y-2 pt-4 border-t">
                            <li>Pemohon datang ke kantor desa dengan membawa fotokopi KTP dan Kartu Keluarga (KK).</li>
                            <li>Mengisi formulir permohonan Surat Keterangan Usaha yang disediakan.</li>
                            <li>Menyampaikan informasi detail mengenai jenis usaha, lokasi, dan tahun mulai usaha.</li>
                            <li>Petugas desa akan melakukan verifikasi data dan mencetak surat.</li>
                            <li>Surat akan ditandatangani oleh Kepala Desa dan diberi stempel resmi.</li>
                            <li>Pemohon menerima surat yang telah jadi. Estimasi waktu: 15-30 menit.</li>
                        </ol>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-md">
                    <button class="accordion-toggle w-full flex justify-between items-center p-5 text-left font-semibold text-lg text-dark">
                        <span>Surat Keterangan Tidak Mampu (SKTM)</span>
                        <i class="fas fa-chevron-down transition-transform duration-300"></i>
                    </button>
                    <div class="accordion-content hidden px-5 pb-5 text-gray-600">
                        <ol class="list-decimal list-inside space-y-2 pt-4 border-t">
                            <li>Membawa surat pengantar dari RT/RW setempat.</li>
                            <li>Menyiapkan fotokopi KTP dan Kartu Keluarga (KK) dari pemohon.</li>
                            <li>Mengisi formulir permohonan SKTM dengan data yang benar.</li>
                            <li>Petugas akan melakukan verifikasi lapangan jika diperlukan.</li>
                            <li>Setelah verifikasi, surat akan diproses dan ditandatangani oleh Kepala Desa.</li>
                            <li>SKTM siap diambil oleh pemohon.</li>
                        </ol>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-md">
                    <button class="accordion-toggle w-full flex justify-between items-center p-5 text-left font-semibold text-lg text-dark">
                        <span>Surat Pengantar Nikah (N1, N2, N4)</span>
                        <i class="fas fa-chevron-down transition-transform duration-300"></i>
                    </button>
                    <div class="accordion-content hidden px-5 pb-5 text-gray-600">
                        <ol class="list-decimal list-inside space-y-2 pt-4 border-t">
                            <li>Membawa fotokopi KTP dan KK kedua calon mempelai.</li>
                            <li>Membawa fotokopi Akta Kelahiran kedua calon mempelai.</li>
                            <li>Membawa fotokopi Ijazah terakhir kedua calon mempelai.</li>
                            <li>Pas foto ukuran 3x4 (2 lembar) untuk masing-masing calon mempelai.</li>
                            <li>Surat pengantar dari RT/RW.</li>
                            <li>Petugas desa akan membantu mengisi formulir N1, N2, dan N4.</li>
                            <li>Surat akan diproses dan dapat diambil untuk dibawa ke Kantor Urusan Agama (KUA).</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection

@push('scripts')
    <script>
        // SCRIPT UNTUK ACCORDION LAYANAN SURAT
        const accordionToggles = document.querySelectorAll(".accordion-toggle");
        accordionToggles.forEach((toggle) => {
            toggle.addEventListener("click", () => {
                const content = toggle.nextElementSibling;
                const icon = toggle.querySelector("i");
                const isHidden = content.classList.contains('hidden');

                // Tutup semua accordion lain yang sedang terbuka
                accordionToggles.forEach((otherToggle) => {
                    if (otherToggle !== toggle) {
                        otherToggle.nextElementSibling.classList.add("hidden");
                        otherToggle.querySelector("i").classList.remove("rotate-180");
                    }
                });

                // Buka/Tutup accordion yang diklik
                if (isHidden) {
                    content.classList.remove("hidden");
                    icon.classList.add("rotate-180");
                } else {
                    content.classList.add("hidden");
                    icon.classList.remove("rotate-180");
                }
            });
        });
    </script>
@endpush
