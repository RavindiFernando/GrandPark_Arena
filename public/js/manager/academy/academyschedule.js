document.addEventListener('DOMContentLoaded', function() {
    const saveButton = document.getElementById('saveSchedule');
    
    saveButton.addEventListener('click', function() {
        const scheduleData = [];
        const cells = document.querySelectorAll('#schedule td[contenteditable="true"]');
        
        cells.forEach(cell => {
            const ageCategory = cell.textContent.trim();
            if (ageCategory !== '') {
                scheduleData.push({
                    day: cell.dataset.day,
                    time_slot: cell.dataset.time,
                    age_category: ageCategory
                });
            }
        });

        fetch('/GPA-FrontEnd/ScheduleController/saveSchedule', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({schedule: scheduleData})
        })
        
        
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            if(data.success) {
                const successMessage = document.getElementById('successMessage');
                successMessage.style.display = 'block';
                setTimeout(() => {
                    successMessage.style.display = 'none';
                }, 3000);
            }
        })
        .catch(error => {
            console.error('Error:', error);
        });
    });
});
