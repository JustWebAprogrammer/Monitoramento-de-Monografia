// Dashboard Orientador - JavaScript

// Carregar dados do orientador quando a página carrega
document.addEventListener('DOMContentLoaded', function() {
    carregarDadosOrientador();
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

    // Formulário de avaliação de pré-monografia
    const formAvaliarPremono = document.getElementById('form-avaliar-premonografia');
    if (formAvaliarPremono) {
        formAvaliarPremono.addEventListener('submit', function(e) {
            e.preventDefault();
            avaliarPreMonografia();
        });
    }

    // Formulário de avaliação de monografia
    const formAvaliarMono = document.getElementById('form-avaliar-monografia');
    if (formAvaliarMono) {
        formAvaliarMono.addEventListener('submit', function(e) {
            e.preventDefault();
            avaliarMonografia();
        });
    }

    // Formulário de resposta à solicitação
    const formResponderSolicitacao = document.getElementById('form-responder-solicitacao');
    if (formResponderSolicitacao) {
        formResponderSolicitacao.addEventListener('submit', function(e) {
            e.preventDefault();
            responderSolicitacao();
        });
    }
}

// Carregar dados do orientador via AJAX
function carregarDadosOrientador() {
    fetch('../Php/get_dados_orientador.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                preencherDadosOrientador(data.data.orientador);
                carregarEstatisticas();
                carregarPreMonografiasPendentes();
                carregarSolicitacoesOrientador();
                carregarAlunosOrientados();
                carregarDisciplinasOrientador();
                carregarHistoricoAvaliacoes();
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

// Preencher os dados do orientador na interface
function preencherDadosOrientador(orientador) {
    document.getElementById('nome-orientador').textContent = orientador.nome_completo;
    document.getElementById('info-nome').textContent = orientador.nome_completo;
    document.getElementById('info-email').textContent = orientador.email;
    document.getElementById('info-telefone').textContent = orientador.numero_telemovel;
    document.getElementById('info-departamento').textContent = orientador.departamento;
}

// Carregar estatísticas do orientador
function carregarEstatisticas() {
    console.log('Carregando estatísticas do orientador...');
    fetch('../Php/get_estatisticas_orientador.php')
        .then(response => response.json())
        .then(data => {
            console.log('Dados das estatísticas:', data);
            if (data.success) {
                // Pré-monografias
                const prePendentes = data.data.premonografias_pendentes || 0;
                const preAprovadas = data.data.premonografias_aprovadas || 0;
                const preRejeitadas = data.data.premonografias_rejeitadas || 0;
                const preAvaliadas = data.data.premonografias_avaliadas || 0;

                console.log(`Pré-monografias - Pendentes: ${prePendentes}, Aprovadas: ${preAprovadas}, Rejeitadas: ${preRejeitadas}, Avaliadas: ${preAvaliadas}`);

                document.getElementById('stat-premonografias-pendentes').textContent = prePendentes;
                document.getElementById('stat-premonografias-aprovadas').textContent = preAprovadas;
                document.getElementById('stat-premonografias-rejeitadas').textContent = preRejeitadas;
                document.getElementById('stat-premonografias-avaliadas').textContent = preAvaliadas;

                // Monografias
                const monoPendentes = data.data.monografias_pendentes || 0;
                const monoAprovadas = data.data.monografias_aprovadas || 0;
                const monoRejeitadas = data.data.monografias_rejeitadas || 0;
                const monoDefendidas = data.data.monografias_defendidas || 0;

                document.getElementById('stat-monografias-pendentes').textContent = monoPendentes;
                document.getElementById('stat-monografias-aprovadas').textContent = monoAprovadas;
                document.getElementById('stat-monografias-rejeitadas').textContent = monoRejeitadas;
                document.getElementById('stat-monografias-defendidas').textContent = monoDefendidas;
            } else {
                console.error('Erro na resposta das estatísticas:', data.message);
            }
        })
        .catch(error => {
            console.error('Erro ao carregar estatísticas:', error);
            // Valores padrão para evitar undefined
            document.getElementById('stat-premonografias-pendentes').textContent = '0';
            document.getElementById('stat-premonografias-aprovadas').textContent = '0';
            document.getElementById('stat-premonografias-rejeitadas').textContent = '0';
            document.getElementById('stat-premonografias-avaliadas').textContent = '0';
            document.getElementById('stat-monografias-pendentes').textContent = '0';
            document.getElementById('stat-monografias-aprovadas').textContent = '0';
            document.getElementById('stat-monografias-rejeitadas').textContent = '0';
            document.getElementById('stat-monografias-defendidas').textContent = '0';
        });
}

// Carregar alunos orientados
function carregarAlunosOrientados() {
    const container = document.getElementById('lista-alunos-orientados');
    container.innerHTML = '<div class="loading">Carregando alunos...</div>';

    fetch('../Php/get_estudantes_orientados.php')
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data.estudantes.length > 0) {
                container.innerHTML = data.data.estudantes.map(aluno => `
                    <div class="student-card">
                        <div class="student-info">
                            <h4>${aluno.nome_completo}</h4>
                            <p><strong>Email:</strong> ${aluno.email}</p>
                            <p><strong>Telefone:</strong> ${aluno.numero_telemovel}</p>
                            <p><strong>Curso:</strong> ${aluno.nome_curso}</p>
                            <p><strong>Ano:</strong> ${aluno.ano_current}º</p>
                            <p><strong>Pré-Monografias:</strong> ${aluno.total_premonografias}</p>
                            <p><strong>Monografias:</strong> ${aluno.total_monografias}</p>
                        </div>
                        <button class="btn-view" onclick="verDetalhesEstudante(${aluno.id_estudante})">Ver Detalhes</button>
                    </div>
                `).join('');
            } else {
                container.innerHTML = '<div class="empty-state"><p>Nenhum aluno orientado ainda.</p></div>';
            }
        })
        .catch(error => {
            console.error('Erro ao carregar alunos:', error);
            container.innerHTML = '<div class="empty-state"><p>Erro ao carregar alunos.</p></div>';
        });
}

