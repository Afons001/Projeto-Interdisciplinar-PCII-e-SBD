<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Vestiário - Fortnite</title>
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
        .form-row textarea {
            resize: vertical;
            min-height: 80px;
            font-family: Arial, sans-serif;
        }
        .btn-cadastrar, .btn-voltar {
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
        }
        h2 {
            font-size: 24px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 20px;
            color: white;
            text-align: center;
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
                <h2>CADASTRO DE VESTIÁRIO</h2>

                <form method="POST" action="sqlVestuario.php">

                    <div class="form-row">
                        <label for="nm_item">Nome do Item:</label>
                        <input type="text" id="nm_item" name="nm_item" required>
                    </div>
                    <br>
                    <div class="form-row">
                        <label for="nm_raridade">Raridade:</label>
                        <select id="nm_raridade" name="nm_raridade" required>
                            <option value="">Selecione...</option>
                            <option value="Comum">Comum</option>
                            <option value="Incomum">Incomum</option>
                            <option value="Raro">Raro</option>
                            <option value="Épico">Épico</option>
                            <option value="Lendário">Lendário</option>
                            <option value="Série Ícones">Série Ícones</option>
                            <option value="Lenda dos Jogos">Lenda dos Jogos</option>
                        </select>
                    </div>
                    <br>
                    <div class="form-row">
                        <label for="nm_tipo">Tipo:</label>
                        <input type="text" id="nm_tipo" name="nm_tipo">
                    </div>
                    <br>
                    <div class="form-row">
                        <label for="vl_custo_vbucks">Custo V-Bucks:</label>
                        <input type="number" id="vl_custo_vbucks" name="vl_custo_vbucks" min="0" required>
                    </div>
                    <br>
                    <div class="form-row">
                        <label for="dt_lancamento">Data de Lançamento:</label>
                        <input type="date" id="dt_lancamento" name="dt_lancamento" required>
                    </div>
                    <br>
                    <div class="form-row">
                        <label for="cd_colaborador">Colaborador:</label>
                        <select id="cd_colaborador" name="cd_colaborador" required>
                            <option value="">Selecione um colaborador...</option>
                            <?php
                                try {
                                    $con = new PDO("mysql:host=localhost;dbname=db_fortnite;charset=utf8mb4", "root", "Admin2025!");
                                    $stmt = $con->query("SELECT id_colaborador, nm_colaborador FROM tb_colaborador ORDER BY nm_colaborador");
                                    
                                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                        echo '<option value="'.$row['id_colaborador'].'">'.$row['nm_colaborador'].'</option>';
                                    }
                                } catch (Exception $e) {
                                    echo '<option value="">Erro ao carregar colaboradores</option>';
                                }
                            ?>
                        </select>
                    </div>
                    <br>
                    <div class="form-row">
                        <label for="ds_item">Descrição:</label>
                        <textarea id="ds_item" name="ds_item" placeholder="Digite a descrição do item..."></textarea>
                    </div>
                    <br>
                    <div class="form-row">
                        <label for="ic_status">Status:</label>
                        <select id="ic_status" name="ic_status" required>
                            <option value="">Selecione...</option>
                            <option value="Disponível">Disponível</option>
                            <option value="Indisponível">Indisponível</option>
                        </select>
                    </div>
                    <br>
                    <div class="form-row">
                        <label for="nm_temporada">Temporada:</label>
                        <input type="text" id="nm_temporada" name="nm_temporada" required>
                    </div>
                    <br>
                    <div class="form-row">
                        <label for="nm_autor">Autor:</label>
                        <input type="text" id="nm_autor" name="nm_autor" required>
                    </div>
                    <br>

                    <button type="submit" class="btn-cadastrar">CADASTRAR</button>
                    <button type="button" class="btn-voltar" onclick="window.location.href='opções.php'">VOLTAR</button>

                </form>
            </div>
        </div>
    </div>

    <div class="footer">
        <div class="footer-left">v1.0</div>
        <div class="footer-right">
            <a href="https://www.epicgames.com" target="_blank" class="footer-logo">EPIC GAMES</a>
        </div>
    </div>
</body>
<script>
document.querySelector("form").addEventListener("submit", function(e) {
    e.preventDefault();

    let formData = new FormData(this);

    fetch("sqlVestuario.php", {
        method: "POST",
        body: formData
    })
    .then(response => response.text())
    .then(data => {
        let texto = data.trim();

        if (texto === "success") {
            alert("Item cadastrado com sucesso!");
            document.querySelector("form").reset();
        } else {
            alert("Erro ao cadastrar: " + texto);
        }
    })
    .catch(err => {
        alert("Erro ao enviar dados.");
        console.error(err);
    });
});
</script>
</html>
