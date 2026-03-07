<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Fortnite</title>
    <link rel="stylesheet" href="css/style.css">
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
        <div class="login-box">
            <!-- Formulário de Login -->
            <div id="loginForm" class="form-container">
                <form id="login">
                    <div class="input-group">
                        <label for="loginUsername">USUÁRIO</label>
                        <input type="text" id="loginUsername" class="input-yellow" required>
                    </div>
                    <div class="input-group">
                        <label for="loginPassword">SENHA</label>
                        <div class="password-container">
                            <input type="password" id="loginPassword" class="input-blue" required>
                            <button type="button" id="togglePassword" class="toggle-password">👁️</button>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <span class="btn-text">ENTRAR</span>
                    </button>
                </form>
                <div id="loginMessage" class="message"></div>
            </div>

    <div class="footer">
        <div class="footer-left">v1.0</div>
        <div class="footer-right">
            <a href="https://www.epicgames.com" target="_blank" class="footer-logo">EPIC GAMES</a>
        </div>
    </div>

    <script src="js/script.js"></script>
</body>
</html>