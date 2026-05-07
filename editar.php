<?php
include("conexao.php");

$id = $_GET['id'];

$sql = "SELECT * FROM usuarios WHERE id=$id";
$resultado = $conn->query($sql);

$usuario = $resultado->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>

    <meta charset="UTF-8">

    <title>Editar Usuário</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body style="background:#f4f6f9;">

<div class="container mt-5">

    <div class="card shadow p-4">

        <h2 class="mb-4">Editar Usuário</h2>

        <form action="atualizar.php" method="POST">

            <input
                type="hidden"
                name="id"
                value="<?= $usuario['id'] ?>"
            >

            <div class="mb-3">

                <label>Nome</label>

                <input
                    type="text"
                    name="nome"
                    class="form-control"
                    value="<?= $usuario['nome'] ?>"
                >

            </div>

            <div class="mb-3">

                <label>Email</label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    value="<?= $usuario['email'] ?>"
                >

            </div>

            <button class="btn btn-success">
                Atualizar
            </button>

            <a href="index.php" class="btn btn-secondary">
                Voltar
            </a>

        </form>

    </div>

</div>

</body>
</html>