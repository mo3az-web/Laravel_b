<!doctype html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>مرحباً بك</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <style>

      @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap');
      body { font-family: 'Cairo', system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial; }
    </style>
  </head>
  <body class="min-h-screen bg-gradient-to-b from-slate-800 via-slate-900 to-black text-slate-100">
    <main class="flex items-center justify-center py-16 px-6">
      <div class="max-w-3xl w-full bg-white/5 backdrop-blur-md rounded-2xl shadow-2xl p-10 lg:p-16">
        <div class="flex flex-col items-center text-center gap-6">
          <div class="w-24 h-24 rounded-full bg-gradient-to-br from-green-400 to-teal-500 flex items-center justify-center shadow-lg">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 11c0 2.21-1.79 4-4 4s-4-1.79-4-4 1.79-4 4-4 4 1.79 4 4zM20 7v6a2 2 0 01-2 2h-1" />
            </svg>
          </div>

          <h1 class="text-3xl lg:text-4xl font-extrabold">welcome to my blog!</h1>

          <p class="max-w-xl text-slate-300">press the button bellow to procced to sign in to blog<p>

          <div class="flex gap-3 items-center">
            <a href="/login" class="inline-flex items-center gap-3 px-6 py-3 rounded-full bg-gradient-to-r from-teal-400 to-green-500 text-slate-900 font-semibold shadow-lg transform transition hover:scale-[1.02] active:scale-95">

              <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M3 10a1 1 0 011-1h8a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd" />
              </svg>
              <span>sign in</span>
            </a>
          </div>
        </div>
      </div>
    </main>

  </body>
</html>
