<?php
require_once 'phpqrcode/qrlib.php';

if (!isset($_GET['id'])) {
    die("ID inválido");
}

$id = intval($_GET['id']);
$url = "http://localhost/seu-projeto/ver.php?id=" . $id; // ajuste o caminho

// Pasta para armazenar os QR Codes
$caminho = "qrcodes/";
if (!file_exists($caminho)) {
    mkdir($caminho);
}

$arquivo = $caminho . "qrcode_" . $id . ".png";

// Gerar QR Code
QRcode::png($url, $arquivo, QR_ECLEVEL_L, 5);

header('Content-Type: image/png');
readfile($arquivo);
