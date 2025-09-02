<nav id="navbar" class="bg-white/90 backdrop-blur-md shadow-md sticky top-0 z-40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <a href="{{ route('home') }}" class="flex-shrink-0 flex items-center space-x-2">
                <img src="https://placehold.co/40x40/22c55e/ffffff?text=DM" alt="Logo Desa" class="w-8 h-8" />
                <span class="font-bold text-lg text-gray-700">Desa <span class="text-primary">Manimbahoi</span></span>
            </a>
            <div class="hidden md:flex items-center space-x-5 text-sm font-medium">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-primary font-semibold' : 'text-gray-600' }} hover:text-primary transition">Beranda</a>
                <div class="relative dropdown">
                    <button class="dropdown-toggle {{ request()->routeIs('profil.*') ? 'text-primary font-semibold' : 'text-gray-600' }} hover:text-primary transition focus:outline-none">
                        Profil <i class="fas fa-chevron-down fa-xs ml-1"></i>
                    </button>
                    <div class="dropdown-menu absolute hidden bg-white shadow-lg rounded-md mt-2 py-2 w-48 z-10">
                        <a href="{{ route('profil.desa') }}" class="block px-4 py-2 text-sm {{ request()->routeIs('profil.desa') ? 'text-primary font-semibold' : 'text-gray-700' }} hover:bg-gray-100">Profil Desa</a>
                        <a href="{{ route('profil.sejarah') }}" class="block px-4 py-2 text-sm {{ request()->routeIs('profil.sejarah') ? 'text-primary font-semibold' : 'text-gray-700' }} hover:bg-gray-100">Sejarah Desa</a>
                        <a href="{{ route('profil.struktur') }}" class="block px-4 py-2 text-sm {{ request()->routeIs('profil.struktur') ? 'text-primary font-semibold' : 'text-gray-700' }} hover:bg-gray-100">Struktur Desa</a>

                    </div>
                </div>
                <a href="{{ route('wisata') }}" class="{{ request()->routeIs('wisata') ? 'text-primary font-semibold' : 'text-gray-600' }} hover:text-primary transition">Wisata</a>
                <a href="{{ route('berita') }}" class="{{ request()->routeIs('berita') ? 'text-primary font-semibold' : 'text-gray-600' }} hover:text-primary transition">Berita</a>
                <a href="{{ route('umkm') }}" class="{{ request()->routeIs('umkm') ? 'text-primary font-semibold' : 'text-gray-600' }} hover:text-primary transition">UMKM</a>
                <div class="relative dropdown">
                    <button class="dropdown-toggle {{ request()->routeIs('informasi.*') ? 'text-primary font-semibold' : 'text-gray-600' }} hover:text-primary transition focus:outline-none">
                        Informasi <i class="fas fa-chevron-down fa-xs ml-1"></i>
                    </button>
                    <div class="dropdown-menu absolute hidden bg-white shadow-lg rounded-md mt-2 py-2 w-48 z-10">
                        <a href="{{ route('informasi.infografis') }}" class="block px-4 py-2 text-sm {{ request()->routeIs('informasi.infografis') ? 'text-primary font-semibold' : 'text-gray-700' }} hover:bg-gray-100">Infografis Desa</a>
                        <a href="{{ route('informasi.ebook') }}" class="block px-4 py-2 text-sm {{ request()->routeIs('informasi.ebook') ? 'text-primary font-semibold' : 'text-gray-700' }} hover:bg-gray-100">Ebook</a>
                        <a href="{{ route('informasi.anggaran') }}" class="block px-4 py-2 text-sm {{ request()->routeIs('informasi.anggaran') ? 'text-primary font-semibold' : 'text-gray-700' }} hover:bg-gray-100">Anggaran</a>
                    </div>
                </div>
                <div class="relative dropdown">
                    <button class="dropdown-toggle {{ request()->routeIs('layanan.*') ? 'text-primary font-semibold' : 'text-gray-600' }} hover:text-primary transition focus:outline-none">
                        Layanan <i class="fas fa-chevron-down fa-xs ml-1"></i>
                    </button>
                    <div class="dropdown-menu absolute hidden bg-white shadow-lg rounded-md mt-2 py-2 w-48 z-10">
                        <a href="{{ route('layanan.surat') }}" class="block px-4 py-2 text-sm {{ request()->routeIs('layanan.surat') ? 'text-primary font-semibold' : 'text-gray-700' }} hover:bg-gray-100">Layanan Surat</a>
                        <a href="{{ route('layanan.kritik-saran') }}" class="block px-4 py-2 text-sm {{ request()->routeIs('layanan.kritik-saran') ? 'text-primary font-semibold' : 'text-gray-700' }} hover:bg-gray-100">Kritik dan Saran</a>
                    </div>
                </div>
            </div>
            <div class="md:hidden">
                <button id="mobile-menu-button" class="text-gray-700 focus:outline-none">
                    <i class="fas fa-bars fa-lg"></i>
                </button>
            </div>
        </div>
    </div>
</nav>

<div id="mobile-menu" class="hidden fixed inset-0 bg-white/80 backdrop-blur-md z-50 p-6 space-y-4 overflow-y-auto">
    <div class="flex justify-between items-center">
        <span class="font-bold text-lg text-gray-700">Menu</span>
        <button id="close-menu-button" class="text-gray-700 focus:outline-none">
            <i class="fas fa-times fa-lg"></i>
        </button>
    </div>
    <div class="mt-6">
        <a href="{{ route('home') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-gray-100">Beranda</a>
        <div>
            <button class="mobile-dropdown-toggle w-full flex justify-between items-center px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-gray-100">
                <span>Profil</span><i class="fas fa-chevron-down fa-xs transition-transform duration-300"></i>
            </button>
            <div class="mobile-dropdown-menu hidden pl-6 space-y-1 mt-1">
                <a href="{{ route('profil.desa') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-600 hover:bg-gray-100">Profil Desa</a>
                 <a href="{{ route('profil.sejarah') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-600 hover:bg-gray-100">Sejarah</a>
                <a href="{{ route('profil.struktur') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-600 hover:bg-gray-100">Struktur Desa</a>
            </div>
        </div>
        <a href="{{ route('wisata') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-gray-100">Wisata</a>
        <a href="{{ route('berita') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-gray-100">Berita</a>
         <a href="{{ route('umkm') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-gray-100">UMKM</a>
        <div>
            <button class="mobile-dropdown-toggle w-full flex justify-between items-center px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-gray-100">
                <span>Informasi</span><i class="fas fa-chevron-down fa-xs transition-transform duration-300"></i>
            </button>
            <div class="mobile-dropdown-menu hidden pl-6 space-y-1 mt-1">
                <a href="{{ route('informasi.infografis') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-600 hover:bg-gray-100">Infografis Desa</a>
                <a href="{{ route('informasi.ebook') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-600 hover:bg-gray-100">Ebook</a>
                <a href="{{ route('informasi.anggaran') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-600 hover:bg-gray-100">Anggaran</a>
            </div>
        </div>
        <div>
           <button class="mobile-dropdown-toggle w-full flex justify-between items-center px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-gray-100">
            <span>Layanan</span><i class="fas fa-chevron-down fa-xs transition-transform duration-300"></i>
        </button>
        <div class="mobile-dropdown-menu hidden pl-6 space-y-1 mt-1">
            <a href="{{ route('layanan.surat') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-600 hover:bg-gray-100">Layanan Surat</a>
            <a href="{{ route('layanan.kritik-saran') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-600 hover:bg-gray-100">Kritik dan Saran</a>
        </div>
        </div>
    </div>
</div>
