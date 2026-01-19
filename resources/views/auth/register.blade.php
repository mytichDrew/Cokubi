<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center
                bg-gradient-to-br from-fuchsia-600 via-pink-500 to-pink-300">

        <div class="w-[400px]
                    bg-white/90 backdrop-blur-md
                    rounded-2xl shadow-2xl
                    px-8 py-10">

            <!-- LOGO -->
            <div class="flex justify-center mb-6">
                <img src="{{ asset('images/cokubi.png') }}"
                     alt="COKUBI Logo"
                     class="w-24">
            </div>

            <!-- TITLE -->
            <h2 class="text-center text-2xl font-bold text-gray-800 mb-6">
                Register
            </h2>

            <!-- 🔔 ERROR NOTIF (PINDAH KE SINI) -->
            @if ($errors->any())
                <div class="mb-4 p-3 rounded-lg bg-red-100 text-red-700 text-sm">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- 🔔 SUCCESS NOTIF -->
            @if (session('status'))
                <div class="mb-4 p-3 rounded-lg bg-green-100 text-green-700 text-sm">
                    {{ session('status') }}
                </div>
            @endif

            <!-- FORM -->
            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="text-sm text-gray-600">Name</label>
                    <input type="text" name="name" required
                        class="w-full mt-1 px-4 py-2.5
                               rounded-lg border border-gray-300
                               focus:outline-none focus:ring-2 focus:ring-pink-400">
                </div>

                <div>
                    <label class="text-sm text-gray-600">Email</label>
                    <input type="email" name="email" required
                        class="w-full mt-1 px-4 py-2.5
                               rounded-lg border border-gray-300
                               focus:outline-none focus:ring-2 focus:ring-pink-400">
                </div>

                <div>
                    <label class="text-sm text-gray-600">Password</label>
                    <input type="password" name="password" required
                        class="w-full mt-1 px-4 py-2.5
                               rounded-lg border border-gray-300
                               focus:outline-none focus:ring-2 focus:ring-pink-400">
                </div>

                <div>
                    <label class="text-sm text-gray-600">Confirm Password</label>
                    <input type="password" name="password_confirmation" required
                        class="w-full mt-1 px-4 py-2.5
                               rounded-lg border border-gray-300
                               focus:outline-none focus:ring-2 focus:ring-pink-400">
                </div>

                <button type="submit"
                    class="w-full mt-4 py-2.5
                           rounded-lg
                           bg-gradient-to-r from-purple-600 to-pink-500
                           text-white font-semibold
                           shadow-md hover:opacity-90 transition">
                    Register
                </button>
            </form>

            <div class="text-center text-sm text-gray-600 mt-6">
                <span>Already have an account?</span>
                <a href="{{ route('login') }}" class="font-semibold hover:underline">
                    Login
                </a>
            </div>

        </div>
    </div>
</x-guest-layout>
