const allTimeSlots = [
    "08:00 - 09:00",
    "09:00 - 10:00",
    "10:00 - 11:00",
    "11:00 - 12:00",
    "12:00 - 13:00",
    "13:00 - 14:00",
    "14:00 - 15:00",
    "15:00 - 16:00",
    "16:00 - 17:00",
    "18:00 - 19:00",
    "19:00 - 20:00"
];

async function fetchPrivateCoachingData() {
    try {
        const response = await fetch('/GPA-FrontEnd/app/views/general-player/sessions/schedule.json');
        if (!response.ok) throw new Error('Failed to fetch data');
        return await response.json();
    } catch (error) {
        console.error('Error fetching data:', error);
        return [];
    }
}

let bookingData = [];

// Initialize booking system
async function initializePrivateCoaching() {
    bookingData = await fetchPrivateCoachingData();
    renderCalendar();
    // Initially hide the payment section
    document.getElementById('payment-section').style.display = 'none';
    const requestButton = document.getElementById('request-button');
    requestButton.disabled = true;
}

async function displayCoachDetails(coachId) {
    try {
        console.log('Fetching coach details for ID:', coachId);
        const response = await fetch(`/GPA-FrontEnd/privateCoaching/getCoachDetails/${coachId}`);
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const coachData = await response.json();
        console.log('Received coach data:', coachData);

        const coachDetailsContainer = document.getElementById('coach-details-container');
        
        if (!coachDetailsContainer) {
            console.error('Coach details container not found');
            return;
        }

        coachDetailsContainer.innerHTML = `
            <div class="coach-details-card">
                <div class="coach-header">
                    <h3>${coachData.name || 'Coach Name'}</h3>
                    <span class="coach-rate">Rs. ${coachData.chargePerHour || 'N/A'}/hour</span>
                </div>
                <div class="coach-body">
                    <p><strong>Specialties:</strong> ${coachData.specialties || 'Not specified'}</p>
                </div>
            </div>
        `;

        coachDetailsContainer.style.display = 'block';
    } catch (error) {
        console.error('Error fetching/displaying coach details:', error);
    }
}

function isDateTimePast(date, timeSlot) {
    const now = new Date();
    const selectedDateTime = new Date(date);
    
    // Parse time slot
    const [startTime] = timeSlot.split(' - ');
    const [hours, minutes] = startTime.split(':').map(Number);
    
    // Set time for the selected date
    selectedDateTime.setHours(hours, minutes, 0, 0);
    
    // Compare with current time
    return selectedDateTime < now;
}

// Update calendar state based on venue and date selection
function updateCalendarState() {
    const venue = venueSelect.value;
    const filteredData = bookingData.filter(session => session.venue === venue);
    const dayElements = calendarGrid.querySelectorAll('.calendar-day');

    dayElements.forEach(dayElement => {
        const day = parseInt(dayElement.textContent);
        if (day) {
            const date = new Date(currentDate.getFullYear(), currentDate.getMonth(), day);
            const dateString = formatDate(date);
            const dateSessions = filteredData.filter(session => session.date === dateString);

            let availableSlots = [...allTimeSlots];
            dateSessions.forEach(session => {
                availableSlots = availableSlots.filter(slot => slot !== session.timeSlots);
            });

            // Check if the entire date is in the past
            const isPastDate = date < new Date(new Date().setHours(0, 0, 0, 0));
            
            dayElement.classList.toggle('disabled', isPastDate || availableSlots.length === 0);
            dayElement.classList.toggle('past-date', isPastDate);
            dayElement.classList.toggle('selected', selectedDate && date.toDateString() === selectedDate.toDateString());
        }
    });

    renderTimeSlots();
}

function renderTimeSlots() {
    timeSlots.innerHTML = '';

    if (selectedDate) {
        const venue = venueSelect.value;
        const dateString = formatDate(selectedDate);
        const venueData = bookingData.filter(session => session.venue === venue && session.date === dateString);

        let availableSlots = [...allTimeSlots];
        venueData.forEach(session => {
            availableSlots = availableSlots.filter(slot => slot !== session.timeSlots);
        });

        if (availableSlots.length > 0) {
            availableSlots.forEach(slot => {
                const slotButton = document.createElement('button');
                slotButton.classList.add('time-slot');
                slotButton.textContent = slot;

                // Check if this specific time slot is in the past
                if (isDateTimePast(selectedDate, slot)) {
                    slotButton.classList.add('disabled', 'past-slot');
                    slotButton.disabled = true;
                } else {
                    slotButton.addEventListener('click', () => handleSlotSelection(slot));
                }

                timeSlots.appendChild(slotButton);
            });
        } else {
            const noSlots = document.createElement('p');
            noSlots.textContent = 'No available time slots for this date.';
            timeSlots.appendChild(noSlots);
        }
    }
}

let selectedBookings = [];

function updateBookingPrice() {
    const coachSelect = document.getElementById('coach-select');
    const selectedOption = coachSelect.options[coachSelect.selectedIndex];
    const chargePerHour = parseFloat(selectedOption.getAttribute('data-rate'));
    
    return chargePerHour; // This will replace the hardcoded 3000
}

