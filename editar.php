<?php
require_once 'db.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: index.php");
    exit;
}

$sql = "SELECT id, nome, telefone, email, cargo, turno FROM funcionarios WHERE id = ?";
$stmt = $conexao->prepare($sql);

if ($stmt === false) {
    die(" Erro interno ao preparar a busca: " . $conexao->error);
}

$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows !== 1) {
    $conexao->close();
    // HTML de erro (Funcionário não encontrado)
    ?>
    <!DOCTYPE html>
    <html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Erro</title>
        <style>
            body { font-family: 'Arial', sans-serif; background: linear-gradient(135deg, #e6e6fa 0%, #d8bfd8 100%); color: #333; margin: 0; padding: 20px; min-height: 100vh; display: flex; justify-content: center; align-items: center; }
            .container { max-width: 600px; margin: 0 auto; background: rgba(255, 255, 255, 0.95); padding: 30px; border-radius: 15px; box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2); text-align: center;}
            h1 { color: #dc3545; }
            a.btn { background-color: #6a0dad; color: white; padding: 12px 25px; border-radius: 10px; text-decoration: none; font-weight: bold; display: inline-block; transition: background-color 0.3s, transform 0.2s, box-shadow 0.3s; }
            a.btn:active { transform: translateY(2px); box-shadow: 0 2px 5px rgba(0, 0, 0, 0.15); }
        </style>
    </head>
    <body>
        <div class="container">
            <h1>Funcionário não encontrado!</h1>
            <p>O ID (<?= $id ?>) não corresponde a nenhum funcionário registrado.</p>
            <a href="index.php" class="btn">Voltar para a listagem</a>
        </div>
    </body>
    </html>
    <?php
    exit;
}

$funcionario = $resultado->fetch_assoc();

$stmt->close();
$conexao->close();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agenda de Funcionários | Edição</title>
    <style>
        /* Cores Lilas/Roxo */
        :root {
            --primary-color: #6a0dad; 
            --secondary-color: #8a2be2; 
            --bg-start-color: #e6e6fa;  
            --bg-end-color: #d8bfd8;    
            --text-color: #333;
        }

        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, var(--bg-start-color) 0%, var(--bg-end-color) 100%);
            color: var(--text-color);
            margin: 0;
            padding: 20px;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center; 
        }

        .container {
            max-width: 600px; 
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.95);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        }

        h1 {
            color: var(--primary-color);
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid var(--secondary-color);
            padding-bottom: 10px;
        }
        
        /* Estilos de Formulário */
        label { display: block; margin-bottom: 8px; font-weight: bold; color: var(--primary-color); }
        input[type="text"], input[type="email"], select {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid var(--secondary-color);
            border-radius: 8px;
            box-sizing: border-box;
            transition: border-color 0.3s, box-shadow 0.3s;
        }
        input:focus, select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 8px rgba(106, 13, 173, 0.4);
            outline: none;
        }
        
        /* Botões */
        .botoes { display: flex; gap: 15px; margin-top: 25px; justify-content: center; }
        button, a.btn {
            padding: 12px 25px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: bold;
            text-decoration: none;
            text-align: center;
            flex-grow: 1;
            max-width: 200px;
            transition: background-color 0.3s, transform 0.2s, box-shadow 0.3s;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }
        button:active, a.btn:active {
            transform: translateY(2px);
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.15);
        }

        /* Botão Atualizar (Amarelo) */
        .btn-atualizar { 
            background-color: #ffc107; 
            color: var(--primary-color);
        }
        .btn-atualizar:hover { 
            background-color: #e0a800;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
        }
        
        /* Botão Voltar */
        .btn-voltar { 
            background-color: #ccc;
            color: var(--text-color);
            line-height: 1;
        }
        .btn-voltar:hover { 
            background-color: #bbb;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Edição de Funcionário</h1>

        <form action="atualizar.php" method="post">
            
            <input type="hidden" name="id" value="<?= htmlspecialchars($funcionario['id']) ?>">
            
            <label for="nome">Nome:</label>
            <input type="text" id="nome" name="nome" required maxlength="100" value="<?= htmlspecialchars($funcionario['nome']) ?>">

            <label for="telefone">Telefone:</label>
            <input type="text" id="telefone" name="telefone" required maxlength="20" value="<?= htmlspecialchars($funcionario['telefone']) ?>"> 

            <label for="email">E-mail:</label>
            <input type="email" id="email" name="email" required maxlength="120" value="<?= htmlspecialchars($funcionario['email']) ?>">

            <label for="cargo">Cargo:</label>
            <input type="text" id="cargo" name="cargo" required maxlength="60" value="<?= htmlspecialchars($funcionario['cargo']) ?>">

            <label for="turno">Turno:</label>
            <select id="turno" name="turno" required>
                <option value="">Selecione o Turno</option>
                <?php $turnos = ['Manhã', 'Tarde', 'Noite']; ?>
                <?php foreach ($turnos as $t): ?>
                    <option value="<?= $t ?>" <?= ($t == $funcionario['turno'] ? 'selected' : '') ?>>
                        <?= $t ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <div class="botoes">
                <button type="submit" class="btn-atualizar"> Atualizar</button>
                <a href="index.php" class="btn btn-voltar">↩Voltar</a>
            </div>
        </form>
    </div>
</body>
</html>