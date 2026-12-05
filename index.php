<?php
require_once 'config.php';

$mensagem = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $patrimonio  = trim($_POST['patrimonio'] ?? '');
    $descricao   = trim($_POST['descricao'] ?? '');
    $laboratorio = trim($_POST['laboratorio'] ?? '');
    $quantidade  = (int) ($_POST['quantidade'] ?? 0);

    if (!empty($patrimonio) && !empty($descricao) && !empty($laboratorio) && $quantidade > 0) {
        $stmt = $pdo->prepare("INSERT INTO equipamentos (patrimonio, descricao, laboratorio, quantidade) VALUES (:pat, :desc, :lab, :qtd)");
        $stmt->execute([
            ':pat' => $patrimonio,
            ':desc' => $descricao,
            ':lab' => $laboratorio,
            ':qtd' => $quantidade
        ]);
        $mensagem = "Equipamento cadastrado com sucesso no contêiner MySQL!";
    } else {
        $mensagem = "Preencha todos os campos corretamente!";
    }
}

$equipamentos = $pdo->query("SELECT * FROM equipamentos ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Estoque TI - Avaliação Docker</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; max-width: 860px; margin: 40px auto; padding: 20px; background: #f0f2f5; color: #333; }
        .card { background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
        .badge { background: #e8f5e9; color: #1b5e20; padding: 4px 10px; border-radius: 4px; font-size: 14px; font-weight: bold; }
        form { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 20px; }
        input, button { padding: 10px; border: 1px solid #ccc; border-radius: 4px; font-size: 14px; }
        button { grid-column: span 2; background: #1b5e20; color: white; border: none; cursor: pointer; font-weight: bold; font-size: 15px; }
        button:hover { background: #144618; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #1b5e20; color: white; }
        .alert { padding: 10px; background: #d4edda; color: #155724; border-radius: 4px; margin-bottom: 15px; font-weight: bold; }
    </style>
</head>
<body>
<div class="card">
    <h2>📦 Controle de Estoque TI <span class="badge">Docker Ready</span></h2>
    <p>Sistema implantado com PHP 8.2 + MySQL 8.0 em contêineres isolados.</p>
    <?php if (!empty($mensagem)): ?>
        <div class="alert"><?= htmlspecialchars($mensagem) ?></div>
    <?php endif; ?>
    <form method="POST">
        <input type="text" name="patrimonio" placeholder="Código Patrimônio (ex: PAT-2026)" required>
        <input type="text" name="descricao" placeholder="Equipamento (ex: Roteador Wi-Fi 6)" required>
        <input type="text" name="laboratorio" placeholder="Local / Laboratório (ex: Lab 03)" required>
        <input type="number" name="quantidade" placeholder="Quantidade" min="1" required>
        <button type="submit">Registrar Equipamento</button>
    </form>
    <table>
        <thead><tr><th>ID</th><th>Patrimônio</th><th>Equipamento</th><th>Laboratório</th><th>Qtd</th><th>Data Cadastro</th></tr></thead>
        <tbody>
        <?php foreach ($equipamentos as $eq): ?>
            <tr>
                <td><?= $eq['id'] ?></td>
                <td><strong><?= htmlspecialchars($eq['patrimonio']) ?></strong></td>
                <td><?= htmlspecialchars($eq['descricao']) ?></td>
                <td><?= htmlspecialchars($eq['laboratorio']) ?></td>
                <td><?= $eq['quantidade'] ?></td>
                <td><?= $eq['data_cadastro'] ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
