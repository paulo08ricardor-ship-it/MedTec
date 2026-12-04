CREATE DATABASE IF NOT EXISTS medtec
DEFAULT CHARACTER SET utf8mb4
COLLATE utf8mb4_general_ci;

USE medtec;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    telefone VARCHAR(25) DEFAULT NULL,
    senha VARCHAR(255) NOT NULL,
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS medicos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    especialidade VARCHAR(100) NOT NULL,
    crm VARCHAR(30) NOT NULL UNIQUE,
    descricao VARCHAR(255) DEFAULT NULL
);

CREATE TABLE IF NOT EXISTS exames (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    categoria VARCHAR(100) NOT NULL,
    medico_id INT NOT NULL,
    icone VARCHAR(60) NOT NULL,
    preparo VARCHAR(255) NOT NULL,
    descricao TEXT NOT NULL,
    CONSTRAINT fk_exames_medico FOREIGN KEY (medico_id) REFERENCES medicos(id)
);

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

INSERT IGNORE INTO medicos (id, nome, especialidade, crm, descricao) VALUES
(1, 'Dr. Marcos Domingos', 'Cardiologista', 'CRM-RJ 52.84910', 'Especialista em ecocardiografia e prevenção cardiovascular.'),
(2, 'Dra. Maria Helena', 'Patologista Clínica', 'CRM-RJ 52.71204', 'Coordenação de análises hematológicas e check-ups.'),
(3, 'Dr. Júlio Soares', 'Radiologista', 'CRM-RJ 52.90315', 'Responsável pelo setor de ultrassonografia e imagem.'),
(4, 'Dr. Roberto Xavier', 'Radiologista', 'CRM-RJ 52.66781', 'Especialista em radiografia digital óssea e torácica.'),
(5, 'Dra. Renata Magalhães', 'Neurorradiologista', 'CRM-RJ 52.80442', 'Especialista em ressonância magnética e neuroimagem.'),
(6, 'Dr. Paulo Britto', 'Radiologista', 'CRM-RJ 52.75530', 'Responsável pelo setor de tomografia computadorizada.'),
(7, 'Dra. Elisa Cardoso', 'Cardiologista', 'CRM-RJ 52.88196', 'Especialista em eletrocardiografia e avaliação pré-operatória.'),
(8, 'Dr. Fernando Porto', 'Pediatra', 'CRM-RJ 52.69027', 'Acompanhamento do crescimento e desenvolvimento infantil.'),
(9, 'Dra. Fabiana Moura', 'Clínica Geral', 'CRM-RJ 52.73358', 'Atendimento clínico preventivo e acompanhamento geral.');

INSERT INTO exames (nome, categoria, medico_id, icone, preparo, descricao) VALUES
('Ecocardiograma', 'Cardiologia', 1, 'ph-heartbeat', 'Não exige jejum. Levar exames cardiológicos anteriores.', 'Exame de ultrassom do coração que avalia o funcionamento das válvulas e do músculo cardíaco com alta precisão.'),
('Exame de Sangue', 'Hematologia e Análises', 2, 'ph-drop', 'Jejum de 8 a 12 horas conforme solicitação médica.', 'Hemograma completo, perfil lipídico, glicemia e demais análises laboratoriais com resultado digital rápido.'),
('Ultrassonografia', 'Diagnóstico por Imagem', 3, 'ph-waves', 'Jejum de 6 horas e bexiga cheia para exames abdominais.', 'Exame de imagem seguro e indolor em tempo real para avaliação de órgãos internos e tecidos moles.'),
('Raio-X', 'Radiologia', 4, 'ph-bone', 'Retirar objetos metálicos da região examinada.', 'Radiografia digital de baixa radiação para avaliação óssea, torácica e articular com laudo ágil.'),
('Ressonância Magnética', 'Neuroimagem', 5, 'ph-brain', 'Não portar metais ou dispositivos eletrônicos durante o exame.', 'Diagnóstico de altíssima definição por campo magnético para análise detalhada do sistema nervoso, coluna e articulações.'),
('Tomografia', 'Radiologia Avançada', 6, 'ph-scan', 'Jejum de 4 horas caso haja indicação de contraste.', 'Tomografia computadorizada multislice para investigação rápida e detalhada de estruturas internas.'),
('Eletrocardiograma', 'Cardiologia', 7, 'ph-pulse', 'Evitar exercícios físicos intensos 30 minutos antes.', 'Registro rápido da atividade elétrica do coração em repouso para check-ups e avaliações pré-operatórias.'),
('Check-up Pediátrico', 'Pediatria', 8, 'ph-baby', 'Trazer caderneta de vacinação e exames prévios da criança.', 'Avaliação clínica completa do crescimento, desenvolvimento infantil e exames preventivos para crianças.'),
('Avaliação Clínica Geral', 'Clínica Médica', 9, 'ph-stethoscope', 'Levar lista de medicamentos de uso contínuo, se houver.', 'Consulta médica abrangente para prevenção, orientação de saúde, solicitação de exames e acompanhamento geral.');
