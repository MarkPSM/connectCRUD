<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connect+ - Case</title>
    <style>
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

        .container {
            padding-top: 40px;
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            flex-wrap: wrap;
            gap: 18px;
            justify-content: center;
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

        .container-places {
            margin-top: 20px;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .card-place {
            border: 2px solid #3e0a88;
            border-radius: 8px;
            background-color: #fff;
            padding: 10px;
            width: 100vh;

            display: flex;
            flex-direction: column;
            justify-content: space-around;

            transition: 0.2s ease-in-out;
        }

        .card-place:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        details {
            margin-top: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            padding: 10px;
            background-color: #fafafa;
        }

        summary {
            font-weight: 600;
            cursor: pointer;
            padding: 10px;
            background-color: #f0f0f0;
            border-radius: 5px;
        }

        .place-details {
            margin-top: 10px;
            padding: 10px;
            background-color: #f0f0f0;
            border-radius: 5px;

            display: flex;
            flex-direction: column;
            justify-content: space-around;
            justify-items: space-around;
        }
    </style>
</head>

<body>
    <div class="container">
<?php
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    require 'connection.php';

    // Fetch client
    $stmt = $conexao->prepare("SELECT * FROM client WHERE ID = ?");
    if (!$stmt) {
        die("Prepare failed: " . $conexao->error);
    }
    $stmt->bind_param("i", $id);
    if (!$stmt->execute()) {
        die("Execute failed: " . $stmt->error);
    }
    $resultClient = $stmt->get_result();
    $rowClient = $resultClient->fetch_assoc();
    $stmt->close();

    if ($rowClient) {
        echo "<div class='card'>
            <div class='card-header'>
                <h3>" . htmlspecialchars($rowClient['Enterprise']) . "</h3>
            </div>
            <div class='card-body'>
                <span>" . htmlspecialchars($rowClient['Name']) . "</span>
                <span>" . htmlspecialchars($rowClient['Role']) . "</span>
            </div>
        </div>";
    }

    // Fetch cases for client
    $stmt = $conexao->prepare("SELECT * FROM `case` WHERE IDClient = ?");
    if (!$stmt) {
        die("Prepare failed: " . $conexao->error);
    }
    $stmt->bind_param("i", $id);
    if (!$stmt->execute()) {
        die("Execute failed: " . $stmt->error);
    }
    $resultCases = $stmt->get_result();

    while ($rowCase = $resultCases->fetch_assoc()) {
        echo "<div class='image-container' style='margin-top: 20px; text-align: center;'>";
        if (!empty($rowCase['Blueprint'])) {
            $bp = $rowCase['Blueprint'];
            if (preg_match('/^[a-zA-Z0-9_\-\.]+$/', $bp) && file_exists(__DIR__ . "/Images/" . $bp)) {
                echo "<img src='./Images/" . htmlspecialchars($bp) . "' alt='Case Image' style='max-width:100%; height:auto;'>";
            }
        }
        if (!empty($rowCase['CustomBlueprint'])) {
            $cb = $rowCase['CustomBlueprint'];
            if (preg_match('/^[a-zA-Z0-9_\-\.]+$/', $cb) && file_exists(__DIR__ . "/Images/" . $cb)) {
                echo "<img src='./Images/" . htmlspecialchars($cb) . "' alt='Case Image' style='max-width:100%; height:auto;'>";
            }
        }
        echo "</div>";

        $caseID = $rowCase['ID'];

        // Fetch places for case
        $stmtPlace = $conexao->prepare("SELECT * FROM `place` WHERE IDCase = ?");
        if (!$stmtPlace) {
            die("Prepare failed: " . $conexao->error);
        }
        $stmtPlace->bind_param("i", $caseID);
        if (!$stmtPlace->execute()) {
            die("Execute failed: " . $stmtPlace->error);
        }
        $resultPlace = $stmtPlace->get_result();

        echo "<div class='container-places'>";

        while ($rowPlace = $resultPlace->fetch_assoc()) {
            $placeID = $rowPlace["ID"];
            echo "<div class='card-place'>
            <details>
            <summary> Pin n° " . htmlspecialchars($rowPlace['PinNum']) . "</summary>
            <div class='place-details'>";

            if (!empty($rowPlace['Risk'])) {
                echo "<p><strong>Risco:</strong> " . htmlspecialchars($rowPlace['Risk']) . "</p>";
            }

            // Fetch measures
            $stmtMeasures = $conexao->prepare("SELECT * FROM `measures` WHERE IDPlace = ?");
            if (!$stmtMeasures) {
                die("Prepare failed: " . $conexao->error);
            }
            $stmtMeasures->bind_param("i", $placeID);
            if (!$stmtMeasures->execute()) {
                die("Execute failed: " . $stmtMeasures->error);
            }
            $resultMeasures = $stmtMeasures->get_result();
            if ($rowMeasures = $resultMeasures->fetch_assoc()) {
                if (!empty($rowMeasures["Width"])) {
                    echo "<p><strong>Largura:</strong> " . htmlspecialchars($rowMeasures['Width']) . " m</p>";
                }
                if (!empty($rowMeasures["Length"])) {
                    echo "<p><strong>Comprimento:</strong> " . htmlspecialchars($rowMeasures['Length']) . " m</p>";
                }
                if (!empty($rowMeasures["Area"])) {
                    echo "<p><strong>Área:</strong> " . htmlspecialchars($rowMeasures['Area']) . " m²</p>";
                }
                if (!empty($rowMeasures['Height'])) {
                    echo "<p><strong>Altura:</strong> " . htmlspecialchars($rowMeasures['Height']) . " m</p>";
                }
            }
            $stmtMeasures->close();

            // Fetch images for place
            $stmtImages = $conexao->prepare("SELECT * FROM `images` WHERE IDPlace = ?");
            if (!$stmtImages) {
                die("Prepare failed: " . $conexao->error);
            }
            $stmtImages->bind_param("i", $placeID);
            if (!$stmtImages->execute()) {
                die("Execute failed: " . $stmtImages->error);
            }
            $resultImages = $stmtImages->get_result();
            while ($rowImage = $resultImages->fetch_assoc()) {
                $imagePath = $rowImage['ImgPath'];
                if (preg_match('/^[a-zA-Z0-9_\-\.]+$/', $imagePath) && file_exists(__DIR__ . "/Images/" . $imagePath)) {
                    echo "<img src='./Images/" . htmlspecialchars($imagePath) . "' alt='Image' style='max-width:100%; height:auto;'>";
                } else {
                    echo "<p style='color:red;'>Imagem inválida ou não encontrada.</p>";
                }
            }
            $stmtImages->close();

            echo "</div></details></div>";
        }

        $stmtPlace->close();
    }

    $stmt->close();
}
?>
</div>
</body>

</html>