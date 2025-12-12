<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Profile</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex items-center justify-center">

    <div class="max-w-lg w-full bg-slate-900/40 p-8 rounded-2xl border border-white/10 shadow-xl">
        <h1 class="text-3xl font-bold text-teal-300 mb-6 text-center">Edit Profile</h1>

        @if(session('success'))
            <div class="bg-green-500 text-slate-950 p-3 rounded mb-4 text-center">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('user.updateProfile') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block mb-1 font-semibold">Name</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" 
                       class="w-full p-2 rounded bg-slate-800 border border-white/10 text-slate-100">
                @error('name') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block mb-1 font-semibold">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" 
                       class="w-full p-2 rounded bg-slate-800 border border-white/10 text-slate-100">
                @error('email') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            </div>

            <div class="text-center">
                <button type="submit" 
                        class="px-6 py-2 bg-teal-400 text-slate-950 font-semibold rounded-lg hover:bg-teal-500 transition">
                    Save Changes
                </button>
            </div>
        </form>
    </div>

</body>
</html>
