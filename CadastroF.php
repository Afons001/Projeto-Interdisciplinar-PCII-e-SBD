<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Funcionário - Fortnite</title>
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

        .form-row input:focus,
        .form-row select:focus,
        .form-row textarea:focus {
            outline: none;
            border-color: #FFD700;
            background: white;
        }

        .form-row textarea {
            min-height: 80px;
            resize: vertical;
        }

        .btn-cadastrar {
            background: linear-gradient(180deg, #7BB3E8 0%, #5A9FD8 100%);
            color: white;
            padding: 16px;
            border: none;
            font-size: 16px;
            font-weight: bold;
            text-transform: uppercase;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-cadastrar:hover {
            background: linear-gradient(180deg, #8BC3F0 0%, #6BAFE8 100%);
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
            transition: 0.3s;
        }

        .btn-voltar:hover {
            background: linear-gradient(180deg, #AAA 0%, #888 100%);
        }

        h2 {
            font-size: 24px;
            font-weight: bold;
            text-transform: uppercase;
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

            <h2>CADASTRO DE FUNCIONÁRIO</h2>

            <form class="form-cadastro" method="POST">

                <div class="form-row">
                    <label for="nm_funcionario">Nome:</label>
                    <input type="text" id="nm_funcionario" name="nm_funcionario" required>
                </div>

                <div class="form-row">
                    <label for="cd_cpf">CPF:</label>
                    <input type="text" id="cd_cpf" name="cd_cpf" required>
                </div>

                <div class="form-row">
                    <label for="nm_cargo">Cargo:</label>
                    <input type="text" id="nm_cargo" name="nm_cargo" required>
                </div>

                <div class="form-row">
                    <label for="vl_salario">Salário:</label>
                    <input type="number" id="vl_salario" name="vl_salario" min="0" step="0.01" required>
                </div>

                <div class="form-row">
                    <label for="dt_admissao">Admissão:</label>
                    <input type="date" id="dt_admissao" name="dt_admissao" required>
                </div>

                <div class="form-row">
                    <label for="nm_departamento">Departamento:</label>
                    <input type="text" id="nm_departamento" name="nm_departamento" required>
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
                    <label for="ic_status">Status:</label>
                    <select id="ic_status" name="ic_status" required>
                        <option value="">Selecione...</option>
                        <option value="Ativo">Ativo</option>
                        <option value="Inativo">Inativo</option>
                    </select>
                </div>

                <div class="form-row">
                    <label for="nm_turno">Turno:</label>
                    <input type="text" id="nm_turno" name="nm_turno" required>
                </div>

                <div class="form-row">
                    <label for="ds_observacoes">Observações:</label>
                    <textarea id="ds_observacoes" name="ds_observacoes" placeholder="Digite observações..."></textarea>
                </div>

                <button type="submit" class="btn-cadastrar">CADASTRAR</button>
                <button type="button" class="btn-voltar" onclick="window.location.href='opções.php'">VOLTAR</button>

            </form>
        </div>
    </div>
</div>

<script>
document.querySelector(".form-cadastro").addEventListener("submit", function(e) {
    e.preventDefault();

    const form = this;
    const formData = new FormData(form);

    fetch("sqlFuncionario.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.text())
    .then(data => {
        if (data.trim() === "success") {
            alert("Funcionário cadastrado com sucesso!");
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
