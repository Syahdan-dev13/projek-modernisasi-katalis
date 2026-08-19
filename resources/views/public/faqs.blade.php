@extends('layouts.public')

@section('title', 'FAQ (Tanya Jawab) - Dinas Tanaman Pangan dan Hortikultura Jabar')

@section('content')
    <!-- Header -->
    <section class="bg-green-900 py-20 relative overflow-hidden text-center text-white">
        <div class="absolute inset-0 opacity-20">
            <div class="absolute -top-24 -left-24 w-96 h-96 bg-green-500 rounded-full mix-blend-multiply filter blur-3xl opacity-70"></div>
            <div class="absolute top-12 -right-12 w-96 h-96 bg-yellow-400 rounded-full mix-blend-multiply filter blur-3xl opacity-70"></div>
        </div>
        <div class="container mx-auto px-6 max-w-3xl relative z-10">
            <span class="inline-block px-4 py-1.5 rounded-full bg-white/10 border border-white/20 text-sm font-semibold mb-6">Pusat Bantuan</span>
            <h1 class="text-4xl md:text-5xl font-bold font-outfit mb-4">Pertanyaan yang Sering Diajukan</h1>
            <p class="text-green-100 text-lg">Temukan jawaban atas pertanyaan umum terkait layanan kami.</p>
        </div>
    </section>

    <!-- FAQ Content -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-6 max-w-3xl">
            
            @if($faqs->count() > 0)
            <div class="space-y-4" x-data="{ activeAccordion: null }">
                @foreach($faqs as $index => $faq)
                <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden transition-all duration-200 shadow-sm hover:shadow-md" 
                     :class="{ 'ring-2 ring-green-500 border-transparent': activeAccordion === {{ $index }} }">
                    <button @click="activeAccordion = activeAccordion === {{ $index }} ? null : {{ $index }}" 
                            class="w-full px-6 py-5 text-left flex justify-between items-center focus:outline-none bg-white z-10 relative">
                        <span class="font-semibold text-lg text-gray-900 pr-8 font-outfit" :class="{ 'text-green-700': activeAccordion === {{ $index }} }">
                            {{ $faq->question }}
                        </span>
                        <span class="text-green-500 flex-shrink-0 transition-transform duration-300" :class="{ 'rotate-180': activeAccordion === {{ $index }} }">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </span>
                    </button>
                    <div x-show="activeAccordion === {{ $index }}" 
                         x-collapse 
                         class="bg-gray-50/50"
                         style="display: none;">
                        <div class="px-6 pb-6 pt-2 text-gray-600 prose prose-green max-w-none text-sm md:text-base leading-relaxed">
                            {!! nl2br(e($faq->answer)) !!}
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-20 bg-white rounded-3xl border border-gray-100">
                <div class="w-16 h-16 bg-green-50 text-green-500 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2 font-outfit">Belum Ada FAQ</h3>
                <p class="text-gray-500">Daftar pertanyaan dan jawaban belum tersedia.</p>
            </div>
            @endif

            <!-- Contact Box -->
            <div class="mt-16 bg-gradient-to-br from-green-600 to-green-800 rounded-3xl p-8 md:p-10 text-center text-white shadow-xl relative overflow-hidden">
                <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')] opacity-10 mix-blend-overlay"></div>
                <div class="relative z-10">
                    <h3 class="text-2xl font-bold font-outfit mb-4">Masih Punya Pertanyaan?</h3>
                    <p class="text-green-100 mb-8 max-w-lg mx-auto">Jika Anda tidak menemukan jawaban dari pertanyaan Anda di atas, jangan ragu untuk menghubungi tim layanan kami.</p>
                    <a href="mailto:info@pertanian.jabarprov.go.id" class="inline-flex items-center gap-2 px-8 py-3 bg-white text-green-800 font-bold rounded-xl shadow-lg hover:bg-gray-100 transition-all hover:scale-105">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        Hubungi Kami
                    </a>
                </div>
            </div>

        </div>
    </section>
@endsection
