document.addEventListener("DOMContentLoaded", function() {
    const calendar = document.querySelector('.calendar');
    let confirmedDatesCache = new Set();
    let tooltipElement = null;

    // Create tooltip element
    function createTooltip() {
        if (!tooltipElement) {
            tooltipElement = document.createElement('div');
            tooltipElement.className = 'booking-tooltip';
            tooltipElement.style.position = 'absolute';
            tooltipElement.style.backgroundColor = 'rgba(0, 0, 0, 0.8)';
            tooltipElement.style.color = 'white';
            tooltipElement.style.padding = '10px';
            tooltipElement.style.borderRadius = '5px';
            tooltipElement.style.zIndex = '1000';
            tooltipElement.style.display = 'none';
            tooltipElement.style.maxWidth = '250px';
            tooltipElement.style.boxShadow = '0 2px 5px rgba(0,0,0,0.3)';
            document.body.appendChild(tooltipElement);
        }
        return tooltipElement;
    }

    // Show tooltip with booking details
    // Show tooltip with booking details
async function showBookingDetails(date, element) {
    const tooltip = createTooltip();
    tooltip.innerHTML = 'Loading...';
    tooltip.style.display = 'block';
    
    // Position the tooltip closer to the date element
    const rect = element.getBoundingClientRect();
    
    // Position the tooltip directly above the date
    tooltip.style.left = `${rect.left}px`;
    tooltip.style.top = `${rect.top - tooltip.offsetHeight - 5}px`;
    
    // If tooltip would go off the top of the screen, position it below the date instead
    if (rect.top - tooltip.offsetHeight < 10) {
        tooltip.style.top = `${rect.bottom + 5}px`;
    }
    
    try {
        const response = await fetch('/GPA-FrontEnd/EventController/getBookingDetailsByDate', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ date: date })
        });
        
        const data = await response.json();
        
        if (data.success && data.bookings && data.bookings.length > 0) {
            let tooltipContent = '<strong>Booked Times:</strong><br>';
            data.bookings.forEach(booking => {
                tooltipContent += `${booking.event_type}: ${booking.time_from} - ${booking.time_to}<br>`;
            });
            tooltip.innerHTML = tooltipContent;
            
            // Reposition after content is added (content might change the size)
            const updatedRect = element.getBoundingClientRect();
            tooltip.style.left = `${updatedRect.left}px`;
            
            if (updatedRect.top - tooltip.offsetHeight < 10) {
                tooltip.style.top = `${updatedRect.bottom + 5}px`;
            } else {
                tooltip.style.top = `${updatedRect.top - tooltip.offsetHeight - 5}px`;
            }
        } else {
            tooltip.innerHTML = 'No booking details available';
        }
    } catch (error) {
        console.error('Error fetching booking details:', error);
        tooltip.innerHTML = 'Error loading booking details';
    }
}


    // Hide tooltip
    function hideBookingDetails() {
        if (tooltipElement) {
            tooltipElement.style.display = 'none';
        }
    }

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
                dateElement.style.pointerEvents = 'auto'; // Enable pointer events for tooltip
                dateElement.style.cursor = 'help'; // Change cursor to indicate more info
                dateElement.style.color = '#999';
                
                // Remove old event listeners to prevent duplicates
                dateElement.removeEventListener('mouseenter', function() {
                    showBookingDetails(fullDate, dateElement);
                });
                dateElement.removeEventListener('mouseleave', hideBookingDetails);
                
                // Add new event listeners
                dateElement.addEventListener('mouseenter', function() {
                    showBookingDetails(fullDate, dateElement);
                });
                dateElement.addEventListener('mouseleave', hideBookingDetails);
                
                console.log('Added tooltip to date:', fullDate); // Debug log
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
