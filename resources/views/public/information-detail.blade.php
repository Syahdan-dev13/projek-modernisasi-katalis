@extends('layouts.public')

@section('title', $information->name . ' - Dinas Tanaman Pangan dan Hortikultura Jabar')

@section('content')
    <section class="py-12 bg-white">
        <div class="container mx-auto px-6 max-w-4xl">
            <!-- Breadcrumbs -->
            <nav class="flex text-sm text-gray-500 mb-8" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li class="inline-flex items-center">
                        <a href="{{ route('home') }}" class="hover:text-green-600">Beranda</a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mx-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            <a href="{{ route('informations') }}" class="hover:text-green-600">Informasi</a>
                        </div>
                    </li>
                    <li aria-current="page">
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mx-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            <span class="text-gray-800 font-medium line-clamp-1">{{ $information->name }}</span>
                        </div>
                    </li>
                </ol>
            </nav>

            <!-- Article Header -->
            <header class="mb-10">
                @if($information->category)
                <span class="inline-block px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-bold uppercase tracking-wider mb-4">
                    {{ $information->category->name }}
                </span>
                @endif
                
                <h1 class="text-3xl md:text-4xl lg:text-5xl font-bold font-outfit text-gray-900 leading-tight mb-6">
                    {{ $information->name }}
                </h1>
                
                <div class="flex items-center gap-4 text-sm text-gray-500 border-b border-gray-100 pb-8">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        Dipublikasikan pada {{ $information->created_at->translatedFormat('d F Y') }}
                    </div>
                </div>
            </header>

            <!-- Featured Image -->
            <div class="w-full h-64 md:h-[400px] bg-gray-200 rounded-3xl overflow-hidden mb-12 shadow-sm">
                <img src="https://ui-avatars.com/api/?name={{ urlencode(substr($information->name, 0, 2)) }}&background=E8F5E9&color=2E7D32&size=800&font-size=0.3" alt="{{ $information->name }}" class="w-full h-full object-cover">
            </div>

            <!-- Article Content -->
            <article class="prose prose-lg prose-green max-w-none text-gray-700">
                {!! nl2br(e($information->description)) !!}
            </article>

            <!-- Attachments / URL -->
            @if($information->file || $information->url)
            <div class="mt-12 p-6 bg-gray-50 rounded-2xl border border-gray-100">
                <h3 class="font-bold text-lg mb-4 text-gray-900">Lampiran & Tautan Terkait</h3>
                <div class="flex flex-col gap-3">
                    @if($information->file)
                    <a href="{{ Storage::url($information->file) }}" target="_blank" class="flex items-center gap-3 p-4 bg-white rounded-xl border border-gray-200 hover:border-green-500 hover:shadow-md transition-all group">
                        <div class="w-10 h-10 bg-red-50 text-red-500 rounded-lg flex items-center justify-center group-hover:bg-red-100">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                        </div>
                        <div>
                            <p class="font-medium text-gray-900">Unduh Dokumen Lampiran</p>
                            <p class="text-xs text-gray-500">Klik untuk melihat file PDF/Dokumen</p>
                        </div>
                    </a>
                    @endif

                    @if($information->url)
                    <a href="{{ $information->url }}" target="_blank" rel="noopener noreferrer" class="flex items-center gap-3 p-4 bg-white rounded-xl border border-gray-200 hover:border-blue-500 hover:shadow-md transition-all group">
                        <div class="w-10 h-10 bg-blue-50 text-blue-500 rounded-lg flex items-center justify-center group-hover:bg-blue-100">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg>
                        </div>
                        <div>
                            <p class="font-medium text-gray-900">Kunjungi Tautan</p>
                            <p class="text-xs text-gray-500">{{ $information->url }}</p>
                        </div>
                    </a>
                    @endif
                </div>
            </div>
            @endif

            <!-- Share Button -->
            <div class="mt-10 pt-6 border-t border-gray-100 flex items-center gap-4">
                <span class="text-sm font-medium text-gray-500">Bagikan:</span>
                <button onclick="navigator.clipboard.writeText(window.location.href); alert('Tautan disalin!');" class="p-2 bg-gray-100 hover:bg-gray-200 rounded-full text-gray-600 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg>
                </button>
            </div>
        </div>
    </section>

    <!-- Related Information -->
    @if($relatedInformations->count() > 0)
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-6 max-w-7xl">
            <h3 class="text-2xl font-bold font-outfit mb-8 text-gray-900">Informasi Terkait Lainnya</h3>
            <div class="grid md:grid-cols-3 gap-8">
                @foreach($relatedInformations as $related)
                <article class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-md border border-gray-100 transition-all group flex flex-col">
                    <div class="h-40 bg-gray-200 overflow-hidden relative">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(substr($related->name, 0, 2)) }}&background=E8F5E9&color=2E7D32&size=400&font-size=0.3" alt="{{ $related->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </div>
                    <div class="p-5 flex-grow flex flex-col">
                        <h4 class="font-bold text-lg mb-2 text-gray-900 group-hover:text-green-600 transition-colors line-clamp-2">
                            <a href="{{ route('information.detail', $related->id) }}" class="focus:outline-none">
                                {{ $related->name }}
                            </a>
                        </h4>
                        <div class="mt-auto pt-4 flex items-center text-xs text-gray-500">
                            {{ $related->created_at->translatedFormat('d M Y') }}
                        </div>
                    </div>
                </article>
                @endforeach
            </div>
        </div>
    </section>
    @endif
@endsection
