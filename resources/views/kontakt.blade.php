<!DOCTYPE html>
<html lang="sr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kontakt | Fudbalski kamp Nemanja Vidić</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white text-gray-900">

  <!-- NAVBAR -->
  <!-- NAVBAR -->
<nav class="bg-gray-900 text-white shadow">
  <div class="container mx-auto flex justify-between items-center px-6 py-4">
    <a href="{{ url('/') }}" class="font-bold text-xl">Fudbalski kamp Nemanja Vidić</a>
    <ul class="flex space-x-6 items-center">
      <li><a href="{{ route('welcome') }}" class="hover:text-blue-400">Početna</a></li>

      <!-- Dropdown O nama -->
      <li class="relative">
        <button id="dropdownButton" class="flex items-center hover:text-blue-400 focus:outline-none">
          O nama ▾
        </button>
        <ul id="dropdownMenu" class="absolute left-0 top-full mt-1 hidden bg-gray-800 text-white rounded shadow-lg w-48 z-50">
          <li><a href="{{ route('contact') }}" class="block px-4 py-2 hover:bg-gray-700">Kontakt</a></li>
          <li><a href="{{ route('about') }}" class="block px-4 py-2 hover:bg-gray-700">O kampu</a></li>

          @auth
            <li><a href="{{ route('user.profil') }}" class="block px-4 py-2 hover:bg-gray-700">Tvoj profil</a></li>
          @endauth
        </ul>
      </li>

      @auth
        @if(Auth::user()->uloga === 'admin')
          <li><a href="{{ route('admin.dashboard') }}" class="hover:text-blue-400">Admin Panel</a></li>
        @endif
        @if(Auth::user()->uloga === 'trener')
          <li>
            <a href="{{ route('treninzi.index') }}" class="block bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded text-center mb-2">
              Pregledaj sve treninge
            </a>
          </li>
        @endif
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


  
  <section class="bg-blue-600 text-white text-center py-8">
    <h1 class="text-3xl md:text-4xl font-bold">Naša lokacija</h1>
    <p class="mt-2 text-lg md:text-xl">Savski nasip 7, 11070 Novi Beograd, Srbija</p>
    <p class="mt-2 text-lg md:text-xl">Kontakt email: lukaze03@gmail.com</p>
  </section>


  <section class="container mx-auto px-6 py-12">
    <div class="flex flex-col lg:flex-row gap-8">


      <div class="lg:w-1/2 bg-gray-100 p-8 rounded-lg shadow">
        <h2 class="text-2xl font-bold mb-6 text-center">Pošaljite nam poruku</h2>
        @if(session('success'))
          <div class="bg-green-100 text-green-800 p-4 rounded mb-4">
              {{ session('success') }}
          </div>
        @endif
        <form action="{{ route('contact.send') }}" method="POST" class="space-y-4">
          @csrf
          <div>
            <label for="name" class="block mb-1 font-semibold">Ime</label>
            <input type="text" id="name" name="name" required class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
          </div>
          <div>
            <label for="email" class="block mb-1 font-semibold">Email</label>
            <input type="email" id="email" name="email" required class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
          </div>
          <div>
            <label for="message" class="block mb-1 font-semibold">Poruka</label>
            <textarea id="message" name="message" rows="5" required class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
          </div>
          <div class="text-center">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">Pošalji</button>
          </div>
        </form>
      </div>


      <div class="lg:w-1/2 h-96 rounded-lg overflow-hidden shadow">
        <iframe
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2830.123456789!2d20.400000!3d44.820000!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x475a70f123456789%3A0x123456789abcdef!2sSavski%20nasip%207%2C%20Novi%20Beograd!5e0!3m2!1ssr!2srs!4v1692280000000!5m2!1ssr!2srs"
          width="100%"
          height="100%"
          style="border:0;"
          allowfullscreen=""
          loading="lazy"
          referrerpolicy="no-referrer-when-downgrade">
        </iframe>
      </div>

    </div>
  </section>


  <footer class="bg-gray-900 text-white text-center py-6">
    <p>&copy; 2025 | Fudbalski kamp Nemanja Vidić</p>
  </footer>

</body>
</html>
