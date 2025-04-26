document.addEventListener('DOMContentLoaded', function() {
    const calendarGrid = document.getElementById('calendar-grid');
    const prevMonthBtn = document.getElementById('prev-month');
    const nextMonthBtn = document.getElementById('next-month');
    const currentMonthDisplay = document.getElementById('current-month');
    const selectedDateDisplay = document.getElementById('selected-date-display');
    const currentDateDisplay = document.querySelector('.current-date');
    const currentMonthYearDisplay = document.querySelector('.current-monthyear');
    const venueSelect = document.getElementById('venue-select');
    const currentVenueDisplay = document.getElementById('current-venue-display');
    const blockSlotBtn = document.querySelector('.block-slot-btn');
    const reasonModal = document.getElementById('reason-modal');
    const reasonForm = document.getElementById('reason-form');
    const reasonCancel = document.querySelector('.reason-cancel');
    const selectAllBtn = document.getElementById('select-all-btn');
    
    const today = new Date();
    let currentMonth = today.getMonth();
    let currentYear = today.getFullYear();
    let selectedDate = null;
    // Initialize selectedVenue with the first option from the dropdown
    let selectedVenue = venueSelect.options[0].value;
    // Also update the display text
    currentVenueDisplay.textContent = venueSelect.options[0].text;
    let selectedTimeSlots = [];
    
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

    
    function initCalendar() {
        // Update header
        currentMonthDisplay.textContent = `${getMonthName(currentMonth)} ${currentYear}`;
        
        // Update today's date in the calendar top
        const days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        const months = ['January', 'February', 'March', 'April', 'May', 'June', 
                        'July', 'August', 'September', 'October', 'November', 'December'];
        
        currentDateDisplay.textContent = `${days[today.getDay()]} ${today.getDate()}`;
        currentMonthYearDisplay.textContent = `${months[today.getMonth()]} ${today.getFullYear()}`;
        
        renderCalendar();

        if (currentMonth === today.getMonth() && currentYear === today.getFullYear()) {
            const dayElements = document.querySelectorAll('.calendar-day');
            dayElements.forEach(dayEl => {
                if (parseInt(dayEl.textContent) === today.getDate() && !dayEl.classList.contains('past-date')) {
                    dayEl.classList.add('selected');
                    selectedDate = new Date(currentYear, currentMonth, today.getDate());
                    selectedDateDisplay.textContent = formatDate(selectedDate);
                    fetchTimeSlots(selectedDate);
                }
            });
        }
    }
    
    function renderCalendar() {
        // Update header
        currentMonthDisplay.textContent = `${getMonthName(currentMonth)} ${currentYear}`;
        
        // Clear grid
        calendarGrid.innerHTML = '';
        
        // Get first day of month and total days
        const firstDay = new Date(currentYear, currentMonth, 1).getDay();
        const daysInMonth = new Date(currentYear, currentMonth + 1, 0).getDate();
        
        // Add leading empty cells
        for (let i = 0; i < firstDay; i++) {
            const emptyCell = document.createElement('div');
            calendarGrid.appendChild(emptyCell);
        }
        
        // Add days
        for (let day = 1; day <= daysInMonth; day++) {
            const dayElement = document.createElement('div');
            dayElement.className = 'calendar-day';
            dayElement.textContent = day;
            
            // Check if day is in the past
            const currentDate = new Date(currentYear, currentMonth, day);
            if (currentDate < new Date(today.getFullYear(), today.getMonth(), today.getDate())) {
                dayElement.classList.add('past-date');
            } else {
                // Add click event for valid dates
                dayElement.addEventListener('click', function() {
                    // Remove selected class from any previously selected day
                    document.querySelectorAll('.calendar-day').forEach(day => {
                        day.classList.remove('selected');
                    });
                    
                    // Add selected class to this day
                    this.classList.add('selected');
                    
                    // Update selected date
                    selectedDate = new Date(currentYear, currentMonth, day);
                    selectedDateDisplay.textContent = formatDate(selectedDate);
                    
                    // Reset selected time slots
                    selectedTimeSlots = [];
                    
                    // Fetch available time slots for this date
                    fetchTimeSlots(selectedDate);
                });
            }
            
            calendarGrid.appendChild(dayElement);
        }
    }
    
    // Helper functions
    function getMonthName(monthIndex) {
        const months = ['January', 'February', 'March', 'April', 'May', 'June', 
                        'July', 'August', 'September', 'October', 'November', 'December'];
        return months[monthIndex];
    }
    
    function formatDate(date) {
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        return date.toLocaleDateString('en-US', options);
    }

    // Function to sort slots by date, venue, and time
    function sortSlotsByDateTime(slots) {
        return slots.sort((a, b) => {
            // First, compare dates
            const dateA = new Date(a.dataset.date);
            const dateB = new Date(b.dataset.date);
            
            if (dateA.getTime() !== dateB.getTime()) {
                return dateA - dateB; // Sort by date ascending
            }
            
            // If dates are the same, compare venues
            const venueA = a.dataset.venue;
            const venueB = b.dataset.venue;
            
            if (venueA !== venueB) {
                return venueA.localeCompare(venueB); // Sort by venue name
            }
            
            // If dates and venues are the same, compare times
            const timeA = a.dataset.startTime;
            const timeB = b.dataset.startTime;
            
            // Convert time to comparable format (hours * 60 + minutes)
            const [hoursA, minutesA] = timeA.split(':').map(Number);
            const [hoursB, minutesB] = timeB.split(':').map(Number);
            
            const totalMinutesA = hoursA * 60 + minutesA;
            const totalMinutesB = hoursB * 60 + minutesB;
            
            return totalMinutesA - totalMinutesB; // Sort by time ascending
        });
    }

    // Function to reorder the slots in the UI
    function reorderAllBlockedSlots() {
        const slotsList = document.querySelector('.slots-list');
        const allSlots = Array.from(slotsList.querySelectorAll('.slot-item'));
        
        if (allSlots.length <= 1) return; // No need to sort if there's only one or no slots
        
        // Sort the slots
        const sortedSlots = sortSlotsByDateTime(allSlots);
        
        // Clear the current slots list
        slotsList.innerHTML = '';
        
        // Add the slots back in sorted order
        sortedSlots.forEach(slot => {
            slotsList.appendChild(slot);
        });
    }

        // Make sure the Outdoor venue is included in venue filtering
    document.addEventListener('DOMContentLoaded', function() {
        // Ensure "Outdoor" is included in venue select if not already there
        const venueSelect = document.getElementById('venue-select');
        let hasOutdoorOption = false;
        
        // Check if Outdoor option already exists
        for (let i = 0; i < venueSelect.options.length; i++) {
            if (venueSelect.options[i].value === 'Outdoor') {
                hasOutdoorOption = true;
                break;
            }
        }
        
        // Add Outdoor option if it doesn't exist
        if (!hasOutdoorOption) {
            const outdoorOption = document.createElement('option');
            outdoorOption.value = 'Outdoor';
            outdoorOption.textContent = 'Outdoor';
            venueSelect.appendChild(outdoorOption);
        }
    });
    function fetchTimeSlots(date) {
        if (!date) return;
        
        const timeSlots = document.getElementById('time-slots');
        timeSlots.innerHTML = '';
        
        // Format the selected date to match database format (YYYY-MM-DD)
        const formattedDate = `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}-${String(date.getDate()).padStart(2, '0')}`;
        
        // Generate time slots from 8:00 to 22:00
        for (let hour = 8; hour < 22; hour++) {
            const startTime = `${hour.toString().padStart(2, '0')}:00`;
            const endTime = `${(hour + 1).toString().padStart(2, '0')}:00`;
            const timeText = `${startTime} - ${endTime}`;
            
            // Get all available venues from the select dropdown instead of hardcoding
            let venues = [];
            
            if (selectedVenue === 'all') {
                // Get all venues from the dropdown options
                const venueSelect = document.getElementById('venue-select');
                venues = Array.from(venueSelect.options)
                    .filter(option => option.value !== 'all')
                    .map(option => option.value);
            } else {
                // Just use the selected venue
                venues = [selectedVenue];
            }
            
            // Make sure "Outdoor" is included if it's not already in the venues list
            if (venues.indexOf('Outdoor') === -1 && selectedVenue === 'all') {
                venues.push('Outdoor');
            }
            
            venues.forEach(venue => {
                // Check if this SPECIFIC venue and time slot is booked as a regular session
                const isSessionBooked = bookedSessions.some(session => 
                    session.date === formattedDate && 
                    session.startTime.startsWith(startTime) && 
                    session.venue === venue
                );
                
                // For events (only in Outdoor venue), check if this time slot falls within any event's time range
                const isEventBooked = venue === 'Outdoor' && bookedEvents.some(event => {
                    if (event.date !== formattedDate) return false;
                    
                    // Parse event start and end times
                    const eventStartParts = event.startTime.split(':').map(Number);
                    const eventEndParts = event.endTime.split(':').map(Number);
                    const eventStartMinutes = eventStartParts[0] * 60 + (eventStartParts[1] || 0);
                    const eventEndMinutes = eventEndParts[0] * 60 + (eventEndParts[1] || 0);
                    
                    // Parse current slot time
                    const slotStartMinutes = hour * 60;
                    const slotEndMinutes = (hour + 1) * 60;
                    
                    // Check if the slot overlaps with the event time
                    return (slotStartMinutes < eventEndMinutes) && (slotEndMinutes > eventStartMinutes);
                });
                
                // Combined booking check
                const isBooked = isSessionBooked || isEventBooked;
                
                // Check if this SPECIFIC venue and time slot is blocked
                const isBlocked = blockedSlots.some(slot => 
                    slot.date === formattedDate && 
                    slot.startTime.startsWith(startTime) && 
                    slot.venue === venue // Check exact venue match regardless of filter
                );
                
                // Get reason if blocked
                let blockReason = '';
                if (isBlocked) {
                    const blockedSlot = blockedSlots.find(slot => 
                        slot.date === formattedDate && 
                        slot.startTime.startsWith(startTime) && 
                        slot.venue === venue // Find the specific venue's reason
                    );
                    blockReason = blockedSlot ? blockedSlot.reason || '' : '';
                }
                
                // Create slot button
                const slotButton = document.createElement('button');
                slotButton.type = 'button';
                slotButton.className = 'time-slot-button';
                slotButton.dataset.date = formattedDate;
                slotButton.dataset.startTime = startTime;
                slotButton.dataset.venue = venue;
                
                // Set button appearance based on slot status
                if (isBooked) {
                    slotButton.classList.add('booked');
                    slotButton.innerHTML = `
                        ${timeText}
                        <span class="slot-venue">${venue}</span>
                        
                    `;
                    slotButton.title = `Booked session at ${venue}`;
                    slotButton.disabled = true;
                } else if (isBlocked) {
                    slotButton.classList.add('blocked');
                    slotButton.innerHTML = `
                        ${timeText}
                        <span class="slot-venue">${venue}</span>
                        
                        
                    `;
                    slotButton.title = blockReason ? `Blocked: ${blockReason}` : 'Blocked slot';
                } else {
                    slotButton.classList.add('available');
                    slotButton.innerHTML = `
                        ${timeText}
                        <span class="slot-venue">${venue}</span>
                    `;
                    slotButton.title = `Available at ${venue}`;
                }
                
                // Add click event to toggle selection (only for non-booked slots)
                if (!isBooked) {
                    slotButton.addEventListener('click', function() {
                        // Toggle selection
                        this.classList.toggle('selected');
                        
                        // Update selected time slots array
                        const slotInfo = {
                            date: formattedDate,
                            startTime: startTime,
                            venue: venue
                        };
                        
                        const existingIndex = selectedTimeSlots.findIndex(slot => 
                            slot.date === slotInfo.date && 
                            slot.startTime === slotInfo.startTime && 
                            slot.venue === slotInfo.venue
                        );
                        
                        if (existingIndex === -1) {
                            // Add to selected slots
                            selectedTimeSlots.push(slotInfo);
                        } else {
                            // Remove from selected slots
                            selectedTimeSlots.splice(existingIndex, 1);
                        }
                    });
                }
                
                timeSlots.appendChild(slotButton);
            });
        }
    }

    selectAllBtn.addEventListener('click', function() {
        // Toggle button active state
        this.classList.toggle('active');
        
        // Get all available time slots (not booked, not blocked)
        const availableSlots = document.querySelectorAll('.time-slot-button.available:not(.selected)');
        const selectedSlots = document.querySelectorAll('.time-slot-button.available.selected');
        
        if (availableSlots.length > 0) {
            // If there are unselected available slots, select them all
            availableSlots.forEach(slot => {
                // Trigger a click on the slot to use existing click handler logic
                slot.click();
            });
            this.textContent = 'Deselect All';
        } else if (selectedSlots.length > 0) {
            // If all available slots are already selected, deselect them
            selectedSlots.forEach(slot => {
                // Trigger a click on the slot to use existing click handler logic
                slot.click();
            });
            this.textContent = 'Select All Available';
        }
    });
    
    // Function to populate all blocked slots from the database
    function populateAllBlockedSlots() {
        console.log('Populating all blocked slots:', blockedSlots);
        
        const slotsList = document.querySelector('.slots-list');
        slotsList.innerHTML = '';
        
        const emptyMessage = document.querySelector('.slots-empty-message');
        
        // Filter out slots before today (consider all slots for today as upcoming)
        const today = new Date();
        today.setHours(0, 0, 0, 0); // Start of today
        
        // Filter blocked slots to include only today and future dates
        const upcomingBlockedSlots = blockedSlots.filter(slot => {
            // Create a date object from the slot date and reset time to start of day
            const slotDate = new Date(slot.date);
            slotDate.setHours(0, 0, 0, 0);
            
            // Include if the slot date is today or in the future
            return slotDate >= today;
        });
        
        if (!upcomingBlockedSlots || upcomingBlockedSlots.length === 0) {
            emptyMessage.style.display = 'block';
            return;
        }
        
        // Hide empty message
        emptyMessage.style.display = 'none';
        
        // Add each upcoming blocked slot to the list
        upcomingBlockedSlots.forEach(slot => {
            // Create a date object from the database date
            const slotDate = new Date(slot.date);
            const formattedDate = slotDate.toLocaleDateString('en-US', {
                month: 'short', 
                day: 'numeric', 
                year: 'numeric'
            });
            
            // Format the time properly (remove seconds if present)
            const startTime = slot.startTime.split(':').slice(0, 2).join(':');
            
            // Calculate end time (assuming each slot is 1 hour)
            let [hours, minutes] = startTime.split(':').map(num => parseInt(num, 10));
            const endTime = `${(hours + 1).toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}`;
            
            // Create slot item
            const slotItem = document.createElement('div');
            slotItem.className = 'slot-item';
            slotItem.dataset.date = slot.date;
            slotItem.dataset.startTime = startTime;
            slotItem.dataset.venue = slot.venue;
            slotItem.dataset.reason = slot.reason || '';
            
            slotItem.innerHTML = `
                <span class="slot-date">${formattedDate}</span>
                <span class="slot-time">${startTime} - ${endTime}</span>
                <span class="slot-venue">${slot.venue}</span>
                ${slot.reason ? `<span class="slot-reason">Reason: ${slot.reason}</span>` : ''}
                <i class="fas fa-times remove-slot"></i>
            `;
            
            // Add remove functionality
            slotItem.querySelector('.remove-slot').addEventListener('click', function() {
                // Remove the slot item
                slotItem.remove();
                
                // Update the time slots if the current date is selected
                if (selectedDate && 
                    selectedDate.getFullYear() === slotDate.getFullYear() &&
                    selectedDate.getMonth() === slotDate.getMonth() &&
                    selectedDate.getDate() === slotDate.getDate()) {
                    fetchTimeSlots(selectedDate);
                }
                
                // Show empty message if no slots remain
                if (document.querySelector('.slots-list').children.length === 0) {
                    document.querySelector('.slots-empty-message').style.display = 'block';
                }
            });
            
            slotsList.appendChild(slotItem);
        });
        
        reorderAllBlockedSlots();
    }
    
    // Save changes function
document.querySelector('.save-availability').addEventListener('click', function(e) {
    e.preventDefault();
    
    // Get all current blocked slots from the UI
    const slotItems = Array.from(document.querySelectorAll('.slots-list .slot-item'));
    
    // Collect all slot data from the UI
    const currentBlockedSlots = slotItems.map(item => {
        return {
            date: item.dataset.date,
            startTime: item.dataset.startTime,
            venue: item.dataset.venue,
            reason: item.dataset.reason || ''
        };
    });
    
    console.log('Current blocked slots in UI:', currentBlockedSlots);
    
    // Get slots from today onwards from the database
    const today = new Date();
    today.setHours(0, 0, 0, 0); // Start of today
    
    const upcomingDbSlots = blockedSlots.filter(slot => {
        // Create a date object from the slot date and reset time to start of day
        const slotDate = new Date(slot.date);
        slotDate.setHours(0, 0, 0, 0);
        
        // Include if the slot date is today or in the future
        return slotDate >= today;
    });
    
    // Determine which slots to add (in UI but not in DB)
    const slotsToAdd = currentBlockedSlots.filter(uiSlot => {
        return !upcomingDbSlots.some(dbSlot => 
            dbSlot.date === uiSlot.date && 
            dbSlot.startTime.startsWith(uiSlot.startTime) &&
            dbSlot.venue === uiSlot.venue
        );
    });
    
    // Determine which slots to delete (in DB but not in UI)
    const slotsToDelete = upcomingDbSlots.filter(dbSlot => {
        const dbStartTime = dbSlot.startTime.split(':').slice(0, 2).join(':');
        return !currentBlockedSlots.some(uiSlot => 
            dbSlot.date === uiSlot.date && 
            dbStartTime === uiSlot.startTime &&
            dbSlot.venue === uiSlot.venue
        );
    });
    
    console.log('Slots to add to DB:', slotsToAdd);
    console.log('Slots to delete from DB:', slotsToDelete);
    
    // Prepare data for sync request
    const requestData = {
        add: slotsToAdd,
        delete: slotsToDelete
    };
    
    // If no changes to make, show success message and exit
    if (slotsToAdd.length === 0 && slotsToDelete.length === 0) {
        showCustomAlert('No changes to save.');
        return;
    }
    
    // Send AJAX request to sync endpoint
    fetch('/GPA-FrontEnd/ManageSchedule/sync', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(requestData)
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`Server returned ${response.status}: ${response.statusText}`);
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            showCustomAlert(data.message || 'Blocked slots updated successfully!');
            
            // Update the blockedSlots array with current data
            // but preserve past slots (before today) that weren't in the UI
            const pastSlots = blockedSlots.filter(slot => {
                const slotDate = new Date(slot.date);
                slotDate.setHours(0, 0, 0, 0);
                return slotDate < today;
            });
            
            // Combine past slots with current UI slots
            blockedSlots = [...pastSlots, ...currentBlockedSlots];
            
            // Refresh the UI
            if (selectedDate) {
                fetchTimeSlots(selectedDate);
            }
        } else {
            showCustomAlert('Error: ' + (data.message || 'Unknown error'));
        }
    })
    .catch(error => {
        console.error('Error syncing blocked slots:', error);
        showCustomAlert('Error saving changes. Please try again: ' + error.message);
    });
});
    
    // Handle venue selection change
    venueSelect.addEventListener('change', function() {
        selectedVenue = this.value;
        currentVenueDisplay.textContent = this.options[this.selectedIndex].text;
        
        // Update time slots for the selected date and venue
        if (selectedDate) {
            fetchTimeSlots(selectedDate);
        }
    });

    // Handle block slot button click
    blockSlotBtn.addEventListener('click', function() {
        if (selectedTimeSlots.length === 0) {
            showCustomAlert('Please select at least one time slot to block');
            return;
        }
        
        // Show the reason modal
        reasonModal.style.display = 'block';
    });

    // Handle reason modal cancel
    reasonCancel.addEventListener('click', function() {
        reasonModal.style.display = 'none';
    });

    // Handle reason form submission
    reasonForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const reason = document.getElementById('block-reason').value.trim();
        
        // Add reason to selected time slots
        selectedTimeSlots.forEach(slot => {
            slot.reason = reason;
        });
        
        // Create slot items for each selected slot
        const slotsList = document.querySelector('.slots-list');
        const emptyMessage = document.querySelector('.slots-empty-message');
        
        // Hide empty message
        emptyMessage.style.display = 'none';
        
        selectedTimeSlots.forEach(slot => {
            // Check if this slot already exists in the blocked slots list
            const existingSlot = Array.from(slotsList.querySelectorAll('.slot-item')).find(item => 
                item.dataset.date === slot.date && 
                item.dataset.startTime === slot.startTime && 
                item.dataset.venue === slot.venue
            );
            
            // Skip if already exists
            if (existingSlot) return;
            
            // Create date object for display formatting
            const slotDate = new Date(slot.date);
            const formattedDate = slotDate.toLocaleDateString('en-US', {
                month: 'short', 
                day: 'numeric', 
                year: 'numeric'
            });
            
            // Calculate end time
            let [hours, minutes] = slot.startTime.split(':').map(num => parseInt(num, 10));
            const endTime = `${(hours + 1).toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}`;
            
            // Create slot item
            const slotItem = document.createElement('div');
            slotItem.className = 'slot-item';
            slotItem.dataset.date = slot.date;
            slotItem.dataset.startTime = slot.startTime;
            slotItem.dataset.venue = slot.venue;
            slotItem.dataset.reason = reason;
            
            slotItem.innerHTML = `
                <span class="slot-date">${formattedDate}</span>
                <span class="slot-time">${slot.startTime} - ${endTime}</span>
                <span class="slot-venue">${slot.venue}</span>
                ${reason ? `<span class="slot-reason">Reason: ${reason}</span>` : ''}
                <i class="fas fa-times remove-slot"></i>
            `;
            
            // Add remove functionality
            slotItem.querySelector('.remove-slot').addEventListener('click', function() {
                // Remove the slot item
                slotItem.remove();
                
                // Update time slots display if the current date is selected
                if (selectedDate && 
                    selectedDate.getFullYear() === slotDate.getFullYear() &&
                    selectedDate.getMonth() === slotDate.getMonth() &&
                    selectedDate.getDate() === slotDate.getDate()) {
                    fetchTimeSlots(selectedDate);
                }
                
                // Show empty message if no slots remain
                if (document.querySelector('.slots-list').children.length === 0) {
                    document.querySelector('.slots-empty-message').style.display = 'block';
                }
            });
            
            slotsList.appendChild(slotItem);
        });
        
        // Update the UI to reflect blocked slots
        if (selectedDate) {
            fetchTimeSlots(selectedDate);
        }
        
        // Clear the selected time slots
        selectedTimeSlots = [];
        
        // Close the modal
        reasonModal.style.display = 'none';
        
        // Clear the reason input
        document.getElementById('block-reason').value = '';
        
        // Reorder the blocked slots
        reorderAllBlockedSlots();
    });

    // Month navigation
    prevMonthBtn.addEventListener('click', function() {
        currentMonth--;
        if (currentMonth < 0) {
            currentMonth = 11;
            currentYear--;
        }
        renderCalendar();
    });
    
    nextMonthBtn.addEventListener('click', function() {
        currentMonth++;
        if (currentMonth > 11) {
            currentMonth = 0;
            currentYear++;
        }
        renderCalendar();
    });
    
    // Initialize the application
    initCalendar();
    populateAllBlockedSlots();
});