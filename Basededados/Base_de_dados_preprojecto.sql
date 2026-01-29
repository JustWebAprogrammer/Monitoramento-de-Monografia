-- Connection Name: Monografia
-- Hostname: 127.0.0.1
-- Username: root
-- Port: 3306
-- Password: 
Create database Preprojecto;
USE Preprojecto;


Create Table Usuario(id_usuario int primary key auto_increment, 
Email varchar (80) unique not null, Password varchar (255) not null, 
funcao ENUM ('Estudante', 'Orientador', 'Administrador') not null,
data_criacao DATETIME DEFAULT CURRENT_TIMESTAMP
 );

Insert into Usuario (Email, Password, funcao) values ('Tomas@Lelo.com', 'Zinho2002', 'Administrador');
Update Admin SET nome_completo = 'Tomas Lelo',
				 numero_telemovel = '9384394834'
				  Where id_Admin=1;

Create Table Precos(id_preco int primary key auto_increment, 
descricao VARCHAR(50),
valor DECIMAL(10,2) NOT NULL);


 Create Table Curso (
 id_curso INT primary key auto_increment,
 nome_curso varchar(100) NOT NULL,
 duracao_anos INT,
 id_preco Int NOT NULL,
 Foreign key (id_preco) References Precos(id_preco)
 );

Insert into Precos (descricao,valor) values ('proprina', '20.000');
Insert into Curso (nome_curso, duracao_anos,id_preco) values ('Informatica', '4', '1');

select * from Curso;

Create Table Disciplina (
 id_disciplina Int primary key auto_increment,
 id_curso INT not null,
 nome_disciplina Varchar(100) not null,
 ano INT NOT NULL,
 semestre INT, 
 Foreign key (id_curso) References Curso(id_curso)
 );
 

Create Table Estudante (id_estudante INT primary key auto_increment, 
nome_Completo varchar (80) NOT NULL, 
numero_telemovel VARCHAR(15) UNIQUE,
id_curso INT NOT NULL,
id_usuario INT unique not null, Ano_current INT (5), 

ano_electivo varchar(9), estado ENUM ('Em Curso', 'Finalizado', 'Desistente') default 'Em Curso',
foreign key (id_curso) references Curso(id_curso), 

pagamento ENUM ('Pago', 'Pendente') default 'Pendente',
foreign key (id_usuario) references Usuario(id_usuario)
 );
 Select * from disciplina;
 
 ALTER TABLE disciplina ADD COLUMN id_orientador INT NULL; 
 ALTER TABLE disciplina ADD FOREIGN KEY (id_orientador) REFERENCES orientador(id_orientador);
 
 CREATE TABLE nota (
    id_nota INT PRIMARY KEY AUTO_INCREMENT,
    id_estudante INT NOT NULL,
    id_disciplina INT NOT NULL,
    nota1 DECIMAL(4,2),  -- 0-20
    nota2 DECIMAL(4,2),  -- 0-20  
    nota3 DECIMAL(4,2),  -- 0-20
    data_atribuicao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    id_orientador_atribuiu INT,  -- Quem atribuiu a nota
    UNIQUE KEY (id_estudante, id_disciplina)  -- Uma nota por estudante/disciplina
);

 
 
 
Create Table Orientador (id_orientador INT primary key auto_increment,
nome_Completo varchar (80), 
numero_telemovel VARCHAR(15) unique,
id_usuario INT unique not null,
foreign key (id_usuario) references Usuario(id_usuario));
 
 Create Table Admin (id_admin INT primary key auto_increment,
nome_completo varchar (80), 
numero_telemovel VARCHAR(15) unique,
id_usuario INT unique not null,
foreign key (id_usuario) references Usuario(id_usuario)
  );
 

 Create Table Curriculo_Academico (
 id_curriculo INT primary key auto_increment,
 id_estudante INT NOT NUll,
 id_disciplina INT not null,
 
 ano_lectivo varchar(9) Not null, 
 estado ENUM ('Cursando', 'Aprovado', 'Reprovado') default 'Cursando',
 nota decimal (4,2),
 
 foreign key (id_estudante) References Estudante(id_estudante),
 foreign key (id_disciplina) references Disciplina(id_disciplina)
 );
  
  Create Table PreMonografia (
  id_pre_monografia INT PRIMARY KEY auto_increment,
 id_estudante INT NOT NULL, id_orientador INT NOT NULL,
 co_autor text default NULL, 
 titulo varchar(200) NOT NULL,
 descricao TEXT, -- Tipo de dado que permite chegar ate 65mil characters
 
 nome_arquivo VARCHAR(255),          
 caminho_arquivo VARCHAR(500),       
 tipo_arquivo VARCHAR(10),            
 tamanho_arquivo INT,     

data_envio DATETIME DEFAULT CURRENT_TIMESTAMP,
data_visualizacao datetime,
feedback text,
estado ENUM ('Submetida', 'Em Revisão','Aprovada', 'Rejeitada') Default 'Submetida',
 
foreign key (id_estudante) references Estudante(id_estudante),
foreign key (id_orientador) references Orientador(id_orientador)
 );
 
  
  
 Create Table Monografia (
 id_monografia INT PRIMARY KEY auto_increment,
 id_estudante INT NOT NULL, 
id_pre_monografia INT,  -- Ligação com a proposta aprovada
 id_orientador INT NOT NULL,
 co_autor text default NULL, 
 titulo varchar(200) NOT NULL,
 descricao TEXT, 
 
 nome_arquivo VARCHAR(255),          
 caminho_arquivo VARCHAR(500),       
 tipo_arquivo VARCHAR(10),            
 tamanho_arquivo INT,     

data_envio DATETIME DEFAULT CURRENT_TIMESTAMP,
 data_visualizacao datetime,
 feedback text,
 nota decimal (4,2) Default 0.00,
 estado ENUM ('Submetida', 'Em Revisão','Aprovada', 'Rejeitada', 'Defendida') Default 'Submetida',
 
  FOREIGN KEY (id_pre_monografia) REFERENCES PreMonografia(id_pre_monografia),
 foreign key (id_estudante) references Estudante(id_estudante),
 foreign key (id_orientador) references Orientador(id_orientador)
 );
 
