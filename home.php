<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connect+ - Home</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: #fff;
            color: #1a1a1a;
        }

        /* Header */
        header {
            background-color: #3e0a88;
            display: flex;
            align-items: center;
            padding: 10px 30px;
        }

        .logo {
            height: 60px;
        }

        iframe {
            width: 100%;
            height: calc(100vh - 87px);
            border: none;
        }
    </style>
</head>

<body>
    <header>
        <img src="logo.png" alt="Connect Logo" class="logo">
    </header>

    <iframe src="cases.php" frameborder="0" name="exhibit"></iframe>
</body>

</html>