<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | Fudbalski kamp Nemanja Vidić</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body class="relative min-h-screen bg-gray-100 flex items-center justify-center">


  <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('{{ asset('images/musko.jpg') }}');"></div>
  
  <div class="absolute inset-0 bg-black bg-opacity-50"></div>


  <div class="relative z-10 w-full max-w-md bg-black bg-opacity-40 backdrop-blur-md rounded-2xl shadow-lg p-8">
    <h1 class="text-3xl font-bold text-center mb-6 text-white">Prijava</h1>

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
      @csrf

      <div class="relative">
        <input
          type="text"
          name="email"
          id="email"
          placeholder="Email"
          required
          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none bg-white bg-opacity-20 text-white placeholder-white"
        >
        <i class='bx bxs-user absolute right-3 top-1/2 transform -translate-y-1/2 text-white'></i>
      </div>

      <div class="relative">
        <input
          type="password"
          name="password"
          id="password"
          placeholder="Šifra"
          required
          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none bg-white bg-opacity-20 text-white placeholder-white"
        >
        <i class='bx bxs-lock-alt absolute right-3 top-1/2 transform -translate-y-1/2 text-white'></i>
      </div>

      <div class="flex items-center">
        <label class="text-white text-sm">
          <input type="checkbox" name="remember" class="mr-2">
          Zapamti me
        </label>
      </div>

      <button
        type="submit"
        class="w-full bg-blue-600 bg-opacity-80 text-white font-semibold py-2 rounded-lg hover:bg-blue-700 transition"
      >
        Prijavi se
      </button>

      <p class="text-center text-gray-200 text-sm mt-4">
        Nemaš nalog?
        <a href="{{ route('register') }}" class="text-blue-400 hover:underline">Registruj se</a>
      </p>

      @if ($errors->any())
          <div class="bg-red-100 text-red-700 p-2 rounded mt-2 text-sm">
              <ul>
                  @foreach ($errors->all() as $error)
                      <li>{{ $error }}</li>
                  @endforeach
              </ul>
          </div>
      @endif

    </form>
  </div>

</body>
</html>
