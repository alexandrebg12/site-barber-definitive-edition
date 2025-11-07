<?php
require_once 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: html.html');
    exit;
}

$nome = isset($_POST['nome']) ? trim($_POST['nome']) : '';
$telefone = isset($_POST['telefone']) ? trim($_POST['telefone']) : '';
$servico = isset($_POST['servico']) ? trim($_POST['servico']) : '';
$data = isset($_POST['data']) ? trim($_POST['data']) : '';
$hora = isset($_POST['hora']) ? trim($_POST['hora']) : '';

if ($nome === '' || $telefone === '' || $servico === '' || $data === '' || $hora === '') {
    header('Location: html.html?status=validation_error');
    exit;
}

$sql = "INSERT INTO agendamentos (nome, telefone, servico, data_agendamento, hora, criado_em) VALUES (?, ?, ?, ?, ?, NOW())";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    header('Location: html.html?status=error');
    exit;
}

if (!$stmt->bind_param('sssss', $nome, $telefone, $servico, $data, $hora)) {
    header('Location: html.html?status=error');
    exit;
}

if (!$stmt->execute()) {
    $stmt->close();
    header('Location: html.html?status=error');
    exit;
}

$stmt->close();
$conn->close();

header('Location: html.html?status=success');
exit;
?>