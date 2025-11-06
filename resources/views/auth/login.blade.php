<x-guest-layout>
    <div class="flex justify-center items-center min-h-screen bg-gray-100 dark:bg-gray-900">
        <div class="bg-white dark:bg-gray-800 shadow-lg rounded-2xl p-8 w-full max-w-md">
            <h2 class="text-2xl font-semibold text-center text-gray-800 dark:text-gray-100 mb-6">
                Sign In
            </h2>

            {{-- Social Login Buttons --}}
            {{--<div class="space-y-3 mb-6">
                <a href="{{ route('auth.google') }}"
                class="flex items-center justify-center gap-2 w-full py-2 border border-gray-300 rounded-lg hover:bg-gray-50 dark:border-gray-600 dark:hover:bg-gray-700">
                    <img src="https://www.svgrepo.com/show/355037/google.svg" class="h-5 w-5" alt="">
                    Continue with Google
                </a>
                <a href="{{ route('auth.facebook') }}"
                class="flex items-center justify-center gap-2 w-full py-2 border border-gray-300 rounded-lg hover:bg-gray-50 dark:border-gray-600 dark:hover:bg-gray-700">
                    <img src="https://www.svgrepo.com/show/452196/facebook-1.svg" class="h-5 w-5" alt="">
                    Continue with Facebook
                </a>
            </div>--}}

            <div class="relative mb-6">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-gray-300 dark:border-gray-600"></div>
                </div>
                <div class="relative flex justify-center text-xs uppercase">
                    <span class="px-2 bg-white dark:bg-gray-800 text-gray-500">or</span>
                </div>
            </div>

            {{-- Email / Password Form --}}
            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Email Address
                    </label>
                    <input type="email" name="email" required
                        class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 focus:ring focus:ring-blue-500 focus:outline-none" />
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Password
                    </label>
                    <input type="password" name="password" required
                        class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 focus:ring focus:ring-blue-500 focus:outline-none" />
                </div>

                <div class="flex justify-between items-center">
                    <label class="flex items-center">
                        <input type="checkbox" name="remember"
                            class="rounded border-gray-300 dark:border-gray-600 text-blue-600 focus:ring-blue-500">
                        <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">Remember me</span>
                    </label>

                    <a href="{{ route('password.request') }}"
                    class="text-sm text-blue-600 dark:text-blue-400 hover:underline">
                        Forgot Password?
                    </a>
                </div>

                <button type="submit"
                        class="w-full mt-4 bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-lg transition">
                    Sign In
                </button>
            </form>

            <p class="mt-4 text-center text-sm text-gray-600 dark:text-gray-400">
                Don't have an account?
                <a href="{{ route('register') }}" class="text-blue-600 dark:text-blue-400 hover:underline">
                    Sign Up
                </a>
            </p>
        </div>
    </div>
</x-guest-layout>
