<?php
require_once 'conexao.php';

$sql = "SELECT id, nome, telefone, servico, data_agendamento, hora, criado_em FROM agendamentos ORDER BY data_agendamento ASC, hora ASC";
$result = $conn->query($sql);
if ($result === false) {
    die("Erro na consulta: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Painel de Agendamentos</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Poppins', sans-serif; padding: 40px; background:#f4f4f4; }
        table { width:100%; border-collapse: collapse; background:#fff; }
        th, td { padding:12px; border-bottom:1px solid #ddd; text-align:center; }
        th { background:#222; color:#f0c36d; }
    </style>
</head>
<body>
    <h1><i class="fas fa-calendar-check"></i> Painel de Agendamentos</h1>
    <table>
        <tr>
            <th>ID</th><th>Nome</th><th>Telefone</th><th>Serviço</th><th>Data</th><th>Hora</th><th>Agendado em</th>
        </tr>
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['nome']) ?></td>
                <td><?= htmlspecialchars($row['telefone']) ?></td>
                <td><?= htmlspecialchars($row['servico']) ?></td>
                <td><?= date('d/m/Y', strtotime($row['data_agendamento'])) ?></td>
                <td><?= date('H:i', strtotime($row['hora'])) ?></td>
                <td><?= date('d/m/Y H:i', strtotime($row['criado_em'])) ?></td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="7">Nenhum agendamento encontrado.</td></tr>
        <?php endif; ?>
    </table>
</body>
</html>
<?php $conn->close(); ?>