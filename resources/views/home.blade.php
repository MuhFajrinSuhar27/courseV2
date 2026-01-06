<x-layout>
    {{-- HERO SECTION --}}
    <section class="max-w-6xl mx-auto px-4 pt-24 pb-16 grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">
        <div>
            <h1 class="text-4xl md:text-5xl font-extrabold leading-tight text-white">
                Kembangkan Potensi Anda dengan Kursus Terbaik
            </h1>
            <p class="mt-4 text-gray-300 max-w-xl">
                Belajar bersama mentor berpengalaman dengan kurikulum yang dirancang
                khusus untuk meningkatkan skill Anda secara praktis.
            </p>

            <button
                class="mt-8 px-8 py-3 rounded-full bg-purple-600 hover:bg-purple-500 transition shadow-lg shadow-purple-600/50 font-semibold">
                Daftar kursus
            </button>
        </div>

        <div class="flex justify-center lg:justify-end relative">
            {{-- lingkaran glow di belakang gambar --}}
            <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                <div class="w-72 h-72 md:w-[420px] md:h-[420px] rounded-full bg-purple-600 blur-3xl opacity-60"></div>
            </div>

            {{-- Gambar siswa (ganti src dengan asset Anda) --}}
            <img
            src="{{ asset('images/halaman-siswa.png') }}"
            alt="Ilustrasi siswa"
            class="relative z-10 w-full max-w-[780px] scale-110 lg:scale-125 object-contain drop-shadow-2xl">
        </div>
    </section>

    {{-- FEATURE CARDS --}}
    <section class="max-w-6xl mx-auto px-4 pb-12">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div
                class="bg-white/5 border border-white/10 rounded-2xl px-6 py-5 flex items-start gap-4 backdrop-blur-md shadow-lg">
                <div
                    class="w-10 h-10 rounded-full bg-purple-600/60 flex items-center justify-center text-xl text-white">
                    ★
                </div>
                <div>
                    <h3 class="font-semibold text-white mb-1">High Quntif</h3>
                    <p class="text-sm text-gray-300">
                        Mentoring intensif yang didapatkan untuk memaksimalkan hasil belajar.
                    </p>
                </div>
            </div>

            <div
                class="bg-white/5 border border-white/10 rounded-2xl px-6 py-5 flex items-start gap-4 backdrop-blur-md shadow-lg">
                <div
                    class="w-10 h-10 rounded-full bg-purple-600/60 flex items-center justify-center text-xl text-white">
                    🎓
                </div>
                <div>
                    <h3 class="font-semibold text-white mb-1">Tentangkukan</h3>
                    <p class="text-sm text-gray-300">
                        Materi terstruktur dengan penjelasan yang mudah dipahami.
                    </p>
                </div>
            </div>

            <div
                class="bg-white/5 border border-white/10 rounded-2xl px-6 py-5 flex items-start gap-4 backdrop-blur-md shadow-lg">
                <div
                    class="w-10 h-10 rounded-full bg-purple-600/60 flex items-center justify-center text-xl text-white">
                    📊
                </div>
                <div>
                    <h3 class="font-semibold text-white mb-1">Perenguikan</h3>
                    <p class="text-sm text-gray-300">
                        Evaluasi rutin untuk mengukur perkembangan kompetensi Anda.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- POPULAR COURSES --}}
    <section class="max-w-6xl mx-auto px-4 pb-20">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-white">Popular Courses</h2>
            <div class="flex gap-2">
                <button
                    class="w-9 h-9 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center text-sm">
                    ‹
                </button>
                <button
                    class="w-9 h-9 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center text-sm">
                    ›
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-5">
            @foreach ([
                ['title' => 'PC Course', 'price' => 'Rp0.00'],
                ['title' => 'PC Course', 'price' => 'Rp60.00'],
                ['title' => 'PC Course', 'price' => 'Rp23.00'],
                ['title' => 'Terangkukan', 'price' => 'Rp30.00'],
            ] as $course)
                <div
                    class="bg-white/5 border border-white/10 rounded-2xl overflow-hidden shadow-lg flex flex-col">
                    <div class="h-32 bg-gradient-to-br from-purple-500 to-indigo-500 flex items-center justify-center">
                        <span class="text-3xl">💻</span>
                    </div>

                    <div class="p-4 flex flex-col gap-2 flex-1">
                        <h3 class="font-semibold text-white">{{ $course['title'] }}</h3>
                        <p class="text-xs text-gray-300">
                            Belajar dasar hingga mahir dengan studi kasus nyata.
                        </p>

                        <div class="mt-2 flex items-center justify-between text-sm">
                            <span class="text-purple-300 font-semibold">{{ $course['price'] }}</span>
                            <div class="flex items-center gap-1 text-xs text-yellow-300">
                                <span>★ 4.5</span>
                            </div>
                        </div>
                    </div>

                    <div class="px-4 pb-4">
                        <button
                            class="w-full py-2 text-sm rounded-full bg-purple-600 hover:bg-purple-500 font-semibold">
                            Daftar
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
</x-layout>