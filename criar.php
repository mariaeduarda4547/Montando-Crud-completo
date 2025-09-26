<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agenda de Funcionários | Cadastro</title>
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

        /* Botão Salvar */
        .btn-salvar { 
            background-color: var(--primary-color); 
            color: white;
        }
        .btn-salvar:hover { 
            background-color: var(--secondary-color);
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
        <h1>Cadastro de Funcionário</h1>

        <form action="salvar.php" method="post">
            
            <label for="nome">Nome:</label>
            <input type="text" id="nome" name="nome" required maxlength="100">

            <label for="telefone">Telefone:</label>
            <input type="text" id="telefone" name="telefone" required maxlength="20"> 

            <label for="email">E-mail:</label>
            <input type="email" id="email" name="email" required maxlength="120">

            <label for="cargo">Cargo:</label>
            <input type="text" id="cargo" name="cargo" required maxlength="60">

            <label for="turno">Turno:</label>
            <select id="turno" name="turno" required>
                <option value="">Selecione o Turno</option>
                <option value="Manhã">Manhã</option>
                <option value="Tarde">Tarde</option>
                <option value="Noite">Noite</option>
            </select>

            <div class="botoes">
                <button type="submit" class="btn-salvar"> Salvar</button>
                <a href="index.php" class="btn btn-voltar">↩ Voltar</a>
            </div>
        </form>
    </div>
</body>
</html>