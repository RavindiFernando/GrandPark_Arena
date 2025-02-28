document.addEventListener("DOMContentLoaded", function() {
    const calendar = document.querySelector('.calendar');
    let confirmedDatesCache = new Set();

    async function fetchConfirmedDates() {
        try {
            const response = await fetch('/GPA-FrontEnd/EventController/getBookedSlots', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                }
            });
            
            const data = await response.json();
            if (data.success && data.confirmedDates) {
                confirmedDatesCache = new Set(data.confirmedDates.map(d => d.date));
            }
            return confirmedDatesCache;
        } catch (error) {
            console.error('Fetch error:', error);
            return new Set();
        }
    }

    async function updateCalendarWithConfirmedDates() {
        if (confirmedDatesCache.size === 0) {
            await fetchConfirmedDates();
        }
    
        const dateElements = document.querySelectorAll('.calendar-day');
        const today = new Date();
        
        dateElements.forEach(dateElement => {
            if (!dateElement.textContent.trim()) return;
            
            const day = String(dateElement.textContent).padStart(2, '0');
            const month = String(currentDate.getMonth() + 1).padStart(2, '0');
            const year = currentDate.getFullYear();
            const fullDate = `${year}-${month}-${day}`;
            
            const elementDate = new Date(fullDate);
            const diffDays = Math.ceil((elementDate - today) / (1000 * 60 * 60 * 24));
    
            if (confirmedDatesCache.has(fullDate)) {
                // Keep existing red styling for confirmed dates
                dateElement.classList.add('confirmed-date');
                dateElement.style.backgroundColor = 'rgba(255, 0, 0, 0.2)';
                dateElement.style.pointerEvents = 'none';
                dateElement.style.color = '#999';
            } else if (diffDays >= 0 && diffDays <= 2) {
                // Add yellow styling for next 3 days (including today)
                dateElement.classList.add('restricted-date');
                dateElement.style.backgroundColor = 'rgba(255, 255, 0, 0.2)';
                dateElement.style.pointerEvents = 'none';
                dateElement.style.color = '#999';
            } else {
                // Reset styling for available dates
                dateElement.classList.remove('confirmed-date', 'restricted-date');
                dateElement.style.backgroundColor = '';
                dateElement.style.pointerEvents = '';
                dateElement.style.color = '';
            }
        });
    }
    

    if (calendar) {
        // Initial fetch and update
        updateCalendarWithConfirmedDates();
        
        const prevMonthBtn = document.querySelector('#prev-month');
        const nextMonthBtn = document.querySelector('#next-month');
        
        if (prevMonthBtn) {
            prevMonthBtn.addEventListener('click', () => {
                setTimeout(updateCalendarWithConfirmedDates, 50);
            });
        }
        if (nextMonthBtn) {
            nextMonthBtn.addEventListener('click', () => {
                setTimeout(updateCalendarWithConfirmedDates, 50);
            });
        }

        // Refresh booking dates every minute
        setInterval(async () => {
            confirmedDatesCache.clear();
            await updateCalendarWithConfirmedDates();
        }, 60000);
    }
});
