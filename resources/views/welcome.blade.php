<!DOCTYPE html>
<html lang="lv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parādu Kontrole</title>

    <style>
        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background-color: white; 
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
            font-size: 36px;
            margin-bottom: 20px;
        }

        p {
            font-size: 18px;
            margin-bottom: 30px;
            line-height: 1.5;
        }

        .buttons a {
            text-decoration: none;
            padding: 12px 24px;
            margin: 8px;
            border-radius: 6px;
            font-weight: 600;
            transition: 0.3s;
        }

        .register {
            background-color: #ef360c; 
            color: white;
        }

        .login {
            border: 2px solid #2b22e1;
            color: #4f46e5;
        }

        .buttons a:hover {
            opacity: 0.85;
        }

        .image-container {
            margin-top: 30px;
        }

        .image-container img {
            width: 100%;
            max-width: 500px; 
            border-radius: 8px;
            box-shadow: 1px 1px 8px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>Nepatik aizmirst savus parādus?</h1>

        <p>
            Tad šeit ir risinājums!  
            Vienkārša un ērta sistēma, kur vari sekot līdzi saviem parādiem, termiņiem un maksājumiem vienuviet.
        </p>

        <div class="buttons">
            <a href="/register" class="register">Reģistrēties</a>
            <a href="/login" class="login">Pieslēgties</a>
        </div>

        <div class="image-container">
            <img src="{{ asset('images/parads.png') }}" alt="Apraksts par bildi">
        </div>

    </div>

</body>
</html>