// Carregar disciplinas do orientador
function carregarDisciplinasOrientador() {
    const container = document.getElementById('lista-disciplinas');
    container.innerHTML = '<div class="loading">Carregando disciplinas...</div>';

    fetch('../Php/get_disciplinas_orientador.php')
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data.disciplinas.length > 0) {
                container.innerHTML = data.data.disciplinas.map(disciplina => `
                    <div class="discipline-card">
                        <div class="discipline-info">
                            <h4>${disciplina.nome_disciplina}</h4>
                            <p><strong>Curso:</strong> ${disciplina.nome_curso}</p>
                            <p><strong>Ano:</strong> ${disciplina.ano}º</p>
                            <p><strong>Semestre:</strong> ${disciplina.semestre || 'N/A'}</p>
                        </div>
                    </div>
                `).join('');
            } else {
                container.innerHTML = '<div class="empty-state"><p>Nenhuma disciplina encontrada para sua especialidade.</p></div>';
            }
        })
        .catch(error => {
            console.error('Erro ao carregar disciplinas:', error);
            container.innerHTML = '<div class="empty-state"><p>Erro ao carregar disciplinas.</p></div>';
        });
}

// Carregar pré-monografias pendentes
function carregarPreMonografiasPendentes() {
    const container = document.getElementById('lista-pendentes');
    container.innerHTML = '<div class="loading">Carregando pré-monografias...</div>';

    fetch('../Php/get_premonografias_pendentes.php')
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data.premonografias.length > 0) {
                container.innerHTML = data.data.premonografias.map(premono => `
                    <div class="evaluation-card">
                        <div class="evaluation-header">
                            <div class="evaluation-title">${premono.titulo}</div>
                            <span class="evaluation-status status-${premono.estado.toLowerCase().replace(' ', '')}">${premono.estado}</span>
                        </div>
                        <div class="evaluation-info">
                            <p><strong>Estudante:</strong> ${premono.nome_estudante}</p>
                            <p><strong>Data:</strong> ${formatarData(premono.data_envio)}</p>
                            <p><strong>Arquivo:</strong> <a href="${premono.caminho_arquivo}" target="_blank">Visualizar</a></p>
                        </div>
                        <button class="btn-evaluate" onclick="avaliarPreMonografiaModal(${premono.id_pre_monografia})">Avaliar</button>
                    </div>
                `).join('');
            } else {
                container.innerHTML = '<div class="empty-state"><p>Nenhuma pré-monografia pendente.</p></div>';
            }
        })
        .catch(error => {
            console.error('Erro ao carregar pré-monografias:', error);
            container.innerHTML = '<div class="empty-state"><p>Erro ao carregar pré-monografias.</p></div>';
        });
}

