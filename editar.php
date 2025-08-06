<?php
include 'conexao.php';
$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = ?");
$stmt->execute([$id]);
$usuario = $stmt->fetch();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $sql = "UPDATE usuarios SET nome = ?, id_registro = ?, validade_exame = ? WHERE id = ?";
  $stmt = $pdo->prepare($sql);
  $stmt->execute([$_POST["nome"], $_POST["id_registro"], $_POST["validade_exame"], $id]);
  header("Location: dashboard.php");
  exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Editar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Editar Usuário</h2>
    <form method="post" class="row g-3">
        <?php
        $campos = [
            'nome' => 'Nome',
            'id_registro' => 'ID Registro',
            'validade_exame' => 'Validade Exame Médico',
            'brigadista' => 'Brigadista',
            'nr10' => 'NR10',
            'nr33' => 'NR33',
            'nr35' => 'NR35',
            'trabalho_quente' => 'Trabalho Quente',
            'empilhadeira' => 'Empilhadeira',
            'plataforma_aerea' => 'Plataforma Aérea',
            'munck' => 'Munck',
            'mini_pa' => 'Mini Pá',
            'pa_carregadeira' => 'Pá Carregadeira',
            'papel' => 'Papel',
        ];

        foreach ($campos as $name => $label):
        ?>
        <div class="col-md-6">
            <label class="form-label"><?= $label ?>:</label>
            <input name="<?= $name ?>" type="<?= ($name === 'papel' || $name === 'nome' || $name === 'id_registro') ? 'text' : 'date' ?>" class="form-control"
                   value="<?= htmlspecialchars($usuario[$name]) ?>">
        </div>
        <?php endforeach; ?>

        <div class="col-12">
            <button type="submit" class="btn btn-primary">Salvar</button>
        </div>
    </form>
</div>
</body>
</html>
