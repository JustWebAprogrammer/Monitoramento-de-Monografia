<?php
require_once 'config.php';
verificarAdmin();

try {
    $pdo = conectarBD();

    // Estatísticas gerais do sistema
    $estatisticas = [];

    // Total de usuários por tipo
    $stmt = $pdo->prepare("SELECT funcao, COUNT(*) as total FROM usuario GROUP BY funcao");
    $stmt->execute();
    $usuarios_por_tipo = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    $estatisticas['total_estudantes'] = $usuarios_por_tipo['Estudante'] ?? 0;
    $estatisticas['total_orientadores'] = $usuarios_por_tipo['Orientador'] ?? 0;
    $estatisticas['total_administradores'] = $usuarios_por_tipo['Administrador'] ?? 0;
    $estatisticas['total_recepcionistas'] = $usuarios_por_tipo['Recepcionista'] ?? 0;

    // Total de cursos
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM curso");
    $stmt->execute();
    $estatisticas['total_cursos'] = $stmt->fetch()['total'];

    // Total de disciplinas
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM disciplina");
    $stmt->execute();
    $estatisticas['total_disciplinas'] = $stmt->fetch()['total'];

    // Total de pré-monografias por status
    $stmt = $pdo->prepare("SELECT estado, COUNT(*) as total FROM premonografia GROUP BY estado");
    $stmt->execute();
    $premonografias_por_status = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    $estatisticas['premonografias_submetidas'] = $premonografias_por_status['Submetida'] ?? 0;
    $estatisticas['premonografias_revisao'] = $premonografias_por_status['Em Revisão'] ?? 0;
    $estatisticas['premonografias_aprovadas'] = $premonografias_por_status['Aprovada'] ?? 0;
    $estatisticas['premonografias_rejeitadas'] = $premonografias_por_status['Rejeitada'] ?? 0;

    // Total de monografias por status
    $stmt = $pdo->prepare("SELECT estado, COUNT(*) as total FROM monografia GROUP BY estado");
    $stmt->execute();
    $monografias_por_status = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    $estatisticas['monografias_submetidas'] = $monografias_por_status['Submetida'] ?? 0;
    $estatisticas['monografias_revisao'] = $monografias_por_status['Em Revisão'] ?? 0;
    $estatisticas['monografias_aprovadas'] = $monografias_por_status['Aprovada'] ?? 0;
    $estatisticas['monografias_rejeitadas'] = $monografias_por_status['Rejeitada'] ?? 0;
    $estatisticas['monografias_defendidas'] = $monografias_por_status['Defendida'] ?? 0;

    // Total de certificados
    $stmt = $pdo->prepare("SELECT estado, COUNT(*) as total FROM certificado GROUP BY estado");
    $stmt->execute();
    $certificados_por_status = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    $estatisticas['certificados_emitidos'] = $certificados_por_status['Emitido'] ?? 0;
    $estatisticas['certificados_cancelados'] = $certificados_por_status['Cancelado'] ?? 0;

    // Total de pagamentos
    $stmt = $pdo->prepare("SELECT estado, COUNT(*) as total FROM factura GROUP BY estado");
    $stmt->execute();
    $pagamentos_por_status = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    $estatisticas['pagamentos_pendentes'] = $pagamentos_por_status['Pendente'] ?? 0;
    $estatisticas['pagamentos_pagos'] = $pagamentos_por_status['Paga'] ?? 0;
    $estatisticas['pagamentos_vencidos'] = $pagamentos_por_status['Vencida'] ?? 0;

    respostaJSON(true, 'Estatísticas carregadas com sucesso', ['estatisticas' => $estatisticas]);

} catch (Exception $e) {
    respostaJSON(false, 'Erro ao carregar estatísticas: ' . $e->getMessage());
}
?>
