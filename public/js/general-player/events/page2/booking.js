async function fetchBookedSlots(date, venue) {
    try {
        const response = await fetch('http://localhost/GPA-FrontEnd/EventController/getBookedSlots', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ date, venue }),
        });

        if (!response.ok) throw new Error('Failed to fetch booked slots');
        return await response.json();
    } catch (error) {
        console.error('Error:', error);
        return [];
    }
}

function selectDate(date) {
    selectedDate = date;
    const formattedDate = formatDate(selectedDate);
    const venue = venueSelect.value;

    fetchBookedSlots(formattedDate, venue).then((bookedSlots) => {
        updateTimeSlots(bookedSlots);
    });
}

function updateTimeSlots(bookedSlots) {
    timeSlots.innerHTML = '';

    let availableSlots = [...allTimeSlots];
    bookedSlots.forEach((slot) => {
        availableSlots = availableSlots.filter((available) => available !== slot);
    });

    if (availableSlots.length > 0) {
        availableSlots.forEach((slot) => {
            const slotButton = document.createElement('button');
            slotButton.classList.add('time-slot');
            slotButton.textContent = slot;
            slotButton.addEventListener('click', () => handleSlotSelection(slot));
            timeSlots.appendChild(slotButton);
        });
    } else {
        const noSlotsMessage = document.createElement('p');
        noSlotsMessage.textContent = 'No available time slots for this date.';
        timeSlots.appendChild(noSlotsMessage);
    }
}


//new one
// Common Calendar Functions
