function showMessage(msg) {
    document.getElementById('modalSubject').textContent = msg.subject;
    document.getElementById('modalFrom').textContent = msg.name;
    document.getElementById('modalEmail').textContent = msg.email;
    document.getElementById('modalPhone').textContent = msg.phone || 'Non renseigné';
    document.getElementById('modalMessage').textContent = msg.message;
    document.getElementById('messageModal').classList.add('active');
}

function closeModal() {
    document.getElementById('messageModal').classList.remove('active');
}

document.addEventListener('click', function (e) {
    if (e.target.classList.contains('modal')) {
        e.target.classList.remove('active');
    }
});
