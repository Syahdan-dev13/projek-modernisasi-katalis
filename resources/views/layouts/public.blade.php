<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'KATALIS - Satuan Pelayanan Laboratorium Kimia Agro')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body x-data="{ activeModal: null }" class="font-sans antialiased bg-gray-50 text-gray-900 selection:bg-cyan-500 selection:text-white flex flex-col min-h-screen">
    
    <!-- Top Header -->
    <div class="bg-white border-b border-gray-100 py-3 shadow-xs">
        <div class="container mx-auto px-6 max-w-7xl flex flex-col md:flex-row justify-between items-center gap-4">
            <!-- Logos -->
            <div class="flex items-center gap-4">
                <img src="{{ asset('images/logo-bptphjawabarat.png') }}" alt="Logo BPTPH Jawa Barat" class="h-12 md:h-14 object-contain">
                <div class="h-10 w-px bg-gray-200"></div>
                <img src="{{ asset('images/logo-laboratorium.png') }}" alt="Logo Laboratorium Kimia Agro" class="h-12 md:h-14 object-contain">
            </div>
            
            <!-- Description Text -->
            <div class="text-center md:text-right">
                <p class="text-xs md:text-sm font-semibold tracking-wide text-gray-500 font-outfit uppercase">
                    Sistem Manajemen Informasi Laboratorium Pertanian Terpadu Kimia Agro
                </p>
            </div>
        </div>
    </div>

    <!-- Navigation Bar (Cyan) -->
    <header class="bg-[#00aeef] text-white shadow-md" x-data="{ mobileMenuOpen: false }">
        <nav class="container mx-auto px-6 py-3.5 flex justify-between items-center max-w-7xl">
            <!-- Left Items -->
            <div class="hidden md:flex items-center gap-8">
                <!-- Moto dan Maklumat Pelayanan -->
                <button @click="activeModal = 'moto'" class="flex items-center gap-2 text-sm font-medium hover:text-cyan-100 transition-colors cursor-pointer focus:outline-none">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                    </svg>
                    <span>Moto dan Maklumat Pelayanan</span>
                </button>
                
                <!-- Persyaratan Bobot Contoh -->
                <button @click="activeModal = 'bobot'" class="flex items-center gap-2 text-sm font-medium hover:text-cyan-100 transition-colors cursor-pointer focus:outline-none">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                    </svg>
                    <span>Persyaratan Bobot Contoh</span>
                </button>
                
                <!-- Jenis Pengujian -->
                <button @click="activeModal = 'pengujian'" class="flex items-center gap-2 text-sm font-medium hover:text-cyan-100 transition-colors cursor-pointer focus:outline-none">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                    </svg>
                    <span>Jenis Pengujian</span>
                </button>
            </div>

            <!-- Mobile Menu Toggle -->
            <div class="flex md:hidden">
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="text-white hover:text-cyan-100 focus:outline-none">
                    <svg x-show="!mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    <svg x-show="mobileMenuOpen" style="display: none;" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <!-- Right Item (Always visible / desktop & mobile behavior) -->
            <div class="flex items-center">
                <button @click="activeModal = 'kontak'" class="flex items-center gap-2 text-sm font-medium hover:text-cyan-100 transition-colors cursor-pointer focus:outline-none">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                    </svg>
                    <span>Kontak Kami</span>
                </button>
            </div>
        </nav>

        <!-- Mobile Menu Links -->
        <div x-show="mobileMenuOpen" style="display: none;" x-transition class="md:hidden bg-[#009bd5] border-t border-cyan-400">
            <div class="flex flex-col px-6 py-4 space-y-4 shadow-inner">
                <button @click="mobileMenuOpen = false; activeModal = 'moto'" class="flex items-center gap-2 text-white hover:text-cyan-100 font-medium text-left w-full cursor-pointer focus:outline-none">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                    <span>Moto dan Maklumat Pelayanan</span>
                </button>
                <button @click="mobileMenuOpen = false; activeModal = 'bobot'" class="flex items-center gap-2 text-white hover:text-cyan-100 font-medium text-left w-full cursor-pointer focus:outline-none">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                    <span>Persyaratan Bobot Contoh</span>
                </button>
                <button @click="mobileMenuOpen = false; activeModal = 'pengujian'" class="flex items-center gap-2 text-white hover:text-cyan-100 font-medium text-left w-full cursor-pointer focus:outline-none">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                    <span>Jenis Pengujian</span>
                </button>
            </div>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="flex-grow flex items-center justify-center py-12 md:py-20 px-6">
        <div class="container mx-auto max-w-7xl">
            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-100 py-6">
        <div class="container mx-auto px-6 max-w-7xl text-center text-xs md:text-sm text-gray-400 font-medium">
            Copyright &copy; {{ date('Y') }} Satuan Pelayanan Laboratorium Kimia Agro. All Rights Reserved.
        </div>
    </footer>

    <!-- Alpine.js Modals -->
    <div x-show="activeModal !== null" 
         class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto"
         style="display: none;"
         @keydown.escape.window="activeModal = null">
        
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-black/60 backdrop-blur-xs transition-opacity" 
             x-show="activeModal !== null"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="activeModal = null"></div>

        <!-- Modal Box -->
        <div class="bg-white rounded-3xl max-w-2xl w-full max-h-[85vh] overflow-y-auto shadow-2xl relative z-10 border border-gray-100 transition-all transform flex flex-col"
             x-show="activeModal !== null"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
            
            <!-- Modal Header -->
            <div class="p-6 border-b border-gray-100 flex items-center justify-between sticky top-0 bg-white/95 backdrop-blur-md z-10">
                <h3 class="text-xl font-bold text-gray-900 font-outfit flex items-center gap-3">
                    <template x-if="activeModal === 'moto'">
                        <svg class="w-6 h-6 text-[#00aeef]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    </template>
                    <template x-if="activeModal === 'bobot'">
                        <svg class="w-6 h-6 text-[#00aeef]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path></svg>
                    </template>
                    <template x-if="activeModal === 'pengujian'">
                        <svg class="w-6 h-6 text-[#00aeef]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                    </template>
                    <template x-if="activeModal === 'kontak'">
                        <svg class="w-6 h-6 text-[#00aeef]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.94.725l.548 2.2a1 1 0 01-.321.988l-1.305.98a10.582 10.582 0 004.872 4.872l.98-1.305a1 1 0 01.988-.321l2.2.548a1 1 0 01.725.94V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                    </template>
                    <span x-text="
                        activeModal === 'moto' ? 'Moto & Maklumat Pelayanan' : 
                        activeModal === 'bobot' ? 'Persyaratan Bobot Contoh' : 
                        activeModal === 'pengujian' ? 'Jenis Pengujian Laboratorium' : 
                        activeModal === 'kontak' ? 'Kontak Kami' : ''
                    "></span>
                </h3>
                <button @click="activeModal = null" class="text-gray-400 hover:text-gray-600 transition-colors p-1.5 hover:bg-gray-100 rounded-xl cursor-pointer">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <!-- Modal Content -->
            <div class="p-6 overflow-y-auto flex-grow text-gray-600 space-y-6 text-sm md:text-base leading-relaxed">
                
                <!-- MOTO & MAKLUMAT -->
                <div x-show="activeModal === 'moto'" class="space-y-6">
                    <div class="bg-cyan-50 rounded-2xl p-5 border border-cyan-100">
                        <h4 class="font-bold text-[#00aeef] mb-3 flex items-center gap-2 text-base font-outfit">
                            <span class="p-1 bg-[#00aeef]/10 rounded-lg">🎯</span> MOTO PELAYANAN
                        </h4>
                        <p class="text-gray-700 font-medium mb-3">Motto Pelayanan kami adalah <span class="text-[#00aeef] font-bold">CEPAT, TEPAT, AKURAT, DAN AKUNTABEL</span>:</p>
                        <ul class="space-y-2.5 text-gray-600">
                            <li class="flex items-start gap-2.5">
                                <span class="text-[#00aeef] mt-1">✔</span>
                                <div><strong>Cepat:</strong> Pelayanan administrasi dan pengujian diselesaikan dengan waktu pengerjaan yang efisien sesuai standar operational procedure.</div>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="text-[#00aeef] mt-1">✔</span>
                                <div><strong>Tepat:</strong> Menggunakan metode analisis standar (SNI, AOAC, dll.) dan instrumen laboratorium terkalibrasi.</div>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="text-[#00aeef] mt-1">✔</span>
                                <div><strong>Akurat:</strong> Hasil analisis presisi dengan penjaminan mutu laboratorium (internal & eksternal quality control).</div>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="text-[#00aeef] mt-1">✔</span>
                                <div><strong>Akuntabel:</strong> Seluruh proses pengujian terdokumentasi dengan baik dan dapat dipertanggungjawabkan secara ilmiah dan hukum.</div>
                            </li>
                        </ul>
                    </div>

                    <div class="bg-gradient-to-br from-[#00aeef] to-[#009bd5] text-white rounded-2xl p-6 shadow-md relative overflow-hidden">
                        <div class="absolute right-0 bottom-0 opacity-10 translate-x-6 translate-y-6">
                            <svg class="w-48 h-48" fill="currentColor" viewBox="0 0 20 20"><path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0z"></path></svg>
                        </div>
                        <div class="relative z-10 space-y-3">
                            <h4 class="font-bold text-lg font-outfit tracking-wide flex items-center gap-2">
                                📜 MAKLUMAT PELAYANAN
                            </h4>
                            <p class="italic text-cyan-50 font-medium leading-relaxed">
                                "Dengan ini, kami menyatakan sanggup menyelenggarakan pelayanan pengujian laboratorium pertanian sesuai dengan standar pelayanan yang telah ditetapkan dan apabila tidak menepati janji ini, kami siap menerima sanksi sesuai dengan peraturan perundang-undangan yang berlaku."
                            </p>
                            <p class="text-xs text-cyan-100 font-semibold tracking-wider uppercase pt-2">
                                Satuan Pelayanan Laboratorium Kimia Agro - BPTPH Jawa Barat
                            </p>
                        </div>
                    </div>
                </div>

                <!-- PERSYARATAN BOBOT CONTOH -->
                <div x-show="activeModal === 'bobot'" class="space-y-4">
                    <p class="text-gray-700">Untuk menjaga validitas hasil analisis, berikut adalah ketentuan berat minimal sampel/contoh yang dikirimkan untuk diuji:</p>
                    <div class="border border-gray-100 rounded-2xl overflow-hidden shadow-xs">
                        <table class="w-full text-left border-collapse text-sm">
                            <thead>
                                <tr class="bg-gray-50 border-b border-gray-100">
                                    <th class="py-3.5 px-4 font-bold text-gray-700">Jenis Sampel/Contoh</th>
                                    <th class="py-3.5 px-4 font-bold text-gray-700">Minimal Bobot</th>
                                    <th class="py-3.5 px-4 font-bold text-gray-700">Keterangan Wadah</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <tr>
                                    <td class="py-3 px-4 font-semibold text-gray-800">Tanah</td>
                                    <td class="py-3 px-4 text-gray-600">1.0 Kg</td>
                                    <td class="py-3 px-4 text-gray-500">Kantong plastik tebal double</td>
                                </tr>
                                <tr>
                                    <td class="py-3 px-4 font-semibold text-gray-800">Tanaman / Jaringan Daun</td>
                                    <td class="py-3 px-4 text-gray-600">0.5 Kg</td>
                                    <td class="py-3 px-4 text-gray-500">Kantong kertas / plastik berlubang</td>
                                </tr>
                                <tr>
                                    <td class="py-3 px-4 font-semibold text-gray-800">Pupuk Organik / Kompos</td>
                                    <td class="py-3 px-4 text-gray-600">1.0 Kg</td>
                                    <td class="py-3 px-4 text-gray-500">Kemasan plastik tertutup rapat</td>
                                </tr>
                                <tr>
                                    <td class="py-3 px-4 font-semibold text-gray-800">Pupuk Anorganik (Kering)</td>
                                    <td class="py-3 px-4 text-gray-600">0.5 Kg</td>
                                    <td class="py-3 px-4 text-gray-500">Kemasan kedap udara</td>
                                </tr>
                                <tr>
                                    <td class="py-3 px-4 font-semibold text-gray-800">Pupuk Cair</td>
                                    <td class="py-3 px-4 text-gray-600">500 mL</td>
                                    <td class="py-3 px-4 text-gray-500">Botol plastik bersih tersegel</td>
                                </tr>
                                <tr>
                                    <td class="py-3 px-4 font-semibold text-gray-800">Air Irigasi</td>
                                    <td class="py-3 px-4 text-gray-600">1.0 Liter</td>
                                    <td class="py-3 px-4 text-gray-500">Botol plastik bersih air mineral</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="p-4 bg-amber-50 border-l-4 border-amber-500 rounded-r-2xl text-xs text-amber-700 space-y-1">
                        <p class="font-bold">Catatan Penting:</p>
                        <p>Setiap sampel wajib dilengkapi dengan label identitas contoh (Nama Pengirim, Kode Sampel, Tanggal Pengambilan, Jenis Analisis yang diminta) dan Surat Permohonan Pengujian.</p>
                    </div>
                </div>

                <!-- JENIS PENGUJIAN -->
                <div x-show="activeModal === 'pengujian'" class="space-y-4">
                    <p class="text-gray-700">Satuan Pelayanan Laboratorium Kimia Agro menyediakan layanan analisis parameter uji sebagai berikut:</p>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="bg-gray-50 p-4 rounded-2xl border border-gray-100">
                            <h5 class="font-bold text-gray-800 mb-2 font-outfit text-sm">🧪 Analisis Kimia Tanah</h5>
                            <ul class="text-xs text-gray-600 space-y-1.5 pl-2 list-disc list-inside">
                                <li>pH H2O dan pH KCl</li>
                                <li>C-Organik & N-Total</li>
                                <li>P2O5 dan K2O (Ekstraksi HCl 25%)</li>
                                <li>P-Tersedia (Olsen / Bray)</li>
                                <li>KTK (Kapasitas Tukar Kation)</li>
                                <li>Kation-kation Terukar (Ca, Mg, K, Na)</li>
                            </ul>
                        </div>

                        <div class="bg-gray-50 p-4 rounded-2xl border border-gray-100">
                            <h5 class="font-bold text-gray-800 mb-2 font-outfit text-sm">🍃 Analisis Jaringan Tanaman</h5>
                            <ul class="text-xs text-gray-600 space-y-1.5 pl-2 list-disc list-inside">
                                <li>Kadar Air Jaringan</li>
                                <li>N, P, K total jaringan</li>
                                <li>Kadar Ca, Mg, S</li>
                                <li>Mikro Nutrisi (Fe, Mn, Cu, Zn)</li>
                            </ul>
                        </div>

                        <div class="bg-gray-50 p-4 rounded-2xl border border-gray-100">
                            <h5 class="font-bold text-gray-800 mb-2 font-outfit text-sm">📦 Analisis Pupuk Organik</h5>
                            <ul class="text-xs text-gray-600 space-y-1.5 pl-2 list-disc list-inside">
                                <li>C-Organik, Kadar Air & pH</li>
                                <li>N, P2O5, K2O Total</li>
                                <li>Rasio C/N</li>
                                <li>Logam Berat (Pb, Cd, Hg, As)</li>
                            </ul>
                        </div>

                        <div class="bg-gray-50 p-4 rounded-2xl border border-gray-100">
                            <h5 class="font-bold text-gray-800 mb-2 font-outfit text-sm">🔬 Residu Pestisida & Air</h5>
                            <ul class="text-xs text-gray-600 space-y-1.5 pl-2 list-disc list-inside">
                                <li>Residu golongan Organofosfat</li>
                                <li>Residu golongan Organoklorin</li>
                                <li>pH Air & Daya Hantar Listrik (DHL)</li>
                                <li>Kation/Anion air irigasi</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- KONTAK KAMI -->
                <div x-show="activeModal === 'kontak'" class="space-y-4">
                    <p class="text-gray-700">Hubungi kami melalui saluran berikut untuk informasi lebih lanjut mengenai pengujian laboratorium:</p>
                    
                    <div class="space-y-3.5">
                        <div class="flex items-start gap-4">
                            <div class="p-3 bg-cyan-50 rounded-xl text-[#00aeef] shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            </div>
                            <div>
                                <h5 class="font-bold text-gray-800 text-sm">Alamat Kantor</h5>
                                <p class="text-xs text-gray-500 mt-0.5">Satuan Pelayanan Laboratorium Kimia Agro - BPTPH Jawa Barat</p>
                                <p class="text-sm text-gray-600 mt-1">Jalan Tangkuban Parahu No. 84, Lembang, Kabupaten Bandung Barat, Jawa Barat 40391.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="p-3 bg-cyan-50 rounded-xl text-[#00aeef] shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.94.725l.548 2.2a1 1 0 01-.321.988l-1.305.98a10.582 10.582 0 004.872 4.872l.98-1.305a1 1 0 01.988-.321l2.2.548a1 1 0 01.725.94V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            </div>
                            <div>
                                <h5 class="font-bold text-gray-800 text-sm">Telepon & WhatsApp</h5>
                                <p class="text-sm text-gray-600 mt-1"><a href="https://wa.me/62811112431" target="_blank" class="hover:underline text-[#00aeef] font-semibold">+62 811-112-431</a></p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="p-3 bg-cyan-50 rounded-xl text-[#00aeef] shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            </div>
                            <div>
                                <h5 class="font-bold text-gray-800 text-sm">Email Resmi</h5>
                                <p class="text-sm text-gray-600 mt-1"><a href="mailto:lab.kimiaagro.bptph@jabarprov.go.id" class="hover:underline text-[#00aeef] font-semibold">lab.kimiaagro.bptph@jabarprov.go.id</a></p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="p-3 bg-cyan-50 rounded-xl text-[#00aeef] shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <div>
                                <h5 class="font-bold text-gray-800 text-sm">Jam Pelayanan</h5>
                                <p class="text-sm text-gray-600 mt-1">Senin - Jumat: 08.00 - 15.30 WIB<br><span class="text-gray-400 font-medium text-xs">(Sabtu, Minggu & Hari Libur Nasional Tutup)</span></p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Modal Footer -->
            <div class="p-4 border-t border-gray-100 flex justify-end bg-gray-50/50 rounded-b-3xl">
                <button @click="activeModal = null" class="px-6 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold rounded-xl text-xs transition-colors cursor-pointer">
                    Tutup
                </button>
            </div>

        </div>
    </div>

</body>
</html>
