<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center
                bg-gradient-to-br from-fuchsia-600 via-pink-500 to-pink-300">

        <!-- CARD -->
        <div class="w-[380px]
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
            <h2 class="text-center text-2xl font-bold text-gray-800 mb-2">
                Forgot Password
            </h2>

             <!-- 🔔 NOTIF ERROR -->
            @if ($errors->any())
                <div class="mb-4 rounded-lg bg-red-100 px-4 py-3 text-sm text-red-700">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- 🔔 NOTIF SUCCESS -->
            @if (session('status'))
                <div class="mb-4 rounded-lg bg-green-100 px-4 py-3 text-sm text-green-700">
                    {{ session('status') }}
                </div>
            @endif

            <p class="text-center text-sm text-gray-600 mb-6">
                Enter your email and we’ll send you a reset link
            </p>

            <!-- FORM -->
            <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="text-sm text-gray-600">Email</label>
                    <input type="email" name="email" required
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
                    Send Reset Link
                </button>
            </form>

            <!-- LINK -->
            <div class="text-center text-sm text-gray-600 mt-6">
                <a href="{{ route('login') }}" class="hover:underline">
                    Back to login
                </a>
            </div>

        </div>
    </div>
</x-guest-layout>
