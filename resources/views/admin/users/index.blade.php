<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Utilisateurs</title>

<style>
    body {
        margin: 0;
        padding: 30px;
        font-family: Arial, sans-serif;
        background: linear-gradient(135deg, #ff4fc3, #7b2fff);
        color: white;
    }

    h2 {
        text-align: center;
        font-size: 32px;
        margin-bottom: 20px;
        background: -webkit-linear-gradient(#ff6edd, #ad6bff);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .btn-create {
        display: inline-block;
        margin-bottom: 20px;
        padding: 10px 18px;
        background: #ff33b8;
        border-radius: 8px;
        color: white;
        text-decoration: none;
        font-size: 16px;
        transition: 0.3s;
    }

    .btn-create:hover {
        background: #cc0099;
    }

    ul {
        list-style: none;
        padding: 0;
        max-width: 600px;
        margin: 0 auto;
    }

    li {
        background: rgba(255,255,255,0.15);
        margin-bottom: 12px;
        padding: 15px 20px;
        border-radius: 12px;
        border: 1px solid rgba(255,120,220,0.6);
        backdrop-filter: blur(8px);
        font-size: 18px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        color: #ffe6fa;
        box-shadow: 0 4px 16px rgba(0,0,0,0.25);
        transition: 0.3s ease;
    }

    li:hover {
        transform: translateX(8px);
        box-shadow: 0 6px 20px rgba(0,0,0,0.3);
    }

    .role {
        font-size: 14px;
        padding: 4px 10px;
        border-radius: 8px;
        background: #b76bff;
        color: white;
    }

</style>

</head>
<body>

<h2>Liste des Utilisateurs</h2>

<a href="{{ route('admin.users.create') }}" class="btn-create">
    ➕ Créer un utilisateur
</a>

<ul>
    @foreach($users as $user)
        <li>
            <span>{{ $user->name }}</span>
            <span class="role">{{ $user->role }}</span>
        </li>
    @endforeach
</ul>

</body>
</html>
