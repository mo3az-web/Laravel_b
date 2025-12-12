  @include('layouts.AdminNavbar')

<!doctype html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Users Control</title>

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

      <!-- Page header -->
      <div class="bg-white/5 backdrop-blur-md rounded-2xl shadow-2xl p-8 mb-8 text-center">
        <h2 class="text-3xl font-extrabold mb-2">Users Control</h2>
        <p class="text-slate-300">Manage all registered users in the system.</p>
      </div>

      <!-- Users Table -->
      <div class="bg-white/5 backdrop-blur-md rounded-2xl shadow-2xl p-6 overflow-x-auto">
        <h3 class="text-2xl font-bold mb-4">All Users</h3>

        <table class="min-w-full text-left">
          <thead>
            <tr class="border-b border-white/20">
              <th class="px-4 py-2">ID</th>
              <th class="px-4 py-2">Name</th>
              <th class="px-4 py-2">Email</th>
              <th class="px-4 py-2">Role</th>
                <th class="px-4 py-2">last login</th>
              <th class="px-4 py-2">Actions</th>
            </tr>
          </thead>

          <tbody>
            @foreach ($users as $user)
              <tr class="border-b border-white/10 hover:bg-white/10 transition">
                <td class="px-4 py-2">{{ $user->id }}</td>
                <td class="px-4 py-2">{{ $user->name }}</td>
                <td class="px-4 py-2">{{ $user->email }}</td>
                <td class="px-4 py-2">{{ $user->role }}</td>
                <td class="px-4 py-2">{{ $user->last_login }}</td>


                <td class="px-4 py-2 flex gap-2">
        <a href="{{ route('admin.users.edit', $user->id) }}"
   class="px-3 py-1 bg-blue-500 rounded-lg hover:bg-blue-600 transition text-white text-sm">
   Edit
</a>

         <form action="{{ route('admin.users.destroy', $user->id) }}" 
      method="POST"
      onsubmit="return confirm('Are you sure to delete this user?')">
    @csrf
    @method('DELETE')
    <button class="px-3 py-1 bg-red-500 rounded-lg hover:bg-red-600 transition text-white text-sm">
      Delete
    </button>
</form>

                </td>
              </tr>
            @endforeach
          </tbody>
        </table>

      </div>
    </main>

  </body>
</html>
