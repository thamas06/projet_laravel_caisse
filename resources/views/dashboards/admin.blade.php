<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #ff4fc3, #7b2fff);
            color: white;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            text-align: center;
            background: rgba(255, 255, 255, 0.15);
            padding: 40px;
            border-radius: 15px;
            width: 380px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.25);
            backdrop-filter: blur(8px);
        }

        h1 {
            font-size: 28px;
            margin-bottom: 10px;
        }

        p {
            margin-bottom: 30px;
            font-size: 18px;
        }

        a {
            display: block;
            background: #ff33b8;
            color: white;
            text-decoration: none;
            padding: 12px;
            border-radius: 8px;
            font-size: 16px;
            margin-bottom: 15px;
            transition: 0.3s;
        }

        a:hover {
            background: #cc0099;
        }
    </style>
</head>

<body>

    <div class="container">
        <h1>Dashboard Admin</h1>
        <p>Bienvenue sur la page admin</p>

        <a href="/admin/users/create">Créer un utilisateur</a>
        <a href="/admin/achats/create">Faire un achat</a>
    </div>

</body>
</html>
