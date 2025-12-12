<!doctype html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
      @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
      body { font-family: 'Inter', sans-serif; }
    </style>
  </head>
  <body class="min-h-screen bg-gradient-to-b from-gray-900 via-gray-800 to-black text-gray-100 flex items-center justify-center py-12 px-6">

    <div class="w-full max-w-md bg-white/5 backdrop-blur-lg rounded-2xl shadow-2xl p-10">
      <h1 class="text-3xl font-bold text-center mb-8">Welcome Back</h1>

     <form method="POST" action="{{ route('handelSignin') }}" class="space-y-6">
        @csrf
        <!-- Email -->
        <div>
          <label for="email" class="block mb-2 font-medium">Email</label>
          <input
            id="email"
            name="email"
            type="email"
            required
            class="w-full px-4 py-3 rounded-xl bg-gray-900/60 border border-gray-700 focus:border-teal-400 focus:ring-1 focus:ring-teal-400 transition outline-none"
            placeholder="Enter your email"
          />
        </div>

        <!-- Password -->
        <div>
          <label for="password" class="block mb-2 font-medium">Password</label>
          <input
            id="password"
            name="password"
            type="password"
            required
            class="w-full px-4 py-3 rounded-xl bg-gray-900/60 border border-gray-700 focus:border-teal-400 focus:ring-1 focus:ring-teal-400 transition outline-none"
            placeholder="Enter your password"
          />
        </div>

        <!-- Remember -->
        <div class="flex items-center justify-between text-sm">
          <label class="flex items-center gap-2">
            <input type="checkbox" name="remember" class="w-4 h-4 rounded bg-gray-800 border-gray-600" />
            <span>Remember me</span>
          </label>

          <a href="/login" class="text-teal-400 hover:underline">Forgot password?</a>
        </div>

        <!-- Submit -->
        <button
          type="submit"
          class="w-full py-3 rounded-xl bg-gradient-to-r from-teal-400 to-green-500 text-black font-semibold shadow-lg transform transition hover:scale-[1.02] active:scale-95"
        >
          Login
        </button>
      </form>

      <p class="text-center text-gray-400 mt-6 text-sm">
        Don't have an account?
        <a href="{{ route('register') }}"  class="text-teal-400 hover:underline">Create one</a>
      </p>
    </div>

  </body>
</html>