<div id="loginModal" class="fixed inset-0 bg-black/60 flex justify-center items-center hidden z-50">
    <div class="bg-white/95 dark:bg-gray-800 rounded-2xl w-96 shadow-2xl p-8 relative transform transition-all scale-95 hover:scale-100">
        <!-- Close button -->
        <button onclick="toggleModal()" class="absolute right-4 top-3 text-gray-400 hover:text-gray-700 dark:hover:text-gray-200 text-3xl leading-none">&times;</button>

        <!-- Header -->
        <h2 class="text-3xl font-bold text-center mb-6 text-gray-800 dark:text-white">
            Welcome Back 👋
        </h2>

        <!-- Social Login -->
        <div class="space-y-3 mb-6">
            <a href="#" class="w-full block border border-gray-300 dark:border-gray-600 rounded-lg py-2.5 text-center font-medium text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                Continue with Google
            </a>
            <a href="#" class="w-full block border border-gray-300 dark:border-gray-600 rounded-lg py-2.5 text-center font-medium text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                Continue with Facebook
            </a>
        </div>

        <!-- Divider -->
        <div class="flex items-center justify-center my-4">
            <div class="flex-1 h-px bg-gray-300 dark:bg-gray-600"></div>
            <span class="px-3 text-sm text-gray-500 dark:text-gray-400">or</span>
            <div class="flex-1 h-px bg-gray-300 dark:bg-gray-600"></div>
        </div>

        <!-- Form -->
        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf
            <input type="email" name="email" placeholder="Email address" required
                class="w-full p-3 border border-gray-300 dark:border-gray-700 rounded-lg bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-[#ff4b2b] focus:outline-none transition">

            <input type="password" name="password" placeholder="Password" required
                class="w-full p-3 border border-gray-300 dark:border-gray-700 rounded-lg bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-[#ff4b2b] focus:outline-none transition">

            <div class="flex items-center justify-between">
                <label class="flex items-center text-sm text-gray-700 dark:text-gray-400">
                    <input type="checkbox" name="remember" class="mr-2 rounded border-gray-300 dark:border-gray-600 text-[#ff416c] focus:ring-[#ff4b2b]">
                    Remember me
                </label>
                <a href="{{ route('password.request') }}" class="text-sm text-[#ff416c] hover:text-[#ff4b2b] transition font-medium">Forgot password?</a>
            </div>

            <button type="submit"
                class="w-full bg-gradient-to-r from-[#ff416c] to-[#ff4b2b] hover:opacity-90 text-white py-2.5 rounded-lg font-semibold shadow-lg transition-transform transform hover:-translate-y-0.5">
                Sign In
            </button>
        </form>

        <!-- Footer -->
        <p class="text-sm text-center mt-5 text-gray-700 dark:text-gray-300">
            Don’t have an account?
            <a href="{{ route('register') }}" class="text-[#ff416c] hover:text-[#ff4b2b] font-semibold transition">Sign Up</a>
        </p>
    </div>
</div>

<script>
function toggleModal() {
    document.getElementById('loginModal').classList.toggle('hidden');
}
</script>
