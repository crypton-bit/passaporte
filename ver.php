<?php
include 'conexao.php';
$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = ?");
$stmt->execute([$id]);
$u = $stmt->fetch();
?>
<!DOCTYPE html>
<html>
<head>
  <title>Visualizar Passaporte</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <div class="cartao">

    <h2>Passaporte de Segurança</h2>
    <p><strong>Nome:</strong> <?= htmlspecialchars($u['nome']) ?></p>
    <p><strong>ID:</strong> <?= htmlspecialchars($u['id_registro']) ?></p>
    <p><strong>Validade Exame:</strong> <?= $u['validade_exame'] ?></p>
    <p><strong>Brigadista:</strong> <?= date('d/m/Y', strtotime($u['brigadista'])) ?></p>
    <p><strong>NR10:</strong> <?= date('d/m/Y', strtotime($u['nr10'])) ?></p>
    <p><strong>NR33:</strong> <?= date('d/m/Y', strtotime($u['nr33'])) ?></p>
    <p><strong>NR35:</strong> <?= date('d/m/Y', strtotime($u['nr35'])) ?></p>
    <p><strong>Trabalho Quente:</strong> <?= date('d/m/Y', strtotime($u['trabalho_quente'])) ?></p>
    <p><strong>Empilhadeira:</strong> <?= date('d/m/Y', strtotime($u['empilhadeira'])) ?></p>
    <p><strong>Plataforma Aerea:</strong> <?= date('d/m/Y', strtotime($u['plataforma_aerea'])) ?></p>
    <p><strong>Munck:</strong> <?= date('d/m/Y', strtotime($u['munck'])) ?></p>
    <p><strong>Mini Pá:</strong> <?= date('d/m/Y', strtotime($u['mini_pa'])) ?></p>
    <p><strong>Pá carregadeira:</strong> <?= date('d/m/Y', strtotime($u['pa_carregadeira'])) ?></p>
    <p><strong>Função:</strong> <?= htmlspecialchars($u['papel']) ?></p>
    <!-- Aqui você pode adicionar outras informações como NR10, NR33 etc. -->
  </div>
</body>
</html>
