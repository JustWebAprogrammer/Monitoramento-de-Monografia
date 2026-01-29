// Dashboard Estudante - JavaScript

// Variável global para armazenar todas as solicitações
let todasSolicitacoes = [];

// Carregar dados do estudante quando a página carrega
document.addEventListener('DOMContentLoaded', function() {
    carregarDadosEstudante();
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

    // Formulário de upload pré-monografia
    const formPremono = document.getElementById('form-premonografia');
    if (formPremono) {
        formPremono.addEventListener('submit', function(e) {
            e.preventDefault();
            uploadPreMonografia();
        });
    }

    // Formulário de upload monografia
    const formMono = document.getElementById('form-monografia');
    if (formMono) {
        formMono.addEventListener('submit', function(e) {
            e.preventDefault();
            uploadMonografia();
        });
    }

    // Formulário de envio de solicitação
    const formSolicitacao = document.getElementById('form-enviar-solicitacao');
    if (formSolicitacao) {
        formSolicitacao.addEventListener('submit', function(e) {
            e.preventDefault();
            enviarSolicitacaoAjax();
        });
    }
}

// Carregar dados do estudante via AJAX
function carregarDadosEstudante() {
    fetch('../Php/get_dados_estudante.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                preencherDadosEstudante(data.data.estudante);
                carregarStatusDocumentos();
                carregarSolicitacoes();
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

// Preencher os dados do estudante na interface
function preencherDadosEstudante(estudante) {
    document.getElementById('nome-estudante').textContent = estudante.nome_completo;
    document.getElementById('info-nome').textContent = estudante.nome_completo;
    document.getElementById('info-email').textContent = estudante.email;
    document.getElementById('info-telefone').textContent = estudante.numero_telemovel;
    document.getElementById('info-curso').textContent = estudante.nome_curso;
    document.getElementById('info-ano').textContent = estudante.ano_current;
    document.getElementById('info-estado').textContent = estudante.estado;
}

// Carregar status dos documentos
function carregarStatusDocumentos() {
    fetch('../Php/get_status_documentos.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                atualizarStatusPreMonografia(data.data.premonografia);
                atualizarStatusMonografia(data.data.monografia);
            }
        })
        .catch(error => console.error('Erro ao carregar status:', error));
}

// Atualizar status da pré-monografia
function atualizarStatusPreMonografia(premonografia) {
    if (premonografia) {
        document.getElementById('status-premonografia').textContent = premonografia.estado;
        document.getElementById('data-premonografia').textContent = formatarData(premonografia.data_envio);
        document.getElementById('feedback-premonografia').textContent = premonografia.feedback || '-';
    }
}

// Atualizar status da monografia
function atualizarStatusMonografia(monografia) {
    if (monografia) {
        document.getElementById('status-monografia').textContent = monografia.estado;
        document.getElementById('data-monografia').textContent = formatarData(monografia.data_envio);
        document.getElementById('nota-monografia').textContent = monografia.nota || '-';
        document.getElementById('feedback-monografia').textContent = monografia.feedback || '-';
    }
}

// Formatar data para exibição
function formatarData(dataString) {
    if (!dataString) return '-';
    const data = new Date(dataString);
    return data.toLocaleDateString('pt-BR');
}

// Abrir modal de edição de perfil
function editarPerfil() {
    // Preencher o modal com dados atuais
    const nome = document.getElementById('info-nome').textContent;
    const email = document.getElementById('info-email').textContent;
    const telefone = document.getElementById('info-telefone').textContent;

    document.querySelector('#form-editar-perfil input[name="nome_completo"]').value = nome;
    document.querySelector('#form-editar-perfil input[name="email"]').value = email;
    document.querySelector('#form-editar-perfil input[name="numero_telemovel"]').value = telefone;

    document.getElementById('modal-editar').style.display = 'block';
}

// Fechar modal
function fecharModal() {
    document.getElementById('modal-editar').style.display = 'none';
}

// Salvar edição de perfil
function salvarEdicaoPerfil() {
    const formData = new FormData(document.getElementById('form-editar-perfil'));

    fetch('../Php/editar_perfil_estudante.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Perfil atualizado com sucesso!');
            fecharModal();
            carregarDadosEstudante(); // Recarregar dados
        } else {
            alert('Erro ao atualizar perfil: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Erro:', error);
        alert('Erro ao conectar com o servidor');
    });
}

