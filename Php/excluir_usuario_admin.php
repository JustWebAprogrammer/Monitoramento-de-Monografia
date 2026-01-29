<?php
require_once 'config.php';
verificarAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respostaJSON(false, 'Método não permitido');
}

$id_usuario = (int)($_POST['id_usuario'] ?? 0);
$funcao = sanitizar($_POST['funcao'] ?? '');

if (!$id_usuario) {
    respostaJSON(false, 'ID do usuário é obrigatório');
}

if (empty($funcao)) {
    respostaJSON(false, 'Função do usuário é obrigatória');
}

try {
    $pdo = conectarBD();

    // Verificar se usuário existe
    $stmt = $pdo->prepare("SELECT funcao FROM usuario WHERE id_usuario = ?");
    $stmt->execute([$id_usuario]);
    $usuario = $stmt->fetch();
    
    if (!$usuario) {
        respostaJSON(false, 'Usuário não encontrado');
    }

    // Verificar se é o próprio administrador (não pode excluir a si mesmo)
    if ($id_usuario == $_SESSION['id_usuario']) {
        respostaJSON(false, 'Você não pode excluir sua própria conta');
    }

    // Iniciar transação
    $pdo->beginTransaction();

    // Primeiro, excluir da tabela específica
    switch ($funcao) {
        case 'Estudante':
            // Verificar se estudante tem registros relacionados
            $stmt = $pdo->prepare("
                SELECT COUNT(*) as total 
                FROM estudante e 
                LEFT JOIN premonografia pm ON e.id_estudante = pm.id_estudante
                LEFT JOIN monografia m ON e.id_estudante = m.id_estudante
                LEFT JOIN curriculo_academico ca ON e.id_estudante = ca.id_estudante
                LEFT JOIN factura f ON e.id_estudante = f.id_estudante
                WHERE e.id_usuario = ?
            ");
            $stmt->execute([$id_usuario]);
            $relacionamentos = $stmt->fetch();
            
            if ($relacionamentos['total'] > 0) {
                respostaJSON(false, 'Não é possível excluir este estudante porque ele tem registros relacionados (monografias, currículo, faturas).');
            }
            
            $stmt = $pdo->prepare("DELETE FROM estudante WHERE id_usuario = ?");
            $stmt->execute([$id_usuario]);
            break;
            
        case 'Orientador':
            // Verificar se orientador tem registros relacionados
            $stmt = $pdo->prepare("
                SELECT COUNT(*) as total 
                FROM orientador o 
                LEFT JOIN premonografia pm ON o.id_orientador = pm.id_orientador
                LEFT JOIN monografia m ON o.id_orientador = m.id_orientador
                LEFT JOIN solicitacao_orientacao so ON o.id_orientador = so.id_orientador
                WHERE o.id_usuario = ?
            ");
            $stmt->execute([$id_usuario]);
            $relacionamentos = $stmt->fetch();
            
            if ($relacionamentos['total'] > 0) {
                respostaJSON(false, 'Não é possível excluir este orientador porque ele tem registros relacionados (monografias, solicitações).');
            }
            
            $stmt = $pdo->prepare("DELETE FROM orientador WHERE id_usuario = ?");
            $stmt->execute([$id_usuario]);
            break;
            
        case 'Administrador':
            // Verificar se é o único administrador
            $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM admin");
            $stmt->execute();
            $total_admins = $stmt->fetch()['total'];
            
            if ($total_admins <= 1) {
                respostaJSON(false, 'Não é possível excluir o único administrador do sistema');
            }
            
            $stmt = $pdo->prepare("DELETE FROM admin WHERE id_usuario = ?");
            $stmt->execute([$id_usuario]);
            break;
            
        case 'Recepcionista':
            // Verificar se recepcionista tem registros relacionados
            $stmt = $pdo->prepare("
                SELECT COUNT(*) as total 
                FROM recepcionista r 
                LEFT JOIN factura f ON r.id_recepcionista = f.id_recepcionista
                WHERE r.id_usuario = ?
            ");
            $stmt->execute([$id_usuario]);
            $relacionamentos = $stmt->fetch();
            
            if ($relacionamentos['total'] > 0) {
                respostaJSON(false, 'Não é possível excluir este recepcionista porque ele tem registros relacionados (faturas).');
            }
            
            $stmt = $pdo->prepare("DELETE FROM recepcionista WHERE id_usuario = ?");
            $stmt->execute([$id_usuario]);
            break;
    }

    // Finalmente, excluir da tabela usuário
    $stmt = $pdo->prepare("DELETE FROM usuario WHERE id_usuario = ?");
    $stmt->execute([$id_usuario]);

    // Confirmar transação
    $pdo->commit();

    respostaJSON(true, 'Usuário excluído com sucesso!');

} catch (Exception $e) {
    if ($pdo && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    respostaJSON(false, 'Erro ao excluir usuário: ' . $e->getMessage());
}
?>