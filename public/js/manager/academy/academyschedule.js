document.addEventListener('DOMContentLoaded', function() {
    const saveButton = document.getElementById('saveSchedule');
    
    // Handle line breaks when editing
    const cells = document.querySelectorAll('#schedule td[contenteditable="true"]');
    cells.forEach(cell => {
        cell.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                // Insert a line break instead of default behavior
                e.preventDefault();
                document.execCommand('insertText', false, '\n');
            }
        });
    });
    
    saveButton.addEventListener('click', function() {
        const scheduleData = [];
        const cells = document.querySelectorAll('#schedule td[contenteditable="true"]');
        
        cells.forEach(cell => {
            const content = cell.textContent.trim();
            if (content !== '') {
                // Split by line breaks and trim each category
                const categories = content.split('\n')
                    .map(cat => cat.trim())
                    .filter(cat => cat !== '');
                
                // Join with commas for database storage
                scheduleData.push({
                    day: cell.dataset.day,
                    time_slot: cell.dataset.time,
                    age_category: categories.join(',')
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
