<x-app-layout>
    <section class="min-h-screen
                    bg-gradient-to-br from-fuchsia-600 via-pink-500 to-pink-300
                    pt-32 px-6">

        <div class="max-w-6xl mx-auto">

            <h1 class="text-4xl font-extrabold text-white mb-6">
                Selamat Datang, {{ auth()->user()->name }} 👋
            </h1>

            <p class="text-white/90 mb-10">
                Kelola pesanan, produk, dan akun Cokubi Anda di sini.
            </p>

            <div class="grid md:grid-cols-3 gap-6">

                <div class="bg-white/90 rounded-2xl p-6 shadow-xl">
                    <h3 class="font-bold text-lg mb-2">📦 Pesanan</h3>
                    <p class="text-gray-600 text-sm">Lihat & kelola pesanan pelanggan</p>
                </div>

                <div class="bg-white/90 rounded-2xl p-6 shadow-xl">
                    <h3 class="font-bold text-lg mb-2">🍰 Produk</h3>
                    <p class="text-gray-600 text-sm">Tambah & edit menu makanan</p>
                </div>

                <div class="bg-white/90 rounded-2xl p-6 shadow-xl">
                    <h3 class="font-bold text-lg mb-2">👤 Akun</h3>
                    <p class="text-gray-600 text-sm">Pengaturan profil & keamanan</p>
                </div>

            </div>

        </div>
    </section>
</x-app-layout>
