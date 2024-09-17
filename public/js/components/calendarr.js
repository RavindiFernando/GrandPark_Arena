document.addEventListener('DOMContentLoaded', function() {
    const venueSelect = document.getElementById('venue-select');
    const coachSelect = document.getElementById('coach-select');
    const calendarGrid = document.getElementById('calendar-grid');
    const timeSlots = document.getElementById('time-slots');
    const currentMonth = document.getElementById('current-month');
    const prevMonthBtn = document.getElementById('prev-month');
    const nextMonthBtn = document.getElementById('next-month');

    let currentDate = new Date();
    let userType = 'player'; // This should be dynamically set based on the logged-in user

    function loadCalendar() {
        // Fetch data from JSON files and update the calendar
        fetch('../../../public/data/scheduledSessions.json')
            .then(response => response.json())
            .then(data => {
                // Process data and update the calendar grid
                updateCalendarGrid(data);
            });
    }

    function updateCalendarGrid(data) {
        // Clear the existing calendar grid
        calendarGrid.innerHTML = '';

        // Generate the calendar grid based on the current month and year
        const year = currentDate.getFullYear();
        const month = currentDate.getMonth();
        const firstDay = new Date(year, month, 1).getDay();
        const daysInMonth = new Date(year, month + 1, 0).getDate();

        // Fill in the calendar grid
        for (let i = 0; i < firstDay; i++) {
            calendarGrid.innerHTML += '<div class="empty"></div>';
        }
        for (let day = 1; day <= daysInMonth; day++) {
            const date = new Date(year, month, day);
            const isBooked = data.some(session => new Date(session.date).getTime() === date.getTime());
            calendarGrid.innerHTML += `<div class="${isBooked ? 'booked' : 'free'}">${day}</div>`;
        }
    }

    function updateTimeSlots() {
        // Fetch data from JSON files and update the time slots
        fetch('../../../public/data/allocatedSlots.json')
            .then(response => response.json())
            .then(data => {
                // Process data and update the time slots
                updateAvailableTimeSlots(data);
            });
    }

    function updateAvailableTimeSlots(data) {
        // Clear the existing time slots
        timeSlots.innerHTML = '';

        // Generate the time slots based on the selected venue and coach
        const selectedVenue = venueSelect.value;
        const selectedCoach = coachSelect.value;

        // Filter data based on the selected venue and coach
        const availableSlots = data.filter(slot => slot.venue === selectedVenue && (!selectedCoach || slot.coach === selectedCoach));

        // Fill in the time slots
        availableSlots.forEach(slot => {
            timeSlots.innerHTML += `<div class="${slot.isBooked ? 'booked' : 'free'}">${slot.time}</div>`;
        });
    }

    venueSelect.addEventListener('change', function() {
        if (venueSelect.value === 'Outdoor Area') {
            coachSelect.parentElement.style.display = 'none';
        } else {
            coachSelect.parentElement.style.display = 'block';
        }
        loadCalendar();
        updateTimeSlots();
    });

    coachSelect.addEventListener('change', function() {
        updateTimeSlots();
    });

    prevMonthBtn.addEventListener('click', function() {
        currentDate.setMonth(currentDate.getMonth() - 1);
        currentMonth.textContent = currentDate.toLocaleString('default', { month: 'long', year: 'numeric' });
        loadCalendar();
    });

    nextMonthBtn.addEventListener('click', function() {
        currentDate.setMonth(currentDate.getMonth() + 1);
        currentMonth.textContent = currentDate.toLocaleString('default', { month: 'long', year: 'numeric' });
        loadCalendar();
    });

    // Initial load
    currentMonth.textContent = currentDate.toLocaleString('default', { month: 'long', year: 'numeric' });
    loadCalendar();
    updateTimeSlots();
});