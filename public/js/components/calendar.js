// Common Calendar Functions
const venueSelect = document.getElementById('venue-select');
const calendarGrid = document.getElementById('calendar-grid');
const timeSlots = document.getElementById('time-slots');
const currentMonthElement = document.getElementById('current-month');
const prevMonthButton = document.getElementById('prev-month');
const nextMonthButton = document.getElementById('next-month');
const currentDateElement = document.querySelector('.current-date');
const currentMonthYearElement = document.querySelector('.current-monthyear');

let currentDate = new Date();
let selectedDate = null;

function renderCalendar() {
    const year = currentDate.getFullYear();
    const month = currentDate.getMonth();
    const today = new Date();
    
    today.setHours(0, 0, 0, 0);

    currentMonthElement.textContent = new Date(year, month, 1).toLocaleString('default', { month: 'long', year: 'numeric' });
    
    // Update the current date and month/year display
    if (selectedDate) {
        currentDateElement.textContent = selectedDate.toLocaleString('default', {  weekday: 'long' });
        const day = selectedDate.getDate();
        const suffix = (day % 10 === 1 && day !== 11) ? 'st' :
                   (day % 10 === 2 && day !== 12) ? 'nd' :
                   (day % 10 === 3 && day !== 13) ? 'rd' : 'th';
        currentMonthYearElement.textContent = `${day}${suffix} ${selectedDate.toLocaleString('default', { month: 'long', year: 'numeric' })}`;
    } else {
        currentDateElement.textContent = today.toLocaleString('default', {  weekday: 'long' });
        currentMonthYearElement.textContent = `${today.getDate()}${(today.getDate() % 10 === 1 && today.getDate() !== 11) ? 'st' : (today.getDate() % 10 === 2 && today.getDate() !== 12) ? 'nd' : (today.getDate() % 10 === 3 && today.getDate() !== 13) ? 'rd' : 'th'} ${today.toLocaleString('default', { month: 'long', year: 'numeric' })}`;
    } 

    const firstDay = new Date(year, month, 1).getDay();
    const daysInMonth = new Date(year, month + 1, 0).getDate();
    
    calendarGrid.innerHTML = '';
    
    // Pad empty divs for days before the 1st of the month
    for (let i = 0; i < firstDay; i++) {
        calendarGrid.appendChild(document.createElement('div'));
    }
    
    // Render days of the month
    for (let day = 1; day <= daysInMonth; day++) {
        const dayElement = document.createElement('div');
        dayElement.classList.add('calendar-day');
        dayElement.textContent = day;

        const currentDay = new Date(year, month, day);
        currentDay.setHours(0, 0, 0, 0);

        // Check if the date is before today
        if (currentDay < today) {
            dayElement.classList.add('past-date');
        } else {
            dayElement.addEventListener('click', () => selectDate(currentDay));
        }        
        calendarGrid.appendChild(dayElement);
    }
    
    // Select the current date at the beginning
    if (!selectedDate) {
        selectDate(today);
    }

    updateCalendarState();
}

function selectDate(date) {
    selectedDate = date;
    currentDateElement.textContent = selectedDate.toLocaleString('default', { weekday: 'long' });
    const day = selectedDate.getDate();
    const suffix = (day % 10 === 1 && day !== 11) ? 'st' :
                   (day % 10 === 2 && day !== 12) ? 'nd' :
                   (day % 10 === 3 && day !== 13) ? 'rd' : 'th';
    currentMonthYearElement.textContent = `${day}${suffix} ${selectedDate.toLocaleString('default', { month: 'long', year: 'numeric' })}`;
    
    updateCalendarState();
}

function updateCalendarState() {
    renderTimeSlots(); // Render time slots based on the selected date and venue
}

function renderTimeSlots() {
    timeSlots.innerHTML = '';
    
    if (selectedDate) {
        const venue = venueSelect.value;
        const formattedDate = formatDate(selectedDate);
        
        // Fetch and display available time slots for the selected venue and date
        // You would typically make an AJAX call or fetch request to your backend here.
        // Example: fetch(`/api/timeslots?date=${formattedDate}&venue=${venue}`).then(...)
    }
}

function formatDate(date) {
    return `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}-${String(date.getDate()).padStart(2, '0')}`;
}

// Navigate to the previous or next month
prevMonthButton.addEventListener('click', () => {
    currentDate.setMonth(currentDate.getMonth() - 1);
    renderCalendar();
});
nextMonthButton.addEventListener('click', () => {
    currentDate.setMonth(currentDate.getMonth() + 1);
    renderCalendar();
});

// Initial calendar render
renderCalendar();
