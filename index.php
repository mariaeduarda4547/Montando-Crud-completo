<?php require_once 'db.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agenda de Funcionários | Listagem</title>
    <style>
        /* Cores Lilas/Roxo */
        :root {
            --primary-color: #6a0dad;   /* Roxo Escuro Principal */
            --secondary-color: #8a2be2; /* Azul Violeta para destaque */
            --bg-start-color: #e6e6fa;  /* Lavanda clara para o início do degradê */
            --bg-end-color: #d8bfd8;    /* Thistle/Lilas mais rosado para o fim do degradê */
            --text-color: #333;
        }

        body {
            font-family: 'Arial', sans-serif;
            /* Degradê Lilas no fundo */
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
            max-width: 1100px; 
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

        /* Botão Novo */
        .btn-novo {
            background-color: var(--primary-color);
            color: white;
            margin-bottom: 20px;
            display: inline-block;
            padding: 12px 25px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: bold;
            transition: background-color 0.3s, transform 0.2s, box-shadow 0.3s;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }
        .btn-novo:hover {
            background-color: var(--secondary-color);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
        }
        .btn-novo:active {
            transform: translateY(2px);
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.15);
        }

        /* Tabela */
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: var(--secondary-color); color: white; font-weight: bold; }
        tr:nth-child(even) { background-color: #f8f5ff; }
        .aviso-vazio { text-align: center; color: gray; font-style: italic; padding: 15px; }
        
        /* Ações */
        .acoes a { margin-right: 15px; text-decoration: none; font-weight: bold; transition: color 0.3s; }
        .acoes .editar { color: var(--secondary-color); }
        .acoes .editar:hover { color: var(--primary-color); }
        .acoes .excluir { color: #dc3545; }
        .acoes .excluir:hover { color: #8b0000; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Agenda de Funcionários</h1>
        
        <a href="criar.php" class="btn-novo">Cadastrar novo</a>
        
        <?php
        $sql = "SELECT id, nome, telefone, email, cargo, turno FROM funcionarios ORDER BY criado_em DESC";
        $resultado = $conexao->query($sql);

        if ($resultado === false) {
            die("<div class='aviso erro'> Erro ao consultar o banco de dados: " . $conexao->error . "</div>");
        }
        ?>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Telefone</th>
                    <th>E-mail</th>
                    <th>Cargo</th>
                    <th>Turno</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($resultado->num_rows > 0): ?>
                    <?php while ($funcionario = $resultado->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($funcionario['id']) ?></td>
                        <td><?= htmlspecialchars($funcionario['nome']) ?></td>
                        <td><?= htmlspecialchars($funcionario['telefone']) ?></td>
                        <td><?= htmlspecialchars($funcionario['email']) ?></td>
                        <td><?= htmlspecialchars($funcionario['cargo']) ?></td>
                        <td><?= htmlspecialchars($funcionario['turno']) ?></td>
                        <td class="acoes">
                            <a href="editar.php?id=<?= $funcionario['id'] ?>" class="editar">Editar</a>
                            <a href="excluir.php?id=<?= $funcionario['id'] ?>" class="excluir"
                               onclick="return confirm('Tem certeza que deseja EXCLUIR o funcionário <?= addslashes($funcionario['nome']) ?>?')">
                               Excluir
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="aviso-vazio">Nenhum funcionário cadastrado.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
<?php
$conexao->close();
?>