<?php
require_once 'config.php';

header('Content-Type: application/json');

try {
    $pdo = conectarBD();
    
    // Verificar se a sessão está ativa
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    // Verificar se o usuário é administrador (versão que retorna JSON)
    if (!isset($_SESSION['id_usuario']) || $_SESSION['funcao'] !== 'Administrador') {
        echo json_encode([
            'success' => false,
            'message' => 'Acesso negado. Apenas administradores podem acessar esta funcionalidade.'
        ]);
        exit;
    }
    
    // Query SIMPLIFICADA para listar departamentos com informações de gestores
    $sql = "
        SELECT 
            d.id_departamento,
            d.nome_departamento,
            d.id_gestor,
            o.id_orientador,
            o.nome_Completo as nome_gestor,
            d2.nome_departamento as especialidade,
            o.numero_telemovel as telefone_gestor
        FROM Departamento d
        LEFT JOIN Orientador o ON d.id_gestor = o.id_orientador
        LEFT JOIN Departamento d2 ON o.id_departamento = d2.id_departamento
        ORDER BY d.nome_departamento
    ";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $departamentos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Query para listar orientadores por departamento (para o modal de seleção)
    $sql_orientadores = "
        SELECT 
            o.id_orientador,
            o.nome_Completo,
            d.nome_departamento as especialidade,
            o.numero_telemovel,
            d.nome_departamento,
            CASE 
                WHEN d2.id_gestor = o.id_orientador THEN 1
                ELSE 0
            END as e_gestor
        FROM Orientador o
        INNER JOIN Departamento d ON o.id_departamento = d.id_departamento
        LEFT JOIN Departamento d2 ON d2.id_gestor = o.id_orientador
        ORDER BY d.nome_departamento, o.nome_Completo
    ";
    
    // Adicionar estatísticas básicas para cada departamento
    foreach ($departamentos as &$dept) {
        // Contar cursos
        $sql_cursos = "SELECT COUNT(*) as total FROM Curso WHERE id_departamento = ?";
        $stmt_cursos = $pdo->prepare($sql_cursos);
        $stmt_cursos->execute([$dept['id_departamento']]);
        $cursos = $stmt_cursos->fetch(PDO::FETCH_ASSOC);
        $dept['total_cursos'] = $cursos['total'] ?? 0;
        
        // Contar orientadores
        $sql_orientadores_dept = "SELECT COUNT(*) as total FROM Orientador WHERE id_departamento = ?";
        $stmt_orientadores_dept = $pdo->prepare($sql_orientadores_dept);
        $stmt_orientadores_dept->execute([$dept['id_departamento']]);
        $orientadores = $stmt_orientadores_dept->fetch(PDO::FETCH_ASSOC);
        $dept['total_orientadores'] = $orientadores['total'] ?? 0;
        
        // Contar estudantes (via cursos)
        $sql_estudantes = "
            SELECT COUNT(DISTINCT e.id_estudante) as total 
            FROM Estudante e
            INNER JOIN Curso c ON e.id_curso = c.id_curso
            WHERE c.id_departamento = ?
        ";
        $stmt_estudantes = $pdo->prepare($sql_estudantes);
        $stmt_estudantes->execute([$dept['id_departamento']]);
        $estudantes = $stmt_estudantes->fetch(PDO::FETCH_ASSOC);
        $dept['total_estudantes'] = $estudantes['total'] ?? 0;
    }
    unset($dept); // Quebrar a referência
    
    $stmt_orientadores = $pdo->prepare($sql_orientadores);
    $stmt_orientadores->execute();
    $orientadores = $stmt_orientadores->fetchAll(PDO::FETCH_ASSOC);
    
    // Agrupar orientadores por departamento
    $orientadores_por_departamento = [];
    foreach ($orientadores as $orientador) {
        $dept_id = $orientador['nome_departamento'];
        if (!isset($orientadores_por_departamento[$dept_id])) {
            $orientadores_por_departamento[$dept_id] = [];
        }
        $orientadores_por_departamento[$dept_id][] = $orientador;
    }
    
    echo json_encode([
        'success' => true,
        'message' => 'Departamentos carregados com sucesso',
        'data' => [
            'departamentos' => $departamentos,
            'orientadores_por_departamento' => $orientadores_por_departamento
        ]
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Erro ao carregar departamentos: ' . $e->getMessage()
    ]);
}
?>