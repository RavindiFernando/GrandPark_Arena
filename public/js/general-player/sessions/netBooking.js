// All required DOM elements
const venueSelect = document.getElementById('venue-select');
const calendarGrid = document.getElementById('calendar-grid');
const timeSlots = document.getElementById('time-slots');
const currentMonthElement = document.getElementById('current-month');
const prevMonthButton = document.getElementById('prev-month');
const nextMonthButton = document.getElementById('next-month');
const currentDateElement = document.querySelector('.current-date');
const currentMonthYearElement = document.querySelector('.current-monthyear');

// State variables
let currentDate = new Date();
let selectedDate = null;
let selectedBookings = [];
let bookingData = [];

// Available time slots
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
    "17:00 - 18:00",
    "18:00 - 19:00",
    "19:00 - 20:00",
    "20:00 - 21:00",
    "21:00 - 22:00"
];

// Constants
/* const NET_BOOKING_PRICE = 1500; // Rs. 1500 per slot */

function showCustomAlert(message, callback) {
    const overlay = document.createElement('div');
    overlay.className = 'custom-alert-overlay';

    const alertBox = document.createElement('div');
    alertBox.className = 'custom-alert-box';

    const messageElement = document.createElement('div');
    messageElement.className = 'custom-alert-message';
    messageElement.textContent = message;

    const okButton = document.createElement('button');
    okButton.className = 'custom-alert-button';
    okButton.textContent = 'OK';
    okButton.addEventListener('click', function() {
        document.body.removeChild(overlay);
        if (typeof callback === 'function') {
            callback();
        }
    });
    
    alertBox.appendChild(messageElement);
    alertBox.appendChild(okButton);
    overlay.appendChild(alertBox);
    
    document.body.appendChild(overlay);

    okButton.focus();
}

// API functions
async function fetchBookedSlots(venue) {
    try {
        if (!venue) {
            console.log('No venue selected, returning empty booking data');
            return [];
        }
        
        const response = await fetch(`/GPA-FrontEnd/netBooking/getBookedSlots?venue=${venue}`);
        if (!response.ok) throw new Error('Failed to fetch booked slots');
        
        const data = await response.json();
        
        console.log('Fetched booked slots for venue:', venue, data);
        
        return data;
    } catch (error) {
        console.error('Error fetching booked slots:', error);
        return [];
    }
}

async function fetchNetBookingData() {
    return fetchBookedSlots(venueSelect.value);
}

function isDateWithinBookingWindow(date) {
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    
    const thirtyDaysFromNow = new Date(today);
    thirtyDaysFromNow.setDate(today.getDate() + 30);
    
    const dateTimestamp = date.getTime();
    const todayTimestamp = today.getTime();
    const futureTimestamp = thirtyDaysFromNow.getTime();
    
    return dateTimestamp >= todayTimestamp && dateTimestamp <= futureTimestamp;
}

function renderCalendar() {
    const year = currentDate.getFullYear();
    const month = currentDate.getMonth();
    const today = new Date();
    
    today.setHours(0, 0, 0, 0);

    currentMonthElement.textContent = new Date(year, month, 1).toLocaleString('default', { month: 'long', year: 'numeric' });
    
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
    
    for (let i = 0; i < firstDay; i++) {
        calendarGrid.appendChild(document.createElement('div'));
    }
    
    for (let day = 1; day <= daysInMonth; day++) {
        const dayElement = document.createElement('div');
        dayElement.classList.add('calendar-day');
        dayElement.textContent = day;

        const currentDay = new Date(year, month, day);
        currentDay.setHours(0, 0, 0, 0);

        if (!isDateWithinBookingWindow(currentDay)) {
            dayElement.classList.add('past-date');
            dayElement.classList.add('disabled');
            
            if (currentDay < today) {
                dayElement.title = 'Past date - not available for booking';
            } else {
                dayElement.title = 'Date beyond 30-day booking window';
            }
        } else {
            dayElement.addEventListener('click', () => selectDate(currentDay));
        }        
        calendarGrid.appendChild(dayElement);
    }
    
    if (!selectedDate) {
        selectDate(today);
    } else if (!isDateWithinBookingWindow(selectedDate)) {

        selectDate(today);
    }

    updateCalendarState();
}

