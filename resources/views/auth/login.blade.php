<x-guest-layout>
    <div class="mb-4 text-center">
        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="mx-auto w-20 h-20">
        <h1 class="text-2xl font-bold mt-2">Selamat Datang di {{ config('app.name') }}</h1>
        <p class="text-gray-600">Silakan login untuk melanjutkan</p>
    </div>

    <!-- Form Login -->
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <!-- isi default Breeze -->
    </form>
</x-guest-layout>