function handleSlotSelection(slot) {
    const selectedDateFormatted = formatDate(selectedDate);
    const selectedCoach = document.getElementById('coach-select').options[document.getElementById('coach-select').selectedIndex].text;
    const coachId = document.getElementById('coach-select').value;
    const chargePerHour = updateBookingPrice();

    const selectedBooking = {
        date: selectedDateFormatted,
        timeSlot: slot,
        venue: venueSelect.value,
        coach: selectedCoach,
        coachId: coachId,
        price: chargePerHour
    };

    if (!selectedBookings.find(booking => booking.date === selectedBooking.date && booking.timeSlot === selectedBooking.timeSlot && booking.venue === selectedBooking.venue)) {
        selectedBookings.push(selectedBooking);
        updateBookingDetails();
    } else {
        alert('This time slot is already selected.');
    }
}

function updateBookingDetails() {
    const bookingDetailsList = document.getElementById('booking-details-list');
    bookingDetailsList.innerHTML = '';
    const requestButton = document.getElementById('request-button');

    if (selectedBookings.length === 0) {
        bookingDetailsList.innerHTML = '<li>No sessions booked</li>';
        requestButton.disabled = true;
    } else {
        selectedBookings.forEach((booking, index) => {
            const bookingItem = document.createElement('li');
            bookingItem.classList.add('booking-item');
            bookingItem.innerHTML = `
                <div class="booking-detail">
                    <i class="fas fa-calendar-day icon"></i><span>${booking.date}</span> - 
                    <i class="fas fa-clock icon"></i><span>${booking.timeSlot}</span> 
                    <i class="fas fa-location-dot icon"></i><span>${booking.venue}</span>
                    <i class="fas fa-user icon"></i><span>${booking.coach}</span>
                    <span> Rs. ${booking.price}</span>
                    <a href="#" class="remove-booking" data-index="${index}">Remove</a>
                </div>
            `;
            bookingDetailsList.appendChild(bookingItem);
        });

        document.querySelectorAll('.remove-booking').forEach(button => {
            button.addEventListener('click', event => {
                event.preventDefault();
                const index = button.getAttribute('data-index');
                removeBooking(index);
            });
        });
        requestButton.disabled = false;
    }
    updateTotalPrice();
}

function removeBooking(index) {
    selectedBookings.splice(index, 1);
    updateBookingDetails();
}

function updateTotalPrice() {
    const totalPriceElement = document.getElementById('total-price-value');
    const totalPrice = selectedBookings.reduce((total, booking) => total + booking.price, 0);
    totalPriceElement.textContent = `Rs. ${totalPrice.toFixed(2)}`;

    const requestButton = document.getElementById('request-button');
    requestButton.disabled = selectedBookings.length === 0;
}

document.getElementById('coach-select').addEventListener('change', (event) => {
    const coachId = event.target.value;
    displayCoachDetails(coachId);
    updateBookingPrice(); // Existing function to update price
});

// Handle the 'Request Sent' button click
document.getElementById('request-button').addEventListener('click', () => {
    if (selectedBookings.length === 0) {
        alert('Please select at least one booking to continue.');
        return;
    }
    const requestModal = document.getElementById('requestModal');
    const requestBookingDetails = document.getElementById('request-booking-details');
    requestBookingDetails.innerHTML = ''; // Clear any previous details

    // Populate the booking details
    selectedBookings.forEach(booking => {
        const bookingItem = document.createElement('div');
        bookingItem.classList.add('booking-detail-item');
        bookingItem.innerHTML = `
            <div>
                <i class="fas fa-calendar-day icon"></i><span>${booking.date}</span> -
                <i class="fas fa-clock icon"></i><span>${booking.timeSlot}</span> 
                <i class="fas fa-location-dot icon"></i><span>${booking.venue}</span>
                <i class="fas fa-user icon"></i><span>${booking.coach}</span>
                <span> Rs. ${booking.price}</span>
            </div>
        `;
        requestBookingDetails.appendChild(bookingItem);
    });

    // Show the confirmation modal
    requestModal.style.display = 'flex';
});

// Handle the 'Yes' button in the confirmation modal
// Handle the 'Yes' button in the confirmation modal
document.getElementById('confirmYes').addEventListener('click', () => {
    const requestModal = document.getElementById('requestModal');
    const messageModal = document.getElementById('messageModal');

    // Hide the confirmation modal
    requestModal.style.display = 'none';

    // Send booking details to backend
    const bookingDetails = selectedBookings.map(booking => ({
        // Assuming you can get the coachId
        playerId: userId, // Use the userId from the session
/*         coachId: document.getElementById('coach-select').value,
 */     coachId: booking.coachId,
        date: booking.date,
        startTime: booking.timeSlot,
        venue: booking.venue,
        status: "Pending", // Assuming new bookings are in 'Pending' status
        type: "Private Coaching", // Assuming all are private coaching sessions
        totalAmount: booking.price,
        amountPaid: 0

    }));

    // Send data to the server using Fetch API
    fetch('/GPA-FrontEnd/privateCoaching/create', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ bookings: bookingDetails })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            messageModal.style.display = 'flex';
        } else {
            alert('Failed to book session.');
        }
    })
    .catch(error => console.error('Error:', error));
});


// Handle the 'No' button in the confirmation modal
document.getElementById('confirmNo').addEventListener('click', () => {
    const requestModal = document.getElementById('requestModal');
    requestModal.style.display = 'none'; // Hide the confirmation modal
});

// Handle the 'OK' button in the message modal
document.getElementById('modalOkButton').addEventListener('click', () => {
    const messageModal = document.getElementById('messageModal');
    messageModal.style.display = 'none'; // Hide the message modal

    // Redirect to the player sessions page
    location.reload();
});
