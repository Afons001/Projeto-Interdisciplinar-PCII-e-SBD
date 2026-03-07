<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cadastro de Colaborador - Fortnite</title>
<link rel="stylesheet" href="css/style.css">

<style>
    .menu-container {
        width: 100%;
        max-width: 600px;
        margin-top: 120px;
    }
    .menu-content {
        background: rgba(255, 255, 255, 0.1);
        border: 2px solid rgba(255, 255, 255, 0.2);
        border-radius: 8px;
        padding: 30px;
        min-height: 300px;
        backdrop-filter: blur(10px);
    }
    .form-cadastro {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }
    .form-row {
        display: flex;
        gap: 15px;
        align-items: center;
    }
    .form-row label {
        min-width: 100px;
        color: white;
        font-weight: bold;
        font-size: 14px;
    }
    .form-row input,
    .form-row select,
    .form-row textarea {
        flex: 1;
        padding: 12px;
        border: 1px solid rgba(255, 255, 255, 0.3);
        background: rgba(255, 255, 255, 0.9);
        color: #333;
        font-size: 14px;
        border-radius: 4px;
    }
    .btn-cadastrar {
        background: linear-gradient(180deg, #7BB3E8 0%, #5A9FD8 100%);
        color: white;
        padding: 16px;
        border: none;
        font-size: 16px;
        font-weight: bold;
        text-transform: uppercase;
        letter-spacing: 2px;
        cursor: pointer;
        margin-top: 10px;
        transition: all 0.3s;
    }
    .btn-voltar {
        background: linear-gradient(180deg, #999 0%, #777 100%);
        color: white;
        padding: 16px;
        border: none;
        font-size: 16px;
        font-weight: bold;
        text-transform: uppercase;
        cursor: pointer;
        margin-top: 10px;
    }
    h2 {
        color: white;
        text-align: center;
        margin-bottom: 20px;
    }
</style>
</head>

<body>
<div class="logo-container">
    <div class="epic-logo">
        <div class="logo-text">EPIC</div>
        <div class="logo-text-small">GAMES</div>
        <div class="logo-arrow">▼</div>
    </div>
</div>

<div class="container">
    <div class="menu-container">
        <div class="menu-content">

            <h2>CADASTRO DE COLABORADOR</h2>

            <form method="POST" class="form-cadastro">

                <div class="form-row">
                    <label for="nm_colaborador">Nome:</label>
                    <input type="text" id="nm_colaborador" name="nm_colaborador" required>
                </div>

                <div class="form-row">
                    <label for="cd_cnpj_cpf">CNPJ/CPF:</label>
                    <input type="text" id="cd_cnpj_cpf" name="cd_cnpj_cpf" required>
                </div>

                <div class="form-row">
                    <label for="ds_tipo_parceria">Tipo de Parceria:</label>
                    <input type="text" id="ds_tipo_parceria" name="ds_tipo_parceria" required>
                </div>

                <div class="form-row">
                    <label for="dt_inicio">Data de Início:</label>
                    <input type="date" id="dt_inicio" name="dt_inicio" required>
                </div>

                <div class="form-row">
                    <label for="dt_fim">Data de Fim:</label>
                    <input type="date" id="dt_fim" name="dt_fim" required>
                </div>

                <div class="form-row">
                    <label for="vl_contrato">Valor do Contrato:</label>
                    <input type="number" id="vl_contrato" name="vl_contrato" min="0" step="0.01" required>
                </div>

                <div class="form-row">
                    <label for="nm_email">Email:</label>
                    <input type="email" id="nm_email" name="nm_email" required>
                </div>

                <div class="form-row">
                    <label for="cd_telefone">Telefone:</label>
                    <input type="text" id="cd_telefone" name="cd_telefone" required>
                </div>

                <div class="form-row">
                    <label for="nm_pais">País:</label>
                    <input type="text" id="nm_pais" name="nm_pais" required>
                </div>

                <div class="form-row">
                    <label for="nm_categoria">Categoria:</label>
                    <input type="text" id="nm_categoria" name="nm_categoria" required>
                </div>

                <div class="form-row">
                    <label for="ds_observacoes">Observações:</label>
                    <textarea id="ds_observacoes" name="ds_observacoes"></textarea>
                </div>

                <button type="submit" class="btn-cadastrar">CADASTRAR</button>
                <button type="button" class="btn-voltar" onclick="window.location.href='opções.php'">VOLTAR</button>

            </form>
        </div>
    </div>
</div>

<script>
// CORRIGIDO: agora o JS encontra o formulário corretamente
document.querySelector(".form-cadastro").addEventListener("submit", function(e) {
    e.preventDefault();

    const form = this;
    const formData = new FormData(form);

    fetch("sqlColaborador.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.text())
    .then(data => {
        if (data.trim() === "success") {
            alert("Colaborador cadastrado com sucesso!");
            form.reset();
        } else {
            alert("Erro ao salvar: " + data);
        }
    })
    .catch(err => {
        alert("Erro ao salvar. Tente novamente.");
        console.error(err);
    });
});
</script>

</body>
</html>
