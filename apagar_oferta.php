<?php
session_start();
require 'conexao.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['id_usuario'])) {
    $stm = $conexao->prepare('DELETE FROM ofertas WHERE id = ? AND id_usuario = ?');
    $stm->execute([$_POST['id'], $_SESSION['id_usuario']]);
}
header('Location: ofertas.php');
exit;
