<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cadastro de Produto</title>
  <style>
    /* ---- ESTILO GERAL ---- */
    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(120deg, #0d5c2b, #1c8c4c);
      color: #333;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    /* ---- CONTAINER CENTRAL ---- */
    .form-container {
      background-color: #fff;
      padding: 40px 50px;
      border-radius: 16px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.2);
      text-align: center;
      width: 100%;
      max-width: 420px;
      transition: transform 0.3s;
    }

    .form-container:hover {
      transform: translateY(-5px);
    }

    /* ---- TÍTULO ---- */
    h2 {
      color: #1c8c4c;
      font-size: 26px;
      margin-bottom: 25px;
      font-weight: 600;
    }

    /* ---- CAMPOS DE ENTRADA ---- */
    input {
      width: 100%;
      padding: 14px;
      margin: 10px 0 18px 0;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 16px;
      transition: border-color 0.3s, box-shadow 0.3s;
    }

    input:focus {
      border-color: #1c8c4c;
      box-shadow: 0 0 6px rgba(28, 140, 76, 0.6);
      outline: none;
    }

    /* ---- BOTÃO ---- */
    button {
      width: 100%;
      padding: 14px;
      background-color: #1c8c4c;
      color: #fff;
      font-size: 18px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      transition: background-color 0.3s, transform 0.2s;
      font-weight: 500;
    }

    button:hover {
      background-color: #157a3f;
      transform: scale(1.05);
    }

    /* ---- MENSAGEM DE RESULTADO ---- */
    p {
      margin-top: 15px;
      font-weight: bold;
      color: #1c8c4c;
    }
  </style>
</head>

<body>
  <div class="form-container">
    <h2>Cadastro de Produto</h2>
    <form action="" method="post">
      <label>Nome:</label>
      <input type="text" name="nome" required>

      <label>Preço:</label>
      <input type="number" name="preco" step="0.01" required>

      <label>Quantidade:</label>
      <input type="number" name="quantidade" step="1" required>

      <label>Categoria:</label>
      <input type="text" name="categoria" required>

      <button type="submit">Cadastrar</button>
    </form>

    <?php
      include "classes.php";
      $cadProduto = new Produto("", "", "", "");
      if ($_SERVER["REQUEST_METHOD"] == "POST") {
          $produto = $_POST['nome'];
          $preco = $_POST['preco'];
          $quantidade = $_POST['quantidade'];
          $categoria = $_POST['categoria'];
          $cadProduto->setProduto($produto);
          $cadProduto->setPreco($preco);
          $cadProduto->setQuantidade($quantidade);
          $cadProduto->setCategoria($categoria);
          $cadProduto->insereProduto();
          echo "<p>Produto cadastrado com sucesso!</p>";
      }
    ?>
  </div>
</body>
</html>
