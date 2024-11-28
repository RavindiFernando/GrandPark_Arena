document.addEventListener("DOMContentLoaded", function() {
    const calendar = document.querySelector('.calendar');

    async function updateCalendarWithConfirmedDates() {
        try {
            const response = await fetch('/GPA-FrontEnd/EventController/getBookedSlots', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                }
            });
            
            const data = await response.json();
            console.log('Received dates:', data.confirmedDates);

            if (data.success && data.confirmedDates) {
                const dateElements = document.querySelectorAll('.calendar-day');
                
                // Store confirmed dates in a Set for faster lookup
                const confirmedDatesSet = new Set(data.confirmedDates.map(d => d.date));
                
                dateElements.forEach(dateElement => {
                    if (!dateElement.textContent.trim()) return;
                    
                    const day = String(dateElement.textContent).padStart(2, '0');
                    const month = String(currentDate.getMonth() + 1).padStart(2, '0');
                    const year = currentDate.getFullYear();
                    const fullDate = `${year}-${month}-${day}`;
                    
                    console.log('Checking date:', fullDate, 'Confirmed:', confirmedDatesSet.has(fullDate));
                    
                    if (confirmedDatesSet.has(fullDate)) {
                        dateElement.classList.add('confirmed-date');
                        dateElement.style.backgroundColor = 'rgba(255, 0, 0, 0.2)';
                        dateElement.style.pointerEvents = 'none';
                        dateElement.style.color = '#999';
                    } else {
                        dateElement.classList.remove('confirmed-date');
                        dateElement.style.backgroundColor = '';
                        dateElement.style.pointerEvents = '';
                        dateElement.style.color = '';
                    }
                });
            }
        } catch (error) {
            console.error('Fetch error:', error);
        }
    }

    // Initial calendar update
    if (calendar) {
        updateCalendarWithConfirmedDates();
        
        // Update calendar when month/year changes
        const prevMonthBtn = document.querySelector('.prev-month');
        const nextMonthBtn = document.querySelector('.next-month');
        
        if (prevMonthBtn) {
            prevMonthBtn.addEventListener('click', () => {
                setTimeout(updateCalendarWithConfirmedDates, 100);
            });
        }
        if (nextMonthBtn) {
            nextMonthBtn.addEventListener('click', () => {
                setTimeout(updateCalendarWithConfirmedDates, 100);
            });
        }
    }
});
