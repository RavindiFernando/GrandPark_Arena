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
        
        // Position the tooltip
        const rect = element.getBoundingClientRect();
        tooltip.style.left = `${rect.left}px`;
        
        if (rect.top - tooltip.offsetHeight < 10) {
            tooltip.style.top = `${rect.bottom + 5}px`;
            tooltip.classList.add('below');
        } else {
            tooltip.style.top = `${rect.top - tooltip.offsetHeight - 5}px`;
            tooltip.classList.remove('below');
        }
        
        try {
            // Fetch booking details
            const response = await fetch('/GPA-FrontEnd/EventController/getBookingDetailsByDate', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ date: date })
            });
            
            const data = await response.json();
            
            let hasContent = false;
            let tooltipContent = '';
            
            // Display confirmed bookings
            if (data.success && data.bookings && data.bookings.length > 0) {
                tooltipContent += '<strong>Booked Times:</strong><br>';
                data.bookings.forEach(booking => {
                    tooltipContent += `${booking.event_type}: ${booking.time_from.substring(0, 5)} - ${booking.time_to.substring(0, 5)}<br>`;
                });
                hasContent = true;
            }
            
            // Check for blocked slots from our global variable
            if (window.blockedSlotsData && window.blockedSlotsData.length > 0) {
                // Filter blocked slots for this specific date
                const blockedSlotsForDate = window.blockedSlotsData.filter(slot => {
                    const slotDate = slot.date || '';
                    return slotDate === date;
                });
                
                if (blockedSlotsForDate.length > 0) {
                    if (hasContent) tooltipContent += '<br>'; // Add separator if we already have bookings
                    tooltipContent += '<strong>Blocked Times:</strong><br>';
                    
                    blockedSlotsForDate.forEach(slot => {
                        // Format the time range (startTime to startTime + 1 hour)
                        let startTime = slot.startTime || '';
                        if (startTime) {
                            // Make sure we only take the time part
                            if (startTime.includes(' ')) {
                                startTime = startTime.split(' ')[1];
                            }
                            
                            // Format to HH:MM
                            startTime = startTime.substring(0, 5);
                            
                            // Calculate end time (1 hour later)
                            const [hours, minutes] = startTime.split(':');
                            let endHour = parseInt(hours) + 1;
                            if (endHour > 23) endHour = 0; // Handle midnight rollover
                            const endTime = `${endHour.toString().padStart(2, '0')}:${minutes}`;
                            
                            tooltipContent += `Blocked: ${startTime} - ${endTime}<br>`;
                        }
                    });
                    
                    hasContent = true;
                }
            }
            
            if (hasContent) {
                tooltip.innerHTML = tooltipContent;
            } else {
                tooltip.innerHTML = 'No booking details available';
            }
            
            // Reposition after content is added
            const updatedRect = element.getBoundingClientRect();
            tooltip.style.left = `${updatedRect.left}px`;
            
            if (updatedRect.top - tooltip.offsetHeight < 10) {
                tooltip.style.top = `${updatedRect.bottom + 5}px`;
                tooltip.classList.add('below');
            } else {
                tooltip.style.top = `${updatedRect.top - tooltip.offsetHeight - 5}px`;
                tooltip.classList.remove('below');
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
            if (data.success) {
                confirmedDatesCache = new Set(data.confirmedDates.map(d => d.date));
                
                // Store blocked slots in a global variable for later use
                window.blockedSlotsData = data.blockedSlots || [];
                console.log('Fetched blocked slots data:', window.blockedSlotsData);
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
            } else if (diffDays >= 0 && diffDays <= 0) {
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
