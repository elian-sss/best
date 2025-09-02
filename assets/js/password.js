document.getElementById('passwordForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const data = {};
    formData.forEach((value, key) => data[key] = value);
    
    if (data.new_password !== data.confirm_password) {
        alert('As senhas não coincidem');
        return;
    }
    
    try {
        const response = await fetch('includes/update_password.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                ...addAuthHeader()
            },
            body: JSON.stringify(data)
        });
        
        const result = await response.json();
        
        if (result.success) {
            alert('Senha alterada com sucesso!');
            window.location.href = 'index.php';
        } else {
            alert(result.error);
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Erro ao alterar a senha');
    }
});