// Carregar monografias pendentes
function carregarMonografiasPendentes() {
    const container = document.getElementById('lista-monografias');
    container.innerHTML = '<div class="loading">Carregando monografias...</div>';

    fetch('../Php/get_monografias_pendentes.php')
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data.monografias.length > 0) {
                container.innerHTML = data.data.monografias.map(mono => `
                    <div class="evaluation-card">
                        <div class="evaluation-header">
                            <div class="evaluation-title">${mono.titulo}</div>
                            <span class="evaluation-status status-${mono.estado.toLowerCase().replace(' ', '')}">${mono.estado}</span>
                        </div>
                        <div class="evaluation-info">
                            <p><strong>Estudante:</strong> ${mono.nome_estudante}</p>
                            <p><strong>Data:</strong> ${formatarData(mono.data_envio)}</p>
                            <p><strong>Arquivo:</strong> <a href="${mono.caminho_arquivo}" target="_blank">Visualizar</a></p>
                        </div>
                        <button class="btn-evaluate" onclick="avaliarMonografiaModal(${mono.id_monografia})">Avaliar</button>
                    </div>
                `).join('');
            } else {
                container.innerHTML = '<div class="empty-state"><p>Nenhuma monografia pendente.</p></div>';
            }
        })
        .catch(error => {
            console.error('Erro ao carregar monografias:', error);
            container.innerHTML = '<div class="empty-state"><p>Erro ao carregar monografias.</p></div>';
        });
}

// Carregar histórico de avaliações
function carregarHistoricoAvaliacoes() {
    const container = document.getElementById('lista-historico');
    container.innerHTML = '<div class="loading">Carregando histórico...</div>';

    fetch('../Php/get_historico_avaliacoes.php')
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data.avaliacoes.length > 0) {
                container.innerHTML = data.data.avaliacoes.map(avaliacao => `
                    <div class="history-item">
                        <div class="history-header">
                            <div class="history-title">${avaliacao.titulo}</div>
                            <span class="history-date">${formatarData(avaliacao.data_avaliacao)}</span>
                        </div>
                        <div class="history-info">
                            <p><strong>Tipo:</strong> ${avaliacao.tipo}</p>
                            <p><strong>Estudante:</strong> ${avaliacao.nome_estudante}</p>
                            <p><strong>Estado:</strong> ${avaliacao.estado}</p>
                            ${avaliacao.nota ? `<p><strong>Nota:</strong> ${avaliacao.nota}</p>` : ''}
                        </div>
                    </div>
                `).join('');
            } else {
                container.innerHTML = '<div class="empty-state"><p>Nenhuma avaliação realizada ainda.</p></div>';
            }
        })
        .catch(error => {
            console.error('Erro ao carregar histórico:', error);
            container.innerHTML = '<div class="empty-state"><p>Erro ao carregar histórico.</p></div>';
        });
}

// Formatar data para exibição
function formatarData(dataString) {
    if (!dataString) return '-';
    const data = new Date(dataString);
    return data.toLocaleDateString('pt-BR');
}

// Carregar departamentos no select
function carregarDepartamentos() {
    const select = document.getElementById('select-departamento');
    if (!select) return;

    select.innerHTML = '<option value="">Carregando...</option>';

    fetch('../Php/get_departamentos.php')
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data.departamentos.length > 0) {
                select.innerHTML = '<option value="">Selecione o departamento</option>';
                data.data.departamentos.forEach(departamento => {
                    const option = document.createElement('option');
                    option.value = departamento.id_departamento;
                    option.textContent = departamento.nome_departamento;
                    select.appendChild(option);
                });
            } else {
                select.innerHTML = '<option value="">Nenhum departamento disponível</option>';
            }
        })
        .catch(error => {
            console.error('Erro ao carregar departamentos:', error);
            select.innerHTML = '<option value="">Erro ao carregar</option>';
        });
}

// Abrir modal de edição de perfil
function editarPerfil() {
    // Carregar departamentos
    carregarDepartamentos();

    // Preencher o modal com dados atuais
    const nome = document.getElementById('info-nome').textContent;
    const email = document.getElementById('info-email').textContent;
    const telefone = document.getElementById('info-telefone').textContent;

    document.querySelector('#form-editar-perfil input[name="nome_completo"]').value = nome;
    document.querySelector('#form-editar-perfil input[name="email"]').value = email;
    document.querySelector('#form-editar-perfil input[name="numero_telemovel"]').value = telefone;

    // Aguardar carregamento dos departamentos para definir o valor selecionado
    setTimeout(() => {
        // Buscar o id_departamento atual do orientador
        fetch('../Php/get_dados_orientador.php')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Como mudamos para departamento, precisamos buscar o id_departamento
                    fetch('../Php/get_departamentos.php')
                        .then(response => response.json())
                        .then(depData => {
                            if (depData.success) {
                                const departamentoAtual = depData.data.departamentos.find(d => d.nome_departamento === data.data.orientador.departamento);
                                if (departamentoAtual) {
                                    document.getElementById('select-departamento').value = departamentoAtual.id_departamento;
                                }
                            }
                        });
                }
            });
    }, 500);

    document.getElementById('modal-editar').style.display = 'block';
}

