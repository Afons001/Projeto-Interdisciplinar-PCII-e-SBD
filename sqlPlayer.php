<?php
// Recebe as entradas de dados do form em variáveis
$nm_player      = $_POST["nm_player"];
$nm_nick        = $_POST["nm_nick"];
$nm_email       = $_POST["nm_email"];
$senha_hash     = $_POST["senha"];   // o form envia "senha", mas no BD o nome é senha_hash
$cd_cpf         = $_POST["cd_cpf"];
$dt_nascimento  = $_POST["dt_nascimento"];
$qt_vbucks      = $_POST["qt_vbucks"];
$qt_lvl         = $_POST["qt_lvl"];
$nm_plataforma  = $_POST["nm_plataforma"];
$nm_pais        = $_POST["nm_pais"];

// Conexão com o banco de dados
$con = new PDO("mysql:host=localhost;dbname=db_fortnite","root","");

// Cria a instrução de inserção de dados na tabela
$sql = "INSERT INTO tb_player 
        (nm_player, nm_nick, nm_email, senha_hash, cd_cpf, dt_nascimento, qt_vbucks, qt_lvl, nm_plataforma, nm_pais)
        VALUES 
        ('$nm_player', '$nm_nick', '$nm_email', '$senha_hash', '$cd_cpf', '$dt_nascimento', '$qt_vbucks', '$qt_lvl', '$nm_plataforma', '$nm_pais')";

// Executa a instrução no banco
try {
    $con->exec($sql);
    echo 'success';
} catch(PDOException $e) {
    echo 'error: ' . $e->getMessage();
}
?>
