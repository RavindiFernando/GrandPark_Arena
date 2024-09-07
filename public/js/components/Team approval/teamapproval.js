document.getElementById('teams-tab').addEventListener('click', function() {
    document.getElementById('teams-content').style.display = 'block';
    document.getElementById('completed-content').style.display = 'none';
    this.classList.add('active');
    document.getElementById('completed-tab').classList.remove('active');
});

document.getElementById('completed-tab').addEventListener('click', function() {
    document.getElementById('teams-content').style.display = 'none';
    document.getElementById('completed-content').style.display = 'block';
    this.classList.add('active');
    document.getElementById('teams-tab').classList.remove('active');
});
