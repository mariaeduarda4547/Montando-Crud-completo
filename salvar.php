<?php
require_once 'db.php';

// Função de validação simples de telefone
function validarTelefone($tel) {
    return preg_match('/^[\d\s\-\(\)\+]+$/', $tel);
}

// ----------------------------------------------------
// 1. Receber e Filtrar dados
// ----------------------------------------------------
$nome = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS);
$telefone = filter_input(INPUT_POST, 'telefone', FILTER_DEFAULT); // Corrigido
$email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
$cargo = filter_input(INPUT_POST, 'cargo', FILTER_SANITIZE_SPECIAL_CHARS);
$turno = filter_input(INPUT_POST, 'turno', FILTER_SANITIZE_SPECIAL_CHARS);

$erros = [];

// ----------------------------------------------------
// 2. Validações do Lado do Servidor
// ----------------------------------------------------
$turnos_validos = ['Manhã', 'Tarde', 'Noite'];

if (empty($nome) || empty($telefone) || empty($email) || empty($cargo) || empty($turno)) {
    $erros[] = "Todos os campos são obrigatórios.";
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $erros[] = "O e-mail não possui um formato válido.";
}

// Garante que o valor do turno é um dos esperados (CORREÇÃO para Data truncated)
if (!in_array($turno, $turnos_validos)) {
    $erros[] = "O valor do Turno é inválido (deve ser Manhã, Tarde ou Noite).";
}

if (!validarTelefone($telefone)) {
    $erros[] = "O telefone contém caracteres inválidos. Use apenas dígitos e caracteres básicos (+, -, (), espaço).";
}

// ----------------------------------------------------
// 3. Processamento
// ----------------------------------------------------
if (empty($erros)) {
    $sql = "INSERT INTO funcionarios (nome, telefone, email, cargo, turno) VALUES (?, ?, ?, ?, ?)";
    
    $stmt = $conexao->prepare($sql);
    
    if ($stmt === false) {
        $erros[] = "Erro interno ao preparar a inserção: " . $conexao->error;
    } else {
        $stmt->bind_param("sssss", $nome, $telefone, $email, $cargo, $turno);
        
        if ($stmt->execute()) {
            $stmt->close();
            $conexao->close();
            header("Location: index.php");
            exit;
        } else {
            if ($conexao->errno === 1062) {
                $erros[] = "O e-mail '{$email}' já está cadastrado. E-mails devem ser únicos.";
            } else {
                $erros[] = "Falha ao cadastrar no banco de dados. Erro: " . $stmt->error;
            }
        }
        $stmt->close();
    }
}
$conexao->close();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Erro no Cadastro</title>
    <style>
        body { font-family: 'Arial', sans-serif; background: linear-gradient(135deg, #e6e6fa 0%, #d8bfd8 100%); color: #333; margin: 0; padding: 20px; min-height: 100vh; display: flex; justify-content: center; align-items: center; }
        .container { max-width: 600px; margin: 0 auto; background: rgba(255, 255, 255, 0.95); padding: 30px; border-radius: 15px; box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2); text-align: center;}
        h1 { color: #dc3545; text-align: center; margin-bottom: 30px; border-bottom: 3px solid #dc3545; padding-bottom: 10px; }
        .erro { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; padding: 18px; margin-bottom: 20px; border-radius: 10px; text-align: left;}
        a.btn { 
            background-color: #6c757d; color: white; padding: 12px 25px; border-radius: 10px; text-decoration: none; font-weight: bold; display: inline-block; transition: background-color 0.3s;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }
        a.btn:hover { background-color: #5a6268; box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2); }
    </style>
</head>
<body>
    <div class="container">
        <h1>Erro no Processamento</h1>
        <div class="erro">
            <p>Não foi possível cadastrar o funcionário. Detalhes:</p>
            <ul>
                <?php foreach ($erros as $erro): ?>
                    <li><?= htmlspecialchars($erro) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <a href="criar.php" class="btn">Voltar para o formulário de cadastro</a>
    </div>
</body>
</html>