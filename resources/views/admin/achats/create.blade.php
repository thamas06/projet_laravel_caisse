<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

        <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #ff66cc, #9933ff);
            height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
        }

        .form-container {
            background: rgba(255, 255, 255, 0.15);
            padding: 30px;
            border-radius: 15px;
            backdrop-filter: blur(10px);
            box-shadow: 0 0 20px rgba(0,0,0,0.3);
            width: 350px;
            text-align: center;
        }

        h2 {
            margin-bottom: 20px;
            font-size: 24px;
            color: #ffe6ff;
            text-shadow: 1px 1px 2px black;
        }

        input {
            width: 90%;
            padding: 12px;
            border: none;
            border-radius: 10px;
            margin-bottom: 15px;
            font-size: 14px;
            outline: none;
        }

        input[type="file"] {
            background: white;
            padding: 8px;
        }

        button {
            width: 95%;
            padding: 12px;
            background: #ff33aa;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            color: white;
            cursor: pointer;
            transition: 0.3s;
            font-weight: bold;
        }

        button:hover {
            background: #cc0099;
        }

        .message {
            margin-top: 15px;
            font-weight: bold;
        }

        .error {
            color: #ffdddd;
        }

        .success {
            color: #b3ffb3;
        }
    </style>

</head>
<body>
    
<form action="{{ route('admin.achats.index') }}" method="POST">
@csrf
<select name="user_id" required>
    @foreach(App\Models\User::all() as $user)
        <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->role }})</option>
    @endforeach
</select>
<input type="text" name="name" placeholder="Produit" required>
<input type="number" name="quantity" placeholder="Quantité" required>
<input type="number" step="0.01" name="price" placeholder="Prix" required>
<button type="submit">Enregistrer</button>
</form>


</body>
</html>