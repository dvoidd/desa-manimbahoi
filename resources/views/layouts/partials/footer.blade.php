<footer class="bg-dark text-gray-300 pt-16 pb-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-8">
            <div class="space-y-4">
                <h5 class="text-lg font-bold text-white">Desa Manimbahoi</h5>
                <p class="text-sm">
                    Berkomitmen untuk menjadi desa yang maju, sejahtera, dan berbudaya melalui partisipasi aktif warga.
                </p>
            </div>
            <div class="space-y-4">
                <h5 class="text-lg font-bold text-white">Menu Navigasi</h5>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a></li>
                    <li><a href="{{ route('profil.desa') }}" class="hover:text-white transition">Profil</a></li>
                    <li><a href="{{ route('wisata') }}" class="hover:text-white transition">Wisata</a></li>
                    <li><a href="{{ route('umkm') }}" class="hover:text-white transition">UMKM</a></li>
                    <li><a href="#" class="hover:text-white transition">Layanan</a></li>
                </ul>
            </div>
            <div class="space-y-4">
                <h5 class="text-lg font-bold text-white">Kontak Kami</h5>
                <ul class="space-y-2 text-sm">
                    <li class="flex items-start">
                        <i class="fas fa-map-marker-alt w-4 mr-2 mt-1"></i><span>Jl. Raya Sejahtera No. 1, Kab. Sentosa</span>
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-phone w-4 mr-2"></i><span>(021) 123-4567</span>
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-earth-asia w-4 mr-2"></i><a href="http://desamanimbahoi.web.id" class="underline">desamanimbahoi.web.id</a>
                    </li>
                </ul>
            </div>
            <div class="space-y-4">
                <h5 class="text-lg font-bold text-white">Lokasi Kantor Desa</h5>
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d63562.65700903878!2d119.85646186759512!3d-5.314683669096334!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dbebc3bc1d86983%3A0xd5f0c725c22ebeb8!2sManimbahoi%2C%20Kec.%20Parigi%2C%20Kabupaten%20Gowa%2C%20Sulawesi%20Selatan!5e0!3m2!1sid!2sid!4v1754224818221!5m2!1sid!2sid"
                    width="100%"
                    height="200"
                    style="border: 0"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    class="rounded-md"
                ></iframe>
            </div>
        </div>
        <div class="border-t border-gray-700 mt-8 pt-8 text-center text-sm">
            <p>
                © {{ date('Y') }} Pemerintah Desa Manimbahoi.

            </p>
        </div>
    </div>
</footer>
