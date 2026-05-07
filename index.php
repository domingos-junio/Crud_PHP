<?php
include("conexao.php");

$sql = "SELECT * FROM usuarios";
$resultado = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD PHP</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background: #f4f6f9;
        }

        .container-box{
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0px 5px 15px rgba(0,0,0,0.1);
        }

        h1{
            font-weight: bold;
            color: #333;
        }

        .table{
            border-radius: 10px;
            overflow: hidden;
        }

        .btn-custom{
            width: 100%;
        }

    </style>

</head>
<body>

<div class="container mt-5">

    <div class="container-box">

        <h1 class="text-center mb-4">
            Cadastro de Usuários
        </h1>

        <!-- FORMULÁRIO -->
        <form action="salvar.php" method="POST">

            <div class="row">

                <div class="col-md-5 mb-3">
                    <input
                        type="text"
                        name="nome"
                        class="form-control"
                        placeholder="Digite o nome"
                        required
                    >
                </div>

                <div class="col-md-5 mb-3">
                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        placeholder="Digite o email"
                        required
                    >
                </div>

                <div class="col-md-2 mb-3">
                    <button
                        type="submit"
                        class="btn btn-primary btn-custom"
                    >
                        Salvar
                    </button>
                </div>

            </div>

        </form>

        <hr>

        <!-- TABELA -->

        <table class="table table-hover table-bordered align-middle">

            <thead class="table-dark">

                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Email</th>
                    <th width="180">Ações</th>
                </tr>

            </thead>

            <tbody>

            <?php while($usuario = $resultado->fetch_assoc()) { ?>

                <tr>

                    <td><?= $usuario['id'] ?></td>

                    <td><?= $usuario['nome'] ?></td>

                    <td><?= $usuario['email'] ?></td>

                    <td>

                        <a
                            href="editar.php?id=<?= $usuario['id'] ?>"
                            class="btn btn-warning btn-sm"
                        >
                            Editar
                        </a>

                        <a
                            href="deletar.php?id=<?= $usuario['id'] ?>"
                            class="btn btn-danger btn-sm"
                            onclick="return confirm('Deseja excluir?')"
                        >
                            Excluir
                        </a>

                    </td>

                </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>