@extends('layouts.app')

@section('content')

  {{-- Hero Section --}}
  <section class="bg-white dark:bg-gray-900 mt-16">
    <div class="container px-6 py-10 mx-auto">
      <div class="lg:flex lg:items-center">
        <div class="w-full space-y-12 lg:w-1/2 ">
          <div>
            <h1 class="text-3xl font-semibold text-gray-800 capitalize lg:text-4xl dark:text-white">
              explore our <br> awesome Components
            </h1>
            <div class="mt-2">
              <span class="inline-block w-40 h-1 rounded-full bg-blue-500"></span>
              <span class="inline-block w-3 h-1 ml-1 rounded-full bg-blue-500"></span>
              <span class="inline-block w-1 h-1 ml-1 rounded-full bg-blue-500"></span>
            </div>
          </div>

          {{-- Fitur List --}}
          <div class="space-y-8">
            <div class="flex items-start gap-4">
              <span class="p-2 text-blue-500 bg-blue-100 rounded-xl dark:bg-blue-500 dark:text-white">
                <x-icon name="copy" class="w-6 h-6" />
              </span>
              <div>
                <h2 class="text-2xl font-semibold text-gray-700 dark:text-white">Copy & paste components</h2>
                <p class="mt-2 text-gray-500 dark:text-gray-300">
                  Lorem ipsum dolor sit amet consectetur adipisicing elit. Provident ab nulla quod dignissimos.
                </p>
              </div>
            </div>
            {{-- Tambahkan fitur lain seperti di kode aslimu --}}
          </div>
        </div>

        <div class="hidden lg:flex lg:items-center lg:w-1/2 lg:justify-center">
          <img class="w-[28rem] h-[28rem] object-cover rounded-full"
               src="https://images.unsplash.com/photo-1507238691740-187a5b1d37b8?auto=format&fit=crop&w=755&q=80" alt="">
        </div>
      </div>
    </div>
  </section>

  {{-- Articles Section --}}
  @include('sections.articles')

  {{-- Team Section --}}
  @include('sections.team')

@endsection
