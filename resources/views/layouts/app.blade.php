<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Aplikasi RBAC</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800">
    <nav class="bg-white shadow p-4 flex justify-between">
        <div>
            <a href="/dashboard" class="font-bold">Dashboard</a>
        </div>
        <div class="flex items-center gap-2">
            @auth
            <form method="POST" action="{{ route('switch.role') }}">
                @csrf
                <select name="role" onchange="this.form.submit()" class="rounded border p-1">
                    @foreach(auth()->user()->getRoleNames() as $role)
                        <option value="{{ $role }}" {{ session('active_role') == $role ? 'selected' : '' }}>
                            {{ ucfirst($role) }}
                        </option>
                    @endforeach
                </select>
            </form>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="text-red-500">Logout</button>
            </form>
            @endauth
        </div>
    </nav>
    <main class="p-4">
        @yield('content')
        //coba-coba
        @yield('scripts')
    </main>
</body>
</html>
