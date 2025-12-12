<!DOCTYPE html>
<html>
<head>
    <title>User Profile</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 text-slate-100 p-10">

    <div class="max-w-xl mx-auto bg-slate-900/40 p-8 rounded-2xl border border-white/10">
        <h1 class="text-3xl font-bold text-teal-300 mb-4">{{ $user->name }}</h1>

        <p class="text-slate-300 mb-2">Email: {{ $user->email }}</p>
        <p class="text-slate-300">User ID: {{ $user->id }}</p>
    </div>

</body>
</html>
