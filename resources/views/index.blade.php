<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Moje prijave | Fudbalski kamp</title>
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


<div class="container mx-auto px-6 py-12">

    <h1 class="text-3xl font-bold mb-6">Moje prijave za kamp</h1>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-4 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 text-red-800 p-4 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    <!-- Dugme za otvaranje modala -->
    <button id="openModal" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 mb-6">
        Nova prijava
    </button>

    <!-- Lista prijava -->
    @if($prijave->isEmpty())
        <p class="text-gray-700">Nemate nijednu prijavu.</p>
    @else
        <div class="grid gap-6">
            @foreach($prijave as $prijava)
                <div class="border rounded-lg p-6 shadow flex justify-between items-center bg-gray-50">
                    <div>
                        <h2 class="text-xl font-semibold">{{ $prijava->kampovi->mesto ?? 'Nepoznat kamp' }}</h2>
                        <p class="text-gray-700">Ime: {{ $prijava->ime }} {{ $prijava->prezime }}</p>
                        <p class="text-gray-700">Telefon: {{ $prijava->telefon }}</p>
                        <p class="text-gray-700">Status: <span class="font-semibold">{{ ucfirst($prijava->status) }}</span></p>
                        <p class="text-gray-500 text-sm">Prijavljeno: {{ $prijava->created_at->format('d.m.Y H:i') }}</p>
                    </div>

                    <form action="{{ route('prijava.destroy', $prijava->id) }}" method="POST" onsubmit="return confirm('Da li ste sigurni da želite da otkažete prijavu?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                            Otkaži
                        </button>
                    </form>
                </div>
            @endforeach
        </div>
    @endif
</div>

<!-- MODAL -->
<div id="modal" class="fixed inset-0 bg-black bg-opacity-50 hidden justify-center items-center z-50">
    <div class="bg-white rounded-lg shadow-lg w-96 p-6 relative">
        <button id="closeModal" class="absolute top-2 right-2 text-gray-500 hover:text-gray-700">&times;</button>
        <h2 class="text-2xl font-bold mb-4">Nova prijava za kamp</h2>
        <form action="{{ route('prijava.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="ime" class="block mb-1 font-semibold">Ime</label>
                <input type="text" name="ime" id="ime" required class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label for="prezime" class="block mb-1 font-semibold">Prezime</label>
                <input type="text" name="prezime" id="prezime" required class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label for="telefon" class="block mb-1 font-semibold">Telefon</label>
                <input type="text" name="telefon" id="telefon" required class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label for="kamp_id" class="block mb-1 font-semibold">Izaberite kamp</label>
                <select name="kamp_id" id="kamp_id" required class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @foreach(\App\Models\Kampovi::all() as $kamp)
                        <option value="{{ $kamp->id }}">{{ $kamp->mesto }} ({{ $kamp->broj_slobodnih_mesta }} slobodna mesta)</option>
                    @endforeach
                </select>
            </div>
            <div class="text-center">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">Prijavi se</button>
            </div>
        </form>
    </div>
</div>

<script>
    const modal = document.getElementById('modal');
    const openBtn = document.getElementById('openModal');
    const closeBtn = document.getElementById('closeModal');

    openBtn.addEventListener('click', () => {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    });

    closeBtn.addEventListener('click', () => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    });

    window.addEventListener('click', (e) => {
        if (e.target === modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    });
</script>

</body>
</html>
