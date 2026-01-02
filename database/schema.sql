-------------------------
-- Tabela Cliente
-------------------------
CREATE TABLE cliente (
    id_cliente SERIAL PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    cpf VARCHAR(14) NOT NULL,
    email VARCHAR(100) NOT NULL,
    telefone VARCHAR(20) NOT NULL,
    data_nasc DATE NOT NULL,
    endereco TEXT NOT NULL
);

-------------------------
-- Tabela Usuario
-------------------------
CREATE TABLE usuario (
    id_usuario SERIAL PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    cpf VARCHAR(14) NOT NULL,
    email VARCHAR(100) NOT NULL,
    senha VARCHAR(100) NOT NULL,
    telefone VARCHAR(20) NOT NULL,
    endereco TEXT NOT NULL
);

-------------------------
-- Tabela Livros
-------------------------
CREATE TABLE livros (
    isbn VARCHAR(50) PRIMARY KEY, 
    nome_livro VARCHAR(255) NOT NULL,
    genero VARCHAR(50) NOT NULL,
    classificacao_idade INTEGER NOT NULL,
    autor VARCHAR(100) NOT NULL,
    publicacao VARCHAR(50) NOT NULL,
    quant_exemplares INTEGER NOT NULL,
    disponibilidade VARCHAR(50) 
);

-------------------------
-- Tabela Emprestimo
-------------------------
CREATE TABLE emprestimo (
    id_emprestimo SERIAL PRIMARY KEY,
    isbn VARCHAR(50) NOT NULL, 
    id_cliente INTEGER NOT NULL,
    id_usuario INTEGER NOT NULL,
    
    CONSTRAINT fk_emprestimo_cliente FOREIGN KEY (id_cliente) 
        REFERENCES cliente (id_cliente) ON DELETE CASCADE,
    
    CONSTRAINT fk_emprestimo_usuario FOREIGN KEY (id_usuario) 
        REFERENCES usuario (id_usuario) ON DELETE SET NULL,
        
    CONSTRAINT fk_emprestimo_livro FOREIGN KEY (isbn) 
        REFERENCES livros (isbn) ON DELETE CASCADE
);

-------------------------
-- Indices
-------------------------
CREATE INDEX idx_emprestimo_cliente ON emprestimo(id_cliente);
CREATE INDEX idx_emprestimo_usuario ON emprestimo(id_usuario);
CREATE INDEX idx_emprestimo_livro ON emprestimo(isbn);