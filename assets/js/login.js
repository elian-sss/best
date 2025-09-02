document.getElementById('loginForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const data = {};
    formData.forEach((value, key) => data[key] = value);
    
    try {
        const response = await fetch('includes/login_process.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(data),
            credentials: 'include' // Importante para enviar/receber cookies
        });
        
        const result = await response.json();
        
        if (result.success) {
            localStorage.setItem('token', result.token);
            localStorage.setItem('user', JSON.stringify(result.user));
            
            // Redireciona para a página indicada pelo servidor
            if (result.redirect) {
                window.location.href = result.redirect;
            } else {
                window.location.href = 'index.php';
            }
        } else {
            alert(result.error || 'Erro ao fazer login');
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Erro ao processar o login');
    }
});
