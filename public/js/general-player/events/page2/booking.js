document.addEventListener("DOMContentLoaded", function() {
    const calendar = document.querySelector('.calendar');
    let confirmedDatesCache = new Set();
    let tooltipElement = null;

    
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

 
    async function showBookingDetails(date, element) {
        const tooltip = createTooltip();
        tooltip.innerHTML = 'Loading...';
        tooltip.style.display = 'block';
        
        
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
            
            
            if (data.success && data.bookings && data.bookings.length > 0) {
                tooltipContent += '<strong>Booked Times:</strong><br>';
                data.bookings.forEach(booking => {
                    tooltipContent += `${booking.event_type}: ${booking.time_from.substring(0, 5)} - ${booking.time_to.substring(0, 5)}<br>`;
                });
                hasContent = true;
            }
            
            
            if (window.blockedSlotsData && window.blockedSlotsData.length > 0) {
                
                const blockedSlotsForDate = window.blockedSlotsData.filter(slot => {
                    const slotDate = slot.date || '';
                    return slotDate === date;
                });
                
                if (blockedSlotsForDate.length > 0) {
                    if (hasContent) tooltipContent += '<br>';
                    tooltipContent += '<strong>Blocked Times:</strong><br>';
                    
                    blockedSlotsForDate.forEach(slot => {
                        
                        let startTime = slot.startTime || '';
                        if (startTime) {
                           
                            if (startTime.includes(' ')) {
                                startTime = startTime.split(' ')[1];
                            }
                            
                           
                            startTime = startTime.substring(0, 5);
                            
                            
                            const [hours, minutes] = startTime.split(':');
                            let endHour = parseInt(hours) + 1;
                            if (endHour > 23) endHour = 0; 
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
    
            if (diffDays >= 0 && diffDays <= 0) {
                
                dateElement.classList.add('restricted-date');
                dateElement.style.backgroundColor = 'rgba(255, 255, 0, 0.2)';
                dateElement.style.pointerEvents = 'none';
                dateElement.style.color = '#999';
            } else if (confirmedDatesCache.has(fullDate)) {
               
                dateElement.classList.add('confirmed-date');
                dateElement.style.backgroundColor = 'rgba(255, 0, 0, 0.2)';
                dateElement.style.pointerEvents = 'auto'; 
                dateElement.style.cursor = 'help'; 
                dateElement.style.color = '#999';
                
                
                dateElement.removeEventListener('mouseenter', function() {
                    showBookingDetails(fullDate, dateElement);
                });
                dateElement.removeEventListener('mouseleave', hideBookingDetails);
                
                
                dateElement.addEventListener('mouseenter', function() {
                    showBookingDetails(fullDate, dateElement);
                });
                dateElement.addEventListener('mouseleave', hideBookingDetails);
                
                console.log('Added tooltip to date:', fullDate); 
            } else {
                
                dateElement.classList.remove('confirmed-date', 'restricted-date');
                dateElement.style.backgroundColor = '';
                dateElement.style.pointerEvents = '';
                dateElement.style.color = '';
            }
            
        });
    }

    if (calendar) {
      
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

        
        setInterval(async () => {
            confirmedDatesCache.clear();
            await updateCalendarWithConfirmedDates();
        }, 60000);
    }
});
