// Private Coaching-Specific Logic
async function fetchPrivateCoachingData() {
    try {
        const response = await fetch('/path/to/privateCoachingAvailability.json'); // Update with your actual endpoint
        if (!response.ok) throw new Error('Failed to fetch data');
        return await response.json();
    } catch (error) {
        console.error('Error fetching data:', error);
    }
}

let coachingData = {};

async function initializePrivateCoaching() {
    coachingData = await fetchPrivateCoachingData();
    renderCalendar();
}

function updateCalendarState() {
    const venue = venueSelect.value;
    const venueData = venue === 'Outdoor Area' ? bookingData.outdoorArea : coachingData[venue];
    
    const dayElements = calendarGrid.querySelectorAll('.calendar-day');
    dayElements.forEach(dayElement => {
        const day = parseInt(dayElement.textContent);
        if (day) {
            const date = new Date(currentDate.getFullYear(), currentDate.getMonth(), day);
            const dateString = formatDate(date);
            
            if (venueData && venueData[dateString]) {
                dayElement.classList.remove('disabled');
            } else {
                dayElement.classList.add('disabled');
            }
            
            if (selectedDate && date.toDateString() === selectedDate.toDateString()) {
                dayElement.classList.add('selected');
            } else {
                dayElement.classList.remove('selected');
            }
        }
    });
    
    renderTimeSlots();
}

function renderTimeSlots() {
    timeSlots.innerHTML = '';
    
    if (selectedDate) {
        const venue = venueSelect.value;
        const venueData = venue === 'Outdoor Area' ? coachingData.outdoorArea : coachingData[venue];
        const dateString = formatDate(selectedDate);
        
        if (venueData && venueData[dateString]) {
            venueData[dateString].forEach(slot => {
                const slotButton = document.createElement('button');
                slotButton.classList.add('time-slot');
                slotButton.textContent = slot;
                slotButton.disabled = !isTimeSlotAvailable(slot);
                timeSlots.appendChild(slotButton);
            });
        } else {
            const noSlots = document.createElement('p');
            noSlots.textContent = 'No available time slots for this date.';
            timeSlots.appendChild(noSlots);
        }
    }
}

venueSelect.addEventListener('change', updateCalendarState);

initializePrivateCoaching();
