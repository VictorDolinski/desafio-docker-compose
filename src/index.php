<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $sobrenome = $_POST['sobrenome'];
    $endereco = $_POST['endereco'];

    $stmt = $conn->prepare("INSERT INTO pessoas (nome, sobrenome, endereco) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nome, $sobrenome, $endereco);
    $stmt->execute();

    header("Location: index.php");
    exit();
}

$result = $conn->query("SELECT * FROM pessoas");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Pessoas</title>
    <style>
        body {
            font-family: Arial;
            margin: 40px;
        }

        form {
            margin-bottom: 20px;
        }

        input {
            padding: 8px;
            margin: 5px;
        }

        button {
            padding: 8px 15px;
            cursor: pointer;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        table, th, td {
            border: 1px solid #000;
        }

        th, td {
            padding: 10px;
            text-align: left;
        }
    </style>
</head>
<body>

<h1>Cadastro de Pessoas</h1>

<form method="POST">
    <input type="text" name="nome" placeholder="Nome" required>
    <input type="text" name="sobrenome" placeholder="Sobrenome" required>
    <input type="text" name="endereco" placeholder="Endereço" required>
    <button type="submit">Cadastrar</button>
</form>

<h2>Lista de Pessoas</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Nome</th>
        <th>Sobrenome</th>
        <th>Endereço</th>
    </tr>

    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['nome'] ?></td>
        <td><?= $row['sobrenome'] ?></td>
        <td><?= $row['endereco'] ?></td>
    </tr>
    <?php endwhile; ?>

</table>

</body>
</html>