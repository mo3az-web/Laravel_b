@include('layouts.navBar')

<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog Home</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap');
        body { font-family: 'Cairo', sans-serif; }
    </style>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen">

    <!-- TOP BAR -->


    <main class="max-w-7xl mx-auto px-6 py-10 grid grid-cols-1 lg:grid-cols-4 gap-10">

        <!-- USERS SIDEBAR -->

    
 <aside class=" bg-slate-900/40 rounded-2xl p-6 border border-white/10 h-fit shadow-xl">
  
    <h2 class="text-xl font-bold mb-5 text-teal-300">you may know</h2>

    <div class="space-y-4">
        @foreach($users as $user)
         <a href="{{ route('user.show', $user->id) }}">
            <div class="flex items-center gap-3 p-2 rounded-lg bg-white/5 hover:bg-white/10 transition cursor-pointer">
                <img src="https://via.placeholder.com/35" class="w-9 h-9 rounded-full" />
                <span class="font-medium">{{ $user->name }}</span>
                 
            </div>
               </a>
        @endforeach
    </div>

</aside>

    </main>

</body>
</html>