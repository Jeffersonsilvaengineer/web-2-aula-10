<?php
session_start();
require 'conexao.php';
if (!isset($_SESSION['id_usuario'])) {
    header('Location: login.php');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $foto = $_POST['foto'];
    $link = $_POST['link'];
    if (!in_array(parse_url($foto, PHP_URL_SCHEME), ['http', 'https']) || !in_array(parse_url($link, PHP_URL_SCHEME), ['http', 'https'])) {
        echo 'Informe links HTTP ou HTTPS.';
    } elseif (!is_numeric($_POST['valor']) || $_POST['valor'] < 0) {
        echo 'Valor inválido!';
    } else {
        $stm = $conexao->prepare('INSERT INTO ofertas (id_usuario, nome, descricao, foto, link, valor) VALUES (?, ?, ?, ?, ?, ?)');
        $stm->execute([$_SESSION['id_usuario'], $_POST['nome'], $_POST['descricao'], $foto, $link, $_POST['valor']]);
        header('Location: ofertas.php');
        exit;
    }
}
?>
<meta charset="UTF-8">
<h2>Nova oferta</h2>
<form method="post">
    Nome: <input name="nome" required><br><br>
    Descrição: <textarea name="descricao" required></textarea><br><br>
    Foto (endereço da imagem): <input type="url" name="foto" required><br><br>
    Link da oferta: <input type="url" name="link" required><br><br>
    Valor: <input type="number" name="valor" min="0" step="0.01" required><br><br>
    <input type="submit" value="Salvar oferta">
</form>
<p><a href="ofertas.php">Voltar</a></p>
