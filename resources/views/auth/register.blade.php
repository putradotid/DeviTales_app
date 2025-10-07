<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Register</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-100 flex flex-col justify-center sm:py-12">

  <div class="p-10 xs:p-0 mx-auto md:w-full md:max-w-md">
    {{-- status success --}}
    @if (session('success'))
      <div class="bg-green-100 text-green-700 p-3 rounded mb-4 text-sm">
        {{ session('success') }}
      </div>
    @endif

    {{-- error messages --}}
    @if ($errors->any())
      <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm">
        <ul class="list-disc list-inside">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <div class="bg-white shadow w-full rounded-lg divide-y divide-gray-200">
      <form class="px-5 py-7" method="POST" action="{{ route('register.process') }}">
        @csrf

        {{-- Nama --}}
        <label class="font-semibold text-sm text-gray-600 pb-1 block">Nama</label>
        <input
          type="text"
          name="name"
          value="{{ old('name') }}"
          required
          autofocus
          class="border rounded-lg px-3 py-2 mt-1 mb-2 text-sm w-full"
        />
        @error('name')
          <p class="text-red-600 text-xs mt-1 mb-3">{{ $message }}</p>
        @enderror

        {{-- Email --}}
        <label class="font-semibold text-sm text-gray-600 pb-1 block">E-mail</label>
        <input
          type="email"
          name="email"
          value="{{ old('email') }}"
          required
          class="border rounded-lg px-3 py-2 mt-1 mb-2 text-sm w-full"
        />
        @error('email')
          <p class="text-red-600 text-xs mt-1 mb-3">{{ $message }}</p>
        @enderror

        {{-- Password --}}
        <label class="font-semibold text-sm text-gray-600 pb-1 block">Password</label>
        <input
          type="password"
          name="password"
          required
          class="border rounded-lg px-3 py-2 mt-1 mb-2 text-sm w-full"
        />
        @error('password')
          <p class="text-red-600 text-xs mt-1 mb-3">{{ $message }}</p>
        @enderror

        {{-- Konfirmasi Password --}}
        <label class="font-semibold text-sm text-gray-600 pb-1 block">Konfirmasi Password</label>
        <input
          type="password"
          name="password_confirmation"
          required
          class="border rounded-lg px-3 py-2 mt-1 mb-2 text-sm w-full"
        />

        <button type="submit"
          class="transition duration-200 bg-indigo-600 hover:bg-indigo-700 focus:bg-indigo-800 focus:shadow-sm
                 focus:ring-4 focus:ring-indigo-600 focus:ring-opacity-50 text-white w-full py-2.5 rounded-lg
                 text-sm shadow-sm hover:shadow-md font-semibold text-center inline-flex items-center justify-center">
          <span class="inline-block mr-2">Register</span>
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-4 h-4 inline-block">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
          </svg>
        </button>
      </form>

      <div class="py-5 px-5 text-center">
        <p class="text-sm text-gray-600">Sudah punya akun?
          <a href="{{ route('login') }}" class="text-indigo-600 hover:underline font-medium">Login</a>
        </p>
      </div>
    </div>
  </div>
</body>
</html>
