{{-- filepath: e:\wpu-course\rebuild-course-sem3\resources\views\kelas.blade.php --}}
<x-layout>

    {{-- HERO / TITLE SECTION --}}
    <section class="max-w-6xl mx-auto px-4 pt-24 pb-10">
        <h1 class="text-3xl md:text-4xl font-extrabold text-white">
            Katalog Kelas
        </h1>
        <p class="mt-2 text-gray-300 max-w-xl">
            Temukan kursus yang sesuai dengan minat Anda.
        </p>
    </section>

    {{-- KELAS GRID --}}
    <section class="max-w-6xl mx-auto px-4 pb-30">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-6">
            @foreach ([
                ['title' => 'WEB DEVELOPMENT', 'rep' => '3.500', 'badge' => 'Baru', 'image' => 'halaman-siswa.png'],
                ['title' => 'WEB DEVELOPMENT', 'rep' => '3.500', 'badge' => 'Baru', 'image' => 'halaman-siswa.png'],
                ['title' => 'WEB DEVELOPMENT', 'rep' => '3.500', 'badge' => 'Baru', 'image' => 'halaman-siswa.png'],
                ['title' => 'WEB DEVELOPMENT', 'rep' => '3.500', 'badge' => 'Baru', 'image' => 'halaman-siswa.png'],
                ['title' => 'WEB DEVELOPMENT', 'rep' => '3.500', 'badge' => 'Baru', 'image' => 'halaman-siswa.png'],
                ['title' => 'WEB DEVELOPMENT', 'rep' => '3.500', 'badge' => 'Baru', 'image' => 'halaman-siswa.png'],
            ] as $kelas)
                <article
                    class="relative rounded-[24px] bg-[#111643]/80 border border-white/10 shadow-xl">
                    {{-- Glow belakang --}}
                    <div class="absolute inset-0 overflow-hidden rounded-[24px]">
                        <div class="absolute right-[-40%] top-1/2 -translate-y-1/2 w-64 h-64 bg-purple-600 rounded-full blur-3xl opacity-70"></div>
                    </div>

                    <div class="relative z-10 flex items-center gap-4 px-6 py-5">
                        {{-- Info kiri --}}
                        <div class="flex-1">
                            <h2 class="text-xl md:text-2xl font-extrabold tracking-tight text-white">
                                {{ $kelas['title'] }}
                            </h2>

                            {{-- rating + rep --}}
                            <div class="mt-3 flex items-center gap-4 text-sm text-gray-200">
                                <div class="flex items-center gap-1 text-yellow-400">
                                    @for ($i = 0; $i < 5; $i++)
                                        ★
                                    @endfor
                                </div>
                                <span class="text-xs md:text-sm">
                                    Rep: {{ $kelas['rep'] }}
                                </span>
                            </div>

                            {{-- Badge "Baru" dipindah ke bawah --}}
                            <div class="mt-3">
                                <span
                                    class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-purple-600 text-white shadow-lg">
                                    {{ $kelas['badge'] }}
                                </span>
                            </div>
                        </div>

                        {{-- Gambar pengajar --}}
                        <div class="w-60 md:w-72 flex-shrink-0">
                            <img
                                src="{{ asset('images/' . $kelas['image']) }}"
                                alt="{{ $kelas['title'] }}"
                                class="w-full h-auto scale-175 object-contain drop-shadow-2xl origin-center">
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

</x-layout>