// Logout functionality
document.getElementById('logout').addEventListener('click', function(e) {
    e.preventDefault();
    
    // Clear local storage
    localStorage.removeItem('token');
    localStorage.removeItem('user');
    
    // Redirect to login page
    window.location.href = 'login.php';
});

// Check authentication on page load
function checkAuth() {
    const token = localStorage.getItem('token');
    if (!token) {
        window.location.href = 'login.php';
    }
}

// Add token to all fetch requests
function addAuthHeader(headers = {}) {
    const token = localStorage.getItem('token');
    if (token) {
        return {
            ...headers,
            'Authorization': `Bearer ${token}`
        };
    }
    return headers;
}

// Call checkAuth when page loads
document.addEventListener('DOMContentLoaded', checkAuth);
