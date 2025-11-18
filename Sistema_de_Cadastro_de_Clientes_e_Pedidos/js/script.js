// Validação de formulários
document.addEventListener('DOMContentLoaded', function() {
    // Validação do formulário de cliente
    const formCliente = document.getElementById('formCliente');
    if (formCliente) {
        formCliente.addEventListener('submit', function(e) {
            const nome = document.getElementById('nome').value.trim();
            const email = document.getElementById('email').value.trim();
            
            if (!nome) {
                e.preventDefault();
                alert('Por favor, preencha o nome do cliente.');
                return;
            }
            
            if (!email) {
                e.preventDefault();
                alert('Por favor, preencha o e-mail do cliente.');
                return;
            }
            
            // Validação básica de e-mail
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                e.preventDefault();
                alert('Por favor, insira um e-mail válido.');
                return;
            }
        });
    }
    
    // Validação do formulário de pedido
    const formPedido = document.getElementById('formPedido');
    if (formPedido) {
        formPedido.addEventListener('submit', function(e) {
            const clienteId = document.getElementById('cliente_id').value;
            const produto = document.getElementById('produto').value.trim();
            const quantidade = document.getElementById('quantidade').value;
            const valor = document.getElementById('valor').value;
            const dataPedido = document.getElementById('data_pedido').value;
            
            if (!clienteId) {
                e.preventDefault();
                alert('Por favor, selecione um cliente.');
                return;
            }
            
            if (!produto) {
                e.preventDefault();
                alert('Por favor, preencha o nome do produto.');
                return;
            }
            
            if (!quantidade || quantidade < 1) {
                e.preventDefault();
                alert('Por favor, insira uma quantidade válida.');
                return;
            }
            
            if (!valor || valor < 0) {
                e.preventDefault();
                alert('Por favor, insira um valor válido.');
                return;
            }
            
            if (!dataPedido) {
                e.preventDefault();
                alert('Por favor, selecione a data do pedido.');
                return;
            }
            
            // Verificar se a data não é futura
            const hoje = new Date().toISOString().split('T')[0];
            if (dataPedido > hoje) {
                e.preventDefault();
                alert('A data do pedido não pode ser futura.');
                return;
            }
        });
    }
    
    // Máscara para telefone
    const telefoneInput = document.getElementById('telefone');
    if (telefoneInput) {
        telefoneInput.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            
            if (value.length <= 11) {
                if (value.length <= 2) {
                    value = value.replace(/^(\d{0,2})/, '($1');
                } else if (value.length <= 6) {
                    value = value.replace(/^(\d{2})(\d{0,4})/, '($1) $2');
                } else if (value.length <= 10) {
                    value = value.replace(/^(\d{2})(\d{4})(\d{0,4})/, '($1) $2-$3');
                } else {
                    value = value.replace(/^(\d{2})(\d{5})(\d{0,4})/, '($1) $2-$3');
                }
            }
            
            e.target.value = value;
        });
    }
    
    // Formatação automática de valores monetários
    const valorInput = document.getElementById('valor');
    if (valorInput) {
        valorInput.addEventListener('blur', function(e) {
            let value = parseFloat(e.target.value);
            if (!isNaN(value)) {
                e.target.value = value.toFixed(2);
            }
        });
    }
    
    // Mensagens de confirmação para exclusões
    const deleteButtons = document.querySelectorAll('.btn-delete');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            if (!confirm('Tem certeza que deseja excluir este item?')) {
                e.preventDefault();
            }
        });
    });
    
    // Efeitos visuais
    // Adicionar classe de carregamento aos botões de submit
    const submitButtons = document.querySelectorAll('button[type="submit"]');
    submitButtons.forEach(button => {
        button.addEventListener('click', function() {
            this.classList.add('loading');
            this.innerHTML = 'Processando...';
        });
    });
    
    // Animações suaves para scroll
    const smoothScrollLinks = document.querySelectorAll('a[href^="#"]');
    smoothScrollLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            const targetElement = document.querySelector(targetId);
            
            if (targetElement) {
                targetElement.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
});