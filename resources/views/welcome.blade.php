<!DOCTYPE html>
<html lang="lv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parādu Kontrole</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #4f46e5, #9333ea);
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            text-align: center;
        }

        .container {
            max-width: 700px;
        }

        h1 {
            font-size: 42px;
            margin-bottom: 20px;
        }

        p {
            font-size: 20px;
            margin-bottom: 40px;
            opacity: 0.9;
        }

        .buttons a {
            text-decoration: none;
            padding: 14px 28px;
            margin: 10px;
            border-radius: 8px;
            font-weight: 600;
            transition: 0.3s;
        }

        .register {
            background-color: white;
            color: #4f46e5;
        }

        .login {
            border: 2px solid white;
            color: white;
        }

        .buttons a:hover {
            opacity: 0.8;
        }

        footer {
            margin-top: 40px;
            font-size: 14px;
            opacity: 0.8;
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>Nepatik aizmirst savus parādus?</h1>

        <p>
            Tad šeit ir risinājums!  
            Vienkārša un ērta sistēma, kur vari sekot līdzi saviem parādiem,
            termiņiem un maksājumiem vienuviet.
        </p>

        <div class="buttons">
            <a href="/register" class="register">Reģistrēties</a>
            <a href="/login" class="login">Pieslēgties</a>
        </div>

        <footer>
            © {{ date('Y') }} Parādu Kontroles Sistēma
        </footer>
    </div>

</body>
</html>
