

<h2 class="text-2xl font-bold text-pink-700 mb-6">Gestion des Utilisateurs</h2>

@if(!empty($users))
<div class="space-y-4">

    @foreach($users as $user)
    <article class="bg-white border border-pink-400 rounded-lg p-6 shadow-md flex justify-between items-center">
        <div>
            <p class="text-pink-700 font-semibold">{{ $user['name'] }}</p>
            <p class="text-gray-600 text-sm">{{ $user['email'] }}</p>
            <p class="text-gray-600 text-sm">{{ $user['role'] }}</p>
        </div>

        <div class="flex gap-2">

            {{-- Bouton Modifier --}}
            <a href="{{ route('users.edit', $user['id']) }}"
                class="bg-pink-500 hover:bg-pink-600 px-4 py-1 rounded text-white text-sm transition">
                Modifier
            </a>

            {{-- Bouton Supprimer --}}
            <form action="{{ route('users.delete', $user['id']) }}"
                method="POST"
                onsubmit="return confirm('Supprimer cet utilisateur ?');">
                @csrf
                @method('DELETE')
                <button type="submit"
                    class="bg-red-500 hover:bg-red-600 px-4 py-1 rounded text-white text-sm transition">
                    Supprimer
                </button>
            </form>

        </div>
    </article>
    @endforeach

</div>
@else
<p class="text-gray-700">Aucun utilisateur disponible</p>
@endif


