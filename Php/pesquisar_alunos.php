<?php
require_once 'config.php';
verificarRecepcionista();

$termo = sanitizar($_GET['termo'] ?? '');
$tipo_busca = sanitizar($_GET['tipo'] ?? 'nome'); // nome, email, curso, numero

if (empty($termo)) {
    respostaJSON(false, 'Termo de busca não fornecido');
}

try {
    $pdo = conectarBD();

    // Construir query baseada no tipo de busca
    $where = '';
    $params = [];

    switch ($tipo_busca) {
        case 'nome':
            $where = "e.nome_completo LIKE ?";
            $params[] = "%$termo%";
            break;
        case 'email':
            $where = "u.email LIKE ?";
            $params[] = "%$termo%";
            break;
        case 'curso':
            $where = "c.nome_curso LIKE ?";
            $params[] = "%$termo%";
            break;
        case 'numero':
            $where = "e.numero_telemovel LIKE ?";
            $params[] = "%$termo%";
            break;
        default:
            $where = "e.nome_completo LIKE ?";
            $params[] = "%$termo%";
    }

    // Buscar alunos com informações completas
    $stmt = $pdo->prepare("
        SELECT
            e.id_estudante,
            e.nome_completo,
            e.numero_telemovel,
            e.ano_current,
            e.ano_electivo,
            e.estado,
            e.pagamento,
            c.nome_curso,
            u.email,
            COUNT(DISTINCT pm.id_pre_monografia) as total_premonografias,
            COUNT(DISTINCT m.id_monografia) as total_monografias
        FROM estudante e
        JOIN usuario u ON e.id_usuario = u.id_usuario
        JOIN curso c ON e.id_curso = c.id_curso
        LEFT JOIN premonografia pm ON e.id_estudante = pm.id_estudante
        LEFT JOIN monografia m ON e.id_estudante = m.id_estudante
        WHERE $where
        GROUP BY e.id_estudante, e.nome_completo, e.numero_telemovel, e.ano_current,
                 e.ano_electivo, e.estado, e.pagamento, c.nome_curso, u.email
        ORDER BY e.nome_completo
        LIMIT 50
    ");
    $stmt->execute($params);
    $alunos = $stmt->fetchAll();

    respostaJSON(true, 'Busca realizada com sucesso', ['alunos' => $alunos]);

} catch (Exception $e) {
    respostaJSON(false, 'Erro ao realizar busca: ' . $e->getMessage());
}
?>
