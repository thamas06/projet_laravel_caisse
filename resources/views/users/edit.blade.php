@extends('layouts.master')

@section('content')
<h2 class="text-2xl font-bold text-gray-800 mb-6">Modifier l'utilisateur</h2>

<div class="bg-white border border-gray-200 rounded-lg p-6 text-gray-700 shadow-md w-full max-w-lg">

    <p class="mb-4">
        <strong>Nom :</strong> {{ $user->name }}<br>
        <strong>Email :</strong> {{ $user->email }}
    </p>

    <form action="{{ route('users.update', $user->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PATCH')

        <label for="role" class="block">Rôle :</label>
        <select name="role" id="role" class="bg-gray-50 border border-gray-300 text-gray-900 rounded px-2 py-1">
            <option value="user" {{ $user->role=='user' ? 'selected' : '' }}>Utilisateur</option>
            <option value="auteur" {{ $user->role=='auteur' ? 'selected' : '' }}>Auteur</option>
            <option value="admin" {{ $user->role=='admin' ? 'selected' : '' }}>Admin</option>
        </select>

        <button type="submit" 
                class="bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded text-white text-sm transition">
             Mettre à jour
        </button>
    </form>
</div>
@endsection
