<!DOCTYPE html>
<html lang="sr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Fudbalski kamp Nemanja Vidić</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-900">


  <nav class="bg-gray-900 text-white shadow relative">
    <div class="container mx-auto flex justify-between items-center px-6 py-4">
      <a href="{{ route('welcome') }}" class="font-bold text-xl">Fudbalski kamp Nemanja Vidić</a>
      <ul class="flex space-x-6 items-center">
        <li><a href="{{ route('welcome') }}" class="hover:text-blue-400">Početna</a></li>

        <li class="relative">
          <button id="dropdownButton" class="flex items-center hover:text-blue-400 focus:outline-none">
            O nama ▾
          </button>
          <ul id="dropdownMenu" class="hidden absolute left-0 top-full mt-2 bg-gray-800 text-white rounded shadow-lg w-48 z-50">
            <li><a href="{{ route('contact') }}" class="block px-4 py-2 hover:bg-gray-700">Kontakt</a></li>
            <li><a href="{{ route('about') }}" class="block px-4 py-2 hover:bg-gray-700">O kampu</a></li>
            @auth
              <li><a href="{{ route('kampovi1.filter') }}" class="block px-4 py-2 hover:bg-gray-700">Traži kamp</a></li>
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
              <a href="{{ route('treninzi.index') }}" class="block bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded text-center">
                Pregledaj sve treninge
              </a>
            </li>
          @endif
        @endauth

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


  <section class="relative h-screen bg-cover bg-center" style="background-image: url('{{ asset('images/boy-7056003_1280.jpg') }}');">
    <div class="absolute inset-0 bg-black bg-opacity-50 flex flex-col justify-center items-center text-center px-6">
      <h1 class="text-5xl md:text-6xl font-extrabold text-white mb-4 drop-shadow-lg">Vidic15 | Kamp Nemanja Vidić</h1>
      <p class="text-lg md:text-xl text-gray-200 max-w-2xl mx-auto mb-6">Rezervišite svoje mesto za najtraženiji fudbalski kamp u regionu i učite od profesionalaca!</p>
      @auth
        <a href="{{ route('kampovi1.filter') }}" class="bg-blue-600 hover:bg-blue-700 text-white py-3 px-6 rounded-lg text-lg shadow-lg">
          Pronađi kamp
        </a>
      @endauth
    </div>
  </section>


  <section class="container mx-auto px-6 py-16 grid md:grid-cols-2 gap-10">
    <div class="border-l-8 border-blue-600 rounded-lg p-6 shadow bg-white">
      <h3 class="text-2xl font-semibold mb-3">Za sve uzraste i nivoe veštine</h3>
      <p>Bez obzira da li si početnik ili već imaš iskustva, kamp nudi personalizovane treninge.</p>
    </div>
    <div class="border-l-8 border-blue-600 rounded-lg p-6 shadow bg-white">
      <h3 class="text-2xl font-semibold mb-3">Profesionalni trenerski tim</h3>
      <p>Naši treneri su iskusni fudbalski stručnjaci i prenose znanje na najvišem nivou.</p>
    </div>
    <div class="border-l-8 border-blue-600 rounded-lg p-6 shadow bg-white">
      <h3 class="text-2xl font-semibold mb-3">Fizička spremnost i timski duh</h3>
      <p>Pored tehnike, fokusiramo se na agilnost, kondiciju i mentalni stav.</p>
    </div>
    <div class="border-l-8 border-blue-600 rounded-lg p-6 shadow bg-white">
      <h3 class="text-2xl font-semibold mb-3">Raznovrsne aktivnosti i zabava</h3>
      <p>Organizujemo turnire, utakmice i druženja. Stvaramo nezaboravne uspomene!</p>
    </div>
  </section>


  <section class="container mx-auto px-6 py-16">
    <h2 class="text-4xl font-bold mb-10 text-center">Naši kampovi</h2>
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-10">
      @foreach($kampovi as $kamp)
        <div class="bg-white rounded-2xl shadow-lg p-6 flex flex-col">
          <h3 class="text-2xl font-bold text-center mb-2">{{ $kamp->naziv }}</h3>
          <p class="flex-grow text-gray-700 text-center mb-4">{{ $kamp->Opis }}</p>
          <p class="text-center text-gray-600 mb-4">Slobodna mesta: {{ $kamp->broj_slobodnih_mesta }}</p>

          
          <div class="mb-4">
            @auth
              @if(Auth::user()->uloga === 'trener' && isset($kamp) && $kamp->id)
                <a href="{{ route('treninzi.create', $kamp->id) }}" class="block bg-green-600 hover:bg-green-700 text-white py-2 px-4 rounded text-center mb-2">
                  Dodaj trening
                </a>
              @endif

              @if(Auth::user()->uloga === 'igrac' && $kamp->treninzi && $kamp->treninzi->count() > 0)
                <h4 class="font-semibold mb-2 text-center">Treninzi u kampu:</h4>
                <ul class="list-disc list-inside text-gray-700">
                  @foreach($kamp->treninzi as $trening)
                    <li>{{ $trening->naziv }} ({{ \Carbon\Carbon::parse($trening->datum)->format('d.m.Y') }})</li>
                  @endforeach
                </ul>
              @endif
            @endauth

            @guest
              <p class="text-gray-400 text-center">Prijavite se da vidite treninge i rezervišete kamp</p>
            @endguest
          </div>

          <!-- Rezervacija -->
          @if($kamp->broj_slobodnih_mesta > 0)
            @auth
              @if(Auth::user()->uloga !== 'trener')
                <button onclick="document.getElementById('prijavaModal').classList.remove('hidden')"
                        class="mt-auto bg-blue-600 text-white py-2 px-4 rounded hover:bg-blue-700">
                  Rezerviši mesto
                </button>
              @endif
            @else
              <a href="{{ route('login') }}"
                 class="mt-auto bg-gray-400 text-white py-2 px-4 rounded text-center block hover:bg-gray-500">
                 Morate se prijaviti da rezervišete
              </a>
            @endauth
          @else
            <p class="text-red-600 font-semibold text-center mt-auto">Popunjeno</p>
          @endif
        </div>
      @endforeach
    </div>
  </section>


  <div id="prijavaModal" class="hidden fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50">
    <div class="bg-white rounded-2xl shadow-lg p-8 w-96 relative">
      <button onclick="document.getElementById('prijavaModal').classList.add('hidden')"
              class="absolute top-2 right-2 text-gray-500 hover:text-black text-xl">✕</button>
      <h2 class="text-2xl font-bold mb-6 text-center">Prijava za kamp</h2>
      <form method="POST" action="{{ route('prijava.store') }}">
        @csrf
        <div class="mb-4">
          <label for="ime" class="block text-sm font-medium">Ime</label>
          <input type="text" name="ime" id="ime" class="w-full border rounded p-2 focus:ring focus:ring-blue-300" required>
        </div>
        <div class="mb-4">
          <label for="prezime" class="block text-sm font-medium">Prezime</label>
          <input type="text" name="prezime" id="prezime" class="w-full border rounded p-2 focus:ring focus:ring-blue-300" required>
        </div>
        <div class="mb-4">
          <label for="telefon" class="block text-sm font-medium">Telefon</label>
          <input type="text" name="telefon" id="telefon" class="w-full border rounded p-2 focus:ring focus:ring-blue-300" required>
        </div>
        <div class="mb-4">
          <label for="kamp_id" class="block text-sm font-medium">Izaberi kamp</label>
          <select name="kamp_id" id="kamp_id" class="w-full border rounded p-2 focus:ring focus:ring-blue-300" required>
            @foreach($kampovi as $kamp)
              <option value="{{ $kamp->id }}">{{ $kamp->naziv }}</option>
            @endforeach
          </select>
        </div>
        <div class="flex justify-end space-x-2">
          <button type="button" onclick="document.getElementById('prijavaModal').classList.add('hidden')"
                  class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Otkaži</button>
          <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Pošalji</button>
        </div>
      </form>
    </div>
  </div>


  <footer class="bg-gray-900 text-white text-center py-6 mt-12">
    <p>&copy; 2025 | Fudbalski kamp Nemanja Vidić <span class="text-red-500">❤️</span></p>
  </footer>


  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const btn = document.getElementById('dropdownButton');
      const menu = document.getElementById('dropdownMenu');

      btn.addEventListener('click', () => menu.classList.toggle('hidden'));

      document.addEventListener('click', e => {
        if (!btn.contains(e.target) && !menu.contains(e.target)) {
          menu.classList.add('hidden');
        }
      });
    });
  </script>

</body>
</html>
