<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <script src="https://cdn.tailwindcss.com"></script>
  <title>{{ config('app.name', 'Zein UI') }}</title>
  <link rel="preconnect" href="https://fonts.bunny.net">
  <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
  <script src="https://cdn.tailwindcss.com"></script>

  @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
      @vite(['resources/css/app.css', 'resources/js/app.js'])
  @endif
</head>
<body class="bg-gray-50 text-gray-900">

  {{-- ===== Navbar ===== --}}
  <header class="bg-gradient-to-r from-white to-gray-50/90 backdrop-blur-md shadow-md fixed top-0 left-0 w-full z-10 border-b border-gray-200">
  <div class="container mx-auto px-6 py-4 flex items-center justify-between">
    <!-- Logo -->
    <a href="/">
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 bg-indigo-600 rounded-md flex items-center justify-center text-white font-bold shadow">
          D
        </div>
        <span class="font-semibold text-lg text-gray-800">DeviTales</span>
      </div>
    </a>

    {{-- Menu Desktop --}}
    <nav class="hidden md:flex items-center gap-6 text-sm text-gray-700">
      <a href="{{ route('author') }}" class="hover:text-indigo-600 transition">Author</a>
      <a href="{{ route('category') }}" class="hover:text-indigo-600 transition">Category</a>
      {{-- <a href="{{ route('about') }}" class="hover:text-indigo-600 transition">About</a> --}}
      <a href="/about" class="hover:text-indigo-600 transition">About</a>

      @auth
      @if (Auth::user()->role === 'author')
          <a href="{{ route('profile.edit') }}" class="hover:text-indigo-600">Profile</a>
        @endif
        <form method="POST" action="{{ route('logout') }}" class="inline">
          @csrf
          <button type="submit" class="ml-4 px-4 py-2 rounded-md border border-red-600 text-red-600 hover:bg-red-600 hover:text-white transition">
            Logout
          </button>
        </form>
      @else
        <a href="{{ route('login') }}" class="px-4 py-2 rounded-md border border-indigo-600 text-indigo-600 hover:bg-indigo-600 hover:text-white transition">Login</a>
      @endauth
    </nav>

    {{-- Menu Mobile --}}
    <div class="md:hidden">
      <button class="px-3 py-2 rounded-md bg-indigo-600 text-white shadow hover:bg-indigo-700 transition">
        Menu
      </button>
    </div>
  </div>
</header>



  {{-- ===== Konten Halaman Dinamis ===== --}}
  <main class="pt-20">
    @yield('content')
  </main>

</body>
</html>
