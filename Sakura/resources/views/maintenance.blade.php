<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sedang Dalam Perbaikan - Sakura</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
</head>
<body class="bg-cream font-sans text-textdark min-h-screen flex items-center justify-center p-6">

    <div class="max-w-md w-full bg-white rounded-3xl p-8 lg:p-10 shadow-[0_20px_50px_-12px_rgba(0,0,0,0.1)] border border-gray-100 text-center relative overflow-hidden">
        
        <!-- Dekorasi Latar -->
        <div class="absolute -top-10 -right-10 w-32 h-32 bg-peach rounded-full opacity-50 blur-2xl"></div>
        <div class="absolute -bottom-10 -left-10 w-32 h-32 bg-peach rounded-full opacity-50 blur-2xl"></div>

        <div class="relative z-10">
            <!-- Logo -->
            <div class="flex justify-center mb-6">
                <div class="w-16 h-16 overflow-hidden rounded-xl flex items-center justify-center bg-[#FDF8F0] shadow-sm">
                    <img src="{{ asset('images/logos/logo-sakura.jpeg') }}" alt="Logo Sakura" class="w-[150%] h-[150%] object-cover object-top">
                </div>
            </div>

            <!-- Ikon Gear Animasi -->
            <div class="w-20 h-20 bg-peach rounded-full flex items-center justify-center mx-auto mb-6 animate-spin-slow">
                <svg class="w-10 h-10 text-brown" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>

            <h1 class="font-serif text-2xl text-darkbrown mb-3">Sedang Berbenah</h1>
            
            <p class="text-sm text-muted leading-relaxed mb-6">
                {{ $reason }}
            </p>

            @if($estimated_end)
                <div class="bg-cream rounded-xl p-3 mb-6 inline-block">
                    <p class="text-[10px] text-muted uppercase tracking-widest mb-1">Estimasi Selesai</p>
                    <p class="text-sm font-semibold text-darkbrown">{{ $estimated_end->format('d F Y, H:i') }} WIB</p>
                </div>
            @endif

            <div class="pt-6 border-t border-gray-100 flex justify-center">
                <!-- Form Logout agar user bisa keluar saat maintenance -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-xs text-brown hover:underline">Keluar dari Akun</button>
                </form>
            </div>
        </div>
    </div>

</body>
</html>