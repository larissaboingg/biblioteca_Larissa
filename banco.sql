CREATE DATABASE biblioteca_Larissa;

USE biblioteca_Larissa;

CREATE TABLE autores ( 
    id_autor INT AUTO_INCREMENT PRIMARY KEY, 
    nome VARCHAR(100) NOT NULL, 
    nacionalidade VARCHAR(100) NOT NULL, 
    ano_nascimento YEAR NOT NULL
);

CREATE TABLE livros ( 
    id_livro INT AUTO_INCREMENT PRIMARY KEY, 
    titulo VARCHAR(100) NOT NULL, 
    genero VARCHAR(100) NOT NULL, 
    ano_publicacao YEAR NOT NULL, 
    id_autor_fk INT, 
    FOREIGN KEY(id_autor_fk) REFERENCES autores(id_autor)
);

CREATE TABLE leitores ( 
    id_leitor INT AUTO_INCREMENT PRIMARY KEY, 
    nome VARCHAR(100) NOT NULL, 
    email VARCHAR(200) NOT NULL, 
    telefone VARCHAR(100) NOT NULL
);

CREATE TABLE emprestimos ( 
    id_emprestimo INT AUTO_INCREMENT PRIMARY KEY, 
    id_livro_fk INT, 
    FOREIGN KEY(id_livro_fk) REFERENCES livros(id_livro), 
    id_leitor_fk INT, 
    FOREIGN KEY(id_leitor_fk) REFERENCES leitores(id_leitor), 
    data_emprestimo DATE NOT NULL, 
    data_devolucao DATE NOT NULL
);