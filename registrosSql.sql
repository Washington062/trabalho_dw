-- Inserir Gêneros
INSERT INTO genero (id_genero, nome_genero) VALUES 
(1, 'Ação'),
(2, 'Ficção Científica'),
(3, 'Drama');

-- Inserir Diretores
INSERT INTO diretor (id_diretor, nome_diretor, pais_diretor) VALUES 
(1, 'Christopher Nolan', 'Reino Unido'),
(2, 'Quentin Tarantino', 'Estados Unidos'),
(3, 'Denis Villeneuve', 'Canadá');

-- Inserir Filmes (relacionados com Gênero e Diretor)
INSERT INTO filme (id_filme, titulo_filme, ano_filme, genero_id_genero, diretor_id_diretor) VALUES 
(1, 'A Origem', 2010, 2, 1),
(2, 'Interestelar', 2014, 2, 1),
(3, 'Pulp Fiction', 1994, 1, 2),
(4, 'Duna: Parte 2', 2024, 2, 3);

-- Inserir Avaliações (relacionadas com Filme)
INSERT INTO avaliacao (id_avaliacao, filme_id_filme, nota_avaliacao, comentario_avaliacao) VALUES 
(1, 1, 10, 'Filme fantasmagórico e complexo, excelente direção!'),
(2, 2, 10, 'Uma obra-prima da ficção científica moderna.'),
(3, 3, 9, 'Diálogos icônicos e trilha sonora impecável.'),
(4, 4, 10, 'Visual deslumbrante e imersivo.');