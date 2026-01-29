<?php
require_once 'config.php';
verificarAdmin();

try {
    $pdo = conectarBD();

    // Buscar todos os usuários com suas informações específicas
    $stmt = $pdo->prepare("
        SELECT
            u.id_usuario,
            u.email,
            u.funcao,
            u.data_criacao,
            CASE
                WHEN u.funcao = 'Estudante' THEN e.nome_completo
                WHEN u.funcao = 'Orientador' THEN o.nome_completo
                WHEN u.funcao = 'Administrador' THEN a.nome_completo
                WHEN u.funcao = 'Recepcionista' THEN r.nome_completo
            END as nome_completo,
            CASE
                WHEN u.funcao = 'Estudante' THEN e.numero_telemovel
                WHEN u.funcao = 'Orientador' THEN o.numero_telemovel
                WHEN u.funcao = 'Administrador' THEN a.numero_telemovel
                WHEN u.funcao = 'Recepcionista' THEN r.numero_telemovel
            END as numero_telemovel,
            CASE
                WHEN u.funcao = 'Estudante' THEN c.nome_curso
                WHEN u.funcao = 'Orientador' THEN d.nome_departamento
                ELSE NULL
            END as info_adicional,
            CASE
                WHEN u.funcao = 'Estudante' THEN e.estado
                ELSE NULL
            END as status_estudante
        FROM usuario u
        LEFT JOIN estudante e ON u.id_usuario = e.id_usuario
        LEFT JOIN orientador o ON u.id_usuario = o.id_usuario
        LEFT JOIN admin a ON u.id_usuario = a.id_usuario
        LEFT JOIN recepcionista r ON u.id_usuario = r.id_usuario
        LEFT JOIN curso c ON e.id_curso = c.id_curso
        LEFT JOIN departamento d ON o.id_departamento = d.id_departamento
        ORDER BY u.data_criacao DESC
    ");
    $stmt->execute();
    $usuarios = $stmt->fetchAll();

    respostaJSON(true, 'Usuários carregados com sucesso', ['usuarios' => $usuarios]);

} catch (Exception $e) {
    respostaJSON(false, 'Erro ao carregar usuários: ' . $e->getMessage());
}
?>
