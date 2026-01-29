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
    
    // Verificar método da requisição
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        echo json_encode([
            'success' => false,
            'message' => 'Método não permitido. Use POST.'
        ]);
        exit;
    }
    
    // Ler dados do POST
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['id_departamento'])) {
        echo json_encode([
            'success' => false,
            'message' => 'ID do departamento é obrigatório.'
        ]);
        exit;
    }
    
    $id_departamento = intval($data['id_departamento']);
    $id_orientador = isset($data['id_orientador']) ? intval($data['id_orientador']) : null;
    
    // Validações
    if ($id_orientador !== null) {
        // Verificar se o orientador existe e pertence ao departamento
        $sql_verificar = "
            SELECT o.id_orientador, o.id_departamento, d.nome_departamento
            FROM Orientador o
            INNER JOIN Departamento d ON o.id_departamento = d.id_departamento
            WHERE o.id_orientador = :id_orientador
        ";
        
        $stmt_verificar = $pdo->prepare($sql_verificar);
        $stmt_verificar->execute([':id_orientador' => $id_orientador]);
        $orientador = $stmt_verificar->fetch(PDO::FETCH_ASSOC);
        
        if (!$orientador) {
            echo json_encode([
                'success' => false,
                'message' => 'Orientador não encontrado.'
            ]);
            exit;
        }
        
        // Verificar se o orientador já é gestor de outro departamento
        $sql_gestor_outro = "
            SELECT id_departamento, nome_departamento 
            FROM Departamento 
            WHERE id_gestor = :id_orientador AND id_departamento != :id_departamento
        ";
        
        $stmt_gestor_outro = $pdo->prepare($sql_gestor_outro);
        $stmt_gestor_outro->execute([
            ':id_orientador' => $id_orientador,
            ':id_departamento' => $id_departamento
        ]);
        $gestor_outro = $stmt_gestor_outro->fetch(PDO::FETCH_ASSOC);
        
        if ($gestor_outro) {
            echo json_encode([
                'success' => false,
                'message' => 'Este orientador já é gestor do departamento: ' . $gestor_outro['nome_departamento']
            ]);
            exit;
        }
        
        // Verificar se o orientador pertence ao departamento
        if ($orientador['id_departamento'] != $id_departamento) {
            echo json_encode([
                'success' => false,
                'message' => 'O orientador não pertence a este departamento.'
            ]);
            exit;
        }
    }
    
    // Verificar se o departamento existe
    $sql_departamento = "SELECT id_departamento, nome_departamento FROM Departamento WHERE id_departamento = :id_departamento";
    $stmt_departamento = $pdo->prepare($sql_departamento);
    $stmt_departamento->execute([':id_departamento' => $id_departamento]);
    $departamento = $stmt_departamento->fetch(PDO::FETCH_ASSOC);
    
    if (!$departamento) {
        echo json_encode([
            'success' => false,
            'message' => 'Departamento não encontrado.'
        ]);
        exit;
    }
    
    // Atualizar gestor do departamento
    if ($id_orientador === null) {
        // Remover gestor
        $sql_atualizar = "UPDATE Departamento SET id_gestor = NULL WHERE id_departamento = :id_departamento";
        $params = [':id_departamento' => $id_departamento];
        $acao = 'removido';
        $mensagem = 'Gestor removido com sucesso do departamento ' . $departamento['nome_departamento'];
    } else {
        // Definir novo gestor
        $sql_atualizar = "UPDATE Departamento SET id_gestor = :id_orientador WHERE id_departamento = :id_departamento";
        $params = [
            ':id_orientador' => $id_orientador,
            ':id_departamento' => $id_departamento
        ];
        $acao = 'definido';
        $mensagem = 'Gestor definido com sucesso para o departamento ' . $departamento['nome_departamento'];
    }
    
    $stmt_atualizar = $pdo->prepare($sql_atualizar);
    $resultado = $stmt_atualizar->execute($params);
    
    if ($resultado) {
        // Registrar a ação no log (se houver tabela de logs)
        try {
            $sql_log = "INSERT INTO logs_administracao (id_admin, acao, descricao, data_acao) 
                       VALUES (:id_admin, :acao, :descricao, NOW())";
            $stmt_log = $pdo->prepare($sql_log);
            $stmt_log->execute([
                ':id_admin' => $_SESSION['id_usuario'],
                ':acao' => 'gestor_departamento_' . $acao,
                ':descricao' => $mensagem . ' (Departamento ID: ' . $id_departamento . ')'
            ]);
        } catch (Exception $e) {
            // Ignorar erro de log se a tabela não existir
        }
        
        echo json_encode([
            'success' => true,
            'message' => $mensagem,
            'data' => [
                'id_departamento' => $id_departamento,
                'id_orientador' => $id_orientador,
                'acao' => $acao
            ]
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Erro ao atualizar gestor do departamento.'
        ]);
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Erro ao processar solicitação: ' . $e->getMessage()
    ]);
}
?>