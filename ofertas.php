<?php
session_start();
require 'conexao.php';
$stm = $conexao->prepare('SELECT * FROM ofertas ORDER BY id DESC');
$stm->execute();
?>
<meta charset="UTF-8">
<h1>Barrefertas</h1>
<?php if (isset($_SESSION['nome'])) { ?>
    Olá, <?= htmlspecialchars($_SESSION['nome']) ?>!
    <p><a href="nova_oferta.php">Nova oferta</a> | <a href="sair.php">Sair</a></p>
<?php } else { ?>
    <p><a href="cadastro.php">Cadastro</a> | <a href="login.php">Login</a></p>
<?php } ?>
<h2>Ofertas</h2>
<?php while ($oferta = $stm->fetch(PDO::FETCH_ASSOC)) { ?>
    <a href="oferta.php?id=<?= $oferta['id'] ?>"><img src="<?= htmlspecialchars($oferta['foto']) ?>" width="150" alt="<?= htmlspecialchars($oferta['nome']) ?>"></a><br>
    <?= htmlspecialchars($oferta['nome']) ?><br>
    R$ <?= number_format($oferta['valor'], 2, ',', '.') ?><hr>
<?php } ?>
