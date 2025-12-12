er<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit User Profile</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-slate-900 text-white flex items-center justify-center">

<div class="w-full max-w-xl bg-white/5 p-8 rounded-2xl shadow-xl">

    <h2 class="text-2xl font-bold mb-6 text-center">Edit User Profile</h2>

    <form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="space-y-5">
        @csrf
        @method('PUT')

        <!-- Name -->
        <div>
            <label class="block mb-1 text-sm">Name</label>
            <input type="text" name="name"
                   value="{{ old('name', $user->name) }}"
                   class="w-full px-4 py-2 rounded-lg bg-slate-800 border border-white/10 focus:outline-none">
        </div>

        <!-- Email -->
        <div>
            <label class="block mb-1 text-sm">Email</label>
            <input type="email" name="email"
                   value="{{ old('email', $user->email) }}"
                   class="w-full px-4 py-2 rounded-lg bg-slate-800 border border-white/10 focus:outline-none">
        </div>

        <!-- Role -->
        <div>
            <label class="block mb-1 text-sm">Role</label>
            <select name="role"
                    class="w-full px-4 py-2 rounded-lg bg-slate-800 border border-white/10">
                <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>User</option>
                <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
            </select>
        </div>

        <!-- Buttons -->
        <div class="flex gap-4 pt-4">
            <button type="submit"
                    class="flex-1 bg-teal-500 hover:bg-teal-600 transition rounded-lg py-2 font-semibold">
                Save Changes
            </button>

            <a href="{{ route('admin.usersControl') }}"
               class="flex-1 text-center bg-gray-600 hover:bg-gray-700 transition rounded-lg py-2">
                Cancel
            </a>
        </div>
    </form>

</div>

</body>
</html>
