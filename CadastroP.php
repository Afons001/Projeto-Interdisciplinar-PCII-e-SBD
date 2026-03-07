<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Jogador - Fortnite</title>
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
            min-width: 120px;
            color: white;
            font-weight: bold;
            font-size: 14px;
        }

        .form-row input,
        .form-row select {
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
            letter-spacing: 2px;
            cursor: pointer;
            margin-top: 10px;
            transition: all 0.3s;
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
                <h2>CADASTRO DE JOGADOR</h2>

                <!-- FORMULÁRIO AJUSTADO -->
                <form class="form-cadastro" id="formCadastro" method="POST" autocomplete="off">

                    <div class="form-row">
                        <label for="nm_player">Nome do Player:</label>
                        <input type="text" id="nm_player" name="nm_player" required>
                    </div>

                    <div class="form-row">
                        <label for="nm_nick">Nickname:</label>
                        <input type="text" id="nm_nick" name="nm_nick" required>
                    </div>

                    <div class="form-row">
                        <label for="nm_email">Email:</label>
                        <input type="email" id="nm_email" name="nm_email" autocomplete="off" required>
                    </div>

                    <div class="form-row">
                        <label for="senha">Senha:</label>
                        <input type="password" id="senha" name="senha" autocomplete="new-password" required>
                    </div>

                    <div class="form-row">
                        <label for="cd_cpf">CPF:</label>
                        <input type="text" id="cd_cpf" name="cd_cpf" required>
                    </div>

                    <div class="form-row">
                        <label for="dt_nascimento">Data de Nascimento:</label>
                        <input type="date" id="dt_nascimento" name="dt_nascimento" required>
                    </div>

                    <div class="form-row">
                        <label for="qt_vbucks">V-Bucks:</label>
                        <input type="number" id="qt_vbucks" name="qt_vbucks" min="0" value="0" required>
                    </div>

                    <div class="form-row">
                        <label for="qt_lvl">Nível:</label>
                        <input type="number" id="qt_lvl" name="qt_lvl" min="1" value="1" required>
                    </div>

                    <div class="form-row">
                        <label for="nm_plataforma">Plataforma:</label>
                        <select id="nm_plataforma" name="nm_plataforma" required>
                            <option value="">Selecione...</option>
                            <option value="PC">PC</option>
                            <option value="PlayStation">PlayStation</option>
                            <option value="Xbox">Xbox</option>
                            <option value="Nintendo Switch">Nintendo Switch</option>
                            <option value="Mobile">Mobile</option>
                        </select>
                    </div>

                    <div class="form-row">
                        <label for="nm_pais">País:</label>
                        <input type="text" id="nm_pais" name="nm_pais" required>
                    </div>

                    <button type="submit" class="btn-cadastrar">CADASTRAR</button>
                    <button type="button" class="btn-voltar" onclick="window.location.href='opções.php'">VOLTAR</button>

                </form>

            </div>
        </div>
    </div>

    <script>
        document.getElementById('formCadastro').addEventListener('submit', function(e) {
            e.preventDefault(); // Previne o comportamento padrão do formulário
            
            // Coleta os dados do formulário
            const formData = new FormData(this);
            
            // Faz a requisição AJAX
            fetch('sqlPlayer.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                if (data.trim() === 'success') {
                    // Exibe mensagem de sucesso
                    alert('Cadastro realizado com sucesso!');
                    // Limpa o formulário
                    document.getElementById('formCadastro').reset();
                } else {
                    // Exibe mensagem de erro
                    alert('Erro ao cadastrar: ' + data);
                }
            })
            .catch(error => {
                // Exibe mensagem de erro
                alert('Erro ao cadastrar. Tente novamente.');
                console.error('Erro:', error);
            });
        });
    </script>

</body>
</html>