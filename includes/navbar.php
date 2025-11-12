<header class="sticky w-full top-0 z-50 bg-[#FAF8F3]/95 backdrop-blur supports-[backdrop-filter]:bg-[#FAF8F3]/60 border-b border-gray-300">
    <nav class="flex items-center justify-between px-4 py-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <a href="http://localhost/kuliah/pbl/#" class="text-2xl font-bold">Lintau Buo</a>

        <!-- Menu Desktop -->
        <div class="hidden gap-8 md:flex">
            <a href="http://localhost/kuliah/pbl/#tentang" class="text-sm text-gray-700 transition-colors hover:text-black">Tentang</a>
            <a href="http://localhost/kuliah/pbl/#galeri" class="text-sm text-gray-700 transition-colors hover:text-black">Galeri</a>
            <a href="http://localhost/kuliah/pbl/#keunggulan" class="text-sm text-gray-700 transition-colors hover:text-black">Keunggulan</a>
            <a href="http://localhost/kuliah/pbl/#kontak" class="text-sm text-gray-700 transition-colors hover:text-black">Kontak</a>
            <a href="http://localhost/kuliah/pbl/berita" class="block text-sm text-gray-700 hover:text-black">Berita</a>
        </div>

        <!-- Tombol Menu Mobile -->
        <button id="menu-btn" class="p-2 text-gray-800 md:hidden">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>
    </nav>

    <!-- Menu Mobile -->
    <div id="mobile-menu" class="hidden bg-[#FAF8F3] border-t border-gray-300 md:hidden">
        <div class="px-4 py-4 space-y-3">
            <a href="http://localhost/kuliah/pbl/#tentang" class="block text-sm text-gray-700 hover:text-black">Tentang</a>
            <a href="http://localhost/kuliah/pbl/#galeri" class="block text-sm text-gray-700 hover:text-black">Galeri</a>
            <a href="http://localhost/kuliah/pbl/#keunggulan" class="block text-sm text-gray-700 hover:text-black">Keunggulan</a>
            <a href="http://localhost/kuliah/pbl/#kontak" class="block text-sm text-gray-700 hover:text-black">Kontak</a>
            <a href="http://localhost/kuliah/pbl/berita.php" class="block text-sm text-gray-700 hover:text-black">Berita</a>
        </div>
    </div>
</header>

<script>
    const menuBtn = document.getElementById('menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');

    menuBtn.addEventListener('click', () => {
        mobileMenu.classList.toggle('hidden');
    });
</script>