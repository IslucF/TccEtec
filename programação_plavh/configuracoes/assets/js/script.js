// mostrar e esconder email
const emailDisplay = document.getElementById('email');
const btnMostrar = document.getElementById('btn-mostrar');

const emailOriginal = document.getElementById('email-bd').textContent;

function mascararEmail(email) {
    const [usuario, dominio] = email.split('@');
    const usuarioMascarado = '*'.repeat(usuario.length);
    return `${usuarioMascarado}@${dominio}`;
}

let emailMascarado = mascararEmail(emailOriginal);

emailDisplay.textContent = emailMascarado;

btnMostrar.addEventListener('click', function() {
    if (emailDisplay.textContent === emailOriginal) {
        emailDisplay.textContent = emailMascarado;
        this.textContent = "Mostrar";
    } else {
        emailDisplay.textContent = emailOriginal;
        this.textContent = "Esconder";
    }
});

// definindo modal
const modalImagem = document.getElementById('mudar-imagem');
const modalNome = document.getElementById('mudar-nome');
const modalTel = document.getElementById('mudar-tel');
const modalDesc = document.getElementById('mudar-desc');
const modalEmail = document.getElementById('mudar-email');
const modalSenha = document.getElementById('mudar-senha');
const modalAddEmail = document.getElementById('add-email');
const modalAddTel = document.getElementById('add-tel');
const modalDesativar = document.getElementById('desativar');
const modalExcluir = document.getElementById('excluir');

// abrir modal
    // definindo botão para abrir modal
const mudarImagem = document.querySelector('.imagem');
const mudarNome = document.getElementById('btn-mudar-nome');
const mudarTel = document.getElementById('btn-mudar-tel');
const mudarDesc = document.getElementById('btn-mudar-desc');
const mudarEmail = document.getElementById('btn-mudar-email');
const mudarSenha = document.getElementById('btn-mudar-senha');
const addEmail = document.getElementById('btn-add-email');
const addTel = document.getElementById('btn-add-tel');
const desativar = document.getElementById('btn-desativar');
const excluir = document.getElementById('btn-excluir');

    // função para abrir modal
mudarImagem.onclick = function() {
    modalImagem.showModal();
};
mudarNome.onclick = function() {
    modalNome.showModal();
};
mudarTel.onclick = function() {
    modalTel.showModal();
};
mudarDesc.onclick = function() {
    modalDesc.showModal();
}
mudarEmail.onclick = function() {
    modalEmail.showModal();
}
mudarSenha.onclick = function() {
    modalSenha.showModal();
}
addEmail.onclick = function() {
    modalAddEmail.showModal();
}
addTel.onclick = function() {
    modalAddTel.showModal();
}
desativar.onclick = function() {
    modalDesativar.showModal();
}
excluir.onclick = function() {
    modalExcluir.showModal();
}

// fechar modal
    // definindo botão para fechar modal
const btnFecharImagem = document.getElementById('btn-fechar-imagem');
const btnFecharNome = document.getElementById('btn-fechar-nome');
const btnFecharTel = document.getElementById('btn-fechar-tel');
const btnFecharDesc = document.getElementById('btn-fechar-desc');
const btnFecharEmail = document.getElementById('btn-fechar-email');
const btnFecharSenha = document.getElementById('btn-fechar-senha');
const btnFecharAddEmail = document.getElementById('btn-fechar-add-email');
const btnFecharAddTel = document.getElementById('btn-fechar-add-tel');
const btnFecharDesativar = document.getElementById('btn-fechar-desativar');
const btnFecharExcluir = document.getElementById('btn-fechar-excluir');

    // função para fechar modal
btnFecharImagem.onclick = function() {
    modalImagem.close();
};
btnFecharNome.onclick = function() {
    modalNome.close();
    inputNome.value = '';
};
btnFecharTel.onclick = function() {
    modalTel.close();
    inputMudarTel.value = '';
};
btnFecharDesc.onclick = function() {
    modalDesc.close();
};
btnFecharEmail.onclick = function() {
    modalEmail.close();
};
btnFecharSenha.onclick = function() {
    modalSenha.close();
};
btnFecharAddEmail.onclick = function() {
    modalAddEmail.close();
}
btnFecharAddTel.onclick = function() {
    modalAddTel.close();
}
btnFecharDesativar.onclick = function() {
    modalDesativar.close();
}
btnFecharExcluir.onclick = function() {
    modalExcluir.close();
}

    // fechar ao clicar fora do 
