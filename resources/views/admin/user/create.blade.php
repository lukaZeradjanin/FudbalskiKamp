@extends('layouts.app')

@section('title', 'Dodaj Korisnika')

@section('content')
<div class="max-w-lg mx-auto bg-white p-6 shadow rounded-lg mt-10">
    <h2 class="text-2xl font-bold mb-4">Dodaj novog </h2>

    @if ($errors->any())
        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.user.store') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label class="block mb-1 font-medium">Ime</label>
            <input type="text" name="name" value="{{ old('name') }}" class="w-full border rounded p-2" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-medium">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" class="w-full border rounded p-2" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-medium">Datum rođenja</label>
            <input type="date" name="datum_rodjenja" value="{{ old('datum_rodjenja') }}" class="w-full border rounded p-2" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-medium">Uloga</label>
            <select name="uloga" class="w-full border rounded p-2" required>
                <option value="">-- Izaberi ulogu --</option>
                <option value="admin" {{ old('uloga')=='admin'?'selected':'' }}>Admin</option>
                <option value="igrac" {{ old('uloga')=='igrac'?'selected':'' }}>Igrač</option>
                <option value="trener" {{ old('uloga')=='trener'?'selected':'' }}>Trener</option>
            </select>
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-medium">Lozinka</label>
            <input type="password" name="password" class="w-full border rounded p-2" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-medium">Potvrdi lozinku</label>
            <input type="password" name="password_confirmation" class="w-full border rounded p-2" required>
        </div>

        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded transition">
            Dodaj novog
        </button>
    </form>
</div>
@endsection
