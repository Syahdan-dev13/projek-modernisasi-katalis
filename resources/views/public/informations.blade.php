@extends('layouts.public')

@section('title', 'Informasi & Berita - Dinas Tanaman Pangan dan Hortikultura Jabar')

@section('content')
    <!-- Header Section -->
    <section class="bg-gray-900 pt-16 pb-24 border-b border-gray-100 relative overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-0 right-0 w-96 h-96 bg-green-500 rounded-full mix-blend-screen filter blur-3xl"></div>
        </div>
        <div class="container mx-auto px-6 max-w-7xl relative z-10 text-center">
            <h1 class="text-4xl md:text-5xl font-bold font-outfit text-white mb-4">Pusat Informasi</h1>
            <p class="text-lg text-gray-300 max-w-2xl mx-auto">
                Berita terkini, publikasi resmi, dan pengumuman dari Dinas Tanaman Pangan dan Hortikultura Provinsi Jawa Barat.
            </p>
        </div>
    </section>

    <!-- Content Section -->
    <section class="py-16 bg-gray-50 -mt-10">
        <div class="container mx-auto px-6 max-w-7xl">
            
            @if($informations->count() > 0)
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($informations as $info)
                <article class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl border border-gray-100 transition-all group flex flex-col transform hover:-translate-y-1">
                    <div class="h-56 bg-gray-200 overflow-hidden relative">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(substr($info->name, 0, 2)) }}&background=E8F5E9&color=2E7D32&size=400&font-size=0.3" alt="{{ $info->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        @if($info->category)
                        <div class="absolute top-4 left-4">
                            <span class="bg-white/95 backdrop-blur shadow-sm text-green-700 text-xs font-bold px-3 py-1.5 rounded-full">{{ $info->category->name }}</span>
                        </div>
                        @endif
                    </div>
                    <div class="p-6 flex-grow flex flex-col">
                        <div class="text-xs font-medium text-gray-500 mb-3 flex items-center gap-2">
                            <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            {{ $info->created_at->translatedFormat('d F Y') }}
                        </div>
                        <h2 class="font-bold text-xl mb-3 text-gray-900 group-hover:text-green-600 transition-colors line-clamp-2">
                            <a href="{{ route('information.detail', $info->id) }}" class="focus:outline-none">
                                {{ $info->name }}
                            </a>
                        </h2>
                        <p class="text-gray-600 text-sm mb-6 line-clamp-3">
                            {{ Str::limit(strip_tags($info->description), 120) }}
                        </p>
                        <div class="mt-auto pt-4 border-t border-gray-50 flex justify-between items-center">
                            <a href="{{ route('information.detail', $info->id) }}" class="text-green-600 font-semibold text-sm hover:text-green-800 transition-colors inline-flex items-center gap-1">
                                Baca Selengkapnya <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            </a>
                        </div>
                    </div>
                </article>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-16 flex justify-center">
                {{ $informations->links() }}
            </div>
            
            @else
            <div class="text-center py-24 bg-white rounded-3xl border border-gray-100 shadow-sm">
                <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9.5L18.5 5H5a2 2 0 00-2 2v12a2 2 0 002 2h14z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Belum Ada Informasi</h3>
                <p class="text-gray-500">Saat ini belum ada data informasi yang dapat ditampilkan.</p>
            </div>
            @endif
        </div>
    </section>
@endsection
