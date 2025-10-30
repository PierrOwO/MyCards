<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Card System</title>

    @vite(['resources/sass/app.scss','resources/sass/app.js', 'resources/js/cardApp.js'])
</head>
<body class="bg-gray-100 font-sans">

    <nav class="bg-white shadow p-4 flex justify-between">
        <div>
            <a href="{{ url('/cards') }}" class="font-bold text-lg">Cards</a>
            <a href="{{ url('/history') }}" class="ml-4">History</a>
        </div>
        <div>
            <span>{{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit" class="ml-4 text-red-500">Logout</button>
            </form>
        </div>
    </nav>

    <main class="p-6">
        @yield('content')
    </main>

</body>
</html>
