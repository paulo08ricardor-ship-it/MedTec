let dataCalendario = new Date();
const nomesMeses = [
    "Janeiro", "Fevereiro", "Março", "Abril", "Maio", "Junho",
    "Julho", "Agosto", "Setembro", "Outubro", "Novembro", "Dezembro"
];

function alternarMenu() {
    document.body.classList.toggle("menu-aberto");
}

function atualizarIconeTema() {
    const iconeTema = document.getElementById("iconeTema");
    if (!iconeTema) {
        return;
    }

    if (document.body.classList.contains("modo-escuro")) {
        iconeTema.className = "ph ph-sun";
    } else {
        iconeTema.className = "ph ph-moon";
    }
}

function alternarTema() {
    document.body.classList.toggle("modo-escuro");

    if (document.body.classList.contains("modo-escuro")) {
        localStorage.setItem("temaMedTec", "escuro");
    } else {
        localStorage.setItem("temaMedTec", "claro");
    }

    atualizarIconeTema();
}

function carregarTemaSalvo() {
    const temaSalvo = localStorage.getItem("temaMedTec");
    if (temaSalvo === "escuro") {
        document.body.classList.add("modo-escuro");
    }
    atualizarIconeTema();
}


function filtrarExames() {
    const campo = document.getElementById("campoPesquisa");
    const cards = document.querySelectorAll(".card-exame");
    const avisoVazio = document.getElementById("avisoSemExames");

    if (!campo || cards.length === 0) {
        return;
    }

    const termo = campo.value.toLowerCase().trim();
    let encontrados = 0;

    for (let i = 0; i < cards.length; i++) {
        const textoCard = cards[i].getAttribute("data-busca").toLowerCase();
        if (textoCard.indexOf(termo) !== -1) {
            cards[i].style.display = "grid";
            encontrados++;
        } else {
            cards[i].style.display = "none";
        }
    }

    if (avisoVazio) {
        if (encontrados === 0) {
            avisoVazio.style.display = "block";
        } else {
            avisoVazio.style.display = "none";
        }
    }
}


function renderizarCalendario() {
    const containerDias = document.getElementById("calendarioDias");
    const tituloMesAno = document.getElementById("mesAnoAtual");

    if (!containerDias || !tituloMesAno) {
        return;
    }

    const ano = dataCalendario.getFullYear();
    const mes = dataCalendario.getMonth();

    tituloMesAno.innerHTML = nomesMeses[mes] + " " + ano;
    containerDias.innerHTML = "";

    const primeiroDiaSemana = new Date(ano, mes, 1).getDay();
    const ultimoDiaMes = new Date(ano, mes + 1, 0).getDate();
    const hoje = new Date();

    for (let i = 0; i < primeiroDiaSemana; i++) {
        const espaco = document.createElement("span");
        containerDias.appendChild(espaco);
    }

    // Criação dos dias do mês usando createElement e appendChild
    for (let dia = 1; dia <= ultimoDiaMes; dia++) {
        const itemDia = document.createElement("div");
        itemDia.className = "dia-item";
        itemDia.innerHTML = dia;

        if (
            dia === hoje.getDate() &&
            mes === hoje.getMonth() &&
            ano === hoje.getFullYear()
        ) {
            itemDia.classList.add("dia-hoje");
        }

        itemDia.addEventListener("click", function () {
            const selecionados = document.querySelectorAll(".dia-selecionado");
            for (let j = 0; j < selecionados.length; j++) {
                selecionados[j].classList.remove("dia-selecionado");
            }
            itemDia.classList.add("dia-selecionado");
        });

        containerDias.appendChild(itemDia);
    }
}

// 5. Modal "Saiba mais" dos exames
function abrirModalExame(botao) {
    const modal = document.getElementById("modalExame");
    if (!modal) {
        return;
    }

    const id = botao.getAttribute("data-id");
    const nome = botao.getAttribute("data-nome");
    const categoria = botao.getAttribute("data-categoria");
    const especialista = botao.getAttribute("data-especialista");
    const preparo = botao.getAttribute("data-preparo");
    const descricao = botao.getAttribute("data-descricao");

    document.getElementById("modalTitulo").innerHTML = nome;
    document.getElementById("modalCategoria").innerHTML = categoria + " — " + especialista;
    document.getElementById("modalDescricao").innerHTML = descricao;
    document.getElementById("modalPreparo").innerHTML = "<strong>Preparo:</strong> " + preparo;
    document.getElementById("modalLinkAgendar").href = "cadastro.php?exame_id=" + id;

    modal.classList.add("ativo");
}

function fecharModalExame() {
    const modal = document.getElementById("modalExame");
    if (modal) {
        modal.classList.remove("ativo");
    }
}

