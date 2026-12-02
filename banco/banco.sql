-- Banco de dados da Clínica MeDT&C
-- Trabalho Final - Tecnologias Computacionais

CREATE DATABASE IF NOT EXISTS medtec
DEFAULT CHARACTER SET utf8mb4
COLLATE utf8mb4_general_ci;

USE medtec;

-- Tabela de pacientes / usuários do sistema
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    telefone VARCHAR(25) DEFAULT NULL,
    senha VARCHAR(255) NOT NULL,
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabela de exames e especialistas disponíveis
CREATE TABLE IF NOT EXISTS exames (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    categoria VARCHAR(100) NOT NULL,
    especialista VARCHAR(100) NOT NULL,
    icone VARCHAR(60) NOT NULL,
    preparo VARCHAR(255) NOT NULL,
    descricao TEXT NOT NULL
);

-- Tabela de agendamentos (relaciona usuários e exames)
CREATE TABLE IF NOT EXISTS agendamentos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    exame_id INT NOT NULL,
    data_exame DATE NOT NULL,
    horario TIME NOT NULL,
    convenio VARCHAR(60) DEFAULT 'Particular',
    observacoes TEXT,
    status VARCHAR(30) DEFAULT 'Agendado',
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (exame_id) REFERENCES exames(id) ON DELETE CASCADE
);

-- Carga inicial dos exames exibidos na tela inicial
INSERT INTO exames (nome, categoria, especialista, icone, preparo, descricao) VALUES
('Ecocardiograma', 'Cardiologia', 'Dr. Marcos Domingos', 'ph-heartbeat', 'Não exige jejum. Levar exames cardiológicos anteriores.', 'Exame de ultrassom do coração que avalia o funcionamento das válvulas e do músculo cardíaco com alta precisão.'),
('Exame de Sangue', 'Hematologia e Análises', 'Dra. Maria Helena', 'ph-drop', 'Jejum de 8 a 12 horas conforme solicitação médica.', 'Hemograma completo, perfil lipídico, glicemia e demais análises laboratoriais com resultado digital rápido.'),
('Ultrassonografia', 'Diagnóstico por Imagem', 'Dr. Júlio Soares', 'ph-waves', 'Jejum de 6 horas e bexiga cheia para exames abdominais.', 'Exame de imagem seguro e indolor em tempo real para avaliação de órgãos internos e tecidos moles.'),
('Raio-X', 'Radiologia', 'Dr. Roberto Xavier', 'ph-bone', 'Retirar objetos metálicos da região examinada.', 'Radiografia digital de baixa radiação para avaliação óssea, torácica e articular com laudo ágil.'),
('Ressonância Magnética', 'Neuroimagem', 'Dra. Renata Magalhães', 'ph-brain', 'Não portar metais ou dispositivos eletrônicos durante o exame.', 'Diagnóstico de altíssima definição por campo magnético para análise detalhada do sistema nervoso, coluna e articulações.'),
('Tomografia', 'Radiologia Avançada', 'Dr. Paulo Britto', 'ph-scan', 'Jejum de 4 horas caso haja indicação de contraste.', 'Tomografia computadorizada multislice para investigação rápida e detalhada de estruturas internas.'),
('Eletrocardiograma', 'Cardiologia', 'Dra. Elisa Cardoso', 'ph-pulse', 'Evitar exercícios físicos intensos 30 minutos antes.', 'Registro rápido da atividade elétrica do coração em repouso para check-ups e avaliações pré-operatórias.'),
('Check-up Pediátrico', 'Pediatria', 'Dr. Fernando Porto', 'ph-baby', 'Trazer caderneta de vacinação e exames prévios da criança.', 'Avaliação clínica completa do crescimento, desenvolvimento infantil e exames preventivos para crianças.'),
('Avaliação Clínica Geral', 'Clínica Médica', 'Dra. Fabiana Moura', 'ph-stethoscope', 'Levar lista de medicamentos de uso contínuo, se houver.', 'Consulta médica abrangente para prevenção, orientação de saúde, solicitação de exames e acompanhamento geral.');
