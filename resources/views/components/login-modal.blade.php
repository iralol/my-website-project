<div id="loginModal" class="fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center hidden">
<div class="bg-white dark:bg-gray-800 rounded-2xl w-96 shadow-xl p-6 relative">
    <button onclick="toggleModal()" class="absolute right-4 top-4 text-gray-400 hover:text-gray-600">&times;</button>

    <h2 class="text-2xl font-semibold text-center mb-4 text-gray-800 dark:text-white">Sign In</h2>

    <div class="space-y-3">
    <a href="#" class="w-full block border border-gray-300 rounded-md py-2 text-center font-medium hover:bg-gray-100 dark:hover:bg-gray-700">
        Continue with Google
    </a>
    <a href="#" class="w-full block border border-gray-300 rounded-md py-2 text-center font-medium hover:bg-gray-100 dark:hover:bg-gray-700">
        Continue with Facebook
    </a>
    </div>

    <div class="my-4 flex items-center">
    <div class="flex-1 h-px bg-gray-300"></div>
    <span class="px-3 text-sm text-gray-500">or</span>
    <div class="flex-1 h-px bg-gray-300"></div>
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
    @csrf
    <input type="email" name="email" placeholder="Email address" class="w-full p-2 border rounded-md dark:bg-gray-700 dark:text-white" required>
    <input type="password" name="password" placeholder="Password" class="w-full p-2 border rounded-md dark:bg-gray-700 dark:text-white" required>
    <div class="flex items-center justify-between">
        <label class="flex items-center text-sm">
        <input type="checkbox" name="remember" class="mr-1"> Remember me
        </label>
        <a href="{{ route('password.request') }}" class="text-sm text-blue-500 hover:underline">Forgot password?</a>
    </div>
    <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white py-2 rounded-md">Sign In</button>
    </form>

    <p class="text-sm text-center mt-4 text-gray-600 dark:text-gray-300">
    Don’t have an account?
    <a href="{{ route('register') }}" class="text-blue-500 hover:underline">Sign Up</a>
    </p>
</div>
</div>

<script>
function toggleModal() {
document.getElementById('loginModal').classList.toggle('hidden');
}
</script>
