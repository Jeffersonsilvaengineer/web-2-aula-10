<?php
session_start();
require 'conexao.php';
$id = (int) ($_GET['id'] ?? 0);
$stm = $conexao->prepare('SELECT * FROM ofertas WHERE id = ?');
$stm->execute([$id]);
$oferta = $stm->fetch(PDO::FETCH_ASSOC);
if (!$oferta) {
    echo 'Oferta não encontrada. <a href="ofertas.php">Voltar</a>';
    exit;
}
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['id_usuario'])) {
    if (isset($_POST['comentario']) && trim($_POST['comentario']) != '') {
        $stm = $conexao->prepare('INSERT INTO comentarios (id_usuario, id_oferta, comentario) VALUES (?, ?, ?)');
        $stm->execute([$_SESSION['id_usuario'], $id, $_POST['comentario']]);
    }
    header('Location: oferta.php?id=' . $id);
    exit;
}
$stm = $conexao->prepare('SELECT comentarios.*, usuarios.nome FROM comentarios JOIN usuarios ON comentarios.id_usuario = usuarios.id WHERE id_oferta = ? ORDER BY comentarios.id DESC');
$stm->execute([$id]);
?>
<meta charset="UTF-8">
<h2><?= htmlspecialchars($oferta['nome']) ?></h2>
<img src="<?= htmlspecialchars($oferta['foto']) ?>" width="200" alt="Foto da oferta"><br>
<p><?= htmlspecialchars($oferta['descricao']) ?></p>
<p>R$ <?= number_format($oferta['valor'], 2, ',', '.') ?></p>
<p><a href="<?= htmlspecialchars($oferta['link']) ?>">Link da oferta</a></p>
<?php if (isset($_SESSION['id_usuario']) && $_SESSION['id_usuario'] == $oferta['id_usuario']) { ?>
    <form method="post" action="apagar_oferta.php">
        <input type="hidden" name="id" value="<?= $id ?>">
        <input type="submit" value="Apagar oferta">
    </form>
<?php } ?>
<h3>Comentários</h3>
<?php if (isset($_SESSION['id_usuario'])) { ?>
    <form method="post">
        <textarea name="comentario" required></textarea><br>
        <input type="submit" value="Comentar">
    </form>
<?php } else { ?>
    <p><a href="login.php">Faça login para comentar</a></p>
<?php } ?>
<?php while ($comentario = $stm->fetch(PDO::FETCH_ASSOC)) { ?>
    <p><?= htmlspecialchars($comentario['nome']) ?>: <?= htmlspecialchars($comentario['comentario']) ?></p>
    <?php if (isset($_SESSION['id_usuario']) && $_SESSION['id_usuario'] == $comentario['id_usuario']) { ?>
        <form method="post" action="apagar_comentario.php">
            <input type="hidden" name="id" value="<?= $comentario['id'] ?>">
            <input type="hidden" name="id_oferta" value="<?= $id ?>">
            <input type="submit" value="Apagar comentário">
        </form>
    <?php } ?>
<?php } ?>
<p><a href="ofertas.php">Voltar</a></p>
