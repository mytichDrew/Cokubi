@extends('layouts.app')

@section('content')

<section class="pt-32 pb-24 bg-gradient-to-br from-fuchsia-600 via-pink-500 to-pink-300">
    <div class="max-w-6xl mx-auto px-6">

        <!-- TITLE -->
        <div class="text-center text-white mb-16">
            <h1 class="text-4xl font-extrabold mb-4">Hubungi Cokubi 💌</h1>
            <p class="text-white/90 max-w-xl mx-auto">
                Ada pertanyaan, pesanan khusus, atau ingin kerja sama?
                Jangan ragu untuk hubungi kami.
            </p>
        </div>

        <!-- CONTENT -->
        <div class="grid gap-10 md:grid-cols-2">

            <!-- INFO -->
            <div class="bg-white/90 backdrop-blur-xl rounded-3xl shadow-xl p-8">
                <h2 class="text-xl font-bold text-gray-800 mb-6">
                    Informasi Kontak
                </h2>

                <div class="space-y-4 text-gray-700">
                    <div class="flex items-center gap-4">
                        <span class="text-pink-500 text-xl">📍</span>
                        <span>Bandung, Sukamenak</span>
                    </div>

                    <div class="flex items-center gap-4">
                        <span class="text-pink-500 text-xl">📞</span>
                        <span>+62 888-0956-3418</span>
                    </div>

                    <div class="flex items-center gap-4">
                        <span class="text-pink-500 text-xl">📧</span>
                        <span>cokubi@gmail.com</span>
                    </div>

                    <div class="flex items-center gap-4">
                        <span class="text-pink-500 text-xl">🕒</span>
                        <span>Setiap hari • 10.00 – 21.00</span>
                    </div>
                </div>

                <!-- SOSMED -->
                <div class="mt-8 flex gap-4">
                    <a href="https://www.instagram.com/imamrizqi_9/"
                       class="px-5 py-2 rounded-full
                              bg-pink-100 text-pink-600
                              text-sm font-semibold">
                        Instagram
                    </a>
                    <a href="https://wa.me/6288809563418"
                       class="px-5 py-2 rounded-full
                              bg-pink-100 text-pink-600
                              text-sm font-semibold">
                        WhatsApp
                    </a>
                </div>
            </div>

            <!-- FORM -->
            <div class="bg-white rounded-3xl shadow-xl p-8">
                <h2 class="text-xl font-bold text-gray-800 mb-6">
                    Kirim Pesan
                </h2>

                <form class="space-y-4">
                    <div>
                        <label class="text-sm text-gray-600">Nama</label>
                        <input type="text"
                               class="w-full mt-1 px-4 py-2.5
                                      rounded-xl border border-gray-300
                                      focus:ring-2 focus:ring-pink-400 focus:outline-none">
                    </div>

                    <div>
                        <label class="text-sm text-gray-600">Email</label>
                        <input type="email"
                               class="w-full mt-1 px-4 py-2.5
                                      rounded-xl border border-gray-300
                                      focus:ring-2 focus:ring-pink-400 focus:outline-none">
                    </div>

                    <div>
                        <label class="text-sm text-gray-600">Pesan</label>
                        <textarea rows="4"
                                  class="w-full mt-1 px-4 py-2.5
                                         rounded-xl border border-gray-300
                                         focus:ring-2 focus:ring-pink-400 focus:outline-none"></textarea>
                    </div>

                    <button
                        type="submit"
                        class="w-full mt-4 py-3 rounded-xl
                               bg-gradient-to-r from-pink-500 to-fuchsia-500
                               text-white font-semibold
                               shadow-lg hover:opacity-90 transition">
                        Kirim Pesan
                    </button>
                </form>
            </div>

        </div>
    </div>
</section>

@endsection
