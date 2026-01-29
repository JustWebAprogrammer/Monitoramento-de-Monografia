<?php
require_once 'config.php';
verificarAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respostaJSON(false, 'Método não permitido');
}

$id_usuario = (int)($_POST['id_usuario'] ?? 0);
$nome_completo = sanitizar($_POST['nome_completo'] ?? '');
$numero_telemovel = sanitizar($_POST['numero_telemovel'] ?? '');
$email = sanitizar($_POST['email'] ?? '');
$funcao = sanitizar($_POST['funcao'] ?? '');

// Dados específicos por função
$id_curso = (int)($_POST['id_curso'] ?? 0);
$ano_current = (int)($_POST['ano_current'] ?? 0);
$id_departamento = (int)($_POST['id_departamento'] ?? 0); // Adicionado
$estado = sanitizar($_POST['estado'] ?? '');

if (!$id_usuario) {
    respostaJSON(false, 'ID do usuário é obrigatório');
}

if (empty($nome_completo) || empty($numero_telemovel) || empty($email) || empty($funcao)) {
    respostaJSON(false, 'Todos os campos obrigatórios devem ser preenchidos');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    respostaJSON(false, 'Email inválido');
}

// Validações específicas por função
if ($funcao === 'Estudante' && (!$id_curso || !$ano_current)) {
    respostaJSON(false, 'Para estudante, curso e ano atual são obrigatórios');
}

if ($funcao === 'Orientador' && !$id_departamento) {
    respostaJSON(false, 'Para orientador, departamento é obrigatório');
}