function selectDate(date) {
    if (!isDateWithinBookingWindow(date)) {
        showCustomAlert('You can only book slots within the next 30 days.');
        return;
    }
    
    selectedDate = date;
    currentDateElement.textContent = selectedDate.toLocaleString('default', { weekday: 'long' });
    const day = selectedDate.getDate();
    const suffix = (day % 10 === 1 && day !== 11) ? 'st' :
                   (day % 10 === 2 && day !== 12) ? 'nd' :
                   (day % 10 === 3 && day !== 13) ? 'rd' : 'th';
    currentMonthYearElement.textContent = `${day}${suffix} ${selectedDate.toLocaleString('default', { month: 'long', year: 'numeric' })}`;
    
    const venue = venueSelect.value;
    renderTimeSlots(venue ? bookingData : []);
    
    updateCalendarState();
}

// Format date helper
function formatDate(date) {
    return `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}-${String(date.getDate()).padStart(2, '0')}`;
}

async function isSlotAvailable(date, timeSlot, bookedSlots, venue) {
    if (!venue) return true;
    
    const [slotStart, slotEnd] = timeSlot.split(' - ');
    
    const getMinutes = (timeStr) => {
        const [hours, minutes] = timeStr.split(':').map(Number);
        return hours * 60 + minutes;
    };

    const slotStartMins = getMinutes(slotStart);
    const slotEndMins = getMinutes(slotEnd);


    const isOverlapping = bookedSlots.some(booking => {
        if (booking.venue !== venue) {
            return false;
        }
        
        const bookingStartMins = getMinutes(booking.startTime);
        const bookingEndMins = getMinutes(booking.endTime);

        return (
            booking.date === date && 
            (
                (slotStartMins >= bookingStartMins && slotStartMins < bookingEndMins) || // Slot start is within booking
                (slotEndMins > bookingStartMins && slotEndMins <= bookingEndMins) || // Slot end is within booking
                (slotStartMins <= bookingStartMins && slotEndMins >= bookingEndMins) // Slot completely encompasses booking
            )
        );
    });

    return !isOverlapping;
}

function isDateTimePast(date, timeSlot) {
    const now = new Date();
    const selectedDateTime = new Date(date);
    
    const [startTime] = timeSlot.split(' - ');
    const [hours, minutes] = startTime.split(':').map(Number);
    
    selectedDateTime.setHours(hours, minutes, 0, 0);
    
    return selectedDateTime < now;
}

async function updateCalendarState() {
    const venue = venueSelect.value;
    const bookedSlots = venue ? await fetchBookedSlots(venue) : [];
    const dayElements = document.querySelectorAll('.calendar-day');

    dayElements.forEach(async dayElement => {
        const day = parseInt(dayElement.textContent);
        if (day) {
            const date = new Date(currentDate.getFullYear(), currentDate.getMonth(), day);
            const dateString = formatDate(date);
            
            const dateSessions = bookedSlots.filter(session => 
                session.date === dateString && session.venue === venue
            );

            let availableSlotCount = venue ? 0 : allTimeSlots.length;
            if (venue) {
                for (const slot of allTimeSlots) {
                    if (await isSlotAvailable(dateString, slot, bookedSlots, venue) && 
                        !isDateTimePast(date, slot)) {
                        availableSlotCount++;
                    }
                }
            }

            const isOutsideBookingWindow = !isDateWithinBookingWindow(date);
            const isFullyBooked = venue && availableSlotCount === 0;
            

            dayElement.classList.toggle('disabled', isOutsideBookingWindow || isFullyBooked);
            dayElement.classList.toggle('past-date', isOutsideBookingWindow);
            
            dayElement.classList.remove('fully-booked', 'partially-booked');
            if (isFullyBooked && !isOutsideBookingWindow) {
                dayElement.classList.add('fully-booked');
                dayElement.title = 'All slots are booked';
            } else if (dateSessions.length > 0 && !isOutsideBookingWindow) {
                dayElement.classList.add('partially-booked');
            }
            
            dayElement.classList.toggle('selected', selectedDate && 
                date.toDateString() === selectedDate.toDateString());
        }
    });

    if (selectedDate) {
        renderTimeSlots(bookedSlots);
    }
}

