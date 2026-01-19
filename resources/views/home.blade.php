<x-guest-layout>
    {{-- Navbar --}}
    @include('partials.navbar')

    {{-- Hero --}}
    <section class="min-h-screen flex items-center
                bg-gradient-to-br from-fuchsia-600 via-pink-500 to-pink-300">

    <div class="max-w-6xl mx-auto px-6 grid md:grid-cols-2 gap-12 items-center">

        <!-- TEXT -->
        <div class="text-white">
            <h1 class="text-5xl font-extrabold leading-tight">
                Makanan Manis<br>
                <span class="text-pink-200">
                    Langsung ke Rumah Anda
                </span>
            </h1>

            <p class="mt-6 text-lg text-pink-100 max-w-md">
                Nikmati dessert premium dengan bahan pilihan,
                dibuat fresh dan dikirim langsung ke rumah Anda.
            </p>

            <div class="flex gap-4 mt-8">
    <a href="/menu"
       class="px-6 py-3 rounded-full bg-white text-pink-600 font-semibold shadow">
        Lihat Menu
    </a>

    <a href="https://wa.me/6288809563418"
       target="_blank"
       class="px-6 py-3 rounded-full bg-pink-600 text-white font-semibold shadow">
        Pesan via WhatsApp
    </a>
</div>

        </div>

        <!-- IMAGE -->
        <div class="flex justify-center">
            <img src="{{ asset('images/cokubi3.jpeg') }}"
                 class="w-[380px] rounded-3xl shadow-2xl
                        rotate-1 hover:rotate-0 transition duration-300">
        </div>

    </div>
</section>

</x-guest-layout>
