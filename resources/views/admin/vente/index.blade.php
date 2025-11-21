<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page de Vente</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #ff7ad9, #a874ff);
            color: white;
            margin: 0;
            padding: 30px;
        }

        h1 {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 20px;
            background: -webkit-linear-gradient(#ff70d6, #b76bff);
            -webkit-background-clip: text;
            -webkit-text-fill-color:;
        }

        .container {
            max-width: 900px;
            margin: auto;
        }

        .produit-card {
            background: rgba(255,255,255,0.15);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            backdrop-filter: blur(8px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            transition: 0.3s;
        }

        .produit-card:hover {
            transform: translateX(5px);
            box-shadow: 0 6px 18px rgba(0,0,0,0.3);
        }

        input[type="number"] {
            width: 80px;
            padding: 6px;
            border-radius: 6px;
            border: none;
            outline: none;
        }

        button {
            background: #ff33b8;
            border: none;
            color: white;
            padding: 8px 16px;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #cc0099;
        }

        .success-message {
            text-align: center;
            background: rgba(0,0,0,0.2);
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            color: #d4fffa;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Gestion de Vente</h1>

    @if(session('success'))
        <div class="success-message">{{ session('success') }}</div>
    @endif

    @foreach($produits as $produit)
        <div class="produit-card">
            <div>
                <h3>{{ $produit->name }}</h3>
                <p>Prix : {{ $produit->price }} €</p>
            </div>
            <form action="{{ route('admin.vente.index') }}" method="POST">
                @csrf
                <input type="hidden" name="produit_id" value="{{ $produit->id }}">
                <input type="number" name="quantite" min="1" value="1">
                <button type="submit">Acheter</button>
            </form>
        </div>
    @endforeach
</div>

</body>
</html>
