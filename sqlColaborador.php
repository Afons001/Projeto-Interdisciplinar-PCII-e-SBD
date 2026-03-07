<?php
// sqlColaborador.php CORRIGIDO
header('Content-Type: text/html; charset=utf-8');

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Acesso inválido.");
}

try {
    $con = new PDO("mysql:host=localhost;dbname=db_fortnite;charset=utf8mb4", "root", "");
    $con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Recebe e limpa os dados
    $nm_colaborador = trim($_POST["nm_colaborador"] ?? '');
    $cd_cnpj_cpf = preg_replace('/\D/', '', ($_POST["cd_cnpj_cpf"] ?? '')); // remove traços/pontos
    $ds_tipo_parceria = trim($_POST["ds_tipo_parceria"] ?? '');
    $dt_inicio = $_POST["dt_inicio"] ?? '';
    $dt_fim = $_POST["dt_fim"] ?? '';
    $vl_contrato = str_replace(',', '.', $_POST["vl_contrato"] ?? 0);
    $nm_pais = trim($_POST["nm_pais"] ?? '');
    $nm_email = trim($_POST["nm_email"] ?? '');
    $cd_telefone = trim($_POST["cd_telefone"] ?? '');
    $nm_categoria = trim($_POST["nm_categoria"] ?? '');
    $ds_observacoes = trim($_POST["ds_observacoes"] ?? '');

    // ------------ TRATAMENTO CNPJ / CPF  ----------------
    $cd_cpf = null;
    $cd_cnpj = null;

    if (strlen($cd_cnpj_cpf) === 11) {
        $cd_cpf = $cd_cnpj_cpf;
    } elseif (strlen($cd_cnpj_cpf) === 14) {
        $cd_cnpj = $cd_cnpj_cpf;
    } else {
        die("error: CPF/CNPJ inválido.");
    }

    $sql = "INSERT INTO tb_colaborador 
        (nm_colaborador, cd_cpf, cd_cnpj, ds_tipo_parceria, dt_inicio, dt_fim, vl_contrato,
         nm_pais, nm_email, cd_telefone, nm_categoria, ds_observacoes)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $con->prepare($sql);
    $stmt->execute([
        $nm_colaborador,
        $cd_cpf,
        $cd_cnpj,
        $ds_tipo_parceria,
        $dt_inicio,
        $dt_fim,
        $vl_contrato,
        $nm_pais,
        $nm_email,
        $cd_telefone,
        $nm_categoria,
        $ds_observacoes
    ]);

    echo "success";

} catch (PDOException $e) {
    echo "error: " . $e->getMessage();
}
?>