// Fechar modal
function fecharModal() {
    document.getElementById('modal-editar').style.display = 'none';
}

// Salvar edição de perfil
function salvarEdicaoPerfil() {
    const formData = new FormData(document.getElementById('form-editar-perfil'));

    fetch('../Php/editar_perfil_orientador.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Perfil atualizado com sucesso!');
            fecharModal();
            carregarDadosOrientador(); // Recarregar dados
        } else {
            alert('Erro ao atualizar perfil: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Erro:', error);
        alert('Erro ao conectar com o servidor');
    });
}

// Ver detalhes do estudante
function verDetalhesEstudante(idEstudante) {
    // Abrir em nova aba ou modal com detalhes do estudante
    window.open(`../Php/ver_detalhes_estudante.php?id=${idEstudante}`, '_blank');
}

// Abrir modal para avaliar pré-monografia
function avaliarPreMonografiaModal(idPreMonografia) {
    console.log('Abrindo modal para pré-monografia ID:', idPreMonografia);
    // Buscar detalhes da pré-monografia
    fetch(`../Php/get_detalhes_premonografia.php?id=${idPreMonografia}`)
        .then(response => response.json())
        .then(data => {
            console.log('Dados recebidos da API:', data);
            if (data.success) {
                const detalhes = data.data; // Corrigido: data.data contém os dados da pré-monografia
                console.log('Detalhes da pré-monografia:', detalhes);
                document.getElementById('detalhes-premonografia').innerHTML = `
                    <h3>${detalhes.titulo || 'Título não disponível'}</h3>
                    <p><strong>Estudante:</strong> ${detalhes.nome_estudante || 'Nome não disponível'}</p>
                    <p><strong>Data de Submissão:</strong> ${formatarData(detalhes.data_envio)}</p>
                    <p><strong>Descrição:</strong> ${detalhes.descricao || 'Não fornecida'}</p>
                    <p><strong>Arquivo:</strong> ${detalhes.caminho_arquivo ? `<a href="${detalhes.caminho_arquivo}" target="_blank">Visualizar Documento</a>` : 'Arquivo não disponível'}</p>
                `;
                document.querySelector('#form-avaliar-premonografia input[name="id_pre_monografia"]').value = idPreMonografia;
                document.getElementById('modal-avaliar-premonografia').style.display = 'block';
            } else {
                console.error('Erro na resposta da API:', data.message);
                alert('Erro ao carregar detalhes da pré-monografia: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Erro ao carregar detalhes:', error);
            alert('Erro ao conectar com o servidor');
        });
}

// Abrir modal para avaliar monografia
function avaliarMonografiaModal(idMonografia) {
    // Buscar detalhes da monografia
    fetch(`../Php/get_detalhes_monografia.php?id=${idMonografia}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const detalhes = data.data;
                document.getElementById('detalhes-monografia').innerHTML = `
                    <h3>${detalhes.titulo}</h3>
                    <p><strong>Estudante:</strong> ${detalhes.nome_estudante}</p>
                    <p><strong>Data de Submissão:</strong> ${formatarData(detalhes.data_envio)}</p>
                    <p><strong>Descrição:</strong> ${detalhes.descricao || 'Não fornecida'}</p>
                    <p><strong>Arquivo:</strong> <a href="${detalhes.caminho_arquivo}" target="_blank">Visualizar Documento</a></p>
                `;
                document.querySelector('#form-avaliar-monografia input[name="id_monografia"]').value = idMonografia;
                document.getElementById('modal-avaliar-monografia').style.display = 'block';
            }
        })
        .catch(error => console.error('Erro ao carregar detalhes:', error));
}

// Fechar modal de avaliação
function fecharModalAvaliacao() {
    document.getElementById('modal-avaliar-premonografia').style.display = 'none';
    document.getElementById('modal-avaliar-monografia').style.display = 'none';
}

// Avaliar pré-monografia
function avaliarPreMonografia() {
    const formData = new FormData(document.getElementById('form-avaliar-premonografia'));

    fetch('../Php/avaliar_premonografia.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Pré-monografia avaliada com sucesso!');
            fecharModalAvaliacao();
            carregarPreMonografiasPendentes();
            carregarEstatisticas();
            carregarHistoricoAvaliacoes();
        } else {
            alert('Erro ao avaliar pré-monografia: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Erro:', error);
        alert('Erro ao conectar com o servidor');
    });
}

// Avaliar monografia
function avaliarMonografia() {
    const formData = new FormData(document.getElementById('form-avaliar-monografia'));

    fetch('../Php/avaliar_monografia.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Monografia avaliada com sucesso!');
            fecharModalAvaliacao();
            carregarMonografiasPendentes();
            carregarEstatisticas();
            carregarHistoricoAvaliacoes();
        } else {
            alert('Erro ao avaliar monografia: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Erro:', error);
        alert('Erro ao conectar com o servidor');
    });
}

// Carregar solicitações do orientador
function carregarSolicitacoesOrientador() {
    const container = document.getElementById('lista-solicitacoes');
    container.innerHTML = '<div class="loading">Carregando solicitações...</div>';

    fetch('../Php/get_solicitacoes_orientador.php')
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data.solicitacoes.length > 0) {
                container.innerHTML = data.data.solicitacoes.map(solicitacao => `
                    <div class="evaluation-card">
                        <div class="evaluation-header">
                            <div class="evaluation-title">Solicitação de ${solicitacao.nome_estudante}</div>
                            <span class="evaluation-status status-pendente">Pendente</span>
                        </div>
                        <div class="evaluation-info">
                            <p><strong>Estudante:</strong> ${solicitacao.nome_estudante}</p>
                            <p><strong>Curso:</strong> ${solicitacao.nome_curso}</p>
                            <p><strong>Telefone:</strong> ${solicitacao.telefone_estudante}</p>
                            <p><strong>Data:</strong> ${formatarData(solicitacao.data_solicitacao)}</p>
                            <p><strong>Mensagem:</strong> ${solicitacao.mensagem}</p>
                        </div>
                        <button class="btn-evaluate" onclick="responderSolicitacaoModal(${solicitacao.id_solicitacao})">Responder</button>
                    </div>
                `).join('');
            } else {
                container.innerHTML = '<div class="empty-state"><p>Nenhuma solicitação pendente.</p></div>';
            }
        })
        .catch(error => {
            console.error('Erro ao carregar solicitações:', error);
            container.innerHTML = '<div class="empty-state"><p>Erro ao carregar solicitações.</p></div>';
        });
}

// Abrir modal para responder solicitação
function responderSolicitacaoModal(idSolicitacao) {
    // Buscar detalhes da solicitação
    fetch(`../Php/get_solicitacoes_orientador.php`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const solicitacao = data.data.solicitacoes.find(s => s.id_solicitacao == idSolicitacao);
                if (solicitacao) {
                    document.getElementById('detalhes-solicitacao').innerHTML = `
                        <h3>Solicitação de ${solicitacao.nome_estudante}</h3>
                        <p><strong>Estudante:</strong> ${solicitacao.nome_estudante}</p>
                        <p><strong>Curso:</strong> ${solicitacao.nome_curso}</p>
                        <p><strong>Telefone:</strong> ${solicitacao.telefone_estudante}</p>
                        <p><strong>Data da Solicitação:</strong> ${formatarData(solicitacao.data_solicitacao)}</p>
                        <p><strong>Mensagem:</strong> ${solicitacao.mensagem}</p>
                    `;
                    document.querySelector('#form-responder-solicitacao input[name="id_solicitacao"]').value = idSolicitacao;
                    document.getElementById('modal-responder-solicitacao').style.display = 'block';
                }
            }
        })
        .catch(error => console.error('Erro ao carregar detalhes da solicitação:', error));
}

// Fechar modal de solicitação
function fecharModalSolicitacao() {
    document.getElementById('modal-responder-solicitacao').style.display = 'none';
}

// Responder solicitação
function responderSolicitacao() {
    const formData = new FormData(document.getElementById('form-responder-solicitacao'));

    fetch('../Php/responder_solicitacao.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Solicitação respondida com sucesso!');
            fecharModalSolicitacao();
            carregarSolicitacoesOrientador();
        } else {
            alert('Erro ao responder solicitação: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Erro:', error);
        alert('Erro ao conectar com o servidor');
    });
}

// Fechar modal ao clicar fora
window.onclick = function(event) {
    const modals = ['modal-editar', 'modal-avaliar-premonografia', 'modal-avaliar-monografia', 'modal-responder-solicitacao'];
    modals.forEach(modalId => {
        const modal = document.getElementById(modalId);
        if (event.target == modal) {
            modal.style.display = 'none';
        }
    });
}
