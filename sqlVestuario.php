<?php
try {
    // Conexão
    $conexao = new PDO("mysql:host=localhost;dbname=db_fortnite", "root", "");
    $conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Verifica se POST está vazio
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        echo "error: Requisição inválida.";
        exit;
    }

    // Consulta SQL
    $sql = "INSERT INTO tb_vestiario 
        (nm_item, nm_raridade, nm_tipo, vl_custo_vbucks, dt_lancamento, cd_colaborador,
         ds_item, ic_status, nm_temporada, nm_autor)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conexao->prepare($sql);

    // Executa com os dados enviados
    $stmt->execute([
        $_POST['nm_item'],
        $_POST['nm_raridade'],
        $_POST['nm_tipo'],
        $_POST['vl_custo_vbucks'],
        $_POST['dt_lancamento'],
        $_POST['cd_colaborador'],
        $_POST['ds_item'],
        $_POST['ic_status'],
        $_POST['nm_temporada'],
        $_POST['nm_autor']
    ]);

    // Resposta de sucesso
    echo "success";

} catch (PDOException $e) {
    echo "error: " . $e->getMessage();
}
?>