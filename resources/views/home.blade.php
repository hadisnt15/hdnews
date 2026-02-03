<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    <x-slot:titleHeader>{{ $titleHeader }}</x-slot:titleHeader>

    <!-- HERO -->
    {{-- <section class="bg-gradient-to-b from-gray-50 to-white py-20">
        <div class="max-w-4xl mx-auto text-center px-4">
            <p class="text-sm text-gray-500 mb-3">
                Selamat Datang di
            </p>

            <h1 class="text-4xl md:text-5xl font-extrabold text-gray-900 mb-5">
                HD<span class="text-blue-600">News</span>
            </h1>

            <p class="text-gray-600 text-lg leading-relaxed">
                Platform sederhana untuk berbagi artikel, opini, dan informasi menarik
                secara ringkas dan mudah dibaca.
            </p>
        </div>
    </section> --}}

    <!-- CONTENT -->
    {{-- <section class="py-16 bg-white">
        <div class="max-w-6xl mx-auto px-4 grid grid-cols-1 md:grid-cols-2 gap-12">
            
            <!-- LEFT -->
            <div>
                <h2 class="text-2xl font-semibold text-gray-800 mb-4">
                    Informasi dalam Satu Platform
                </h2>

                <p class="text-gray-600 mb-6 leading-relaxed">
                    HDNews membantu penulis dan pembaca mengakses konten artikel
                    secara terstruktur, cepat, dan nyaman tanpa tampilan yang berlebihan.
                </p>

                <div class="flex gap-3 flex-wrap">
                    <span class="px-4 py-1 text-sm rounded-full bg-gray-100 text-gray-600">
                        Sederhana
                    </span>
                    <span class="px-4 py-1 text-sm rounded-full bg-gray-100 text-gray-600">
                        Informatif
                    </span>
                    <span class="px-4 py-1 text-sm rounded-full bg-gray-100 text-gray-600">
                        Mudah Dibaca
                    </span>
                </div>
            </div>

            <!-- RIGHT -->
            <div class="bg-white border rounded-2xl shadow-sm divide-y">
                <div class="p-6">
                    <h3 class="font-semibold text-gray-800 mb-2">📢 Tentang HDNews</h3>
                    <p class="text-sm text-gray-600">
                        Website ini digunakan sebagai media publikasi artikel dan tulisan berbasis web.
                    </p>
                </div>

                <div class="p-6">
                    <h3 class="font-semibold text-gray-800 mb-2">🎯 Tujuan Platform</h3>
                    <p class="text-sm text-gray-600">
                        Menyediakan ruang menulis yang ringan, rapi, dan fokus pada konten.
                    </p>
                </div>

                <div class="p-6">
                    <h3 class="font-semibold text-gray-800 mb-2">📘 Panduan Penggunaan</h3>
                    <p class="text-sm text-gray-600">
                        Gunakan menu navigasi untuk membaca atau mengelola artikel.
                    </p>
                </div>
            </div>

        </div>
    </section> --}}

    <div class="p-4 mx-auto max-w-7xl">
        <section class="bg-gray-600 rounded-lg">
            <div class="grid max-w-screen-xl px-4 py-8 mx-auto lg:gap-8 xl:gap-0 lg:py-16 lg:grid-cols-12">
                <div class="mr-auto place-self-center lg:col-span-7">
                    <h1 class="max-w-2xl mb-4 text-4xl font-extrabold tracking-tight md:text-5xl xl:text-6xl dark:text-white"> HD<span class="text-gray-900">News</span></h1>
                    <p class="max-w-2xl mb-6 font-light text-black lg:mb-8 md:text-lg lg:text-xl font-medium text-white">Platform sederhana untuk berbagi artikel, opini, <br>dan informasi menarik secara ringkas dan mudah dibaca.</p>
                    <div>
                        <h2 class="text-2xl font-semibold text-gray-300 mb-4">
                            Informasi dalam Satu Platform
                        </h2>

                        <p class="text-gray-300 mb-6 leading-relaxed">
                            HDNews membantu penulis dan pembaca mengakses konten artikel
                            secara terstruktur, cepat, dan nyaman tanpa tampilan yang berlebihan. <br>
                            Website ini digunakan sebagai media publikasi artikel dan tulisan berbasis web. <br>
                            Menyediakan ruang menulis yang ringan, rapi, dan fokus pada konten. 
                        </p>
                        <div class="flex gap-3 flex-wrap">
                            <span class="px-4 py-1 text-sm rounded-full bg-gray-100 text-gray-900">
                                Sederhana
                            </span>
                            <span class="px-4 py-1 text-sm rounded-full bg-gray-100 text-gray-900">
                                Informatif
                            </span>
                            <span class="px-4 py-1 text-sm rounded-full bg-gray-100 text-gray-900">
                                Mudah Dibaca
                            </span>
                        </div>
                    </div>
                </div>
                <div class="hidden lg:col-span-5 lg:flex lg:justify-end lg:items-center me-8">
                    <div class="rounded-full shadow-xl overflow-hidden inline-block">
                        <img src="{{ asset('img/hdnews-hero.png') }}" alt="HDNews" class="block">
                    </div>
                </div>
         
            </div>
        </section>
    </div>
</x-layout>
