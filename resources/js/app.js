import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
    console.log('Aplicação Esignatures iniciada.');
    // Exemplo de código para confirmar a execução de scripts:
    const deleteButtons = document.querySelectorAll('form[method="POST"] button');
    deleteButtons.forEach(button => {
        button.addEventListener('click', (e) => {
            if (!confirm('Tem a certeza que deseja executar esta ação?')) {
                e.preventDefault();
            }
        });
    });
});
