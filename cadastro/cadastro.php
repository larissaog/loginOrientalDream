<?php
require __DIR__ . '/../includes/db.php';
session_start();

$erro = '';
$ok = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Pegando os dados e limpando espaços
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $cpf = preg_replace('/\D/', '', $_POST['cpf'] ?? ''); // Remove pontos/traços
    $senha = trim($_POST['senha'] ?? '');
    $cep = preg_replace('/\D/', '', $_POST['cep'] ?? '');
    $genero = $_POST['genero'] ?? '';

    // Validação
    if (mb_strlen($nome) < 3) {
        $erro = 'Nome é obrigatório (mín. 3 caracteres).';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = 'E-mail inválido.';
    } elseif (strlen($cpf) !== 11) {
        $erro = 'CPF deve ter 11 dígitos.';
    } elseif (strlen($senha) < 4) {
        $erro = 'Senha deve ter no mínimo 4 caracteres.';
    } elseif (strlen($cep) !== 8) {
        $erro = 'CEP inválido.';
    } elseif (empty($genero)) {
        $erro = 'Selecione um gênero.';
    }

    // Se não houver erro, salva no banco
    if ($erro === '') {
        try {
            $hash = password_hash($senha, PASSWORD_DEFAULT);

            // Ajustado para a tabela 'cadastros'
            $sql = 'INSERT INTO cadastros (nome, email, cpf, senha, cep, genero) 
                    VALUES (:nome, :email, :cpf, :senha, :cep, :genero)';
            
            $stmt = db()->prepare($sql);
            $stmt->execute([
                ':nome'    => $nome,
                ':email'   => $email,
                ':cpf'     => $cpf,
                ':senha'   => $hash,
                ':cep'     => $cep,
                ':genero'  => $genero
            ]);

            $ok = true;
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                // Como agora temos e-mail e CPF únicos, precisamos checar qual duplicou
                if (strpos($e->getMessage(), 'uk_cpf') !== false) {
                    $erro = 'Este CPF já está cadastrado.';
                } else {
                    $erro = 'Este e-mail já está cadastrado.';
                }
            } else {
                $erro = 'Erro ao salvar: ' . $e->getMessage();
            }
        }
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro</title>
    <link rel="shortcut icon" href="../img/loguinho.png" type="image/x-icon">
    <link rel="stylesheet" href="cadastro.css">
</head>
<body>
    <header>
        <div class="saida">
           <a href="/orientaldream/index.php"> <img src="../cadastro/saida.png" alt="" class="imgsaida"></a>
        </div>
    </header>

    <section>
        <div class="pai">
            <div class="filho">
                <div class="img-logo">
                    <img src="../cadastro/logo.png" alt="" height="100px">
                </div>
                <div class="textoprincipal">
                    <h2>Bem-vindo(a) a Oriental Dream</h2>
                    <p>Logue com sua conta ou se cadastre para <br>Continuar navegando pelo nosso site!
                    </p>
                </div>

                <div class="redessociais">
                    <div class="google">
                        <img src="../cadastro/google.png" alt="">
                        <p class="redes-title">Entrar com Google</p>
                    </div>

                     <div class="facebook">
                        <img src="../cadastro/facebook.png" alt="">
                        <p class="redes-title">Entrar com Facebook</p>
                    </div>
                </div>

                <div class="ou">
                    <p>OU</p>
            </div>

            <!-- <div class="entrar">
                <form action="" method="post">
                    <label for="">
                        <input type="email" name="email" placeholder="Entre com seu email" required class="input-login"><br>
                    </label>
                    <label for="">
                        <input type="password" placeholder="Entre com sua senha" required class="input-login">
                    </label>
                </form>
            </div> -->

            <div class="recuperacao">
                <p>Esqueceu sua senha?</p>
                <p>Clique <a href="">aqui</a></p>
            </div>

        
        </div>

        <!-- cadastro -->
         <div class="filho1">
            <div style="text-align: center; margin-bottom: 10px;">
    <?php if ($erro): ?>
        <p style="color: #ff4d4d; background: #ffe6e6; padding: 10px; border-radius: 5px; font-weight: bold;">
            <?= htmlspecialchars($erro) ?>
        </p>
    <?php endif; ?>

    <?php if ($ok): ?>
        <p style="color: #126736; background: #eafff2; padding: 10px; border-radius: 5px; font-weight: bold;">
            Cadastro realizado com sucesso! <a href="../login/login.php">Faça login</a>
        </p>
    <?php endif; ?>
</div>
            <div class="titlecadastra">
                <h2 class="title-cadastro">Cadastre-se</h2>
            </div>

            <div class="inputs">
    <form action="" method="post"> 
        <label>
            <input type="text" name="nome" placeholder="Nome Completo" required class="intupsclass"> <br>
        </label>
        
        <label>
            <input type="email" name="email" placeholder="Email" required class="intupsclass"><br>
        </label>
        
        <div class="cpf">
            <input type="text" name="cpf" placeholder="CPF (somente números)" required class="intupsclass" maxlength="11">
        </div>

        <label>
            <input type="password" name="senha" placeholder="Senha" required class="intupsclass"><br>
        </label>
        
        <div class="cep">
            <input type="text" name="cep" placeholder="Insira seu cep" required class="intupsclasscep" maxlength="8"><br>
        </div>
       
        <div class="radio">
            <p class="titlegenero">Gênero</p>
            <div class="radios">
                <label><input type="radio" name="genero" value="Masculino"> Masculino</label>
                <label><input type="radio" name="genero" value="Feminino"> Feminino</label>
                <label><input type="radio" name="genero" value="Outros"> Outros</label>
            </div>
        </div>

        <div class="button">
            <button type="submit" class="button-cadastrar">Cadastrar-se</button>
        </div>
    </form>
</div>

                <div class="avisos">
                    <p>Ao clicar e Cadastra-se, você concorda com nossos <a href="">Termos Políticas de Privacidade <br>e Política  de Cookies.</a>Você poderá receber notificações 
                        <br> por SMS e cancelar isso quando quiser.</p>
                </div>

            
            </div>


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