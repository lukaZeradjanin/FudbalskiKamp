<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Moj profil</title>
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


    <div class="container mx-auto px-6 py-10">


        <h1 class="text-3xl font-bold mb-8 text-center">Moj profil</h1>

        
        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-3 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif
        @if($errors->any())
            <div class="bg-red-100 text-red-800 p-3 rounded mb-6">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        <div class="max-w-3xl mx-auto bg-white shadow rounded-lg p-6 mb-10">
            <h2 class="text-2xl font-semibold mb-4">Osnovne informacije</h2>
            <form method="POST" action="{{ route('user.update', $user->id) }}">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium">Ime</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}"
                               class="w-full border rounded p-2 focus:ring focus:ring-blue-300" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}"
                               class="w-full border rounded p-2 focus:ring focus:ring-blue-300" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Datum rođenja</label>
                        <input type="date" name="datum_rodjenja"
                               value="{{ old('datum_rodjenja', $user->datum_rodjenja ? $user->datum_rodjenja->format('Y-m-d') : '') }}"
                               class="w-full border rounded p-2 focus:ring focus:ring-blue-300" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Uloga</label>
                        <input type="text" value="{{ ucfirst($user->uloga) }}" class="w-full border rounded p-2 bg-gray-100" disabled>
                    </div>
                </div>

                <div class="mt-4 text-right">
                    <button type="submit"
                            class="bg-blue-600 text-white py-2 px-4 rounded hover:bg-blue-700">
                        Sačuvaj promene
                    </button>
                </div>
            </form>
        </div>


        <div class="max-w-5xl mx-auto bg-white shadow rounded-lg p-6">
            <h2 class="text-2xl font-semibold mb-4">Moje prijave za kampove</h2>

            @if($prijave->isEmpty())
                <p class="text-gray-500">Još nemate nijednu prijavu.</p>
            @else
                <div class="grid sm:grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($prijave as $prijava)
                        <div class="border border-blue-500 rounded-lg p-4 shadow flex flex-col">
                            <h3 class="text-lg font-bold mb-2">{{ $prijava->kamp ? $prijava->kamp->naziv : 'Nepoznat kamp' }}</h3>
                            <p class="text-gray-700 mb-1"><span class="font-semibold">Mesto:</span> {{ $prijava->kamp ? $prijava->kamp->mesto : '-' }}</p>
                            <p class="text-gray-700 mb-1"><span class="font-semibold">Datum:</span>
                                @if($prijava->kamp)
                                    {{ \Carbon\Carbon::parse($prijava->kamp->datum_pocetka)->format('d.m.Y') }} -
                                    {{ \Carbon\Carbon::parse($prijava->kamp->datum_kraja)->format('d.m.Y') }}
                                @else
                                    -
                                @endif
                            </p>
                            <p class="text-gray-700 mb-1"><span class="font-semibold">Ime i prezime:</span> {{ $prijava->ime }} {{ $prijava->prezime }}</p>
                            <p class="text-gray-700 mb-1"><span class="font-semibold">Telefon:</span> {{ $prijava->telefon }}</p>
                            <p class="text-gray-700 mb-2"><span class="font-semibold">Status:</span>
                                <span class="
                                    @if($prijava->status === 'pending') text-yellow-600
                                    @elseif($prijava->status === 'approved') text-green-600
                                    @elseif($prijava->status === 'rejected') text-red-600
                                    @else text-gray-600
                                    @endif
                                font-semibold">
                                    @if($prijava->status === 'pending') Na čekanju
                                    @elseif($prijava->status === 'approved') Odobreno
                                    @elseif($prijava->status === 'rejected') Odbijeno
                                    @else {{ ucfirst($prijava->status) }}
                                    @endif
                                </span>
                            </p>
                            <p class="text-sm text-gray-500 mt-auto">
                                Prijavljeno: {{ $prijava->created_at->format('d.m.Y H:i') }}
                            </p>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>


        <div class="max-w-5xl mx-auto mt-8 text-center">
            <a href="/" class="bg-blue-600 text-white py-3 px-6 rounded-lg hover:bg-blue-700 mr-4">
                Nazad na početnu
            </a>

            <a href="{{ route('contact') }}" class="bg-gray-600 text-white py-3 px-6 rounded-lg hover:bg-gray-700">
                Kontakt
            </a>
        </div>

    </div>
</body>
</html>
