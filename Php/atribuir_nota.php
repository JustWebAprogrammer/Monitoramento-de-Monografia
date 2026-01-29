<?php
require_once 'config.php';
verificarAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respostaJSON(false, 'Método não permitido');
}

$id_estudante = (int)($_POST['id_estudante'] ?? 0);
$id_disciplina = (int)($_POST['id_disciplina'] ?? 0);
$nota1 = $_POST['nota1'] ?? null;
$nota2 = $_POST['nota2'] ?? null;
$nota3 = $_POST['nota3'] ?? null;

// Validações básicas
if (!$id_estudante || !$id_disciplina) {
    respostaJSON(false, 'Estudante e disciplina são obrigatórios');
}

// Validar notas (0-20, podem ser nulas)
if ($nota1 !== null && ($nota1 < 0 || $nota1 > 20)) {
    respostaJSON(false, 'Nota 1 deve estar entre 0 e 20');
}
if ($nota2 !== null && ($nota2 < 0 || $nota2 > 20)) {
    respostaJSON(false, 'Nota 2 deve estar entre 0 e 20');
}
if ($nota3 !== null && ($nota3 < 0 || $nota3 > 20)) {
    respostaJSON(false, 'Nota 3 deve estar entre 0 e 20');
}

try {
    $pdo = conectarBD();

    // Verificar se estudante existe
    $stmt = $pdo->prepare("SELECT id_estudante FROM estudante WHERE id_estudante = ?");
    $stmt->execute([$id_estudante]);
    if (!$stmt->fetch()) {
        respostaJSON(false, 'Estudante inválido');
    }

    // Verificar se disciplina existe
    $stmt = $pdo->prepare("SELECT id_disciplina FROM disciplina WHERE id_disciplina = ?");
    $stmt->execute([$id_disciplina]);
    if (!$stmt->fetch()) {
        respostaJSON(false, 'Disciplina inválida');
    }

    // Verificar se já existe nota para este estudante/disciplina
    $stmt = $pdo->prepare("SELECT id_nota FROM nota WHERE id_estudante = ? AND id_disciplina = ?");
    $stmt->execute([$id_estudante, $id_disciplina]);
    $nota_existente = $stmt->fetch();

    // Obter ID do admin/orientador que está atribuindo (da sessão)
    session_start();
    $id_orientador_atribuiu = null;
    
    // Se o usuário for orientador, usar seu ID
    if (isset($_SESSION['funcao']) && $_SESSION['funcao'] === 'Orientador' && isset($_SESSION['id_orientador'])) {
        $id_orientador_atribuiu = $_SESSION['id_orientador'];
    }
    // Se for admin, pode ser null ou podemos pegar de outro lugar

    if ($nota_existente) {
        // Atualizar nota existente
        $stmt = $pdo->prepare("
            UPDATE nota 
            SET nota1 = ?, nota2 = ?, nota3 = ?, data_atribuicao = CURRENT_TIMESTAMP, id_orientador_atribuiu = ?
            WHERE id_estudante = ? AND id_disciplina = ?
        ");
        
        // Converter valores nulos para NULL do SQL
        $nota1_sql = $nota1 !== null ? (float)$nota1 : null;
        $nota2_sql = $nota2 !== null ? (float)$nota2 : null;
        $nota3_sql = $nota3 !== null ? (float)$nota3 : null;
        
        $stmt->execute([$nota1_sql, $nota2_sql, $nota3_sql, $id_orientador_atribuiu, $id_estudante, $id_disciplina]);
        $mensagem = 'Notas atualizadas com sucesso!';
    } else {
        // Inserir nova nota
        $stmt = $pdo->prepare("
            INSERT INTO nota (id_estudante, id_disciplina, nota1, nota2, nota3, id_orientador_atribuiu)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        
        // Converter valores nulos para NULL do SQL
        $nota1_sql = $nota1 !== null ? (float)$nota1 : null;
        $nota2_sql = $nota2 !== null ? (float)$nota2 : null;
        $nota3_sql = $nota3 !== null ? (float)$nota3 : null;
        
        $stmt->execute([$id_estudante, $id_disciplina, $nota1_sql, $nota2_sql, $nota3_sql, $id_orientador_atribuiu]);
        $mensagem = 'Notas atribuídas com sucesso!';
    }

    // Calcular nota final para retorno
    $nota_final = null;
    $notas_validas = [];
    
    if ($nota1 !== null) $notas_validas[] = (float)$nota1;
    if ($nota2 !== null) $notas_validas[] = (float)$nota2;
    if ($nota3 !== null) $notas_validas[] = (float)$nota3;
    
    if (count($notas_validas) > 0) {
        $nota_final = array_sum($notas_validas) / count($notas_validas);
        $nota_final = round($nota_final, 2);
    }

    respostaJSON(true, $mensagem, [
        'nota_final' => $nota_final,
        'notas_atribuidas' => [
            'nota1' => $nota1,
            'nota2' => $nota2,
            'nota3' => $nota3
        ]
    ]);

} catch (Exception $e) {
    respostaJSON(false, 'Erro ao atribuir notas: ' . $e->getMessage());
}
?>