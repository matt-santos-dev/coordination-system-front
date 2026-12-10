<?php
session_start();

// Captura a mensagem ANTES de limpar a sessão, senão o alerta nunca aparece
$mensagem = isset($_SESSION['mensagem']) ? $_SESSION['mensagem'] : null;

if(isset($_SESSION['acesso']) || isset($_SESSION['mensagem'])) {
    session_destroy();
}

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistema da Coordenação</title>
    
    <!-- Bootstrap CSS -->
    <link href="bootstrap/bootstrap.min.css" rel="stylesheet">
        
    <style>
        /* Fundo moderno com gradiente sutil no tom de verde escolar apagado */
        body {
            background: linear-gradient(135deg, #f4f7f5 0%, #e8eee9 100%);
            min-height: 100vh;
        }
        
        /* Container centralizado com cantos limpos e sombra suave */
        .login-container {
            max-width: 850px;
            background-color: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(25, 135, 84, 0.06), 0 5px 15px rgba(0, 0, 0, 0.04);
        }
        
        .img-sidebar {
            object-fit: cover;
            width: 100%;
            height: 100%;
            min-height: 450px;
        }

        /* Ajuste fino para os campos flutuantes */
        .form-control:focus {
            border-color: #198754;
            box-shadow: 0 0 0 0.25rem rgba(25, 135, 84, 0.15);
        }
    </style>
</head>
<body>

    <!-- Container Flex que centraliza o card em qualquer resolução de tela -->
    <div class="container min-vh-100 d-flex align-items-center justify-content-center p-3">
        
        <div class="row g-0 login-container w-100">
            
            <!-- Coluna da Imagem Lateral -->
            <div class="col-md-6 d-none d-md-block bg-light">
                <img src="imagens/jaime_logo.png" alt="Logo Jaime" class="img-sidebar">
            </div>
            
            <!-- Coluna do Formulário Clean -->
            <div class="col-md-6 d-flex align-items-center p-4 p-lg-5">
                <form class="w-100" action="valida_login.php" method="POST">

                    <h1 class="h3 mb-1 fw-bold text-dark text-center">Acesso ao Sistema</h1>
                    <p class="text-secondary small text-center mb-4">Coordenação Pedagógica</p>
                    
                    <!-- Campo Usuário (Sem ícones) -->
                    <div class="form-floating mb-2">
                        <input type="text" name="usuario" class="form-control" id="floatingInput" placeholder="Usuário" required autocomplete="off">
                        <label for="floatingInput" class="text-secondary">Usuário</label>
                    </div>
                    
                    <!-- Campo Senha (Sem ícones) -->
                    <div class="form-floating mb-4">
                        <input type="password" name="senha" class="form-control" id="floatingPassword" placeholder="Senha" required>
                        <label for="floatingPassword" class="text-secondary">Senha</label>
                    </div>

                    <!-- Botão Entrar Retangular Padrão do Sistema -->
                    <div class="d-grid">
                        <button class="btn btn-success btn-lg fw-semibold fs-6 py-2.5 rounded-1" type="submit">
                            Entrar
                        </button>                           
                    </div>

                    <!-- Alerta de Erro de Login Limpo -->
                    <?php if (isset($mensagem)) { ?>
                        <div id="mensagem" class="alert alert-danger mt-3 mb-0 text-center border-0 rounded-1 py-2.5 small fw-medium" role="alert">
                            <?php echo htmlspecialchars($mensagem); ?>
                        </div>
                    <?php } ?>
    
                 </form>
            </div>

        </div>
    </div>

    <!-- Bootstrap Bundle JS -->
    <script src="bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js"></script>

    <!-- Script de temporização mantido -->
    <script>
        setTimeout(function() {
            var mensagem = document.getElementById('mensagem');
            if (mensagem) {
                mensagem.style.display = 'none';
            }
        }, 3000);
    </script>
</body>
</html>
