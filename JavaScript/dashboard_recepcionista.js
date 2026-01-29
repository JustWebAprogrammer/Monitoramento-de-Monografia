// Dashboard Recepcionista - JavaScript

// Carregar dados quando a página carrega
document.addEventListener('DOMContentLoaded', function() {
    carregarDadosRecepcionista();
    configurarEventos();
});

// Configurar eventos dos formulários
function configurarEventos() {
    // Formulário de edição de perfil
    const formEditar = document.getElementById('form-editar-perfil');
    if (formEditar) {
        formEditar.addEventListener('submit', function(e) {
            e.preventDefault();
            salvarEdicaoPerfil();
        });
    }

    // Formulário de emitir factura
    const formFactura = document.getElementById('form-emitir-factura');
    if (formFactura) {
        formFactura.addEventListener('submit', function(e) {
            e.preventDefault();
            emitirFactura();
        });
    }

    // Formulário de confirmar pagamento
    const formConfirmar = document.getElementById('form-confirmar-pagamento');
    if (formConfirmar) {
        formConfirmar.addEventListener('submit', function(e) {
            e.preventDefault();
            confirmarPagamento();
        });
    }
}

// Carregar dados do recepcionista
function carregarDadosRecepcionista() {
    fetch('../Php/get_dados_recepcionista.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                preencherDadosRecepcionista(data.data.recepcionista);
                carregarPagamentosPendentes();
                carregarHistoricoPagamentos();
                carregarPrecos();
            } else {
                alert('Erro ao carregar dados: ' + data.message);
                window.location.href = '../Html/Login.html';
            }
        })
        .catch(error => {
            console.error('Erro:', error);
            alert('Erro ao conectar com o servidor');
        });
}

// Preencher dados do recepcionista
function preencherDadosRecepcionista(recepcionista) {
    document.getElementById('nome-recepcionista').textContent = recepcionista.nome_completo;
    document.getElementById('info-nome').textContent = recepcionista.nome_completo;
    document.getElementById('info-email').textContent = recepcionista.email;
    document.getElementById('info-telefone').textContent = recepcionista.numero_telemovel;
}

// Carregar pagamentos pendentes
function carregarPagamentosPendentes() {
    const container = document.getElementById('lista-pagamentos');
    container.innerHTML = '<div class="loading">Carregando pagamentos...</div>';

    fetch('../Php/get_pagamentos_pendentes.php')
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data.pagamentos.length > 0) {
                container.innerHTML = data.data.pagamentos.map(pagamento => `
                    <div class="payment-card">
                        <div class="payment-info">
                            <h4>${pagamento.numero_factura}</h4>
                            <span class="payment-status status-${pagamento.estado.toLowerCase()}">${pagamento.estado}</span>
                            <p><strong>Estudante:</strong> ${pagamento.nome_estudante}</p>
                            <p><strong>Curso:</strong> ${pagamento.nome_curso}</p>
                            <p><strong>Serviço:</strong> ${pagamento.descricao_servico}</p>
                            <p><strong>Valor:</strong> ${pagamento.valor_final} Kz</p>
                            <p><strong>Vencimento:</strong> ${formatarData(pagamento.data_vencimento)}</p>
                            <p><strong>Período:</strong> ${pagamento.periodo} - ${pagamento.ano_lectivo}</p>
                        </div>
                        <button class="btn-confirm-payment" onclick="confirmarPagamentoModal(${pagamento.id_factura})">Confirmar Pagamento</button>
                    </div>
                `).join('');
            } else {
                container.innerHTML = '<div class="empty-state"><p>Nenhum pagamento pendente encontrado.</p></div>';
            }
        })
        .catch(error => {
            console.error('Erro ao carregar pagamentos:', error);
            container.innerHTML = '<div class="empty-state"><p>Erro ao carregar pagamentos.</p></div>';
        });
}

