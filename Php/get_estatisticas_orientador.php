<?php
require_once 'config.php';
verificarOrientador();

try {
    $pdo = conectarBD();
    $id_orientador = $_SESSION['id_perfil'];

    // Contar estudantes orientados
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM estudante WHERE id_curso IN (SELECT id_curso FROM disciplina WHERE id_curso IN (SELECT id_curso FROM estudante WHERE id_estudante IN (SELECT id_estudante FROM premonografia WHERE id_orientador = ? UNION SELECT id_estudante FROM monografia WHERE id_orientador = ?)))");
    $stmt->execute([$id_orientador, $id_orientador]);
    $total_estudantes = $stmt->fetch()['total'];

    // Contar pré-monografias pendentes
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM premonografia WHERE id_orientador = ? AND estado = 'Submetida'");
    $stmt->execute([$id_orientador]);
    $premonografias_pendentes = $stmt->fetch()['total'];

    // Contar monografias pendentes
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM monografia WHERE id_orientador = ? AND estado IN ('Submetida', 'Em Revisão')");
    $stmt->execute([$id_orientador]);
    $monografias_pendentes = $stmt->fetch()['total'];

    // ===== MÉTRICAS SEPARADAS PARA CLARAMENTO =====

    // Pré-Monografias por status - APENAS registros que foram realmente avaliados (têm data_visualizacao)
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM premonografia WHERE id_orientador = ? AND LOWER(estado) = LOWER('Aprovada') AND data_visualizacao IS NOT NULL");
    $stmt->execute([$id_orientador]);
    $premonografias_aprovadas = $stmt->fetch()['total'];

    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM premonografia WHERE id_orientador = ? AND LOWER(estado) = LOWER('Rejeitada') AND data_visualizacao IS NOT NULL");
    $stmt->execute([$id_orientador]);
    $premonografias_rejeitadas = $stmt->fetch()['total'];

    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM premonografia WHERE id_orientador = ? AND LOWER(estado) IN (LOWER('Aprovada'), LOWER('Rejeitada')) AND data_visualizacao IS NOT NULL");
    $stmt->execute([$id_orientador]);
    $premonografias_avaliadas = $stmt->fetch()['total'];



    // Monografias por status - APENAS registros que foram realmente avaliados
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM monografia WHERE id_orientador = ? AND estado = 'Defendida'");
    $stmt->execute([$id_orientador]);
    $monografias_defendidas = $stmt->fetch()['total'];

    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM monografia WHERE id_orientador = ? AND LOWER(estado) = LOWER('Aprovada') AND data_visualizacao IS NOT NULL");
    $stmt->execute([$id_orientador]);
    $monografias_aprovadas = $stmt->fetch()['total'];

    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM monografia WHERE id_orientador = ? AND LOWER(estado) = LOWER('Rejeitada') AND data_visualizacao IS NOT NULL");
    $stmt->execute([$id_orientador]);
    $monografias_rejeitadas = $stmt->fetch()['total'];

    respostaJSON(true, 'Estatísticas carregadas', [
        'total_estudantes' => $total_estudantes,
        'premonografias_pendentes' => $premonografias_pendentes,
        'premonografias_aprovadas' => $premonografias_aprovadas,
        'premonografias_rejeitadas' => $premonografias_rejeitadas,
        'premonografias_avaliadas' => $premonografias_avaliadas,
        'monografias_pendentes' => $monografias_pendentes,
        'monografias_aprovadas' => $monografias_aprovadas,
        'monografias_rejeitadas' => $monografias_rejeitadas,
        'monografias_defendidas' => $monografias_defendidas
    ]);

} catch (Exception $e) {
    respostaJSON(false, 'Erro ao carregar estatísticas: ' . $e->getMessage());
}
?>
