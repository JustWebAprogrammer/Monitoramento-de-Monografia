<?php
require_once 'config.php';
verificarAdmin();

if (!isset($_GET['id_usuario'])) {
    respostaJSON(false, 'ID do usuário não fornecido');
}

$id_usuario = (int)$_GET['id_usuario'];

try {
    $pdo = conectarBD();

    // Buscar informações básicas do usuário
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
            END as numero_telemovel
        FROM usuario u
        LEFT JOIN estudante e ON u.id_usuario = e.id_usuario
        LEFT JOIN orientador o ON u.id_usuario = o.id_usuario
        LEFT JOIN admin a ON u.id_usuario = a.id_usuario
        LEFT JOIN recepcionista r ON u.id_usuario = r.id_usuario
        WHERE u.id_usuario = ?
    ");
    $stmt->execute([$id_usuario]);
    $usuario = $stmt->fetch();

    if (!$usuario) {
        respostaJSON(false, 'Usuário não encontrado');
    }

    // Buscar informações específicas por função
    $informacoes_especificas = [];

    switch ($usuario['funcao']) {
        case 'Estudante':
            $stmt = $pdo->prepare("
                SELECT 
                    e.id_curso,
                    e.ano_current,
                    e.estado,
                    c.nome_curso
                FROM estudante e
                LEFT JOIN curso c ON e.id_curso = c.id_curso
                WHERE e.id_usuario = ?
            ");
            $stmt->execute([$id_usuario]);
            $info = $stmt->fetch();
            
            if ($info) {
                $informacoes_especificas = [
                    'id_curso' => $info['id_curso'],
                    'ano_current' => $info['ano_current'],
                    'estado' => $info['estado'],
                    'nome_curso' => $info['nome_curso']
                ];
            }
            break;

        case 'Orientador':
            $stmt = $pdo->prepare("
                SELECT 
                    o.id_departamento,
                    d.nome_departamento
                FROM orientador o
                LEFT JOIN departamento d ON o.id_departamento = d.id_departamento
                WHERE o.id_usuario = ?
            ");
            $stmt->execute([$id_usuario]);
            $info = $stmt->fetch();
            
            if ($info) {
                $informacoes_especificas = [
                    'id_departamento' => $info['id_departamento'],
                    'departamento' => $info['nome_departamento']
                ];
            }
            break;
    }

    // Combinar todas as informações
    $dados_completos = array_merge($usuario, $informacoes_especificas);

    respostaJSON(true, 'Dados do usuário carregados com sucesso', ['usuario' => $dados_completos]);

} catch (Exception $e) {
    respostaJSON(false, 'Erro ao carregar dados do usuário: ' . $e->getMessage());
}
?>