// Upload de pré-monografia
function uploadPreMonografia() {
    const formData = new FormData(document.getElementById('form-premonografia'));

    fetch('../Php/upload_premonografia.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Pré-monografia enviada com sucesso!');
            document.getElementById('form-premonografia').reset();
            carregarStatusDocumentos();
        } else {
            alert('Erro ao enviar pré-monografia: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Erro:', error);
        alert('Erro ao conectar com o servidor');
    });
}

// Upload de monografia
function uploadMonografia() {
    const formData = new FormData(document.getElementById('form-monografia'));

    fetch('../Php/upload_monografia.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Monografia enviada com sucesso!');
            document.getElementById('form-monografia').reset();
            carregarStatusDocumentos();
        } else {
            alert('Erro ao enviar monografia: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Erro:', error);
        alert('Erro ao conectar com o servidor');
    });
}

// Ver currículo acadêmico
function verCurriculo() {
    window.open('../Php/ver_curriculo.php', '_blank');
}

// Ver status de pagamento
function verPagamento() {
    fetch('../Php/ver_pagamento.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                let mensagem = 'Status do Pagamento da Monografia:\n\n';
                mensagem += `Estado: ${data.data.pagamento.estado}\n`;
                if (data.data.pagamento.data_pagamento) {
                    mensagem += `Data do Pagamento: ${formatarData(data.data.pagamento.data_pagamento)}\n`;
                }
                mensagem += `Valor: ${data.data.pagamento.valor_final} Kz\n`;
                mensagem += `Descrição: ${data.data.pagamento.descricao_servico}`;

                alert(mensagem);
            } else {
                alert('Erro ao verificar pagamento: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Erro:', error);
            alert('Erro ao conectar com o servidor');
        });
}

// Carregar solicitações do estudante
function carregarSolicitacoes() {
    console.log('Função carregarSolicitacoes() chamada');
    const container = document.getElementById('lista-solicitacoes');
    if (!container) {
        console.error('Container lista-solicitacoes não encontrado');
        return;
    }

    container.innerHTML = '<div class="loading">Carregando solicitações...</div>';

    fetch('../Php/get_solicitacoes_estudante.php')
        .then(response => {
            console.log('Resposta da API:', response);
            return response.json();
        })
        .then(data => {
            console.log('Dados recebidos:', data);
            // Armazenar todas as solicitações
            todasSolicitacoes = data.success ? data.data.solicitacoes : [];

            // Exibir todas as solicitações inicialmente
            exibirSolicitacoes('todas');
        })
        .catch(error => {
            console.error('Erro ao carregar solicitações:', error);
            container.innerHTML = '<div class="empty-state"><p>Erro ao carregar solicitações.</p></div>';
        });
}

// Abrir modal para enviar solicitação
function enviarSolicitacao() {
    // Carregar orientadores disponíveis
    carregarOrientadores();
    document.getElementById('modal-solicitacao').style.display = 'block';
}

