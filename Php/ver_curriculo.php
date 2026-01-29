<?php
require_once 'config.php';
verificarEstudante();

try {
    $pdo = conectarBD();
    $id_estudante = $_SESSION['id_perfil'];

    // Buscar currículo acadêmico do estudante
    $stmt = $pdo->prepare("
        SELECT
            ca.ano_lectivo,
            ca.estado,
            ca.nota,
            d.nome_disciplina,
            d.ano,
            d.semestre,
            c.nome_curso
        FROM curriculo_academico ca
        JOIN disciplina d ON ca.id_disciplina = d.id_disciplina
        JOIN curso c ON d.id_curso = c.id_curso
        WHERE ca.id_estudante = ?
        ORDER BY ca.ano_lectivo DESC, d.ano, d.semestre
    ");
    $stmt->execute([$id_estudante]);
    $disciplinas = $stmt->fetchAll();

    // Buscar dados do estudante para o cabeçalho
    $stmt = $pdo->prepare("
        SELECT e.nome_completo, c.nome_curso, e.ano_current
        FROM estudante e
        JOIN curso c ON e.id_curso = c.id_curso
        WHERE e.id_estudante = ?
    ");
    $stmt->execute([$id_estudante]);
    $estudante = $stmt->fetch();

} catch (Exception $e) {
    die('Erro ao carregar currículo: ' . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Currículo Acadêmico - <?php echo htmlspecialchars($estudante['nome_completo']); ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f5f5f5;
        }

        .header {
            background-color: rgb(204, 204, 222);
            color: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
        }

        .header h1 {
            margin: 0;
            font-size: 24px;
        }

        .info-estudante {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .info-estudante h2 {
            color: rgb(204, 204, 222);
            margin-top: 0;
        }

        .curriculo-table {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: rgb(204, 204, 222);
            color: white;
            font-weight: bold;
        }

        tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        .status-aprovado {
            color: #28a745;
            font-weight: bold;
        }

        .status-reprovado {
            color: #dc3545;
            font-weight: bold;
        }

        .status-cursando {
            color: #ffc107;
            font-weight: bold;
        }

        .nota {
            font-weight: bold;
        }

        .btn-voltar {
            background-color: rgb(204, 204, 222);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin-top: 20px;
        }

        .btn-voltar:hover {
            background-color: deepskyblue;
        }

        .no-data {
            text-align: center;
            padding: 40px;
            color: #666;
            font-style: italic;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Currículo Acadêmico</h1>
    </div>

    <div class="info-estudante">
        <h2><?php echo htmlspecialchars($estudante['nome_completo']); ?></h2>
        <p><strong>Curso:</strong> <?php echo htmlspecialchars($estudante['nome_curso']); ?></p>
        <p><strong>Ano Atual:</strong> <?php echo htmlspecialchars($estudante['ano_current']); ?>º Ano</p>
    </div>

    <div class="curriculo-table">
        <?php if (empty($disciplinas)): ?>
            <div class="no-data">
                <p>Nenhum registro acadêmico encontrado.</p>
            </div>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Disciplina</th>
                        <th>Ano/Semestre</th>
                        <th>Ano Letivo</th>
                        <th>Estado</th>
                        <th>Nota</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($disciplinas as $disciplina): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($disciplina['nome_disciplina']); ?></td>
                            <td><?php echo htmlspecialchars($disciplina['ano'] . 'º Ano - ' . $disciplina['semestre'] . 'º Semestre'); ?></td>
                            <td><?php echo htmlspecialchars($disciplina['ano_lectivo']); ?></td>
                            <td>
                                <span class="status-<?php echo strtolower($disciplina['estado']); ?>">
                                    <?php echo htmlspecialchars($disciplina['estado']); ?>
                                </span>
                            </td>
                            <td class="nota">
                                <?php echo $disciplina['nota'] ? number_format($disciplina['nota'], 1) : '-'; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

    <div style="text-align: center; margin-top: 20px;">
        <button onclick="window.close()" class="btn-voltar">Fechar</button>
    </div>
</body>
</html>