modalImagem.addEventListener('click', (event) => {
    if (event.target === modalImagem) {
        modalImagem.close();        
    }
});    
modalNome.addEventListener('click', (event) => {
    if (event.target === modalNome) {
        modalNome.close();
        inputNome.value = '';
    }
});
modalTel.addEventListener('click', (event) => {
    if (event.target === modalTel) {
        modalTel.close();
    }
});
modalDesc.addEventListener('click', (event) => {
    if(event.target === modalDesc) {
        modalDesc.close();
    }
})
modalEmail.addEventListener('click', (event) => {
    if (event.target === modalEmail) {
        modalEmail.close();
    }
});
modalSenha.addEventListener('click', (event) => {
    if (event.target === modalSenha) {
        modalSenha.close();
    }
});
modalAddEmail.addEventListener('click', (event) => {
    if (event.target === modalAddEmail) {
        modalAddEmail.close();
    }
});
modalAddTel.addEventListener('click', (event) => {
    if (event.target === modalAddTel) {
        modalAddTel.close();
    }
});
modalDesativar.addEventListener('click', (event) => {
    if (event.target === modalDesativar) {
        modalDesativar.close();
    }
});
modalExcluir.addEventListener('click', (event) => {
    if (event.target === modalExcluir) {
        modalExcluir.close();
    }
});

// imagem de perfil
const imgInput = document.getElementById('picture-input');
const imgPicture = document.querySelector('.picture-imagem');
const imgPictureTxt = "Escolha a imagem";
imgPicture.innerHTML = imgPictureTxt;

imgInput.addEventListener('change', function(e) {
    const inputTarget = e.target;
    const imagem = inputTarget.files[0];

    if (imagem) {
        const reader = new FileReader();
        
        reader.addEventListener('load', function(e) {
            const readerTarget = e.target;

            const img = document.createElement('img');
            img.src = readerTarget.result;
            img.classList.add('picture-img');
            imgPicture.innerHTML = '';
            
            imgPicture.appendChild(img);
        });

        reader.readAsDataURL(imagem);
    } else {
        imgPicture.innerHTML = imgPictureTxt;
    }
});

// validação de formulário
    // adquirindo elementos
const inputImagem = document.getElementById('picture-input');
const inputNome = document.getElementById('input-nome')
const inputMudarTel = document.getElementById('input-mudar-tel');
const inputMudarEmail = document.getElementById('input-mudar-email');
const inputSenha = document.getElementById('input-senha');
const inputAddEmail = document.getElementById('input-add-email');
const inputAddTel = document.getElementById('input-add-tel');

const spanMudarEmail = document.getElementById('span-mudar-email');
const spanAddEmail = document.getElementById('span-add-email');
const spanSenha = document.getElementById('span-senha');

const btnImagem = document.getElementById('btn-imagem');
const btnNome = document.getElementById('btn-nome');
const btnMudarTel = document.getElementById('btn-mudar-tel');
const btnMudarEmail = document.getElementById('btn-mudar-email-modal');
const btnSenha = document.getElementById('btn-senha');
const btnAddEmail = document.getElementById('btn-add-email-modal');
const btnAddTel = document.getElementById('btn-add-tel');

// validar imagem
inputImagem.addEventListener('change', function() {
    if (inputImagem.files.length > 0) {
        btnImagem.disabled = false;
    } else {
        btnImagem.disabled = true;
    }
});

    // regex
const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
const senhaRegex = /^(?=.*[A-Za-zÀ-ÖØ-öø-ÿ])(?=.*\d).{8,}$/;

    // Função para aplicar máscara de celular
function attCel(event) {
    let input = event.target;
    input.value = mascaraCel(input.value);
}

    // Função para máscara de celular
function mascaraCel(valor) {
    if (!valor) return "";
    valor = valor.replace(/\D/g, '');
    valor = valor.replace(/(\d{2})(\d)/, "($1) $2");
    valor = valor.replace(/(\d)(\d{4})$/, "$1-$2");
    return valor;
}

    // validações
function valEmail(email, span, btn) {
    if (emailRegex.test(email.value)) {
        email.style.outline = 'none';
        span.style.display = 'none';
        btn.removeAttribute("disabled");
    } else {
        email.style.outline = '2px solid var(--cor-secundaria)';
        span.style.display = 'block';
        btn.setAttribute("disabled", "");
    }

}

function valSenha() {
    if (senhaRegex.test(inputSenha.value)) {
        inputSenha.style.outline = 'none';
        spanSenha.style.display = 'none';
        btnSenha.removeAttribute('disabled');
    } else {
        inputSenha.style.outline = '2px solid var(--cor-secundaria)';
        spanSenha.style.display = 'block';
        btnSenha.setAttribute("disabled", "");
        console.log(btnSenha)
    }

}
