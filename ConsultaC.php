<?php
$resultado = null;
$erro = null;

if (!empty($_POST['nome'])) {
    $nome = $_POST['nome'];

    try {
        $conexao = new PDO("mysql:host=localhost;dbname=db_fortnite", "root", "");
        $conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $sql = $conexao->prepare("SELECT * FROM tb_colaborador WHERE nm_colaborador = :nome");
        $sql->bindParam(':nome', $nome);
        $sql->execute();

        if ($sql->rowCount() > 0) {
            $resultado = $sql->fetch(PDO::FETCH_ASSOC);
        } else {
            $erro = "Nenhum colaborador encontrado com esse nome.";
        }

    } catch (PDOException $e) {
        $erro = "Erro ao consultar: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Consultar Colaborador</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
    body {
        margin: 0;
        padding: 0;
        background: linear-gradient(#2c84cc, #5aa8e8);
        font-family: Arial, sans-serif;
        color: white;
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        text-align: center;
    }

    .container {
        width: 420px;
        background: rgba(255, 255, 255, 0.12);
        padding: 40px;
        border-radius: 12px;
        backdrop-filter: blur(6px);
    }

    h1 {
        font-size: 36px;
        letter-spacing: 1px;
        margin-bottom: 30px;
    }

    label {
        font-size: 14px;
        text-align: left;
        display: block;
        margin-bottom: 5px;
    }

    input {
        width: 100%;
        padding: 14px;
        border: none;
        border-radius: 4px;
        background: rgb(235, 234, 228);
        margin-bottom: 20px;
        font-size: 15px;
        outline: none;
    }

    button {
        width: 100%;
        padding: 14px;
        border: none;
        border-radius: 4px;
        background: #82c0ff;
        color: #fff;
        font-weight: bold;
        font-size: 16px;
        cursor: pointer;
        transition: 0.2s;
        margin-top: 10px;
    }

    button:hover {
        background: #6ab1ff;
    }

    .btn-voltar {
        background: rgb(218, 67, 67);
    }

    .btn-voltar:hover {
        background: rgb(167, 6, 6);
    }

    table {
        width: 100%;
        margin-top: 30px;
        background: white;
        color: black;
        border-radius: 6px;
        overflow: hidden;
    }

    th, td {
        padding: 10px;
        border-bottom: 1px solid #ddd;
        font-size: 14px;
    }

    th {
        background: #e0e0e0;
        font-weight: bold;
    }

    .erro {
        background: #ff3b3b;
        padding: 15px;
        border-radius: 6px;
        margin-top: 20px;
        font-weight: bold;
    }
</style>

</head>
<body>

<div class="container">

    <h1>Consultar Colaborador</h1>

    <form method="POST">
        <label>Digite o Nome:</label>
        <input type="text" name="nome" placeholder="Ex: Adidas" required>

        <button type="submit">BUSCAR</button>
    </form>

    <?php if ($erro): ?>
        <div class="erro"><?= $erro ?></div>
    <?php endif; ?>

    <?php if ($resultado): ?>
        <table>
            <tr><th>ID</th><td><?= $resultado['id_colaborador'] ?></td></tr>
            <tr><th>Nome</th><td><?= $resultado['nm_colaborador'] ?></td></tr>
            <tr><th>CNPJ/CPF</th><td><?= $resultado['cd_cnpj_cpf'] ?></td></tr>
            <tr><th>Tipo</th><td><?= $resultado['ds_tipo_parceria'] ?></td></tr>
            <tr><th>Data de Início</th><td><?= $resultado['dt_inicio'] ?></td></tr>
            <tr><th>Data de Fim</th><td><?= $resultado['dt_fim'] ?></td></tr>
            <tr><th>Valor do Contrato</th><td><?= $resultado['vl_contrato'] ?></td></tr>
            <tr><th>País</th><td><?= $resultado['nm_pais'] ?></td></tr>
            <tr><th>Telefone</th><td><?= $resultado['cd_telefone'] ?></td></tr>
            <tr><th>Email</th><td><?= $resultado['nm_email'] ?></td></tr>
            <tr><th>Categoria</th><td><?= $resultado['nm_categoria'] ?></td></tr>
            <tr><th>Observações</th><td><?= $resultado['ds_observacoes'] ?></td></tr>
        </table>
    <?php endif; ?>

    <button class="btn-voltar" onclick="window.location.href='opções.php'">
        VOLTAR
    </button>

</div>

</body>
</html>
