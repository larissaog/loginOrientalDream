<?php
require __DIR__ . '/../includes/db.php';
session_start();

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $senha = trim($_POST['senha'] ?? '');

    if ($email !== '' && $senha !== '') {
        try {
            $pdo = db();
            // Buscamos o usuário pelo e-mail na tabela 'cadastros'
            $sql = "SELECT * FROM cadastros WHERE email = :email LIMIT 1";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':email' => $email]);
            $usuario = $stmt->fetch();

            // Verificamos se o usuário existe e se a senha está correta
            if ($usuario && password_verify($senha, $usuario['senha'])) {
                // Login com sucesso! Guardamos os dados na sessão
                $_SESSION['usuario_id'] = $usuario['id'];
                $_SESSION['usuario_nome'] = $usuario['nome'];

                // Redireciona para a página principal
            if (isset($_SESSION['redirect_after_login'])) {

    $redirect = $_SESSION['redirect_after_login'];

    unset($_SESSION['redirect_after_login']);

    header("Location: $redirect");
    exit;
}
if (isset($_SESSION['redirect_after_login'])) {

    $redirect = $_SESSION['redirect_after_login'];

    unset($_SESSION['redirect_after_login']);

    header("Location: $redirect");

    exit;
}
// isso existia
 header('Location: /orientaldream/index.php');
exit;
// isso exitia
            } else {
                $erro = "E-mail ou senha incorretos.";
            }
        } catch (PDOException $e) {
            $erro = "Erro no sistema: " . $e->getMessage();
        }
    } else {
        $erro = "Preencha todos os campos.";
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="shortcut icon" href="/img/loguinho.png" type="image/x-icon">
    <link rel="stylesheet" href="login.css">
</head>
<body>
    <header>
        <div class="saida">
           <a href="/orientaldream/index.php"> <img src="../login/saida.png" alt="" class="imgsaida"></a>
        </div>
    </header>

    <section>
        
            <div class="login">
                <div class="img-logo">
                    <img src="../login/logo.png" alt="" height="100px">
                </div>
                <div class="textoprincipal">
                    <h2>Bem-vindo(a) a Oriental Dream</h2>
                    <p class="p-login">Logue com sua conta para acessar nosso conteúdo <br>ou continuar navegando pelo nosso site!
                    </p>
                </div>
                <div class="inputs">
    <?php if ($erro): ?>
        <p style="color: #ff4d4d; text-align: center; font-weight: bold;"><?= htmlspecialchars($erro) ?></p>
    <?php endif; ?>

    <form action="" method="post">
        <label>
            <input type="email" name="email" placeholder="Entre com seu email" required class="input-login"><br>
        </label>
        <label>
            <input type="password" name="senha" placeholder="Entre com sua senha" required class="input-login"><br>
        </label>
        
        <div class="button-login">
            <button type="submit" class="button-principal">Entrar</button>
        </div>
    </form>
    
    <a href=""><p>Esqueceu sua senha?</p></a>
</div>
                
                <hr class="linha">

                <div class="redessociais">
                    <div class="google">
                        <img src="../login/google.png" alt="">
                        <p class="redes-title">Entrar com Google</p>
                    </div>

                     <div class="facebook">
                        <img src="../login/facebook.png" alt="">
                        <p class="redes-title">Entrar com Facebook</p>
                    </div>
                </div>

                <div class="cadastro">
                    <p class="pcadastro">Não tem uma conta?</p>
                    <a href="../cadastro/cadastro.php" class="link">Cadastra-se aqui.</a>
                </div>

              
        
        </div>
    </section>

     <footer>
        <div class="namefooter">
            <p>Oriental Dream | Sonho Oriental ©</p>
        </div>
    </footer>
      
    
    
</body>
</html>