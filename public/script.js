const API_URL = '../api/index.php';

document.getElementById('userForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const name = document.getElementById('name').value;
    const email = document.getElementById('email').value;
    
    await fetch(API_URL, {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({name, email})
    });
    
    loadUsers();
    e.target.reset();
});

async function loadUsers() {
    try {
        const response = await fetch(API_URL);
        const users = await response.json();
        
        document.getElementById('users').innerHTML = users.map(user => 
            `<div class="user">${user.name} - ${user.email} 
             <button onclick="deleteUser(${user.id})">Delete</button></div>`
        ).join('');
    } catch (error) {
        document.getElementById('users').innerHTML = '<p>Error loading users. Make sure database is set up.</p>';
    }
}

async function deleteUser(id) {
    await fetch(API_URL, {
        method: 'DELETE',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({id})
    });
    loadUsers();
}

loadUsers();