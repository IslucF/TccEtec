// pegando elementos de dias
const numAnt = document.getElementById('num-ant');
const numMeio = document.getElementById('num-meio');
const numPost = document.getElementById('num-post');

const semAnt = document.getElementById('sem-ant');
const semMeio = document.getElementById('sem-meio');
const semPost = document.getElementById('sem-post');

// mostrando os dias atuais
let dataAtual = new Date();

let dataAnt = new Date(dataAtual);
dataAnt.setDate(dataAtual.getDate() - 1)

let dataPost = new Date(dataAtual);
dataPost.setDate(dataAtual.getDate() + 1)

const semanas = [
    'dom', // 0
    'seg', // 1
    'ter', // 2
    'qua', // 3
    'qui', // 4
    'sex', // 5
    'sab' // 6
];

// trocar de dia
const dias = document.querySelectorAll('.dia');

const agendamentos = document.querySelectorAll('.agendamento');

dias.forEach((btn) => {  
    btn.addEventListener('click', function () {
        dias.forEach((dia) => {  
            dia.classList.remove('active');
        });

        btn.classList.add('active');

        const numero = btn.querySelector('.numero').textContent;

        agendamentos.forEach(agendamento => {
            if (agendamento.dataset.dia === numero) {
                agendamento.style.display = 'block';
            } else {
                agendamento.style.display = 'none';
            }
        });
    });
});

numAnt.innerHTML = dataAnt.getDate();
numMeio.innerHTML = dataAtual.getDate();
numPost.innerHTML = dataPost.getDate();

semAnt.innerHTML = semanas[dataAnt.getDay()];
semMeio.innerHTML = semanas[dataAtual.getDay()];
semPost.innerHTML = semanas[dataPost.getDay()];
