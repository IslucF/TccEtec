// add serviços
const addServico = document.getElementById('add-servico');

addServico.onclick = function() {
    modal.showModal();
}

const modal = document.getElementById('adc-servico');
const btnFecharModal = document.getElementById('btn-fechar-modal');

btnFecharModal.onclick = function() {
    modal.close();
}

modal.addEventListener('click', (event) => {
    if (event.target === modal) {
        modal.close();
    }
});

// modificar serviços
const numLinhas = document.getElementById('num-linhas').textContent;

// Loop que itera 7 vezes
for (let i = 0; i < numLinhas; i++) {
    document.getElementById(`servico-${i}`).onclick = function() {
        document.getElementById(`mudar-servico-${i}`).showModal();
    };
    
    document.getElementById(`btn-fechar-modal-${i}`).onclick = function() {
        document.getElementById(`mudar-servico-${i}`).close();
    }

    document.getElementById(`mudar-servico-${i}`).addEventListener('click', (event) => {
        if (event.target === document.getElementById(`mudar-servico-${i}`)) {
            document.getElementById(`mudar-servico-${i}`).close();
        }
    });
};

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
