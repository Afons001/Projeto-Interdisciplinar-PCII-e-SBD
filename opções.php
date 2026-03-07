<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu - Fortnite</title>
    <link rel="stylesheet" href="css/style.css">

    <style>
        body.dark-mode {
            background: #1a1a1a !important;
            color: #fff !important;
        }

        body.dark-mode .menu-content {
            background: rgba(0, 0, 0, 0.4);
            border-color: rgba(255, 255, 255, 0.2);
        }

        body.dark-mode .menu-tab.active {
            background: linear-gradient(180deg, #FFD700 0%, #CFA600 100%);
            color: #000;
        }

        .menu-container {
            width: 100%;
            max-width: 600px;
            margin-top: 120px;
        }

        .menu-tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
            justify-content: center;
        }

        .menu-tab {
            flex: 1;
            min-width: 140px;
            padding: 16px 10px;
            border: none;
            background: linear-gradient(180deg, #7BB3E8 0%, #5A9FD8 100%);
            color: white;
            font-size: 13px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            cursor: pointer;
            transition: all 0.3s;
            text-align: center;
        }

        .menu-tab:hover {
            background: linear-gradient(180deg, #8BC3F0 0%, #6BAFE8 100%);
            transform: translateY(-2px);
        }

        .menu-tab.active {
            background: linear-gradient(180deg, #FFD700 0%, #FFC700 100%);
            color: #333;
            font-weight: bold;
        }

        .menu-content {
            background: rgba(255, 255, 255, 0.1);
            border: 2px solid rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            padding: 30px;
            min-height: 300px;
            backdrop-filter: blur(10px);
        }

        .tab-content {
            display: none;
            color: white;
        }

        .tab-content.active {
            display: block;
            animation: fadeIn 0.3s;
        }

        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(10px);}
            to {opacity: 1; transform: translateY(0);}
        }

        .tab-content h2 {
            display: block;
            font-size: 24px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 20px;
            color: white;
            text-align: center;
        }

        .cadastro-opcoes,
        .consulta-opcoes,
        .config-opcoes {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
            margin-top: 20px;
        }

        .opcao-cadastro,
        .opcao-consulta,
        .opcao-config {
            flex: 1;
            min-width: 200px;
            max-width: 250px;
            padding: 30px 20px;
            background: linear-gradient(180deg, #7BB3E8 0%, #5A9FD8 100%);
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 8px;
            color: white;
            font-size: 18px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 2px;
            cursor: pointer;
            text-align: center;
            transition: all 0.3s;
        }

        .opcao-cadastro:hover,
        .opcao-consulta:hover,
        .opcao-config:hover {
            background: linear-gradient(180deg, #8BC3F0 0%, #6BAFE8 100%);
            transform: translateY(-5px);
            border-color: rgba(255, 255, 255, 0.5);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }

        .btn-sair {
            background: linear-gradient(180deg, #FF6B6B 0%, #EE5A5A 100%);
            color: white;
            padding: 18px;
            border: none;
            width: 100%;
            font-size: 16px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 2px;
            cursor: pointer;
            margin-top: 20px;
            transition: all 0.3s;
        }

        .btn-sair:hover {
            background: linear-gradient(180deg, #FF7B7B 0%, #FF6B6B 100%);
            transform: translateY(-2px);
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
        <div class="menu-tabs">
            <button class="menu-tab active" data-tab="cadastro">CADASTRO</button>
            <button class="menu-tab" data-tab="consulta">CONSULTA</button>
            <button class="menu-tab" data-tab="configuracoes">CONFIGURAÇÕES</button>
        </div>

        <div class="menu-content">

            <!-- CADASTRO -->
            <div id="cadastro" class="tab-content active">
                <h2>CADASTRO</h2>
                <div class="cadastro-opcoes">
                    <div class="opcao-cadastro" data-tipo="jogador">JOGADOR</div>
                    <div class="opcao-cadastro" data-tipo="funcionario">FUNCIONÁRIO</div>
                    <div class="opcao-cadastro" data-tipo="colaborador">COLABORADOR</div>
                    <div class="opcao-cadastro" data-tipo="vestiario">VESTIÁRIO</div>
                </div>
            </div>

            <!-- CONSULTA -->
            <div id="consulta" class="tab-content">
                <h2>CONSULTA</h2>
                <div class="consulta-opcoes">
                    <div class="opcao-consulta" data-tipo="jogador">JOGADOR</div>
                    <div class="opcao-consulta" data-tipo="funcionario">FUNCIONÁRIO</div>
                    <div class="opcao-consulta" data-tipo="colaborador">COLABORADOR</div>
                    <div class="opcao-consulta" data-tipo="vestiario">VESTIÁRIO</div>
                </div>
            </div>

            <!-- CONFIGURAÇÕES -->
            <div id="configuracoes" class="tab-content">
                <h2>CONFIGURAÇÕES</h2>

                <div class="config-opcoes">
                    <div class="opcao-config" id="btnTema">MUDAR TEMA</div>
                </div>
            </div>

        </div>

        <button class="btn-sair" onclick="window.location.href='index.php'">SAIR</button>
    </div>
</div>

<script>
    // Navegação entre abas
    document.querySelectorAll('.menu-tab').forEach(tab => {
        tab.addEventListener('click', () => {
            document.querySelectorAll('.menu-tab').forEach(t => t.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));

            tab.classList.add('active');
            document.getElementById(tab.getAttribute('data-tab')).classList.add('active');
        });
    });

    // Redirecionamento CADASTRO
    document.querySelectorAll('.opcao-cadastro').forEach(opcao => {
        opcao.addEventListener('click', () => {
            const tipo = opcao.getAttribute('data-tipo');
            const urls = {
                jogador: 'CadastroP.php',
                funcionario: 'CadastroF.php',
                colaborador: 'CadastroC.php',
                vestiario: 'CadastroV.php'
            };
            window.location.href = urls[tipo];
        });
    });

    // Redirecionamento CONSULTA
    document.querySelectorAll('.opcao-consulta').forEach(opcao => {
        opcao.addEventListener('click', () => {
            const tipo = opcao.getAttribute('data-tipo');
            const urls = {
                jogador: 'ConsultaP.php',
                funcionario: 'ConsultaF.php',
                colaborador: 'ConsultaC.php',
                vestiario: 'ConsultaV.php'
            };
            window.location.href = urls[tipo];
        });
    });

    // Tema Claro/Escuro
    document.getElementById("btnTema").addEventListener("click", () => {
        document.body.classList.toggle("dark-mode");
    });
</script>

</body>
</html>
