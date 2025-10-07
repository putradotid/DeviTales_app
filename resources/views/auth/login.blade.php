<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-100 flex flex-col justify-center sm:py-12">

  <div class="p-10 xs:p-0 mx-auto md:w-full md:max-w-md">
    {{-- <h1 class="font-bold text-center text-2xl mb-5">Your Logo</h1> --}}

    {{-- status (contoh: password reset link sent) --}}
    @if (session('status'))
      <div class="bg-green-100 text-green-700 p-3 rounded mb-4 text-sm">
        {{ session('status') }}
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
      <form class="px-5 py-7" method="POST" action="{{ route('login.process') }}">
        @csrf

        <label class="font-semibold text-sm text-gray-600 pb-1 block">E-mail</label>
        <input
          type="email"
          name="email"
          value="{{ old('email') }}"
          required
          autofocus
          class="border rounded-lg px-3 py-2 mt-1 mb-1 text-sm w-full"
        />
        @error('email')
          <p class="text-red-600 text-xs mt-1 mb-3">{{ $message }}</p>
        @enderror

        <label class="font-semibold text-sm text-gray-600 pb-1 block">Password</label>
        <input
          type="password"
          name="password"
          required
          class="border rounded-lg px-3 py-2 mt-1 mb-1 text-sm w-full"
        />
        @error('password')
          <p class="text-red-600 text-xs mt-1 mb-3">{{ $message }}</p>
        @enderror

        <div class="flex items-center justify-between mb-4">
          <label class="inline-flex items-center text-sm">
            <input type="checkbox" name="remember" class="form-checkbox h-4 w-4 text-blue-600" {{ old('remember') ? 'checked' : '' }}>
            <span class="ml-2 text-gray-600">Remember me</span>
          </label>

          @if (Route::has('password.request'))
            <a href="{{ route('password.request') }}" class="text-sm text-blue-600 hover:underline">Forgot password?</a>
          @endif
        </div>

        <button type="submit"
          class="transition duration-200 bg-blue-500 hover:bg-blue-600 focus:bg-blue-700 focus:shadow-sm
                 focus:ring-4 focus:ring-blue-500 focus:ring-opacity-50 text-white w-full py-2.5 rounded-lg
                 text-sm shadow-sm hover:shadow-md font-semibold text-center inline-flex items-center justify-center">
          <span class="inline-block mr-2">Login</span>
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-4 h-4 inline-block">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
          </svg>
        </button>
      </form>

      <div class="py-5 px-5">
        <div class="grid grid-cols-2 gap-1">
          <div class="text-center sm:text-left whitespace-nowrap">
            <a href="#" class="transition duration-200 mx-0 px-0 py-2 cursor-pointer font-normal text-sm rounded-lg text-gray-500 hover:bg-gray-100 inline-flex items-center">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z" />
              </svg>
              Help
            </a>
          </div>

          <div class="text-center sm:text-right whitespace-nowrap">
            @if (Route::has('register'))
              <a href="{{ route('register') }}" class="transition duration-200 mx-0 px-0 py-2 cursor-pointer font-normal text-sm rounded-lg text-gray-600 hover:underline inline-flex items-center justify-end">
                Register
              </a>
            @endif
          </div>
        </div>
      </div>
    </div>

    <div class="py-5">
      <div class="text-center">
        <a href="{{ url('/') }}" class="transition duration-200 px-5 py-4 cursor-pointer font-normal text-sm rounded-lg text-gray-500 hover:bg-gray-200 focus:outline-none focus:bg-gray-300 focus:ring-2 focus:ring-gray-400 focus:ring-opacity-50 inline-flex items-center">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 inline-block mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
          </svg>
          Back
        </a>
      </div>
    </div>
  </div>
</body>
</html>
