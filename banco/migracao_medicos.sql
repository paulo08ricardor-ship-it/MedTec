-- Migração para bancos JÁ EXISTENTES (criados com a versão antiga do banco.sql,
-- onde o médico era um texto na coluna exames.especialista).
-- Execute UMA vez no phpMyAdmin. Instalações novas devem usar apenas banco.sql.

USE medtec;

CREATE TABLE IF NOT EXISTS medicos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    especialidade VARCHAR(100) NOT NULL,
    crm VARCHAR(30) NOT NULL UNIQUE,
    descricao VARCHAR(255) DEFAULT NULL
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

ALTER TABLE exames ADD COLUMN medico_id INT NULL AFTER categoria;

-- Liga cada exame ao médico com o mesmo nome do antigo campo texto
UPDATE exames e
INNER JOIN medicos m ON m.nome = e.especialista
SET e.medico_id = m.id;

ALTER TABLE exames
    MODIFY medico_id INT NOT NULL,
    ADD CONSTRAINT fk_exames_medico FOREIGN KEY (medico_id) REFERENCES medicos(id),
    DROP COLUMN especialista;
