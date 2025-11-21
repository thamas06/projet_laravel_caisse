<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Caissière</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #ff7ad9, #a874ff); /* Rose → Violet */
            color: white;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100vh;
            text-align: center;
        }

        h1 {
            font-size: 2.4rem;
            margin-bottom: 10px;
            text-shadow: 2px 2px 5px rgba(0,0,0,0.2);
        }

        p {
            font-size: 1.2rem;
            margin-bottom: 30px;
        }

        form {
            margin-top: 20px;
        }

        button {
            background: #ff4fcb; /* Rose vif */
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            cursor: pointer;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            transition: 0.3s;
        }

        button:hover {
            background: #d93ab0; /* Rose foncé/violet */
            transform: scale(1.05);
        }
    </style>
</head>
<body>

    <h1>Dashboard Caissière</h1>
    <p>Bienvenue</p>

    <form action="/" method="POST">
        @csrf
        <button type="submit">Déconnexion</button>
    </form>
<a href="/admin/vente/index">vente des produits</a>
</body>
</html>
