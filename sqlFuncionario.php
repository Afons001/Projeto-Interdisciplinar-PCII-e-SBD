<?php
// sqlFuncionario.php
header('Content-Type: text/html; charset=utf-8');

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Acesso inválido.");
}

try {
    $con = new PDO("mysql:host=localhost;dbname=db_fortnite;charset=utf8mb4", "root", "");
    $con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Recebe e limpa os dados
    $nm_funcionario   = trim($_POST["nm_funcionario"] ?? '');
    $cd_cpf           = trim($_POST["cd_cpf"] ?? '');
    $nm_cargo         = trim($_POST["nm_cargo"] ?? '');
    $vl_salario       = str_replace(',', '.', $_POST["vl_salario"] ?? 0);
    $dt_admissao      = $_POST["dt_admissao"] ?? '';
    $nm_departamento  = trim($_POST["nm_departamento"] ?? '');
    $nm_email         = trim($_POST["nm_email"] ?? '');
    $cd_telefone      = trim($_POST["cd_telefone"] ?? '');
    $ic_status        = $_POST["ic_status"] ?? '';
    $nm_turno         = trim($_POST["nm_turno"] ?? '');
    $ds_observacoes   = trim($_POST["ds_observacoes"] ?? '');

    // Prepared statement (100% seguro contra SQL Injection)
    $sql = "INSERT INTO tb_funcionario 
            (nm_funcionario, cd_cpf, nm_cargo, vl_salario, dt_admissao, 
             nm_departamento, nm_email, cd_telefone, ic_status, nm_turno, ds_observacoes)
            VALUES 
            (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $con->prepare($sql);
    $stmt->execute([
        $nm_funcionario, $cd_cpf, $nm_cargo, $vl_salario, $dt_admissao,
        $nm_departamento, $nm_email, $cd_telefone, $ic_status, $nm_turno, $ds_observacoes
    ]);
    
    echo "success";

} catch (PDOException $e) {
    echo "error: " . $e->getMessage();
}
?>