<x-layouts.app title="Login">

    <div class="min-h-[70vh] flex items-center justify-center">

        <div class="w-full max-w-md bg-white rounded-xl shadow-sm border border-gray-200 p-6 sm:p-8">

            <h1 class="text-2xl font-bold text-gray-800 text-center mb-2">
                Welcome Back
            </h1>

            <p class="text-gray-500 text-center mb-6">
                Login to your Training Institute account
            </p>

            @if ($errors->any())
                <div class="mb-4 p-4 rounded-lg border border-red-200 bg-red-50 text-red-700">
                    @foreach ($errors->all() as $error)
                        <p class="text-sm">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                        Email Address
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        class="w-full border border-gray-300 rounded-md px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none"
                        placeholder="Enter your email"
                    >
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
                        Password
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        class="w-full border border-gray-300 rounded-md px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none"
                        placeholder="Enter your password"
                    >
                </div>

                <button
                    type="submit"
                    class="w-full bg-blue-600 text-white py-2 rounded-md hover:bg-blue-700 transition cursor-pointer font-medium"
                >
                    Login
                </button>

            </form>

            <p class="text-sm text-gray-600 text-center mt-6">
                Don't have an account?
                <a href="{{ route('register') }}" class="text-blue-600 font-medium hover:underline">
                    Register here
                </a>
            </p>

        </div>

    </div>

</x-layouts.app>