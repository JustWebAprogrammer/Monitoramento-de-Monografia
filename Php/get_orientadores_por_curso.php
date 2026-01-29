<?php
require_once 'config.php';

// Verificar autenticação (não apenas estudante)
// session_start(); // Já está em config.php
if (!isset($_SESSION['id_perfil']) || !isset($_SESSION['funcao'])) {
    respostaJSON(false, 'Usuário não autenticado');
}

try {
    $pdo = conectarBD();
    
    // Lógica baseada no tipo de usuário
    if ($_SESSION['funcao'] === 'Estudante') {
        // LÓGICA PARA ESTUDANTES: Filtra por departamento do estudante
        $id_estudante = $_SESSION['id_perfil'];

        // Buscar curso do estudante
        $stmt = $pdo->prepare("
            SELECT c.nome_curso
            FROM estudante e
            JOIN curso c ON e.id_curso = c.id_curso
            WHERE e.id_estudante = ?
        ");
        $stmt->execute([$id_estudante]);
        $estudante = $stmt->fetch();

        if (!$estudante) {
            respostaJSON(false, 'Estudante não encontrado');
        }

        $nome_curso = $estudante['nome_curso'];

        // Buscar departamento do curso do estudante
        $stmt = $pdo->prepare("SELECT id_departamento FROM curso WHERE id_curso = (SELECT id_curso FROM estudante WHERE id_estudante = ?)");
        $stmt->execute([$id_estudante]);
        $curso = $stmt->fetch();

        if (!$curso) {
            respostaJSON(false, 'Curso do estudante não encontrado');
        }

        $id_departamento = $curso['id_departamento'];

        // Buscar orientadores do mesmo departamento
        $stmt = $pdo->prepare("
            SELECT
                o.id_orientador,
                o.nome_Completo as nome_completo,
                d.nome_departamento as departamento,
                o.numero_telemovel
            FROM orientador o
            LEFT JOIN departamento d ON o.id_departamento = d.id_departamento
            WHERE o.id_departamento = ?
            ORDER BY o.nome_Completo
        ");
        $stmt->execute([$id_departamento]);
        $orientadores = $stmt->fetchAll();

    } else if ($_SESSION['funcao'] === 'Administrador') {
        // LÓGICA PARA ADMINISTRADORES: Retorna TODOS os orientadores
        $stmt = $pdo->prepare("
            SELECT 
                o.id_orientador,
                o.nome_Completo as nome_completo,
                d.nome_departamento as departamento,
                o.numero_telemovel
            FROM orientador o
            LEFT JOIN departamento d ON o.id_departamento = d.id_departamento
            ORDER BY o.nome_Completo
        ");
        $stmt->execute();
        $orientadores = $stmt->fetchAll();
        
    } else {
        respostaJSON(false, 'Acesso não permitido para esta função');
    }

    respostaJSON(true, 'Orientadores carregados com sucesso', ['orientadores' => $orientadores]);

} catch (Exception $e) {
    respostaJSON(false, 'Erro ao carregar orientadores: ' . $e->getMessage());
}
?>
