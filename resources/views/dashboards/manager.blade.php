<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Manager</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #ff7ad9, #a874ff); /* Dégradé rose → violet */
            color: white;
            margin: 0;
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.3);
        }

        p {
            font-size: 1.2rem;
            margin-bottom: 30px;
        }

        form {
            margin-top: 20px;
        }

        button {
            background: #ff33b8; /* Rose vif */
            color: white;
            padding: 14px 28px;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            cursor: pointer;
            box-shadow: 0 5px 12px rgba(0,0,0,0.2);
            transition: 0.3s ease;
        }

        button:hover {
            background: #cc0099; /* Rose foncé */
            transform: scale(1.05);
        }
    </style>
</head>
<body>

    <h1>Dashboard Manager</h1>
    <p>Bienvenue</p>

    <form action="/manager" method="POST">
        @csrf
        <a href="/admin/achats/create">Achat des produits</a>
        <br>
        <a href="/admin/vente/index">vente des produits</a>
    </form>

</body>
</html>
