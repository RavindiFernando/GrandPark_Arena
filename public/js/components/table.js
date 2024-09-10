document.addEventListener('DOMContentLoaded', function() {
    const upcomingButton = document.getElementById('upcoming-button');
    const completedButton = document.getElementById('completed-button');
    const upcomingSection = document.getElementById('upcoming-section');
    const completedSection = document.getElementById('completed-section');

    upcomingButton.addEventListener('click', () => {
        upcomingSection.style.display = 'block';
        completedSection.style.display = 'none';
        upcomingButton.classList.add('active');
        completedButton.classList.remove('active');
    });

    completedButton.addEventListener('click', () => {
        completedSection.style.display = 'block';
        upcomingSection.style.display = 'none';
        completedButton.classList.add('active');
        upcomingButton.classList.remove('active');
    });
});
