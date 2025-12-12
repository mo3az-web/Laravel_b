<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Personal Profile</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap');
        body { font-family: 'Cairo', sans-serif; }
    </style>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex items-center justify-center">

    <div class="max-w-lg w-full bg-slate-900/40 p-8 rounded-2xl border border-white/10 shadow-xl">
        <h1 class="text-3xl font-bold text-teal-300 mb-6 text-center">Personal Profile</h1>

        <div class="flex flex-col items-center space-y-4">
            <!-- Profile photo -->
            <img src="{{ $user->profile_photo ?? 'https://via.placeholder.com/100' }}" 
                 class="w-24 h-24 rounded-full border-2 border-teal-400" 
                 alt="Profile Photo">

            <!-- User info -->
            <div class="space-y-2 w-full">
                <p><strong>Name:</strong> {{ $user->name }}</p>
                <p><strong>Email:</strong> {{ $user->email }}</p>
                <p><strong>User ID:</strong> {{ $user->id }}</p>
                <p><strong>Created at:</strong> {{ $user->created_at->format('Y-m-d') }}</p>
            </div>
        </div>

        <!-- Edit profile button -->
        <div class="mt-6 text-center">
            <a href="{{ route('user.editProfile') }}" 
               class="px-6 py-2 bg-teal-400 text-slate-950 font-semibold rounded-lg hover:bg-teal-500 transition">
                Edit Profile
            </a>
        </div>
    </div>

</body>
</html>
