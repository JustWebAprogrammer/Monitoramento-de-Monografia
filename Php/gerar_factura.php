<?php
require_once 'config.php';
verificarRecepcionista();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respostaJSON(false, 'Método não permitido');
}

$id_estudante = (int)($_POST['id_estudante'] ?? 0);
$id_preco = (int)($_POST['id_preco'] ?? 0);
$ano_lectivo = sanitizar($_POST['ano_lectivo'] ?? '');
$periodo = sanitizar($_POST['periodo'] ?? '');
$observacoes = sanitizar($_POST['observacoes'] ?? '');

if (!$id_estudante || !$id_preco || empty($ano_lectivo) || empty($periodo)) {
    respostaJSON(false, 'Todos os campos obrigatórios devem ser preenchidos');
}

try {
    $pdo = conectarBD();

    // Verificar se o estudante existe
    $stmt = $pdo->prepare("SELECT id_estudante, nome_completo FROM estudante WHERE id_estudante = ?");
    $stmt->execute([$id_estudante]);
    $estudante = $stmt->fetch();

    if (!$estudante) {
        respostaJSON(false, 'Estudante não encontrado');
    }

    // Buscar informações do preço
    $stmt = $pdo->prepare("SELECT descricao, valor FROM precos WHERE id_preco = ?");
    $stmt->execute([$id_preco]);
    $preco = $stmt->fetch();

    if (!$preco) {
        respostaJSON(false, 'Preço não encontrado');
    }

    // Gerar número da factura (formato: FAC-ANO-SEQUENCIAL)
    $ano_atual = date('Y');
    $stmt = $pdo->prepare("
        SELECT COUNT(*) + 1 as sequencial
        FROM factura
        WHERE YEAR(data_emissao) = ?
    ");
    $stmt->execute([$ano_atual]);
    $result = $stmt->fetch();
    $numero_factura = "FAC-{$ano_atual}-" . str_pad($result['sequencial'], 4, '0', STR_PAD_LEFT);

    // Calcular datas
    $data_emissao = date('Y-m-d');
    $data_vencimento = date('Y-m-d', strtotime('+30 days')); // 30 dias para pagamento

    // Inserir factura
    $stmt = $pdo->prepare("
        INSERT INTO factura (
            numero_factura, id_estudante, id_preco, descricao_servico,
            valor_original, desconto, valor_final, data_emissao,
            data_vencimento, estado, ano_lectivo, periodo, observacoes
        ) VALUES (?, ?, ?, ?, ?, 0, ?, ?, ?, 'Pendente', ?, ?, ?)
    ");
    $stmt->execute([
        $numero_factura,
        $id_estudante,
        $id_preco,
        $preco['descricao'] . ' - ' . $estudante['nome_completo'],
        $preco['valor'],
        $preco['valor'],
        $data_emissao,
        $data_vencimento,
        $ano_lectivo,
        $periodo,
        $observacoes
    ]);

    $id_factura = $pdo->lastInsertId();

    respostaJSON(true, 'Factura gerada com sucesso', [
        'id_factura' => $id_factura,
        'numero_factura' => $numero_factura
    ]);

} catch (Exception $e) {
    respostaJSON(false, 'Erro ao gerar factura: ' . $e->getMessage());
}
?>
