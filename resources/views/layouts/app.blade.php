<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Todo App')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    <nav class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-2xl mx-auto px-4 py-3">
            <span class="text-lg font-bold text-blue-600">TodoApp</span>
        </div>
    </nav>

    <div class="max-w-2xl mx-auto px-4 py-8">
        @if(session('success'))
            <div class="mb-4 bg-green-100 border border-green-300 text-green-700 rounded-lg px-4 py-3 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </div>
</body>
</html>
