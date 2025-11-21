<h2>Liste des achats</h2>
<a href="{{ route('admin.achats.create') }}">Nouvel achat</a>
<ul>
@foreach($achats as $achat)
    <li>{{ $achat->user->name }} - {{ $achat->name }} x{{ $achat->quantity }} - {{ $achat->price }}€</li>
@endforeach
</ul>
