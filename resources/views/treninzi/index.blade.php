@extends('layouts.app')

@section('title', 'Moji treninzi')

@section('content')

    <div class="relative w-full h-screen">

        <img src="{{ asset('images/trening.jpg') }}"
             alt="Pozadinska slika"
             class="absolute inset-0 w-full h-full object-cover">


        <div class="absolute inset-0 bg-black bg-opacity-50 flex flex-col items-center justify-center text-center p-6">
            <h1 class="text-4xl md:text-6xl font-bold text-white mb-6">Moji treninzi</h1>

            <a href="{{ route('treninzi.create') }}"
               class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg shadow-lg transition">
                ➕ Dodaj novi trening
            </a>
        </div>
    </div>

    
    <div class="container mx-auto py-12">
        @if(session('success'))
            <div class="bg-green-200 text-green-800 p-3 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif

        @if($treninzi->count())
            <table class="w-full border-collapse border border-gray-300 bg-white shadow-lg rounded-lg overflow-hidden">
                <thead>
                    <tr class="bg-gray-200 text-gray-800">
                        <th class="border border-gray-300 px-4 py-2">Naziv</th>
                        <th class="border border-gray-300 px-4 py-2">Kamp</th>
                        <th class="border border-gray-300 px-4 py-2">Datum</th>
                        <th class="border border-gray-300 px-4 py-2">Vreme</th>
                        <th class="border border-gray-300 px-4 py-2">Akcije</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($treninzi as $trening)
                        <tr class="hover:bg-gray-100">
                            <td class="border px-4 py-2">{{ $trening->naziv }}</td>
                            <td class="border px-4 py-2">{{ $trening->kamp->naziv ?? 'Nepoznato' }}</td>
                            <td class="border px-4 py-2">{{ $trening->datum }}</td>
                            <td class="border px-4 py-2">{{ $trening->vreme }}</td>
                            <td class="border px-4 py-2 flex gap-2">
                                <a href="{{ route('treninzi.edit', $trening->id) }}"
                                   class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded transition">
                                    Izmeni
                                </a>
                                <form action="{{ route('treninzi.destroy', $trening->id) }}" method="POST" onsubmit="return confirm('Da li si siguran da želiš da obrišeš ovaj trening?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded transition">
                                        Obriši
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="mt-6 text-gray-600">Nema unetih treninga.</p>
        @endif
    </div>
@endsection
