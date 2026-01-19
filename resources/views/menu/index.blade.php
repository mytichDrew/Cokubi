@extends('layouts.app')

@section('content')

<section class="pt-32 pb-20 bg-gradient-to-br from-fuchsia-600 via-pink-500 to-pink-300">
    <div class="max-w-6xl mx-auto px-6">

        <!-- TITLE -->
        <div class="text-center mb-14 text-white">
            <h1 class="text-4xl font-extrabold mb-4">Menu Cokubi 🍫</h1>
            <p class="text-white/90">
                Pilihan dessert manis favorit, dibuat fresh setiap hari
            </p>
        </div>

        <!-- GRID MENU -->
        <div class="grid gap-8 sm:grid-cols-2 md:grid-cols-3">

            @foreach ($menus as $menu)
                <div class="bg-white rounded-3xl shadow-xl overflow-hidden
                            hover:scale-[1.02] transition">

                    <!-- IMAGE -->
                    <img src="{{ asset('images/menu/' . $menu['gambar']) }}"
                         alt="{{ $menu['nama'] }}"
                         class="w-full h-48 object-cover">

                    <!-- CONTENT -->
                    <div class="p-6">
                        <h3 class="text-lg font-bold text-gray-800">
                            {{ $menu['nama'] }}
                        </h3>

                        <p class="mt-2 text-pink-600 font-semibold">
                            Rp {{ number_format($menu['harga'], 0, ',', '.') }}
                        </p>

                        <button
                            class="mt-4 w-full py-2.5 rounded-xl
                                   bg-gradient-to-r from-pink-500 to-fuchsia-500
                                   text-white font-semibold
                                   hover:opacity-90 transition">
                            Pesan Sekarang
                        </button>
                    </div>
                </div>
            @endforeach

        </div>

    </div>
</section>

@endsection
