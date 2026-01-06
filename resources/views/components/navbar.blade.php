{{-- filepath: e:\wpu-course\rebuild-course-sem3\resources\views\components\navbar.blade.php --}}
<nav class="bg-[#5e17eb] text-white fixed top-0 inset-x-0 z-50">
    <div class="px-2 sm:px-4 lg:px-14">
        <div class="flex items-center justify-between h-16">
            
            <a href="{{ url('/') }}" class="flex items-center gap-2">
                <div class="w-36 h-1 rounded-full flex items-center justify-center">
                    <img src="/images/logocourse.png" alt="Logo"">
                 </div>
            </a>

            {{-- Center: Desktop Menu --}}
        <div class="hidden md:flex flex-1 justify-center items-center gap-6"
            style="font-family: 'Poppins', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;">
           {{-- Menu items --}}
            @php
            $isHomeActive = request()->is('home');
            $isKursusActive = request()->is('kursus');
            @endphp
       
            <a href="/"
                class="text-md font-bold {{ $isHomeActive ? 'font-semibold underline' : 'font-normal' }}">
                Home
            </a>
        
            <a href="/kelas"
                class="text-md font-bold {{ $isKursusActive ? 'font-semibold underline' : 'font-normal' }}">
                Kelas
            </a>
        
            <a href="/about"
                class="text-md font-bold {{ $isKursusActive ? 'font-semibold underline' : 'font-normal' }}">
                Tentang Kami
            </a>
    
       </div>

            {{-- Right: Desktop Auth Buttons --}}
            <div class="hidden md:flex items-center gap-4"
                 style="font-family: 'Poppins', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;">
                {{-- CTA button --}}
                <a href="{{ route('login') }}"
                   class="ml-2 inline-flex items-center px-4 py-2 rounded-md text-sm font-semibold
                          bg-white text-[#5e17eb]
                          shadow-sm
                          transition duration-200
                          hover:bg-opacity-90 hover:-translate-y-0.5">
                    Login
                </a>
                <a href="{{ route('register') }}"
                   class="ml-2 inline-flex items-center px-4 py-2 rounded-md text-sm font-semibold
                          bg-white text-[#5e17eb]
                          shadow-sm
                          transition duration-200
                          hover:bg-opacity-90 hover:-translate-y-0.5">
                    Daftar
                </a>
            </div>

            {{-- Right: Mobile Hamburger --}}
            <div class="md:hidden">
                <button
                    x-data="{ open: false }"
                    @click="open = !open"
                    class="inline-flex items-center justify-center p-2 rounded-md
                           text-white hover:bg-white/10 focus:outline-none
                           transition duration-200"
                    aria-label="Toggle navigation">
                    <svg class="h-6 w-6" x-show="!open" xmlns="http://www.w3.org/2000/svg"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                              d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg class="h-6 w-6" x-show="open" xmlns="http://www.w3.org/2000/svg"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                              d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Mobile Menu (dropdown) --}}
    <div x-data="{ open: false }" x-show="open"
         class="md:hidden border-t border-white/10"
         style="font-family: 'Poppins', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;">
        <div class="px-4 pt-2 pb-3 space-y-1">
    
                {{-- <a href="{{ route($item['route']) }}"
                   class="block px-3 py-2 rounded-md text-sm
                          transition duration-200
                          hover:bg-white/10
                          {{ $isActive ? 'font-semibold underline' : 'font-normal' }}">
                    {{ $item['label'] }}
                </a> --}}
          

            <a href="{{ route('login') }}"
               class="mt-2 block text-center w-full px-3 py-2 rounded-md text-sm font-semibold
                      bg-white text-[#5e17eb]
                      transition duration-200
                      hover:bg-opacity-90">
                Login
            </a>
        </div>
    </div>
</nav>

{{-- Spacer to offset fixed navbar height --}}
<div class="h-16"></div>