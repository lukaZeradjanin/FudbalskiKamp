<!DOCTYPE html>
<html lang="sr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>O kampu | Fudbalski kamp Nemanja Vidić</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white text-gray-900">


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




  <section class="bg-blue-600 text-white text-center py-12">
    <h1 class="text-4xl md:text-5xl font-bold">O fudbalskom kampu</h1>
    <p class="mt-2 text-lg md:text-xl">Mesto gde talenat i disciplina postaju uspeh</p>
  </section>

  
  <section class="container mx-auto px-6 py-12 space-y-8">
    <div class="bg-white shadow p-8 rounded-lg">
      <h2 class="text-2xl font-bold mb-4">Naša misija</h2>
      <p class="text-lg leading-relaxed">
        Fudbalski kamp Nemanja Vidić osnovan je sa ciljem da mladim igračima pruži profesionalne uslove
        za trening, razvoj i napredak. Fokusiramo se na tehniku, fizičku pripremu, timsku igru i sportski duh.
      </p>
    </div>

    <div class="bg-white shadow p-8 rounded-lg">
      <h2 class="text-2xl font-bold mb-4">Program treninga</h2>
      <ul class="list-disc list-inside text-lg space-y-2">
        <li>Tehničke vežbe – kontrola lopte, dodavanja, šutiranje</li>
        <li>Taktičke igre – pozicioniranje i timska saradnja</li>
        <li>Fizička priprema – brzina, snaga i izdržljivost</li>
        <li>Motivacija i psihološka podrška</li>
      </ul>
    </div>

    <div class="bg-white shadow p-8 rounded-lg flex flex-col md:flex-row items-center gap-8">

      <div class="md:w-2/3 space-y-4">
        <h2 class="text-3xl font-bold">Nemanja Vidić</h2>
        <p class="text-lg leading-relaxed">
          Nemanja Vidić, legenda fudbala i bivši kapiten Manchester Uniteda i reprezentacije Srbije,
          vodi naš kamp sa strašću i iskustvom. Njegov profesionalizam i posvećenost su inspiracija mladim fudbalerima.
        </p>
        <p class="text-lg leading-relaxed">
          Tokom karijere, Nemanja je poznat po čvrstoj odbrani, liderstvu i motivaciji tima.
          U našem kampu prenosi te vrednosti mladim igračima, pomažući im da razviju tehniku, taktiku i mentalnu snagu.
        </p>
        <h3 class="text-xl font-semibold mt-4">Priznanja i uspesi:</h3>
        <ul class="list-disc list-inside text-lg space-y-1">
          <li>Premiership šampion sa Manchester Unitedom (5 puta)</li>
          <li>FA Cup pobednik</li>
          <li>Liga šampiona UEFA: Pobednik 2007/08</li>
          <li>FIFA Klub Svetski Kup: Pobednik</li>
          <li>Najbolji odbrambeni igrač Premier lige (PFA Team of the Year)</li>
          <li>Kapiten reprezentacije Srbije</li>
        </ul>
      </div>


      <div class="md:w-1/3 flex justify-center md:justify-end">
        <img src="{{ asset('images/nemanja.jpg') }}" alt="Nemanja Vidić"
             class="rounded-lg shadow-lg w-48 h-auto object-cover">
      </div>
    </div>

  </section>


  <footer class="bg-gray-900 text-white text-center py-6">
    <p>&copy; {{ date('Y') }} | Fudbalski kamp Nemanja Vidić</p>
  </footer>

</body>
</html>
