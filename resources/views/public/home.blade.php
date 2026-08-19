@extends('layouts.public')

@section('title', 'KATALIS - Login')

@section('content')
<div class="flex flex-col lg:flex-row items-center justify-between gap-12 lg:gap-20">
    
    <!-- Left Column (Branding & Logo) -->
    <div class="w-full lg:w-1/2 flex flex-col items-center text-center lg:text-left lg:items-start space-y-6">
        <!-- KATALIS Logo Container -->
        <div class="flex flex-col items-center lg:items-start gap-4">
            <div class="flex items-center gap-6">
                <!-- Large Logo image from public folder -->
                <img src="{{ asset('images/logo-katalis.png') }}" alt="Logo KATALIS" class="h-28 md:h-36 object-contain">
                <span class="text-4xl md:text-5xl font-black tracking-wider text-[#00aeef] font-outfit">KATALIS</span>
            </div>
            
            <div class="mt-4 max-w-md">
                <p class="text-lg md:text-xl text-gray-500 font-medium leading-relaxed font-outfit">
                    Kimia Agro Integrated Agricultural Laboratory Information Management System
                </p>
            </div>
        </div>
    </div>

    <!-- Right Column (Login Form) -->
    <div class="w-full lg:w-[450px] shrink-0 bg-white rounded-3xl p-8 shadow-xl border border-gray-100">
        <h2 class="text-gray-500 font-medium text-sm text-center mb-6">Silakan untuk masuk ke KATALIS</h2>

        <!-- Laravel Session Messages & Errors -->
        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 rounded-r-xl text-xs text-red-600 space-y-1">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="space-y-5">
            @csrf

            <!-- Email Input -->
            <div class="relative">
                <span class="absolute inset-y-0 left-4 flex items-center text-[#00aeef]">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path>
                        <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
                    </svg>
                </span>
                <input type="email" name="email" value="{{ old('email') }}" required placeholder="Email"
                    class="w-full pl-12 pr-4 py-3.5 bg-[#e9f1f5] border-0 rounded-2xl text-gray-700 placeholder-gray-400 focus:ring-2 focus:ring-[#00aeef] focus:bg-white transition-all text-sm font-medium">
            </div>

            <!-- Password Input -->
            <div class="relative">
                <span class="absolute inset-y-0 left-4 flex items-center text-[#00aeef]">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path>
                    </svg>
                </span>
                <input type="password" name="password" required placeholder="Kata Sandi"
                    class="w-full pl-12 pr-4 py-3.5 bg-[#e9f1f5] border-0 rounded-2xl text-gray-700 placeholder-gray-400 focus:ring-2 focus:ring-[#00aeef] focus:bg-white transition-all text-sm font-medium">
            </div>

            <!-- Forgot Password Link -->
            <div class="text-right">
                <a href="{{ route('filament.admin.auth.password-reset.request') }}" class="text-xs font-semibold text-[#00aeef] hover:underline">
                    Lupa Kata Sandi?
                </a>
            </div>

            <!-- Captcha Section -->
            <div class="space-y-4">
                <div class="flex items-center gap-3">
                    <!-- Captcha display container matching screenshot style -->
                    <div class="flex-grow bg-white border border-gray-200 rounded-2xl py-3.5 flex items-center justify-center font-bold tracking-[0.5em] text-2xl text-gray-700 font-mono shadow-xs select-none relative overflow-hidden">
                        <!-- Diagonal lines overlay to make it look like actual captcha -->
                        <div class="absolute inset-0 opacity-5 pointer-events-none bg-[radial-gradient(#000_1px,transparent_1px)] [background-size:16px_16px]"></div>
                        <span id="captcha-display">
                            @php
                                $captcha = session('captcha_code', '123456');
                                $split = str_split($captcha, 2);
                                echo implode(' ', $split);
                            @endphp
                        </span>
                    </div>

                    <!-- Refresh Button -->
                    <button type="button" onclick="refreshCaptcha()" class="p-3.5 bg-[#5b51d8] hover:bg-[#4b41c8] text-white rounded-2xl shadow-md transition-colors flex-shrink-0" title="Refresh Captcha">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 1121.21 7.89M9 11l3-3 3 3m-3-3v12"></path>
                        </svg>
                    </button>
                </div>

                <!-- Captcha Input -->
                <input type="text" name="captcha" required placeholder="Enter the code above here" autocomplete="off"
                    class="w-full px-4 py-3.5 bg-[#e9f1f5] border-0 rounded-2xl text-gray-700 placeholder-gray-400 focus:ring-2 focus:ring-[#00aeef] focus:bg-white transition-all text-sm font-medium text-center">
            </div>

            <!-- Submit Button -->
            <button type="submit" class="w-full py-4 bg-[#00aeef] hover:bg-[#009bd5] text-white font-bold rounded-full shadow-lg shadow-cyan-500/20 hover:shadow-cyan-500/30 transition-all text-center uppercase tracking-wider text-sm">
                MASUK
            </button>
        </form>

        <!-- Register Link -->
        <div class="mt-8 text-center text-xs font-semibold text-gray-500">
            Belum Punya Akun? <a href="{{ route('filament.admin.auth.register') }}" class="text-[#00aeef] hover:underline">Daftar disini</a>
        </div>
    </div>

</div>

<!-- AJAX Captcha Refresh Script -->
<script>
    function refreshCaptcha() {
        fetch('{{ route('captcha.refresh') }}')
            .then(response => response.json())
            .then(data => {
                // Split the code every 2 characters with spaces to match layout
                const formatted = data.captcha.match(/.{1,2}/g).join(' ');
                document.getElementById('captcha-display').innerText = formatted;
            })
            .catch(error => console.error('Error refreshing captcha:', error));
    }
</script>
@endsection
