<?php
session_start();
require 'conexao.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stm = $conexao->prepare('SELECT * FROM usuarios WHERE email = ?');
    $stm->execute([$_POST['email']]);
    $usuario = $stm->fetch(PDO::FETCH_ASSOC);
    if ($usuario && password_verify($_POST['senha'], $usuario['senha'])) {
        session_regenerate_id(true);
        $_SESSION['id_usuario'] = $usuario['id'];
        $_SESSION['nome'] = $usuario['nome'];
        header('Location: ofertas.php');
        exit;
    } else {
        echo 'E-mail ou senha incorretos!';
    }
}
?>
<meta charset="UTF-8">
<h2>Login</h2>
<form method="post">
    E-mail: <input type="email" name="email" required><br><br>
    Senha: <input type="password" name="senha" required><br><br>
    <input type="submit" value="Entrar">
</form>
<p><a href="cadastro.php">Cadastro</a></p>
<a href="ofertas.php">Ofertas</a>