Create Table Certificado(
id_certificado INT PRIMARY KEY AUTO_INCREMENT,
    id_estudante INT NOT NULL,
    id_curso INT NOT NULL,
    id_monografia INT NOT NULL,
    
    numero_certificado VARCHAR(50) UNIQUE NOT NULL,
    media_disciplinas DECIMAL(4,2) NOT NULL,
    nota_monografia DECIMAL(4,2) NOT NULL,
    nota_final DECIMAL(4,2) NOT NULL,
    
    data_conclusao DATE NOT NULL,
    data_emissao DATETIME DEFAULT CURRENT_TIMESTAMP,
    estado ENUM('Emitido', 'Cancelado') DEFAULT 'Emitido',
    arquivo_pdf VARCHAR(500),
    
    FOREIGN KEY (id_estudante) REFERENCES Estudante(id_estudante),
    FOREIGN KEY (id_curso) REFERENCES Curso(id_curso),
    FOREIGN KEY (id_monografia) REFERENCES Monografia(id_monografia));


CREATE TABLE Certificado_Disciplinas (
    id_certificado_disciplina INT PRIMARY KEY AUTO_INCREMENT,
    id_certificado INT NOT NULL,
    id_disciplina INT NOT NULL,
    id_curriculo_academico INT NOT NULL, -- Referência direta ao histórico
    nota_obtida DECIMAL(4,2) NOT NULL,
    
    FOREIGN KEY (id_certificado) REFERENCES Certificado(id_certificado) ON DELETE CASCADE,
    FOREIGN KEY (id_disciplina) REFERENCES Disciplina(id_disciplina),
    FOREIGN KEY (id_curriculo_academico) REFERENCES Curriculo_Academico(id_curriculo)
);
 
CREATE TABLE Factura (
    id_factura INT PRIMARY KEY AUTO_INCREMENT,
    numero_factura VARCHAR(50) UNIQUE NOT NULL, -- Ex: "FAC-2025-0001"
    id_estudante INT NOT NULL,
    id_preco INT NOT NULL, -- Referência ao tipo de preço
    
    -- Valores (guardados para imutabilidade)
    descricao_servico VARCHAR(100) NOT NULL, -- Ex: "Propina - Engenharia Informática - 1º Semestre 2024/2025"
    valor_original DECIMAL(10,2) NOT NULL,
    desconto DECIMAL(10,2) DEFAULT 0.00,
    valor_final DECIMAL(10,2) NOT NULL,
    
    -- Datas
    data_emissao DATE NOT NULL,
    data_vencimento DATE NOT NULL,
    data_pagamento DATETIME NULL,
    
    -- Controlo
    estado ENUM('Pendente', 'Paga', 'Vencida', 'Cancelada') DEFAULT 'Pendente',
    
    -- Informação de Pagamento
    metodo_pagamento ENUM('Transferência', 'Multicaixa', 'Dinheiro', 'TPA') NULL,
    referencia_pagamento VARCHAR(100) NULL, 
    
    -- Período académico
    ano_lectivo VARCHAR(9) NOT NULL, 
    periodo ENUM('Anual', '1º Semestre', '2º Semestre', 'Trimestral') NOT NULL,
    
    -- Arquivo PDF (para guardar factura gerada)
    caminho_pdf VARCHAR(500) NULL,
    observacoes TEXT NULL,
    
    FOREIGN KEY (id_estudante) REFERENCES Estudante(id_estudante),
    FOREIGN KEY (id_preco) REFERENCES Precos(id_preco)
); 
 
