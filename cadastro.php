<?php
require 'conexao.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);
    $stm = $conexao->prepare('SELECT id FROM usuarios WHERE email = ?');
    $stm->execute([$email]);
    if ($stm->fetch()) {
        echo 'E-mail já cadastrado!';
    } else {
        $stm = $conexao->prepare('INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)');
        $stm->execute([$nome, $email, $senha]);
        echo 'Usuário cadastrado!';
    }
}
?>
<meta charset="UTF-8">
<h2>Cadastro</h2>
<form method="post">
    Nome: <input name="nome" required><br><br>
    E-mail: <input type="email" name="email" required><br><br>
    Senha: <input type="password" name="senha" required><br><br>
    <input type="submit" value="Cadastrar">
</form>
<p><a href="login.php">Login</a></p>
<a href="ofertas.php">Ofertas</a>