try {
    $pdo = conectarBD();

    // Verificar se usuário existe
    $stmt = $pdo->prepare("SELECT funcao FROM usuario WHERE id_usuario = ?");
    $stmt->execute([$id_usuario]);
    $usuario_existente = $stmt->fetch();
    
    if (!$usuario_existente) {
        respostaJSON(false, 'Usuário não encontrado');
    }

    $funcao_antiga = $usuario_existente['funcao'];

    // Verificar se email já existe (exceto para este usuário)
    $stmt = $pdo->prepare("SELECT id_usuario FROM usuario WHERE email = ? AND id_usuario != ?");
    $stmt->execute([$email, $id_usuario]);
    if ($stmt->fetch()) {
        respostaJSON(false, 'Este email já está sendo usado por outro usuário');
    }

    // Verificar se telefone já existe (dependendo da função)
    $tabela_telefone = '';
    switch ($funcao) {
        case 'Estudante': $tabela_telefone = 'estudante'; break;
        case 'Orientador': $tabela_telefone = 'orientador'; break;
        case 'Administrador': $tabela_telefone = 'admin'; break;
        case 'Recepcionista': $tabela_telefone = 'recepcionista'; break;
    }
    
    if ($tabela_telefone) {
        $stmt = $pdo->prepare("
            SELECT id_$tabela_telefone 
            FROM $tabela_telefone 
            WHERE numero_telemovel = ? 
            AND id_usuario != ?
        ");
        $stmt->execute([$numero_telemovel, $id_usuario]);
        if ($stmt->fetch()) {
            respostaJSON(false, 'Este número de telefone já está sendo usado por outro usuário');
        }
    }

    // Verificar se curso existe (para estudantes)
    if ($funcao === 'Estudante') {
        $stmt = $pdo->prepare("SELECT id_curso FROM curso WHERE id_curso = ?");
        $stmt->execute([$id_curso]);
        if (!$stmt->fetch()) {
            respostaJSON(false, 'Curso inválido');
        }
    }

    // Iniciar transação
    $pdo->beginTransaction();

    // Atualizar dados do usuário
    $stmt = $pdo->prepare("UPDATE usuario SET email = ?, funcao = ? WHERE id_usuario = ?");
    $stmt->execute([$email, $funcao, $id_usuario]);

    // Se a função mudou, precisamos mover o usuário entre tabelas
    if ($funcao !== $funcao_antiga) {
        // Remover da tabela antiga
        switch ($funcao_antiga) {
            case 'Estudante':
                $stmt = $pdo->prepare("DELETE FROM estudante WHERE id_usuario = ?");
                $stmt->execute([$id_usuario]);
                break;
            case 'Orientador':
                $stmt = $pdo->prepare("DELETE FROM orientador WHERE id_usuario = ?");
                $stmt->execute([$id_usuario]);
                break;
            case 'Administrador':
                $stmt = $pdo->prepare("DELETE FROM admin WHERE id_usuario = ?");
                $stmt->execute([$id_usuario]);
                break;
            case 'Recepcionista':
                $stmt = $pdo->prepare("DELETE FROM recepcionista WHERE id_usuario = ?");
                $stmt->execute([$id_usuario]);
                break;
        }
    }

    // Inserir/Atualizar na tabela específica
    switch ($funcao) {
        case 'Estudante':
            // Verificar se já existe na tabela estudante
            $stmt = $pdo->prepare("SELECT id_estudante FROM estudante WHERE id_usuario = ?");
            $stmt->execute([$id_usuario]);
            
            if ($stmt->fetch()) {
                // Atualizar
                $stmt = $pdo->prepare("
                    UPDATE estudante 
                    SET nome_completo = ?, numero_telemovel = ?, id_curso = ?, ano_current = ?, estado = ?
                    WHERE id_usuario = ?
                ");
                $stmt->execute([$nome_completo, $numero_telemovel, $id_curso, $ano_current, $estado, $id_usuario]);
            } else {
                // Inserir
                $stmt = $pdo->prepare("
                    INSERT INTO estudante (nome_completo, numero_telemovel, id_curso, id_usuario, ano_current, estado)
                    VALUES (?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([$nome_completo, $numero_telemovel, $id_curso, $id_usuario, $ano_current, $estado]);
            }
            break;
            
        case 'Orientador':
            // Verificar se departamento existe
            $stmt = $pdo->prepare("SELECT id_departamento FROM departamento WHERE id_departamento = ?");
            $stmt->execute([$id_departamento]);
            if (!$stmt->fetch()) {
                respostaJSON(false, 'Departamento inválido');
            }
            
            // Verificar se já existe na tabela orientador
            $stmt = $pdo->prepare("SELECT id_orientador FROM orientador WHERE id_usuario = ?");
            $stmt->execute([$id_usuario]);
            
            if ($stmt->fetch()) {
                // Atualizar
                $stmt = $pdo->prepare("
                    UPDATE orientador 
                    SET nome_completo = ?, numero_telemovel = ?, id_departamento = ?
                    WHERE id_usuario = ?
                ");
                $stmt->execute([$nome_completo, $numero_telemovel, $id_departamento, $id_usuario]);
            } else {
                // Inserir
                $stmt = $pdo->prepare("
                    INSERT INTO orientador (nome_completo, numero_telemovel, id_departamento, id_usuario)
                    VALUES (?, ?, ?, ?)
                ");
                $stmt->execute([$nome_completo, $numero_telemovel, $id_departamento, $id_usuario]);
            }
            break;
            
        case 'Administrador':
            // Verificar se já existe na tabela admin
            $stmt = $pdo->prepare("SELECT id_admin FROM admin WHERE id_usuario = ?");
            $stmt->execute([$id_usuario]);
            
            if ($stmt->fetch()) {
                // Atualizar
                $stmt = $pdo->prepare("
                    UPDATE admin 
                    SET nome_completo = ?, numero_telemovel = ?
                    WHERE id_usuario = ?
                ");
                $stmt->execute([$nome_completo, $numero_telemovel, $id_usuario]);
            } else {
                // Inserir
                $stmt = $pdo->prepare("
                    INSERT INTO admin (nome_completo, numero_telemovel, id_usuario)
                    VALUES (?, ?, ?)
                ");
                $stmt->execute([$nome_completo, $numero_telemovel, $id_usuario]);
            }
            break;
            
        case 'Recepcionista':
            // Verificar se já existe na tabela recepcionista
            $stmt = $pdo->prepare("SELECT id_recepcionista FROM recepcionista WHERE id_usuario = ?");
            $stmt->execute([$id_usuario]);
            
            if ($stmt->fetch()) {
                // Atualizar
                $stmt = $pdo->prepare("
                    UPDATE recepcionista 
                    SET nome_completo = ?, numero_telemovel = ?
                    WHERE id_usuario = ?
                ");
                $stmt->execute([$nome_completo, $numero_telemovel, $id_usuario]);
            } else {
                // Inserir
                $stmt = $pdo->prepare("
                    INSERT INTO recepcionista (nome_completo, numero_telemovel, id_usuario)
                    VALUES (?, ?, ?)
                ");
                $stmt->execute([$nome_completo, $numero_telemovel, $id_usuario]);
            }
            break;
    }

    // Confirmar transação
    $pdo->commit();

    respostaJSON(true, 'Usuário atualizado com sucesso!');

} catch (Exception $e) {
    if ($pdo && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    respostaJSON(false, 'Erro ao atualizar usuário: ' . $e->getMessage());
}
?>