// Carregar histórico de pagamentos
function carregarHistoricoPagamentos() {
    const container = document.getElementById('lista-historico');
    container.innerHTML = '<div class="loading">Carregando histórico...</div>';

    fetch('../Php/get_historico_pagamentos.php')
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data.pagamentos.length > 0) {
                container.innerHTML = data.data.pagamentos.map(pagamento => `
                    <div class="history-card">
                        <div class="history-info">
                            <h4>${pagamento.numero_factura}</h4>
                            <p><strong>Estudante:</strong> ${pagamento.nome_estudante}</p>
                            <p><strong>Curso:</strong> ${pagamento.nome_curso}</p>
                            <p><strong>Serviço:</strong> ${pagamento.descricao_servico}</p>
                            <p><strong>Valor:</strong> ${pagamento.valor_final} Kz</p>
                            <p><strong>Data Pagamento:</strong> ${formatarData(pagamento.data_pagamento)}</p>
                            <p><strong>Método:</strong> ${pagamento.metodo_pagamento}</p>
                            <p><strong>Confirmado por:</strong> ${pagamento.nome_recepcionista || 'Sistema'}</p>
                        </div>
                    </div>
                `).join('');
            } else {
                container.innerHTML = '<div class="empty-state"><p>Nenhum pagamento realizado ainda.</p></div>';
            }
        })
        .catch(error => {
            console.error('Erro ao carregar histórico:', error);
            container.innerHTML = '<div class="empty-state"><p>Erro ao carregar histórico.</p></div>';
        });
}

// Carregar preços disponíveis
function carregarPrecos() {
    const select = document.getElementById('id_preco');
    select.innerHTML = '<option value="">Carregando...</option>';

    fetch('../Php/get_precos.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                select.innerHTML = '<option value="">Selecione o tipo de serviço</option>' +
                    data.data.precos.map(preco =>
                        `<option value="${preco.id_preco}">${preco.descricao} - ${preco.valor} Kz</option>`
                    ).join('');
            }
        })
        .catch(error => console.error('Erro ao carregar preços:', error));
}

// Pesquisar alunos
function pesquisarAlunos() {
    const termo = document.getElementById('termo-busca').value.trim();
    const tipo = document.getElementById('tipo-busca').value;

    if (!termo) {
        alert('Digite um termo para buscar');
        return;
    }

    const container = document.getElementById('resultados-busca');
    container.innerHTML = '<div class="loading">Pesquisando...</div>';

    fetch(`../Php/pesquisar_alunos.php?termo=${encodeURIComponent(termo)}&tipo=${tipo}`)
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data.alunos.length > 0) {
                container.innerHTML = data.data.alunos.map(aluno => `
                    <div class="student-card">
                        <div class="student-info">
                            <h4>${aluno.nome_completo}</h4>
                            <p><strong>Email:</strong> ${aluno.email}</p>
                            <p><strong>Telefone:</strong> ${aluno.numero_telemovel}</p>
                            <p><strong>Curso:</strong> ${aluno.nome_curso}</p>
                            <p><strong>Ano:</strong> ${aluno.ano_current}º</p>
                            <p><strong>Status:</strong> ${aluno.estado}</p>
                            <p><strong>Pagamento:</strong> ${aluno.pagamento}</p>
                            <p><strong>Pré-Monografias:</strong> ${aluno.total_premonografias}</p>
                            <p><strong>Monografias:</strong> ${aluno.total_monografias}</p>
                        </div>
                        <button class="btn-view-student" onclick="usarIdEstudante(${aluno.id_estudante})">Usar ID ${aluno.id_estudante}</button>
                    </div>
                `).join('');
            } else {
                container.innerHTML = '<div class="empty-state"><p>Nenhum aluno encontrado com os critérios informados.</p></div>';
            }
        })
        .catch(error => {
            console.error('Erro ao pesquisar alunos:', error);
            container.innerHTML = '<div class="empty-state"><p>Erro ao realizar busca.</p></div>';
        });
}

// Usar ID do estudante encontrado
function usarIdEstudante(idEstudante) {
    document.getElementById('id_estudante_factura').value = idEstudante;
    document.getElementById('termo-busca').value = '';
    document.getElementById('resultados-busca').innerHTML = '<div class="empty-state"><p>ID do estudante copiado para o formulário de factura.</p></div>';
    // Scroll para o formulário
    document.querySelector('.invoice-section').scrollIntoView({ behavior: 'smooth' });
}

