<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $title ?? 'My App' }}</title>
   
</head>
<body class="font-sans antialiased bg-gray-50 text-gray-800">
    <header>
        <h1>{{ $title ?? 'Produktu saraksts' }}</h1>
        <hr>
    </header>

    {{-- Navbar --}}
    @include('components.navigation')

        {{-- Veiksmīga paziņojuma parādīšana --}}
    @if (session('success'))
        <div style="background-color:#d4edda; color:#155724; padding:10px; margin-bottom:10px; border-radius:5px;">
            {{ session('success') }}
        </div>
    @endif

    <main class="p-4">
        {{ $slot }}
    </main>



    <footer class="mt-4 border-t pt-2 text-sm text-gray-600">
        &copy; {{ date('Y') }} My App
    </footer>
</body>
</html>
