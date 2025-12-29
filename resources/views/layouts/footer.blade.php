<footer class="bg-green-50 pt-12 mb-16 md:mb-0">
    <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-3 gap-10 items-start">

        <!-- Bagian Kiri: Logo + Deskripsi -->
        <div>
            <img src="{{ $logo }}" class="w-20 h-14 object-contain" alt="Logo">
            <p class="text-gray-700 text-sm leading-relaxed">
                Masjid Baiturrahman merupakan rumah ibadah yang berperan aktif dalam dakwah, pendidikan, dan kegiatan
                sosial.
                Kami berkomitmen membangun masyarakat yang beriman, berilmu, dan berakhlak mulia melalui program masjid
                yang berkelanjutan.
            </p>
        </div>

        <!-- Bagian Tengah: Media Sosial + Program -->
        <div class="grid grid-cols-2 gap-8">
            <div>
                <h2 class="text-lg font-semibold text-gray-900 mb-3">Media Sosial</h2>
                <div class="h-0.5 w-16 bg-green-600 mb-4"></div>
                <ul class="space-y-2 text-gray-700">
                    <li class="flex items-center gap-2 transition-all duration-[500ms] hover:text-green-600">
                        <i class="bi bi-instagram text-green-600"></i>
                        <a href="{{ url('https://www.instagram.com/') }}">Instagram</a>
                    </li>

                    <li class="flex items-center gap-2 transition-all duration-[500ms] hover:text-green-600">
                        <i class="bi bi-youtube text-green-600"></i>
                        <a href="{{ url('https://www.youtube.com/') }}">Youtube</a>
                    </li>

                    <li class="flex items-center gap-2 transition-all duration-[500ms] hover:text-green-600">
                        <i class="bi bi-facebook text-green-600"></i>
                        <a href="{{ url('https://www.facebook.com/') }}">Facebook</a>
                    </li>

                    <li class="flex items-center gap-2 transition-all duration-[500ms] hover:text-green-600">
                        <i class="bi bi-tiktok text-green-600"></i>
                        <a href="{{ url('https://www.tiktok.com/') }}">Tiktok</a>
                    </li>
                </ul>
            </div>

            <div>
                <h2 class="text-lg font-semibold text-gray-900 mb-3">Program</h2>
                <div class="h-0.5 w-16 bg-green-600 mb-4"></div>
                <ul class="space-y-2 text-gray-700">
                    <li class="flex items-center gap-2 transition-all duration-[500ms] hover:text-green-600">
                        <a href="{{ url('/program/wakaf') }}">Wakaf</a>
                    </li>

                    <li class="flex items-center gap-2 transition-all duration-[500ms] hover:text-green-600">
                        <a href="{{ url('/program/zakat') }}">Zakat</a>
                    </li>

                    <li class="flex items-center gap-2 transition-all duration-[500ms] hover:text-green-600">
                        <a href="{{ url('/program/sedekah') }}">Sedekah</a>
                    </li>

                    <li class="flex items-center gap-2 transition-all duration-[500ms] hover:text-green-600">
                        <a href="{{ url('/program/infak') }}">Infaq</a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Bagian Kanan: Kotak Hitam -->
        <div class="bg-gray-900 text-gray-100 p-5 rounded-lg">
            <p class="text-sm leading-relaxed">
                Dana yang didonasikan melalui Masjid Baiturrahman bukan bersumber dan bukan untuk tujuan
                pencucian uang (money laundry), termasuk terorisme maupun tindak kejahatan lainnya.
            </p>
        </div>
    </div>

    <!-- Copyright -->
    <div class="bg-green-700 text-white mt-10 py-4 text-sm text-center md:text-center">
        Copyright © 2024 Masjid Baiturrahman. All Rights Reserved.
    </div>
</footer>