async function renderTimeSlots(bookedSlots) {
    timeSlots.innerHTML = '';

    if (!selectedDate) {
        console.log('No date selected, cannot render time slots');
        return;
    }

    const venue = venueSelect.value;
    const dateString = formatDate(selectedDate);

    for (const slot of allTimeSlots) {
        const slotButton = document.createElement('button');
        slotButton.classList.add('time-slot');
        slotButton.textContent = slot;

        const isPast = isDateTimePast(selectedDate, slot);

        const isSelected = selectedBookings.some(booking => 
            booking.date === dateString && 
            booking.timeSlot === slot && 
            booking.venue === venue
        );

        let isAvailable = true;
        if (venue) {
            isAvailable = await isSlotAvailable(dateString, slot, bookedSlots, venue);
        }

        if (isSelected) {
            slotButton.classList.add('selected-slot');
            slotButton.disabled = true; 
        } else if (isPast) {
            slotButton.classList.add('disabled', 'past-slot');
            slotButton.disabled = true;
            slotButton.title = 'This time slot is in the past';
        } else if (venue && !isAvailable) {
            slotButton.classList.add('disabled', 'booked-slot');
            slotButton.disabled = true;
            
            const bookingType = bookedSlots.find(booking => {
                const [slotStart] = slot.split(' - ');
                return booking.date === dateString && 
                       booking.startTime === slotStart && 
                       booking.venue === venue;  
            })?.sessionType || 'Booked';
            
            slotButton.title = `${bookingType.charAt(0).toUpperCase() + bookingType.slice(1)} Session`;
        } else {
            slotButton.addEventListener('click', () => {
                if (!venue) {
                    showCustomAlert('Please select a net first before booking a time slot.');
                } else {
                    handleSlotSelection(slot);
                }
            });
        }

        timeSlots.appendChild(slotButton);
    }
}

