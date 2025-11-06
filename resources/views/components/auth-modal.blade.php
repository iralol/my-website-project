<!-- resources/views/auth-modal.blade.php -->
<div id="authModal" class="fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center hidden z-50">
    <div class="bg-white dark:bg-gray-800 rounded-2xl w-96 shadow-xl p-6 relative">
        <button onclick="toggleModal()" class="absolute right-4 top-4 text-gray-400 hover:text-gray-600">&times;</button>

        <div class="text-center">
            <h2 class="text-2xl font-semibold mb-4">Create Account</h2>

            <form method="POST" action="{{ route('register') }}">
                @csrf
                <input type="text" name="name" placeholder="Full Name" required
                    class="w-full p-2 border rounded-md mb-3 dark:bg-gray-700 dark:text-white">
                <input type="email" name="email" placeholder="Email Address" required
                    class="w-full p-2 border rounded-md mb-3 dark:bg-gray-700 dark:text-white">
                <input type="password" name="password" placeholder="Password" required
                    class="w-full p-2 border rounded-md mb-3 dark:bg-gray-700 dark:text-white">
                <input type="password" name="password_confirmation" placeholder="Confirm Password" required
                    class="w-full p-2 border rounded-md mb-3 dark:bg-gray-700 dark:text-white">

                <button type="submit"
                        class="w-full bg-red-600 text-white py-2 rounded-md hover:bg-red-700">
                    Sign Up
                </button>
            </form>

            <p class="text-center text-sm mt-4">
                Already have an account? <a href="{{ route('login') }}" class="text-blue-500 hover:underline">Sign In</a>
            </p>
        </div>
    </div>
</div>