// Carregar orientadores para o select
function carregarOrientadores() {
    const select = document.getElementById('select-orientador');
    select.innerHTML = '<option value="">Carregando...</option>';

    fetch('../Php/get_orientadores_por_curso.php')
        .then(response => {
            // Verificar se a resposta é JSON
            const contentType = response.headers.get('content-type');
            if (!contentType || !contentType.includes('application/json')) {
                // Se não for JSON, pode ser erro PHP
                return response.text().then(text => {
                    console.error('Resposta não é JSON:', text.substring(0, 200));
                    throw new Error('Resposta do servidor não é JSON');
                });
            }
            return response.json();
        })
        .then(data => {
            if (data.success && data.data.orientadores.length > 0) {
                select.innerHTML = '<option value="">Selecione um orientador</option>';
                data.data.orientadores.forEach(orientador => {
                    const option = document.createElement('option');
                    option.value = orientador.id_orientador;
                    option.textContent = `${orientador.nome_completo} - ${orientador.departamento || 'Sem departamento'}`;
                    select.appendChild(option);
                });
            } else {
                select.innerHTML = '<option value="">Nenhum orientador disponível</option>';
                if (data.message) {
                    console.warn('API retornou:', data.message);
                }
            }
        })
        .catch(error => {
            console.error('Erro ao carregar orientadores:', error);
            select.innerHTML = '<option value="">Erro ao carregar orientadores</option>';
            // Mostrar alerta mais informativo
            alert('Erro ao carregar lista de orientadores. Verifique se está logado corretamente.');
        });
}

// Fechar modal de solicitação
function fecharModalSolicitacao() {
    document.getElementById('modal-solicitacao').style.display = 'none';
    document.getElementById('form-enviar-solicitacao').reset();
}



// Enviar solicitação via AJAX
function enviarSolicitacaoAjax() {
    const formData = new FormData(document.getElementById('form-enviar-solicitacao'));

    fetch('../Php/enviar_solicitacao.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Solicitação enviada com sucesso!');
            fecharModalSolicitacao();
            carregarSolicitacoes();
        } else {
            alert('Erro ao enviar solicitação: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Erro:', error);
        alert('Erro ao conectar com o servidor');
    });
}

// Função para filtrar solicitações
function filtrarSolicitacoes(filtro) {
    console.log('Filtrando solicitações:', filtro);

    // Atualizar botão ativo
    document.querySelectorAll('.filter-btn').forEach(btn => btn.classList.remove('active'));
    event.target.classList.add('active');

    // Exibir solicitações filtradas
    exibirSolicitacoes(filtro);
}

// Função para exibir solicitações filtradas
function exibirSolicitacoes(filtro) {
    const container = document.getElementById('lista-solicitacoes');
    if (!container) return;

    if (todasSolicitacoes.length === 0) {
        container.innerHTML = '<div class="empty-state"><p>Nenhuma solicitação enviada ainda.</p></div>';
        return;
    }

    // Filtrar solicitações baseado no filtro
    let solicitacoesFiltradas = todasSolicitacoes;

    if (filtro !== 'todas') {
        solicitacoesFiltradas = todasSolicitacoes.filter(solicitacao => {
            return solicitacao.estado.toLowerCase() === filtro.toLowerCase();
        });
    }

    if (solicitacoesFiltradas.length === 0) {
        container.innerHTML = `<div class="empty-state"><p>Nenhuma solicitação ${filtro === 'todas' ? '' : filtro} encontrada.</p></div>`;
        return;
    }

    // Exibir solicitações filtradas
    container.innerHTML = solicitacoesFiltradas.map(solicitacao => `
        <div class="request-card">
            <div class="request-header">
                <div class="request-title">Para: ${solicitacao.nome_orientador} (${solicitacao.departamento})</div>
                <span class="request-status status-${solicitacao.estado.toLowerCase()}">${solicitacao.estado}</span>
            </div>
            <div class="request-info">
                <p><strong>Mensagem:</strong> ${solicitacao.mensagem}</p>
                <p><strong>Data:</strong> ${formatarData(solicitacao.data_solicitacao)}</p>
                ${solicitacao.resposta_orientador ? `<p><strong>Resposta:</strong> ${solicitacao.resposta_orientador}</p>` : ''}
                ${solicitacao.data_resposta ? `<p><strong>Data da Resposta:</strong> ${formatarData(solicitacao.data_resposta)}</p>` : ''}
            </div>
        </div>
    `).join('');
}

// Menu de Pré-Projetos
function abrirMenuPreProjetos() {
    // Carregar lista de pré-projetos
    carregarPreProjetos();
    document.getElementById('modal-preprojetos').style.display = 'block';
}

