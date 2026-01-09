
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Find medicines near you quickly and easily.">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        theme: {
          extend: {
            colors: {
              navy: { 800: '#0f172a' }
            }
          }
        }
      }
    </script>
    <style>
      /* small helper for centered top-search on large screens */
      @media (min-width: 768px) {
        .top-search { max-width: 640px; }
      }
    </style>
  </head>
  <body class="antialiased bg-gray-50 text-slate-800">
    <!-- Navbar -->
    <header class="w-full bg-white shadow-sm">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
          <div class="flex items-center">
            <a href="#" class="text-2xl font-extrabold font-timesnewroman text-slate-900">DM CODER</a>
          </div>
          

          <div class="flex items-center space-x-6">

            @if (Route::has('login'))
                
                @auth
                    <a
                        href="{{ url('/dashboard') }}"
                        class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm text-sm leading-normal"
                    >
                        Dashboard
                    </a>
                    @else
                    <a
                        href="{{ route('login') }}"
                        class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] text-[#1b1b18] border border-transparent hover:border-[#19140035] dark:hover:border-[#3E3E3A] rounded-sm text-sm leading-normal"
                    >
                        Log in
                    </a>

                    @if (Route::has('register'))
                        <a
                            href="{{ route('register') }}"
                            class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm text-sm leading-normal">
                                Register
                        </a>
                    @endif
                @endauth
            @endif        
          </div>
        </div>
      </div>
    </header>

    <!-- Hero card -->
    <main class="flex items-center justify-center pt-10 pb-20">
      <div class="max-w-5xl w-full px-6">
        <div class="rounded bg-gradient-to-b from-blue-200 to-white shadow-2xl p-12">
          <div class="text-center mx-auto max-w-3xl">
            <h1 class="text-4xl md:text-5xl font-extrabold text-slate-900 mb-3">Hello, DM CODER</h1>
            <p class="text-lg text-slate-600 mb-8">Dhruvik Solanki task is here</p>                        
          </div>
        </div>
      </div>
    </main>

  </body>
</html>