  @include('layouts.AdminNavbar')


<!doctype html>



<html lang="en" dir="ltr">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Admin Dashboard</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <style>
      @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap');
      body { font-family: 'Cairo', system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial; }
    </style>
  </head>
  <body class="min-h-screen bg-gradient-to-b from-slate-800 via-slate-900 to-black text-slate-100">
    
    <!-- Navbar -->

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto p-6">
      <!-- Welcome Card -->
      <div class="bg-white/5 backdrop-blur-md rounded-2xl shadow-2xl p-8 mb-8 text-center">
        <h2 class="text-3xl font-extrabold mb-2">Welcome, Admin!</h2>
      </div>
