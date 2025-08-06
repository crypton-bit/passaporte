<?php
include 'conexao.php';
$stmt = $pdo->query("SELECT * FROM usuarios");
$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
  <title>Painel Admin</title>
  <link rel="stylesheet" href="assets/style.css">
  <!-- Bootstrap 5 CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>
  <h1 class="text-center my-4">Usuários Cadastrados</h1>

<div class="container">
    <a href="adicionar.php" class="btn btn-primary mb-3">Adicionar Novo</a>

    <table class="table table-bordered table-hover table-striped">
        <thead class="table-dark">
            <tr>
                <th>Nome</th>
                <th>ID</th>
                <th>Exame Médico</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($usuarios as $u): ?>
            <tr>
                <td><?= htmlspecialchars($u['nome']) ?></td>
                <td><?= htmlspecialchars($u['id_registro']) ?></td>
                <td><?= date('d/m/Y', strtotime($u['validade_exame'])) ?></td>
                <td>
                    <a href="ver.php?id=<?= $u['id'] ?>" class="btn btn-sm btn-outline-primary">Ver Passaporte</a>
                    <a href="editar.php?id=<?= $u['id'] ?>" class="btn btn-sm btn-outline-warning">Editar</a>
                    <a href="deletar.php?id=<?= $u['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Tem certeza que deseja deletar?')">Deletar</a>
                </td>
                <th>QR Code</th>
...
<td>
    <a href="gerar_qrcode.php?id=<?= $usuario['id'] ?>" target="_blank">🔗 Gerar QR</a>
</td>

            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

  <!-- Bootstrap Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
