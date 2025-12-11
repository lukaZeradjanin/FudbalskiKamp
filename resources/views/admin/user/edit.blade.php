@extends('layouts.app')

@section('title', 'Izmeni Korisnika')

@section('content')
<div class="max-w-lg mx-auto bg-white p-6 shadow rounded-lg mt-10">
    <h2 class="text-2xl font-bold mb-4">Izmeni Korisnika</h2>

    @if ($errors->any())
        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.user.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block mb-1 font-medium">Ime</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full border rounded p-2" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-medium">Email</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full border rounded p-2" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-medium">Uloga</label>
            <select name="uloga" class="w-full border rounded p-2" required>
                <option value="admin" {{ old('uloga', $user->uloga)=='admin'?'selected':'' }}>Admin</option>
                <option value="igrac" {{ old('uloga', $user->uloga)=='igrac'?'selected':'' }}>Igrač</option>
                <option value="trener" {{ old('uloga', $user->uloga)=='trener'?'selected':'' }}>Trener</option>
            </select>
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-medium">Lozinka (ostavi prazno ako ne menjaš)</label>
            <input type="password" name="password" class="w-full border rounded p-2">
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-medium">Potvrdi lozinku</label>
            <input type="password" name="password_confirmation" class="w-full border rounded p-2">
        </div>

        <button type="submit" class="bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded transition">
            Sačuvaj izmene
        </button>
    </form>
</div>
@endsection
