<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registracija | Fudbalski kamp Nemanja Vidić</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
</head>
<body class="relative min-h-screen bg-gray-100 flex items-center justify-center">


  <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('{{ asset('images/ball-488718_1280.jpg') }}');"></div>

  <div class="absolute inset-0 bg-black bg-opacity-50"></div>


  <div class="relative z-10 w-full max-w-md bg-white bg-opacity-20 backdrop-blur-md rounded-2xl shadow-lg p-8">
    <h1 class="text-3xl font-bold text-center mb-6 text-white">Registracija</h1>

    <form method="post" action="{{ route('register') }}" class="space-y-4">
      @csrf


      <div class="relative">
        <input
          type="text"
          name="name"
          id="name"
          placeholder="Ime"
          value="{{ old('name') }}"
          required
          class="w-full px-4 py-2 border border-white rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none bg-white bg-opacity-20 text-white placeholder-white"
        >
        <i class='bx bxs-user absolute right-3 top-1/2 transform -translate-y-1/2 text-white'></i>
        @error('name')
          <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
        @enderror
      </div>


      <div class="relative">
        <input
          type="email"
          name="email"
          id="email"
          placeholder="Email"
          value="{{ old('email') }}"
          required
          class="w-full px-4 py-2 border border-white rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none bg-white bg-opacity-20 text-white placeholder-white"
        >
        <i class='bx bxs-envelope absolute right-3 top-1/2 transform -translate-y-1/2 text-white'></i>
        @error('email')
          <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
        @enderror
      </div>


      <div class="relative">
        <input
          type="text"
          name="datum_rodjenja"
          id="datum_rodjenja"
          placeholder="Datum rođenja"
          value="{{ old('datum_rodjenja') }}"
          required
          class="w-full px-4 py-2 border border-white rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none bg-white bg-opacity-20 text-white placeholder-white"
        >
        <i class='bx bxs-calendar absolute right-3 top-1/2 transform -translate-y-1/2 text-white'></i>
        @error('datum_rodjenja')
          <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
        @enderror
      </div>


      <div class="relative">
        <input
          type="password"
          name="password"
          id="password"
          placeholder="Lozinka"
          required
          class="w-full px-4 py-2 border border-white rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none bg-white bg-opacity-20 text-white placeholder-white"
        >
        <i class='bx bxs-lock-alt absolute right-3 top-1/2 transform -translate-y-1/2 text-white'></i>
        @error('password')
          <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
        @enderror
      </div>


      <div class="relative">
        <input
          type="password"
          name="password_confirmation"
          id="password_confirmation"
          placeholder="Potvrdi lozinku"
          required
          class="w-full px-4 py-2 border border-white rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none bg-white bg-opacity-20 text-white placeholder-white"
        >
        <i class='bx bxs-lock-alt absolute right-3 top-1/2 transform -translate-y-1/2 text-white'></i>
      </div>

      <button
        type="submit"
        class="w-full bg-blue-600 text-white font-semibold py-2 rounded-lg hover:bg-blue-700 transition"
      >
        Registruj se
      </button>
    </form>

    
    <p class="text-center text-white mt-4 text-sm">
      Već imate nalog?
      <a href="{{ route('login') }}" class="text-blue-400 hover:underline">Prijavite se</a>
    </p>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
  <script>
    flatpickr("#datum_rodjenja", {
      dateFormat: "d.m.Y",
      maxDate: "today",
      altInput: true,
      altFormat: "d.m.Y",
      allowInput: true
    });
  </script>
</body>
</html>