// Carregar pré-projetos do estudante
function carregarPreProjetos() {
    const container = document.getElementById('lista-preprojetos');
    if (!container) return;

    container.innerHTML = '<div class="loading">Carregando pré-projetos...</div>';

    fetch('../Php/get_preprojetos_estudante.php')
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data.preprojetos.length > 0) {
                container.innerHTML = data.data.preprojetos.map(preprojeto => `
                    <div class="preprojeto-item" onclick="verDetalhesPreProjeto(${preprojeto.id_pre_monografia})">
                        <div class="preprojeto-header">
                            <h4>${preprojeto.titulo}</h4>
                            <span class="preprojeto-status status-${preprojeto.estado.toLowerCase().replace(' ', '')}">${preprojeto.estado}</span>
                        </div>
                        <div class="preprojeto-info">
                            <p><strong>Data:</strong> ${formatarData(preprojeto.data_envio)}</p>
                            <p><strong>Orientador:</strong> ${preprojeto.nome_orientador}</p>
                        </div>
                    </div>
                `).join('');
            } else {
                container.innerHTML = '<div class="empty-state"><p>Nenhum pré-projeto encontrado.</p></div>';
            }
        })
        .catch(error => {
            console.error('Erro ao carregar pré-projetos:', error);
            container.innerHTML = '<div class="empty-state"><p>Erro ao carregar pré-projetos.</p></div>';
        });
}

// Ver detalhes de um pré-projeto
function verDetalhesPreProjeto(idPreMonografia) {
    fetch(`../Php/get_detalhes_premonografia.php?id=${idPreMonografia}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const detalhes = data.data;
                document.getElementById('detalhes-preprojeto').innerHTML = `
                    <div class="preprojeto-detalhes">
                        <h3>${detalhes.titulo}</h3>
                        <div class="detalhes-grid">
                            <div class="detalhe-item">
                                <strong>Status:</strong>
                                <span class="status-${detalhes.estado.toLowerCase().replace(' ', '')}">${detalhes.estado}</span>
                            </div>
                            <div class="detalhe-item">
                                <strong>Data de Submissão:</strong>
                                <span>${formatarData(detalhes.data_envio)}</span>
                            </div>
                            <div class="detalhe-item">
                                <strong>Orientador:</strong>
                                <span>${detalhes.nome_orientador}</span>
                            </div>
                            <div class="detalhe-item">
                                <strong>Arquivo:</strong>
                                <a href="${detalhes.caminho_arquivo}" target="_blank" class="btn-download">Visualizar/Download</a>
                            </div>
                        </div>
                        <div class="preprojeto-descricao">
                            <strong>Descrição:</strong>
                            <p>${detalhes.descricao || 'Não fornecida'}</p>
                        </div>
                        <div class="preprojeto-feedback">
                            <strong>Feedback do Orientador:</strong>
                            <div class="feedback-content">
                                ${detalhes.feedback ? `<p>${detalhes.feedback}</p>` : '<p class="no-feedback">Nenhum feedback disponível ainda.</p>'}
                            </div>
                        </div>
                    </div>
                `;
                document.getElementById('modal-preprojeto-detalhes').style.display = 'block';
            }
        })
        .catch(error => console.error('Erro ao carregar detalhes:', error));
}

// Fechar modais
function fecharModalPreProjetos() {
    document.getElementById('modal-preprojetos').style.display = 'none';
}

function fecharModalPreProjetoDetalhes() {
    document.getElementById('modal-preprojeto-detalhes').style.display = 'none';
}

// Fechar modal ao clicar fora
window.onclick = function(event) {
    const modals = ['modal-editar', 'modal-solicitacao', 'modal-preprojetos', 'modal-preprojeto-detalhes'];
    modals.forEach(modalId => {
        const modal = document.getElementById(modalId);
        if (event.target == modal) {
            modal.style.display = 'none';
            if (modalId === 'modal-solicitacao') {
                document.getElementById('form-enviar-solicitacao').reset();
            }
        }
    });
}