// Limpar busca
function limparBusca() {
    document.getElementById('termo-busca').value = '';
    document.getElementById('tipo-busca').value = 'nome';
    document.getElementById('resultados-busca').innerHTML = '<div class="empty-state"><p>Use os campos acima para pesquisar alunos</p></div>';
}

// Buscar ao pressionar Enter
function buscarEnter(event) {
    if (event.key === 'Enter') {
        pesquisarAlunos();
    }
}

// Abrir modal para confirmar pagamento
function confirmarPagamentoModal(idFactura) {
    // Buscar detalhes da factura
    fetch(`../Php/get_detalhes_factura.php?id=${idFactura}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const factura = data.data;
                document.getElementById('detalhes-pagamento').innerHTML = `
                    <h3>Factura ${factura.numero_factura}</h3>
                    <p><strong>Estudante:</strong> ${factura.nome_estudante}</p>
                    <p><strong>Serviço:</strong> ${factura.descricao_servico}</p>
                    <p><strong>Valor:</strong> ${factura.valor_final} Kz</p>
                    <p><strong>Vencimento:</strong> ${formatarData(factura.data_vencimento)}</p>
                `;
                document.querySelector('#form-confirmar-pagamento input[name="id_factura"]').value = idFactura;
                document.getElementById('modal-confirmar-pagamento').style.display = 'block';
            }
        })
        .catch(error => console.error('Erro ao carregar detalhes:', error));
}

// Fechar modal de pagamento
function fecharModalPagamento() {
    document.getElementById('modal-confirmar-pagamento').style.display = 'none';
}

// Confirmar pagamento
function confirmarPagamento() {
    const formData = new FormData(document.getElementById('form-confirmar-pagamento'));

    fetch('../Php/confirmar_pagamento.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Pagamento confirmado com sucesso!');
            fecharModalPagamento();
            carregarPagamentosPendentes();
            carregarHistoricoPagamentos();
        } else {
            alert('Erro ao confirmar pagamento: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Erro:', error);
        alert('Erro ao conectar com o servidor');
    });
}

// Emitir factura
function emitirFactura() {
    const formData = new FormData(document.getElementById('form-emitir-factura'));

    fetch('../Php/gerar_factura.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(`Factura ${data.data.numero_factura} emitida com sucesso!`);
            document.getElementById('form-emitir-factura').reset();
            carregarPagamentosPendentes();
        } else {
            alert('Erro ao emitir factura: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Erro:', error);
        alert('Erro ao conectar com o servidor');
    });
}

// Funções de edição de perfil
function editarPerfil() {
    const nome = document.getElementById('info-nome').textContent;
    const email = document.getElementById('info-email').textContent;
    const telefone = document.getElementById('info-telefone').textContent;

    document.querySelector('#form-editar-perfil input[name="nome_completo"]').value = nome;
    document.querySelector('#form-editar-perfil input[name="email"]').value = email;
    document.querySelector('#form-editar-perfil input[name="numero_telemovel"]').value = telefone;

    document.getElementById('modal-editar').style.display = 'block';
}

function fecharModal() {
    document.getElementById('modal-editar').style.display = 'none';
}

function salvarEdicaoPerfil() {
    const formData = new FormData(document.getElementById('form-editar-perfil'));

    fetch('../Php/editar_perfil_recepcionista.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Perfil atualizado com sucesso!');
            fecharModal();
            carregarDadosRecepcionista();
        } else {
            alert('Erro ao atualizar perfil: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Erro:', error);
        alert('Erro ao conectar com o servidor');
    });
}

// Função utilitária para formatar data
function formatarData(dataString) {
    if (!dataString) return '-';
    const data = new Date(dataString);
    return data.toLocaleDateString('pt-BR');
}

// Fechar modal ao clicar fora
window.onclick = function(event) {
    const modals = ['modal-editar', 'modal-confirmar-pagamento'];
    modals.forEach(modalId => {
        const modal = document.getElementById(modalId);
        if (event.target == modal) {
            modal.style.display = 'none';
        }
    });
}
