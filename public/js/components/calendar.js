const venueSelect = document.getElementById('venue-select');
const calendarGrid = document.getElementById('calendar-grid');
const timeSlots = document.getElementById('time-slots');
const currentMonthElement = document.getElementById('current-month');
const prevMonthButton = document.getElementById('prev-month');
const nextMonthButton = document.getElementById('next-month');

let currentDate = new Date();
let selectedDate = null;

function renderCalendar() {
    const year = currentDate.getFullYear();
    const month = currentDate.getMonth();
    
    currentMonthElement.textContent = new Date(year, month, 1).toLocaleString('default', { month: 'long', year: 'numeric' });
    
    const firstDay = new Date(year, month, 1).getDay();
    const daysInMonth = new Date(year, month + 1, 0).getDate();
    
    calendarGrid.innerHTML = '';
    
    for (let i = 0; i < firstDay; i++) {
        calendarGrid.appendChild(document.createElement('div'));
    }
    
    for (let day = 1; day <= daysInMonth; day++) {
        const dayElement = document.createElement('div');
        dayElement.classList.add('calendar-day');
        dayElement.textContent = day;
        dayElement.addEventListener('click', () => selectDate(new Date(year, month, day)));
        calendarGrid.appendChild(dayElement);
    }
    
    updateCalendarState();
}

function updateCalendarState() {
    const venue = venueSelect.value;
    const venueData = venue === 'outdoorArea' ? bookingData.outdoorArea : bookingData.nets[venue];
    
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

function selectDate(date) {
    selectedDate = date;
    updateCalendarState();
}

function renderTimeSlots() {
    timeSlots.innerHTML = '';
    
    if (selectedDate) {
        const venue = venueSelect.value;
        const venueData = venue === 'outdoorArea' ? bookingData.outdoorArea : bookingData.nets[venue];
        const dateString = formatDate(selectedDate);
        
        if (venueData && venueData[dateString]) {
            venueData[dateString].forEach(slot => {
                const slotButton = document.createElement('button');
                slotButton.classList.add('time-slot');
                slotButton.textContent = slot;
                timeSlots.appendChild(slotButton);
            });
        } else {
            const noSlots = document.createElement('p');
            noSlots.textContent = 'No available time slots for this date.';
            timeSlots.appendChild(noSlots);
        }
    }
}

function formatDate(date) {
    return `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}-${String(date.getDate()).padStart(2, '0')}`;
}

venueSelect.addEventListener('change', updateCalendarState);
prevMonthButton.addEventListener('click', () => {
    currentDate.setMonth(currentDate.getMonth() - 1);
    renderCalendar();
});
nextMonthButton.addEventListener('click', () => {
    currentDate.setMonth(currentDate.getMonth() + 1);
    renderCalendar();
});

renderCalendar();