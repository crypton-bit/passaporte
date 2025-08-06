<?php
include 'conexao.php';
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $sql = "INSERT INTO usuarios (
        nome, id_registro, validade_exame,
        brigadista, nr10, nr33, nr35,
        trabalho_quente, empilhadeira, plataforma_aerea,
        munck, mini_pa, pa_carregadeira, papel
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $_POST["nome"],
        $_POST["id_registro"],
        $_POST["validade_exame"],
        $_POST["brigadista"],
        $_POST["nr10"],
        $_POST["nr33"],
        $_POST["nr35"],
        $_POST["trabalho_quente"],
        $_POST["empilhadeira"],
        $_POST["plataforma_aerea"],
        $_POST["munck"],
        $_POST["mini_pa"],
        $_POST["pa_carregadeira"],
        $_POST["papel"]
    ]);

    header("Location: dashboard.php");
    exit;



  $foto = '';
if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
  $foto = 'uploads/' . basename($_FILES['foto']['name']);
  move_uploaded_file($_FILES['foto']['tmp_name'], $foto);
}

}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Adicionar Usuário</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">Novo Usuário</h2>
    <form method="post" enctype="multipart/form-data" class="row g-3">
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
            <input name="<?= $name ?>" type="<?= ($name === 'papel' || $name === 'nome' || $name === 'id_registro') ? 'text' : 'date' ?>" class="form-control">
        </div>
        <?php endforeach; ?>


        <div class="col-12">
            <button type="submit" class="btn btn-success">Salvar</button>
        </div>
    </form>
</div>
</body>
</html>