// 6. Exibir mensagem de erro de validação no formulário
function mostrarErroValidacao(idElemento, mensagem) {
    const caixaErro = document.getElementById(idElemento);
    if (caixaErro) {
        caixaErro.innerHTML = '<i class="ph ph-warning-circle"></i> ' + mensagem;
        caixaErro.style.display = "flex";
    }
}

// 7. Confirmação antes de excluir registro
function confirmarExclusao(nomeExame) {
    return confirm("Deseja realmente cancelar e excluir o agendamento de " + nomeExame + "?");
}

// Inicialização dos eventos quando o DOM estiver carregado
document.addEventListener("DOMContentLoaded", function () {
    carregarTemaSalvo();
    renderizarCalendario();

    const btnMenu = document.getElementById("btnMenu");
    if (btnMenu) {
        btnMenu.addEventListener("click", alternarMenu);
    }

    const btnTema = document.getElementById("btnTema");
    if (btnTema) {
        btnTema.addEventListener("click", alternarTema);
    }

    const campoPesquisa = document.getElementById("campoPesquisa");
    if (campoPesquisa) {
        campoPesquisa.addEventListener("input", filtrarExames);
        campoPesquisa.addEventListener("keydown", function (evento) {
            if (evento.key === "Enter" && document.querySelectorAll(".card-exame").length === 0) {
                evento.preventDefault();
                window.location.href = "index.php?busca=" + encodeURIComponent(campoPesquisa.value);
            }
        });

        // Se já vier preenchido por GET, aplica o filtro imediatamente
        if (campoPesquisa.value.trim() !== "") {
            filtrarExames();
        }
    }

    const btnMesAnterior = document.getElementById("btnMesAnterior");
    const btnProximoMes = document.getElementById("btnProximoMes");

    if (btnMesAnterior && btnProximoMes) {
        btnMesAnterior.addEventListener("click", function () {
            dataCalendario.setMonth(dataCalendario.getMonth() - 1);
            renderizarCalendario();
        });

        btnProximoMes.addEventListener("click", function () {
            dataCalendario.setMonth(dataCalendario.getMonth() + 1);
            renderizarCalendario();
        });
    }

    const modal = document.getElementById("modalExame");
    if (modal) {
        modal.addEventListener("click", function (evento) {
            if (evento.target === modal) {
                fecharModalExame();
            }
        });
    }

    // Validação do formulário de Agendamento (cadastro.php e editar.php)
    const formAgendamento = document.getElementById("formAgendamento");
    if (formAgendamento) {
        formAgendamento.addEventListener("submit", function (evento) {
            const exame = document.getElementById("exame_id").value;
            const dataExame = document.getElementById("data_exame").value;
            const horario = document.getElementById("horario").value;

            if (exame === "" || dataExame === "" || horario === "") {
                evento.preventDefault();
                mostrarErroValidacao("erroAgendamento", "Por favor, preencha o exame, a data e o horário desejado.");
                return;
            }
        });
    }

    // Validação do formulário de Login
    const formLogin = document.getElementById("formLogin");
    if (formLogin) {
        formLogin.addEventListener("submit", function (evento) {
            const email = document.getElementById("login_email").value.trim();
            const senha = document.getElementById("login_senha").value.trim();

            if (email === "" || email.indexOf("@") === -1) {
                evento.preventDefault();
                mostrarErroValidacao("erroLogin", "Informe um endereço de e-mail válido.");
                return;
            }

            if (senha.length < 4) {
                evento.preventDefault();
                mostrarErroValidacao("erroLogin", "Digite sua senha corretamente (mínimo de 4 caracteres).");
                return;
            }
        });
    }

    // Validação do formulário de Cadastro de Paciente
    const formCadastroUsuario = document.getElementById("formCadastroUsuario");
    if (formCadastroUsuario) {
        formCadastroUsuario.addEventListener("submit", function (evento) {
            const nome = document.getElementById("cad_nome").value.trim();
            const email = document.getElementById("cad_email").value.trim();
            const senha = document.getElementById("cad_senha").value.trim();

            if (nome.length < 3) {
                evento.preventDefault();
                mostrarErroValidacao("erroCadastro", "Informe seu nome completo (pelo menos 3 caracteres).");
                return;
            }

            if (email === "" || email.indexOf("@") === -1) {
                evento.preventDefault();
                mostrarErroValidacao("erroCadastro", "Informe um e-mail válido para criar sua conta.");
                return;
            }

            if (senha.length < 4) {
                evento.preventDefault();
                mostrarErroValidacao("erroCadastro", "Crie uma senha com pelo menos 4 caracteres.");
                return;
            }
        });
    }
});
