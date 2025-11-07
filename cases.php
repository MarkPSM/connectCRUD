<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connect+ - Cases</title>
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

        header {
            background-color: #3e0a88;
            display: flex;
            align-items: center;
            padding: 10px 30px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            flex-wrap: wrap;
            gap: 18px;
            justify-content: center;
        }

        .logo {
            height: 60px;
        }

        .search-bar {
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 25px auto;
            width: 60%;
            position: relative;
        }

        .search-bar input {
            width: 100%;
            padding: 10px 40px 10px 15px;
            border: 2px solid #b9b9ff;
            border-radius: 20px;
            font-size: 15px;
            outline: none;
        }

        .search-bar .search {
            position: absolute;
            right: 15px;
            color: #7a7aff;
            background-color: transparent;
            border: none;
            font-size: 18px;
            cursor: pointer;
            transition: all 0.2s ease-in-out;
        }

        .search-bar .search:hover {
            transform: scale(1.1);
        }

        .card {
            border: 2px solid #3e0a88;
            border-radius: 8px;
            background-color: #fff;
            transition: 0.2s;
            width: 250px;
        }

        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .card-header {
            background-color: #3e0a88;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 12px;
            font-weight: 600;
            font-size: 1.1em;
        }

        .card-header a {
            color: white;
            text-decoration: none;
            font-size: 1.1em;
        }

        .card-body {
            display: flex;
            justify-content: space-between;
            padding: 10px 12px;
            font-size: 0.95em;
        }
    </style>
</head>

<body>
    <main>
        <form method="post" action="">
            <div class="search-bar">
                <input type="text" name="search" placeholder="Pesquisar...">
                <button type="submit" class="search">🔍</button>
            </div>
        </form>

        <div class="container">
            <?php
            require 'connection.php';
            $search = isset($_POST['search']) ? $_POST['search'] : '';
            $query = "SELECT * FROM `client`";
            if (!empty($search)) {
                $query .= " WHERE Enterprise LIKE '%$search%' OR Name LIKE '%$search%' OR Role LIKE '%$search%'";
            }
            $result = mysqli_query($conexao, $query);

            while ($row = mysqli_fetch_assoc($result)) {
                echo "
                <div class='card'>
                    <div class='card-header'>
                        <h3>{$row['Enterprise']}</h3>
                        <a href='showCase.php?id={$row['ID']}' target='exhibit'>↗</a>
                    </div>
                    <div class='card-body'>
                        <span>{$row['Name']}</span>
                        <span>{$row['Role']}</span>
                    </div>
                </div>";
            }
            ?>
        </div>
    </main>     
</body>

</html>