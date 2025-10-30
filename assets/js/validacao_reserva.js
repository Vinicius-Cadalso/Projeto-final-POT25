document.addEventListener('DOMContentLoaded', function(){
    const form = document.getElementById('reserva-form') || document.querySelector('form');
    if(!form) return;
    const email = form.querySelector('#email');
    const tel = form.querySelector('#telefone');
    const cpf = form.querySelector('#cpf');

    function setError(el, msg){
        if(!el) return;
        el.classList.add('input-error');
        let d = el.nextElementSibling;
        if(!d || !d.classList || !d.classList.contains('error-text')){
            d = document.createElement('div'); d.className = 'error-text';
            d.style.color = '#dc3545'; d.style.fontSize = '13px'; el.parentNode.insertBefore(d, el.nextSibling);
        }
        d.textContent = msg;
    }
    function clearError(el){
        if(!el) return;
        el.classList.remove('input-error');
        const d = el.nextElementSibling;
        if(d && d.classList && d.classList.contains('error-text')) d.remove();
    }

    [email, tel, cpf].forEach(el => {
        if(!el) return;
        el.addEventListener('input', ()=> clearError(el));
    });

    form.addEventListener('submit', function(e){
        let ok = true;

        if(email){
            const v = (email.value||'').trim();
            if(v === '' || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)){
                setError(email, 'E-mail inválido.');
                ok = false;
            }
        }

        if(tel){
            const digits = (tel.value||'').replace(/\D/g,'');
            if(digits.length !== 11){
                setError(tel, 'Telefone deve conter 11 dígitos.');
                ok = false;
            }
        }

        if(cpf){
            const digits = (cpf.value||'').replace(/\D/g,'');
            if(cpf.value.trim() !== '' && digits.length !== 11){
                setError(cpf, 'CPF deve conter 11 dígitos.');
                ok = false;
            }
        }

        if(!ok){
            e.preventDefault();
            const first = form.querySelector('.input-error');
            if(first) first.focus();
        }
    });
});