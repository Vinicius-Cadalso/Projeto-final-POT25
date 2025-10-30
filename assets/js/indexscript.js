document.addEventListener('DOMContentLoaded', function () {
    
    //  Validação reserva
    const entrada = document.getElementById('data_entrada');
    const saida = document.getElementById('data_saida');
    const mainForm = document.querySelector('form[action="../cadastro-quarto/dados_reserva.php"]') || document.querySelector('form');

    // Modal de erro de data
    const modalData = document.getElementById('modal-data-error');
    const modalDataMsg = document.getElementById('modal-data-error-message');
    const closeModalDataBtn = document.getElementById('close-modal-data');

    // validação email footer
    const emailInput = document.getElementById('inputemail');
    const enviarBtn = document.getElementById('botao');
    const footerErrorMsg = document.querySelector('.error-message');
    const modalSucesso = document.getElementById('modal-sucesso');
    const closeModalSucesso = document.getElementById('close-modal');

    // Mudar estilo do footer
    const sup2 = document.getElementById('sup2');

    const header = document.querySelector('header');
  
    if (header) {
        const makeDark = () => {
            header.classList.add('is-dark');
            window.removeEventListener('scroll', onFirstScroll);
        };
        const onFirstScroll = () => makeDark();

        // Se já abrir rolado, aplica imediatamente
        if (window.scrollY > 0) {
            makeDark();
        } else {
            window.addEventListener('scroll', onFirstScroll, { passive: true });
        }
    }

    // utilitários de data
    function todayStart(){
        const t = new Date();
        t.setHours(0,0,0,0);
        return t;
    }
    function parseISO(d){
        if(!d) return null;
        const dt = new Date(d + 'T00:00:00');
        return isNaN(dt.getTime()) ? null : dt;
    }

    // Modal de erro de data
    function openDataModal(msg){
        if(!modalData) return;
        if (msg) modalDataMsg.textContent = msg;
        modalData.classList.add('active');
        modalData.setAttribute('aria-hidden','false');
    }

    function closeDataModal(){
        if(!modalData) return;
        modalData.classList.remove('active');
        modalData.setAttribute('aria-hidden','true');
    }

    // Fechar modal de data
    if (closeModalDataBtn) closeModalDataBtn.addEventListener('click', closeDataModal);
    document.addEventListener('keydown', function(e){
        if (e.key === 'Escape') {
            closeDataModal();
            if (modalSucesso) modalSucesso.classList.remove('active');
        }
    });

    // Validação data de entrada
    function validarEntradaField(){
        if(!entrada) return true;
        const v = entrada.value;
        if(!v){
            return true;
        }
        const d = parseISO(v);
        
        if(d < todayStart()){
            openDataModal('O dia selecionado não pode ser anterior ao dia atual.');
            return false;
        }
    
        return true;
    }

    // Valida ao digitar
    if (entrada) {
        entrada.addEventListener('input', function(){
            validarEntradaField();
        });
        entrada.addEventListener('change', validarEntradaField);
        entrada.addEventListener('blur', validarEntradaField);
    }

    // validação ao enviar
    if(mainForm){
        mainForm.addEventListener('submit', function(e){
            if(!validarEntradaField()){
                e.preventDefault();
                // se modal já não estiver visível, abre (validação anterior pode ter aberto)
                if (modalData && !modalData.classList.contains('active')) {
                    openDataModal('A data de entrada é inválida. Selecione uma data válida a partir de hoje.');
                }
                if (entrada) entrada.focus();
            }
        });
    }

    // Validação de email
    if (footerErrorMsg) footerErrorMsg.style.display = 'none';
    if (sup2) sup2.style.marginTop = '';

    if (enviarBtn && emailInput) {
        enviarBtn.addEventListener('click', function (e) {
            e.preventDefault();
            const email = (emailInput.value || '').trim();
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            if (footerErrorMsg) footerErrorMsg.style.display = 'none';
            if (sup2) sup2.style.marginTop = '';
            if (emailInput) emailInput.classList.remove('input-error');

            if (!emailRegex.test(email)) {
                if (footerErrorMsg) {
                    footerErrorMsg.style.display = 'block';
                    footerErrorMsg.textContent = 'Email inválido';
                } else {
                    alert('Email inválido');
                }
                emailInput.classList.add('input-error');
                if (sup2) sup2.style.marginTop = '15px';
                return;
            }

            // Sucesso email
            if (footerErrorMsg) footerErrorMsg.style.display = 'none';
            if (sup2) sup2.style.marginTop = '';
            emailInput.classList.remove('input-error');
            if (modalSucesso) modalSucesso.classList.add('active');
            emailInput.value = '';
        });
    }

    if (closeModalSucesso && modalSucesso) {
        closeModalSucesso.addEventListener('click', function () {
            modalSucesso.classList.remove('active');
        });
    }
});