describe Factura;
 
 CREATE TABLE Recepcionista (
    id_recepcionista INT PRIMARY KEY AUTO_INCREMENT,
    nome_completo VARCHAR(80) NOT NULL,
    numero_telemovel VARCHAR(15) UNIQUE,
    id_usuario INT UNIQUE NOT NULL,
    FOREIGN KEY (id_usuario) REFERENCES Usuario(id_usuario)
);
 
 ALTER TABLE Usuario 
MODIFY funcao ENUM('Estudante', 'Orientador', 'Administrador', 'Recepcionista') NOT NULL;
 


CREATE TABLE Factura (
    id_factura INT PRIMARY KEY AUTO_INCREMENT,
    numero_factura VARCHAR(50) UNIQUE NOT NULL,
    id_estudante INT NOT NULL,
    id_preco INT NOT NULL,
    
    -- Valores (copiados de Precos no momento da emissão)
    descricao_servico VARCHAR(100) NOT NULL, -- "Taxa de Monografia - Engenharia Informática"
    valor_original DECIMAL(10,2) NOT NULL,
    desconto DECIMAL(10,2) DEFAULT 0.00,
    valor_final DECIMAL(10,2) NOT NULL,
    
    -- Datas
    data_emissao DATE NOT NULL,
    data_vencimento DATE NOT NULL,
    data_pagamento DATETIME NULL,
    
    -- Controlo
    estado ENUM('Pendente', 'Paga', 'Vencida', 'Cancelada') DEFAULT 'Pendente',
    
    -- Informação de Pagamento
    metodo_pagamento ENUM('Transferência', 'Multicaixa', 'Dinheiro', 'TPA') NULL,
    referencia_pagamento VARCHAR(100) NULL,
    comprovativo_arquivo VARCHAR(500) NULL, -- Comprovativo do pagamento
    
    -- Auditoria - Quem confirmou o pagamento
    id_recepcionista INT NULL,
    data_confirmacao DATETIME NULL,
    
    -- Período académico
    ano_lectivo VARCHAR(9) NOT NULL, -- "2024/2025"
    ano_curso INT NOT NULL,          -- Ano em que está a fazer a monografia
    
    -- Arquivo PDF da factura
    caminho_pdf VARCHAR(500) NULL,
    observacoes TEXT NULL,
    
    FOREIGN KEY (id_estudante) REFERENCES Estudante(id_estudante),
    FOREIGN KEY (id_preco) REFERENCES Precos(id_preco),
    FOREIGN KEY (id_recepcionista) REFERENCES Recepcionista(id_recepcionista)
);



-- Tabela para solicitações de orientação
CREATE TABLE solicitacao_orientacao (
    id_solicitacao INT PRIMARY KEY AUTO_INCREMENT,
    id_estudante INT NOT NULL,
    id_orientador INT NOT NULL,
    mensagem TEXT,
    data_solicitacao DATETIME DEFAULT CURRENT_TIMESTAMP,
    estado ENUM('Pendente', 'Aprovada', 'Recusada') DEFAULT 'Pendente',
    data_resposta DATETIME NULL,
    resposta_orientador TEXT,

    FOREIGN KEY (id_estudante) REFERENCES Estudante(id_estudante),
    FOREIGN KEY (id_orientador) REFERENCES Orientador(id_orientador)
);

 -- OBS: Usa o PHP para fazer Datetimestamp + Sufixo para organizar

-- Tabela de Departamentos
Create Table Departamento (
    id_departamento INT primary key auto_increment,
    nome_departamento ENUM('Engenharia', 'Saúde', 'Direito', 'Economia') NOT NULL UNIQUE,
    id_gestor INT NULL, -- referência a orientador que é gestor
    Foreign key (id_gestor) references Orientador(id_orientador)
);


Select * from Orientador;
-- Inserir departamentos
Insert into Departamento (nome_departamento) values ('Engenharia');
Insert into Departamento (nome_departamento) values ('Saúde');
Insert into Departamento (nome_departamento) values ('Direito');
Insert into Departamento (nome_departamento) values ('Economia');

-- Relacionar tabelas com Departamento
ALTER TABLE Curso ADD COLUMN id_departamento INT NOT NULL DEFAULT 1;
ALTER TABLE Curso ADD Foreign key (id_departamento) references Departamento(id_departamento);

ALTER TABLE Orientador ADD COLUMN id_departamento INT NOT NULL DEFAULT 1;
ALTER TABLE Orientador ADD Foreign key (id_departamento) references Departamento(id_departamento);
ALTER TABLE Orientador DROP COLUMN departamento; -- remover a coluna antiga
