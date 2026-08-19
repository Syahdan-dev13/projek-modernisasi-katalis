<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>KATALIS - UPTD BPTPH Provinsi Jawa Barat</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .glassmorphism {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 2px solid #f1f5f9;
        }
        .bg-katalis-navy { background-color: #1e1b4b; }
        .text-katalis-navy { color: #1e1b4b; }
        .bg-katalis-green { background-color: #16a34a; }
        .text-katalis-green { color: #16a34a; }
        .bg-katalis-yellow { background-color: #fbbf24; }
        .text-katalis-yellow { color: #fbbf24; }
        
        .btn-katalis {
            background: linear-gradient(135deg, #1e1b4b 0%, #1e40af 100%);
            color: white;
            transition: all 0.3s ease;
        }
        .btn-katalis:hover {
            box-shadow: 0 10px 15px -3px rgba(30, 27, 75, 0.3);
            transform: translateY(-2px);
        }
    </style>
</head>
<body class="antialiased bg-slate-50 text-slate-800">

    <!-- Navigation -->
    <nav class="fixed w-full z-50 glassmorphism transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-28 items-center">
                <!-- Multi-Logo Container -->
                <div class="flex items-center gap-4">
                    <div class="flex items-center -space-x-2 md:space-x-4">
                        <img src="/images/logo-bptphjawabarat.png" alt="Logo BPTPH" class="h-14 md:h-16 w-auto object-contain">
                        <img src="/images/logo-katalis.png" alt="Logo Katalis" class="h-14 md:h-16 w-auto object-contain">
                        <img src="/images/logo-laboratorium.png" alt="Logo Laboratorium" class="h-14 md:h-16 w-auto object-contain">
                    </div>
                    <div class="hidden lg:block border-l-2 border-slate-200 pl-4">
                        <span class="font-black text-2xl tracking-tight text-katalis-navy block leading-none">KATALIS v2</span>
                        <span class="text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em]">UPTD BPTPH JAWA BARAT</span>
                    </div>
                </div>
                
                <div class="hidden md:flex space-x-6 items-center">
                    <a href="#" class="text-slate-600 hover:text-katalis-navy font-bold transition-colors text-sm uppercase tracking-wider">Beranda</a>
                    <a href="#lacak" class="text-slate-600 hover:text-katalis-navy font-bold transition-colors text-sm uppercase tracking-wider">Lacak</a>
                    <a href="#layanan" class="text-slate-600 hover:text-katalis-navy font-bold transition-colors text-sm uppercase tracking-wider">Layanan</a>
                    <a href="/admin" class="btn-katalis px-6 py-3 rounded-xl font-bold shadow-lg flex items-center gap-2 text-sm">
                        <span>PORTAL ADMIN</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="relative pt-48 pb-20 lg:pt-64 lg:pb-32 overflow-hidden text-center">
        <div class="absolute inset-0 z-0">
            <div class="absolute inset-0 bg-gradient-to-br from-slate-50 via-white to-blue-50 opacity-90"></div>
            <div class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 rounded-full bg-yellow-100 blur-3xl opacity-40 mix-blend-multiply animate-blob"></div>
            <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-72 h-72 rounded-full bg-green-100 blur-3xl opacity-40 mix-blend-multiply animate-blob animation-delay-2000"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-green-50 border border-green-100 text-green-700 text-sm font-bold mb-8">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
                </span>
                Laboratorium Terakreditasi KAN
            </div>
            <h1 class="text-5xl md:text-7xl font-black tracking-tight mb-6 text-katalis-navy">
                Sistem Informasi <span class="text-katalis-green">Laboratorium</span> <br/>
                Terpadu & <span class="text-katalis-yellow">Modern</span>
            </h1>
            <p class="mt-4 text-xl md:text-2xl text-slate-600 max-w-3xl mx-auto mb-12 leading-relaxed font-medium">
                Mendukung Keamanan Pangan dan Kualitas Produk Pertanian di Wilayah Jawa Barat.
            </p>
            
            <!-- Tracking Box -->
            <div id="lacak" class="max-w-3xl mx-auto bg-white p-3 rounded-2xl shadow-2xl shadow-slate-200 flex flex-col md:flex-row items-center border border-slate-100 mb-12 gap-2">
                <div class="flex-1 w-full flex items-center px-4">
                    <svg class="w-6 h-6 text-katalis-yellow mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    <input type="text" id="req_id_input" placeholder="Masukkan Nomor Registrasi Permohonan..." class="w-full py-4 bg-transparent border-none focus:ring-0 text-lg font-bold text-slate-700 placeholder-slate-400 outline-none">
                </div>
                <button onclick="window.location.href='/?req_id=' + document.getElementById('req_id_input').value" class="w-full md:w-auto bg-katalis-navy text-white px-10 py-4 rounded-xl font-black text-lg hover:bg-slate-800 transition-all shadow-lg">LACAK STATUS</button>
            </div>
            
            @if(request()->has('req_id'))
                <div class="max-w-2xl mx-auto mb-12 bg-white rounded-3xl p-10 shadow-2xl border-2 border-katalis-yellow text-left relative">
                    <div class="absolute -top-4 -right-4 bg-katalis-yellow text-white w-10 h-10 rounded-full flex items-center justify-center font-bold shadow-lg">!</div>
                    <h3 class="text-2xl font-black text-katalis-navy border-b-2 border-slate-100 pb-6 mb-8">Hasil Pelacakan: {{ request('req_id') }}</h3>
                    @php
                        $requestData = \App\Models\TestingRequest::with('customer')->where('document_no', request('req_id'))->first();
                    @endphp
                    
                    @if($requestData)
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div class="space-y-6">
                                <div><span class="text-slate-400 block text-xs uppercase font-black tracking-widest mb-1">Pemohon</span><span class="font-bold text-xl text-slate-800">{{ $requestData->customer->name }}</span></div>
                                <div><span class="text-slate-400 block text-xs uppercase font-black tracking-widest mb-1">Jenis Uji</span><span class="font-bold text-xl text-slate-800">{{ $requestData->type }}</span></div>
                            </div>
                            <div class="space-y-6">
                                <div><span class="text-slate-400 block text-xs uppercase font-black tracking-widest mb-1">Nama Sampel</span><span class="font-bold text-xl text-slate-800">{{ $requestData->sample_name }}</span></div>
                                <div><span class="text-slate-400 block text-xs uppercase font-black tracking-widest mb-1">Status</span>
                                    <span class="inline-block mt-1 px-6 py-2 rounded-lg text-sm font-black uppercase tracking-tighter
                                        @if($requestData->status == 'Selesai' || $requestData->status == 'LHP Selesai') bg-green-100 text-green-700 
                                        @elseif($requestData->status == 'Batal') bg-red-100 text-red-700 
                                        @else bg-yellow-100 text-yellow-700 @endif">
                                        {{ $requestData->status }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-10">
                            <p class="text-xl font-bold text-slate-800">Nomor Registrasi Tidak Ditemukan</p>
                        </div>
                    @endif
                    <div class="mt-10 text-center"><a href="/" class="bg-slate-100 hover:bg-slate-200 text-slate-600 px-8 py-3 rounded-xl font-bold transition-all">Tutup Hasil</a></div>
                </div>
            @endif

        </div>
    </div>

    <!-- Stats Section -->
    <div class="bg-katalis-navy py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-2 md:grid-cols-4 gap-12 text-center">
            <div><div class="text-4xl font-black text-katalis-yellow mb-2">{{\App\Models\TestingRequest::count()}}</div><div class="text-white text-[10px] uppercase font-bold tracking-widest opacity-60">Pengujian</div></div>
            <div><div class="text-4xl font-black text-katalis-green mb-2">{{\App\Models\Customer::count()}}</div><div class="text-white text-[10px] uppercase font-bold tracking-widest opacity-60">Pelanggan</div></div>
            <div><div class="text-4xl font-black text-white mb-2">100%</div><div class="text-white text-[10px] uppercase font-bold tracking-widest opacity-60">Akurasi</div></div>
            <div><div class="text-4xl font-black text-katalis-yellow mb-2">24/7</div><div class="text-white text-[10px] uppercase font-bold tracking-widest opacity-60">Pelacakan</div></div>
        </div>
    </div>

    <!-- Services Section -->
    <div id="layanan" class="py-32 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-20">
                <h2 class="text-4xl font-black text-katalis-navy mb-4 uppercase tracking-tight">Layanan Unggulan Kami</h2>
                <div class="w-24 h-2 bg-katalis-yellow mx-auto rounded-full"></div>
            </div>
            
            <div class="grid md:grid-cols-3 gap-10">
                @php
                    $services = [
                        ['title' => 'Mutu Pestisida', 'color' => 'navy', 'icon' => 'M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z'],
                        ['title' => 'Tanah & Hara', 'color' => 'green', 'icon' => 'M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
                        ['title' => 'Air Irigasi', 'color' => 'yellow', 'icon' => 'M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z'],
                    ];
                @endphp
                
                @foreach($services as $service)
                <div class="p-10 rounded-3xl bg-slate-50 border-2 border-transparent hover:border-katalis-{{ $service['color'] }} hover:bg-white transition-all duration-500 group shadow-sm hover:shadow-2xl">
                    <div class="w-16 h-16 bg-white rounded-2xl flex items-center justify-center text-katalis-{{ $service['color'] }} mb-8 shadow-md group-hover:bg-katalis-{{ $service['color'] }} group-hover:text-white transition-all duration-500">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $service['icon'] }}"></path></svg>
                    </div>
                    <h3 class="text-2xl font-black text-katalis-navy mb-4">{{ $service['title'] }}</h3>
                    <p class="text-slate-500 leading-relaxed font-medium">Analisis parameter untuk menjamin kualitas input pertanian Anda.</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-slate-900 text-slate-400 py-20 border-t-8 border-katalis-yellow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="flex justify-center gap-8 mb-10 opacity-70 grayscale hover:grayscale-0 transition-all duration-500">
                <img src="/images/logo-bptphjawabarat.png" alt="Logo BPTPH" class="h-16 w-auto">
                <img src="/images/logo-katalis.png" alt="Logo Katalis" class="h-16 w-auto">
                <img src="/images/logo-laboratorium.png" alt="Logo Laboratorium" class="h-16 w-auto">
            </div>
            <h3 class="text-3xl font-black text-white tracking-tight mb-2 uppercase">Katalis v2</h3>
            <p class="mb-10 text-slate-500 font-bold">UPTD Balai Perlindungan Tanaman Pangan dan Hortikultura <br/>Provinsi Jawa Barat</p>
            <div class="w-full h-px bg-slate-800 mb-10"></div>
            <p class="text-xs font-bold uppercase tracking-[0.2em]">&copy; {{ date('Y') }} Dinas Tanaman Pangan dan Hortikultura Jawa Barat.</p>
        </div>
    </footer>

</body>
</html>
