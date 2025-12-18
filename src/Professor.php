<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cadastro de Professores — Instituto Federal Fluminense</title>
  <style>
    :root {
      --accent: #005b96;
      --bg: #f6f8fb;
      --card: #ffffff;
      --text: #1e293b;
      --muted: #6b7280;
      font-family: "Segoe UI", Roboto, Arial, sans-serif;
    }
    * { box-sizing: border-box; }
    body {
      background: var(--bg);
      margin: 0;
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
    }
    .card {
      background: var(--card);
      padding: 30px 40px;
      border-radius: 16px;
      box-shadow: 0 6px 16px rgba(0, 0, 0, 0.08);
      max-width: 420px;
      width: 100%;
    }
    h2 {
      text-align: center;
      color: var(--accent);
      margin-bottom: 10px;
    }
    p {
      text-align: center;
      color: var(--muted);
      font-size: 0.95rem;
      margin-bottom: 20px;
    }
    form {
      display: flex;
      flex-direction: column;
      gap: 14px;
    }
    label {
      font-weight: 600;
      color: var(--text);
      font-size: 0.95rem;
    }
    input[type="text"] {
      padding: 10px 12px;
      border: 1px solid #cbd5e1;
      border-radius: 8px;
      font-size: 1rem;
      outline: none;
      transition: border-color 0.2s;
    }
    input[type="text"]:focus {
      border-color: var(--accent);
    }
    input[type="submit"] {
      background: var(--accent);
      color: white;
      border: none;
      padding: 12px;
      border-radius: 8px;
      font-weight: 600;
      cursor: pointer;
      font-size: 1rem;
      transition: background 0.2s;
    }
    input[type="submit"]:hover {
      background: #004270;
    }
    footer {
      margin-top: 14px;
      text-align: center;
      font-size: 0.85rem;
      color: var(--muted);
    }
  </style>
</head>
<body>
  <div class="card">
    <h2>Cadastro de Professores</h2>
    <p>Preencha os campos abaixo para registrar um novo professor.</p>
    <hr style="margin-bottom: 20px; border: none; border-top: 1px solid #e2e8f0;">

    <form method="POST">
      <label for="nome">Nome</label>
      <input type="text" id="nome" name="nome" required>

      <label for="curso">Curso</label>
      <input type="text" id="curso" name="curso" required>

      <label for="telefone">Telefone</label>
      <input type="text" id="telefone" name="telefone" required>

      <input type="submit" name="botao" value="Gravar Professor">
    </form>

    <footer>
      © Instituto Federal Fluminense — Sistema de Cadastro
    </footer>
  </div>
</body>
</html>


<?php
  
require __DIR__ . '/../config/bootstrap.php';

if (isset($_POST["botao"])) {

    // Criando as variáveis para manipulação dos dados
    $nome = $conexao->real_escape_string($_POST["nome"]);
    $curso = $conexao->real_escape_string($_POST["curso"]);
    $telefone = $conexao->real_escape_string($_POST["telefone"]);
    

    // Inserindo os dados na tabela
    $insere = "INSERT INTO Professores(nome, curso, telefone) VALUES ('$nome', '$curso', '$telefone')";
    if ($conexao->query($insere) === TRUE) {
        echo "<script>alert('Cadastro realizado com sucesso.');</script>";
    } else {
        echo "Erro: " . $conexao->error;
    }

    // Exibindo os dados da tabela
    $consulta = $conexao->query("SELECT * FROM Professores");
    if ($consulta->num_rows > 0) {
        while ($row = $consulta->fetch_assoc()) {
            echo "<br>Código: " . $row['codigo'];
            echo " - Nome: " . $row['nome'];
            echo " - Curso: " . $row['curso'];
            echo " - Telefone: " . $row['telefone'];
        }
    }

    // Encerrando a conexão
    $conexao->close();
}
?>
