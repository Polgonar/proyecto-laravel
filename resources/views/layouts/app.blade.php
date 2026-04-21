<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>RPG Inventory</title>
</head>
<body>
    <nav>
        @auth
            <span>Welcome, {{ auth()->user()->name }}</span>

            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit">Logout</button>
            </form>
        @endauth
    </nav>

    {{-- Mensajes flash --}}
    @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    @if(session('error'))
        <p style="color:red">{{ session('error') }}</p>
    @endif

    <hr>

    @yield('content')
    
</body>
</html>