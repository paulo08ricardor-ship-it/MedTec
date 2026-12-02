# MeDT&C — Clínica Médica e Diagnósticos

Sistema web desenvolvido para o Trabalho Final da disciplina **Tecnologias Computacionais** (Prof. Carlos Augusto Fernandes Filho), utilizando **HTML5, CSS3, JavaScript, PHP e MySQL**.

## Funcionalidades do Sistema

- **Página Inicial (`index.php`):** listagem de exames e especialistas, busca em tempo real, modal de detalhes (*Saiba mais*), seções institucionais (*Sobre Nós*, *Nossos Serviços* e *Nossa Equipe*), barra lateral retrátil, alternância entre **Modo Claro e Modo Escuro** e calendário interativo (*Sua Agenda*).
- **Autenticação (`login.php` e `logout.php`):** cadastro e login de pacientes com sessão PHP e criptografia de senha (`password_hash` / `password_verify`).
- **CRUD Completo de Agendamentos:**
  - **Create (`cadastro.php`):** formulário para marcar novos exames com validação em JavaScript e PHP.
  - **Read (`listar.php`):** listagem dos agendamentos do paciente em tabela responsiva com busca no banco de dados.
  - **Update (`editar.php`):** alteração de exame, data, horário, convênio, status e observações.
  - **Delete (`excluir.php`):** cancelamento e exclusão de agendamentos com confirmação.

## Estrutura de Pastas

```text
MedTec/
├── index.php
├── login.php
├── logout.php
├── cadastro.php
├── listar.php
├── editar.php
├── excluir.php
├── css/
│   └── estilo.css
├── js/
│   └── script.js
├── imagens/
│   └── ilustracao-clinica.svg
├── includes/
│   └── conexao.php
└── banco/
    └── banco.sql
```

## Como Executar Localmente no XAMPP

1. Copie a pasta `MedTec` para dentro do diretório `C:\xampp\htdocs\`.
2. Abra o **XAMPP Control Panel** e inicie os módulos **Apache** e **MySQL**.
3. Acesse `http://localhost/phpmyadmin` no navegador.
4. Clique na aba **Importar**, selecione o arquivo `banco/banco.sql` e clique em **Executar** (isso criará o banco `medtec` com as tabelas e os exames iniciais).
5. Acesse o sistema em: `http://localhost/MedTec/`.
