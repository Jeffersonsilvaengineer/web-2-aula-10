<?php
session_start();
require 'conexao.php';
$id_oferta = (int) ($_POST['id_oferta'] ?? 0);
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['id_usuario'])) {
    $stm = $conexao->prepare('DELETE FROM comentarios WHERE id = ? AND id_oferta = ? AND id_usuario = ?');
    $stm->execute([$_POST['id'], $id_oferta, $_SESSION['id_usuario']]);
}
header('Location: oferta.php?id=' . $id_oferta);
exit;