function handleSlotSelection(slot) {
    console.log('Handling slot selection:', slot);
    
    if (!selectedDate) {
        console.error('No date selected');
        showCustomAlert('Please select a date first');
        return;
    }

    if (!isDateWithinBookingWindow(selectedDate)) {
        showCustomAlert('You can only book slots within the next 30 days.');
        return;
    }

    const venueSelect = document.getElementById('venue-select');
    const venue = venueSelect.value;
    if (!venue) {
        console.error('No venue selected');
        showCustomAlert('Please select a net first before booking a time slot.');
        return;
    }

    const selectedOption = venueSelect.options[venueSelect.selectedIndex];
    
    let netPrice = parseFloat(selectedOption.getAttribute('data-price'));
    
    if (isNaN(netPrice) || netPrice <= 0) {
        console.log('Using default NET_BOOKING_PRICE as venue price is not available or invalid');
        netPrice = NET_BOOKING_PRICE;
    } else {
        console.log(`Using venue specific price: Rs. ${netPrice}`);
    }

    const selectedDateFormatted = formatDate(selectedDate);
    console.log('Formatted date:', selectedDateFormatted);

    const selectedBooking = {
        date: selectedDateFormatted,
        timeSlot: slot,
        venue: venue,
        price: netPrice
    };

    console.log('New booking to be added:', selectedBooking);

    const isDuplicate = selectedBookings.some(booking => 
        booking.date === selectedBooking.date && 
        booking.timeSlot === selectedBooking.timeSlot && 
        booking.venue === selectedBooking.venue
    );

    if (isDuplicate) {
        console.log('Duplicate booking detected');
        showCustomAlert('This time slot is already selected.');
        return;
    }

    selectedBookings.push(selectedBooking);
    console.log('Updated selectedBookings array:', selectedBookings);
    
    const slotButtons = document.querySelectorAll('.time-slot');
    slotButtons.forEach(button => {
        if (button.textContent === slot) {
            button.classList.add('selected-slot');
            button.disabled = true; 
            button.replaceWith(button.cloneNode(true));
        }
    });
    
    updateBookingDetails();
}
// Update booking details in the UI
function updateBookingDetails() {
    console.log('Updating booking details...');
    const bookingDetailsList = document.getElementById('booking-details-list');
    if (!bookingDetailsList) {
        console.error('booking-details-list element not found');
        return;
    }
    
    bookingDetailsList.innerHTML = '';
    
    const requestButton = document.getElementById('request-button') || document.getElementById('continue-button');
    if (!requestButton) {
        console.error('Neither request-button nor continue-button found');
        return;
    }

    if (selectedBookings.length === 0) {
        bookingDetailsList.innerHTML = '<li>No sessions booked</li>';
        requestButton.disabled = true;
    } else {
        selectedBookings.forEach((booking, index) => {
            const bookingItem = document.createElement('li');
            bookingItem.classList.add('booking-item');
            bookingItem.innerHTML = `
                <div class="booking-detail">
                    <div class="booking-detail-item">
                        <i class="fas fa-calendar-day icon"></i>
                        <span>${booking.date}</span>
                    </div>
                    <div class="booking-detail-item">
                        <i class="fas fa-clock icon"></i>
                        <span>${booking.timeSlot}</span>
                    </div>
                    <div class="booking-detail-item">
                        <i class="fas fa-map-marker-alt icon"></i>
                        <span>${booking.venue}</span>
                    </div>
                    <div class="price">Rs. ${booking.price.toFixed(2)}</div>
                    <a href="#" class="remove-booking" data-index="${index}">
                        <i class="fas fa-times-circle"></i> Remove
                    </a>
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
    const removedBooking = selectedBookings[index];
    selectedBookings.splice(index, 1);
    
    if (removedBooking && selectedDate && 
        formatDate(selectedDate) === removedBooking.date) {

        const venue = venueSelect.value;
        if (venue === removedBooking.venue) {
            fetchBookedSlots(venue).then(bookedSlots => {
                renderTimeSlots(bookedSlots);
            });
        } else {
            renderTimeSlots([]);
        }
    }
    
    updateBookingDetails();
}

function updateTotalPrice() {
    const totalPriceElement = document.getElementById('total-price-value');
    if (!totalPriceElement) {
        console.error('total-price-value element not found');
        return;
    }
    
    const totalPrice = selectedBookings.reduce((total, booking) => total + booking.price, 0);
    totalPriceElement.textContent = `Rs. ${totalPrice.toFixed(2)}`;

    const requestButton = document.getElementById('request-button') || document.getElementById('continue-button');
    if (requestButton) {
        requestButton.disabled = selectedBookings.length === 0;
    }
}

function setupEventListeners() {
    console.log('Setting up event listeners...');
    
    const requestButton = document.getElementById('request-button') || document.getElementById('continue-button');
    if (requestButton) {
        console.log('Found request/continue button:', requestButton.id);
        requestButton.addEventListener('click', () => {
            console.log('Request/continue button clicked');
            if (selectedBookings.length === 0) {
                showCustomAlert('Please select at least one booking to continue.');
                return;
            }
            
            const requestModal = document.getElementById('requestModal');
            if (!requestModal) {
                console.error('requestModal element not found');
                return;
            }
            
            const requestBookingDetails = document.getElementById('request-booking-details');
            if (!requestBookingDetails) {
                console.error('request-booking-details element not found');
                return;
            }
            
            requestBookingDetails.innerHTML = ''; 

            selectedBookings.forEach(booking => {
                const bookingItem = document.createElement('div');
                bookingItem.classList.add('booking-detail-item');
                bookingItem.innerHTML = `
                    <i class="fas fa-calendar-day"></i><span>${booking.date}</span>
                    <i class="fas fa-clock"></i><span>${booking.timeSlot}</span>
                    <i class="fas fa-map-marker-alt"></i><span>${booking.venue}</span>
                    <span style="margin-left: auto; font-weight: 600;">Rs. ${booking.price}</span>
                `;
                requestBookingDetails.appendChild(bookingItem);
            });

            requestModal.style.display = 'flex';
        });
    } else {
        console.error('No request/continue button found');
    }

    // Confirm Yes button
    const confirmYesButton = document.getElementById('confirmYes');
    if (confirmYesButton) {
        confirmYesButton.addEventListener('click', () => {
            console.log('Confirm Yes clicked');
            const requestModal = document.getElementById('requestModal');
            requestModal.style.display = 'none';

            const bookingDetails = selectedBookings.map(booking => {
                const [startTime, endTime] = booking.timeSlot.split(' - ');
                return {
                    playerId: userId,
                    date: booking.date,
                    startTime: startTime,
                    endTime: endTime,
                    venue: booking.venue,
                    status: "Upcoming", 
                    type: "Net Booking", 
                    totalAmount: booking.price,
                    amountPaid: booking.price
                };
            });

            console.log('------- BOOKING DETAILS BEING SENT TO SERVER -------');
            console.log('Total bookings:', bookingDetails.length);
            bookingDetails.forEach((booking, index) => {
                console.log(`Booking ${index + 1}:`, JSON.stringify(booking, null, 2));
            });
            console.log('----------------------------------------------------');

            fetch('/GPA-FrontEnd/netPayment/createCheckoutSession', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ bookings: bookingDetails })
            })
            .then(response => {
                console.log('Response status:', response.status);
                return response.json();
            })
            .then(data => {
                console.log('Server response:', data);
                if (data.success) {
                    // Log before redirect
                    console.log('Redirecting to Stripe:', data.url);
                    window.location.href = data.url;
                } else {
                    console.error('Payment processing failed:', data.message);
                    showCustomAlert('Failed to process payment: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Fetch error:', error);
                showCustomAlert('An error occurred while processing payment. Please try again later.');
            });
        });
    }

    const confirmNoButton = document.getElementById('confirmNo');
    if (confirmNoButton) {
        confirmNoButton.addEventListener('click', () => {
            console.log('Confirm No clicked');
            const requestModal = document.getElementById('requestModal');
            requestModal.style.display = 'none'; // Hide the confirmation modal
        });
    }

    
if (prevMonthButton) {
    const prevClone = prevMonthButton.cloneNode(true);
    if (prevMonthButton.parentNode) {
        prevMonthButton.parentNode.replaceChild(prevClone, prevMonthButton);
    }
    
    prevClone.addEventListener('click', () => {
        currentDate.setMonth(currentDate.getMonth() - 1);
        console.log(`Navigating to previous month: ${currentDate.toLocaleString('default', { month: 'long', year: 'numeric' })}`);
        renderCalendar();
    });
}

if (nextMonthButton) {
    const nextClone = nextMonthButton.cloneNode(true);
    if (nextMonthButton.parentNode) {
        nextMonthButton.parentNode.replaceChild(nextClone, nextMonthButton);
    }
    
    nextClone.addEventListener('click', () => {
        currentDate.setMonth(currentDate.getMonth() + 1);
        console.log(`Navigating to next month: ${currentDate.toLocaleString('default', { month: 'long', year: 'numeric' })}`);
        renderCalendar();
    });
}

if (venueSelect) {
    venueSelect.addEventListener('change', async () => {
        const venue = venueSelect.value;
        
        const selectedOption = venueSelect.options[venueSelect.selectedIndex];
        const venuePrice = parseFloat(selectedOption.getAttribute('data-price'));
        
        if (!isNaN(venuePrice) && venuePrice > 0) {
            console.log(`Selected venue: ${venue}, Price: Rs. ${venuePrice}`);
        } else {
            console.log(`Selected venue: ${venue}, Using default price: Rs. ${NET_BOOKING_PRICE}`);
        }
        
        bookingData = await fetchNetBookingData();
        
        renderCalendar();
        
        if (selectedDate) {
            renderTimeSlots(venue ? bookingData : []);
        }
        
        if (selectedBookings.length > 0) {
            let priceUpdated = false;
            
            selectedBookings.forEach(booking => {
                if (booking.venue === venue) {
                    const oldPrice = booking.price;
                    booking.price = !isNaN(venuePrice) && venuePrice > 0 ? venuePrice : NET_BOOKING_PRICE;
                    
                    if (oldPrice !== booking.price) {
                        priceUpdated = true;
                    }
                }
            });
            
            if (priceUpdated) {
                updateBookingDetails();
            }
        }
    });
}
}

async function initializeNetBooking() {
    try {
        console.log('Initializing net booking system...');
        
        setupEventListeners();
        
        renderCalendar();
        
        const requestButton = document.getElementById('request-button') || document.getElementById('continue-button');
        if (requestButton) {
            requestButton.disabled = true;
        }
        
        console.log('Net booking system initialized successfully');
    } catch (error) {
        console.error('Error initializing net booking:', error);
    }
}

document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM fully loaded, initializing net booking...');
    initializeNetBooking();
});