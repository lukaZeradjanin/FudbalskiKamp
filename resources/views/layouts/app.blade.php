<!DOCTYPE html>
<html lang="sr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Fudbalski kamp Nemanja Vidić')</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white text-gray-900">

  <!-- NAVIGACIJA -->
    <nav class="bg-gray-900 text-white shadow">
    <div class="container mx-auto flex justify-between items-center px-6 py-4">
      <a href="{{ url('/') }}" class="font-bold text-xl">Fudbalski kamp Nemanja Vidić</a>
      <ul class="flex space-x-6 items-center">
        <li><a href="{{ route('welcome') }}" class="hover:text-blue-400">Početna</a></li>
        <li class="relative">
          <button id="dropdownButton" class="flex items-center hover:text-blue-400 focus:outline-none">
            O nama ▾
          </button>
          <ul id="dropdownMenu" class="absolute left-0 top-full mt-1 hidden bg-gray-800 text-white rounded shadow-lg w-48 z-50">
            <li><a href="{{ route('contact') }}" class="block px-4 py-2 hover:bg-gray-700">Kontakt</a></li>
            <li><a href="{{ route('about') }}" class="block px-4 py-2 hover:bg-gray-700">O kampu</a></li>
            <li><a href="{{ route('kampovi1.filter') }}" class="block px-4 py-2 hover:bg-gray-700">Traži kamp</a></li>
            @auth
              <li><a href="{{ route('user.profil') }}" class="block px-4 py-2 hover:bg-gray-700">Tvoj profil</a></li>
            @endauth
          </ul>
        </li>

        @if(Auth::check() && Auth::user()->uloga === 'admin')
          <li><a href="{{ route('admin.dashboard') }}" class="hover:text-blue-400">Admin Panel</a></li>
        @endif
        @if(Auth::user()->uloga === 'trener')
    <a href="{{ route('treninzi.index') }}"
       class="block bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded text-center mb-2">
        Pregledaj sve treninge
    </a>
@endif
        @auth
          <li><span class="text-gray-300">Hi {{ Auth::user()->name }}</span></li>
          <li>
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button type="submit" class="hover:text-blue-400">Odjava</button>
            </form>
          </li>
        @endauth

        @guest
          <li><a href="{{ route('login') }}" class="hover:text-blue-400">Uloguj se</a></li>
        @endguest
      </ul>
    </div>
  </nav>

  <script>
    const btn = document.getElementById('dropdownButton');
    const menu = document.getElementById('dropdownMenu');
    btn.addEventListener('click', () => menu.classList.toggle('hidden'));
    document.addEventListener('click', e => {
      if (!btn.contains(e.target) && !menu.contains(e.target)) menu.classList.add('hidden');
    });
  </script>

  <!-- Glavni sadržaj -->
  <main class="min-h-screen">
    @yield('content')
  </main>

  <!-- Footer -->
  <footer class="bg-gray-900 text-white text-center py-6">
    <p>&copy; {{ date('Y') }} | Fudbalski kamp Nemanja Vidić</p>
  </footer>

</body>
</html>
