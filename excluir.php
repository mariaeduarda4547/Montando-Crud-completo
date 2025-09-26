<?php
require_once 'db.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: index.php");
    exit;
}

// Excluir o Registro (Consulta Preparada)
$sql = "DELETE FROM funcionarios WHERE id = ?";
$stmt = $conexao->prepare($sql);

if ($stmt === false) {
    die("❌ Erro interno ao preparar a exclusão: " . $conexao->error);
}

$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    $stmt->close();
    $conexao->close();
    header("Location: index.php");
    exit;
} else {
    $erro = "Falha ao excluir o registro no banco de dados. Erro: " . $stmt->error;
    $stmt->close();
    $conexao->close();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Erro na Exclusão</title>
    <style>
        body { font-family: 'Arial', sans-serif; background: linear-gradient(135deg, #e6e6fa 0%, #d8bfd8 100%); color: #333; margin: 0; padding: 20px; min-height: 100vh; display: flex; justify-content: center; align-items: center; }
        .container { max-width: 600px; margin: 0 auto; background: rgba(255, 255, 255, 0.95); padding: 30px; border-radius: 15px; box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2); text-align: center;}
        h1 { color: #dc3545; }
        .erro { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; padding: 18px; margin-bottom: 20px; border-radius: 10px; text-align: left;}
        a.btn { 
            background-color: #6a0dad; color: white; padding: 12px 25px; border-radius: 10px; text-decoration: none; font-weight: bold; display: inline-block; transition: background-color 0.3s;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }
        a.btn:hover { background-color: #8a2be2; box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2); }
    </style>
</head>
<body>
    <div class="container">
        <h1>⚠️ Erro na Exclusão</h1>
        <div class="erro">
            <p><?= htmlspecialchars($erro) ?></p>
        </div>
        <a href="index.php" class="btn">Voltar para a listagem</a>
    </div>
</body>
</html>