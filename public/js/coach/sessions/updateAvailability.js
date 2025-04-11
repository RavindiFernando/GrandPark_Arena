document.addEventListener('DOMContentLoaded', function() {
    // Toggle between tabs
    const toggleOptions = document.querySelectorAll('.toggle-option');
    const tabContents = document.querySelectorAll('.tab-content');
    
    toggleOptions.forEach(option => {
        option.addEventListener('click', function() {
            const tabId = this.getAttribute('data-tab');
            
            // Update active toggle
            toggleOptions.forEach(opt => opt.classList.remove('toggle-active'));
            this.classList.add('toggle-active');
            
            // Show active tab content
            tabContents.forEach(tab => {
                if (tab.id === tabId) {
                    tab.classList.add('active');
                } else {
                    tab.classList.remove('active');
                }
            });
        });
    });
    
    // Calendar functionality
    const calendarGrid = document.getElementById('calendar-grid');
    const prevMonthBtn = document.getElementById('prev-month');
    const nextMonthBtn = document.getElementById('next-month');
    const currentMonthDisplay = document.getElementById('current-month');
    const selectedDateDisplay = document.getElementById('selected-date-display');
    const currentDateDisplay = document.querySelector('.current-date');
    const currentMonthYearDisplay = document.querySelector('.current-monthyear');
    
    // Current date for reference
    const today = new Date();
    let currentMonth = today.getMonth();
    let currentYear = today.getFullYear();
    let selectedDate = null;
    
    // Initialize calendar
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
    
    // Function to render the entire calendar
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
                    
                    // Here you would typically fetch available time slots for this date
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


    document.querySelectorAll('#time-slots').forEach(container => {
        container.addEventListener('click', function(e) {
            if (e.target.classList.contains('time-slot-button')) {
                const slot = e.target;
                const timeText = slot.textContent.trim().split(/[<\n]/)[0].trim();
                
                if (!selectedDate) {
                    alert('Please select a date first');
                    return;
                }
                
                // Format the date for database and display
                const formattedDateDb = `${selectedDate.getFullYear()}-${String(selectedDate.getMonth() + 1).padStart(2, '0')}-${String(selectedDate.getDate()).padStart(2, '0')}`;
                const formattedDateDisplay = selectedDate.toLocaleDateString('en-US', {month: 'short', day: 'numeric', year: 'numeric'});
                const startTime = timeText.split(' - ')[0].trim();
                
                // Find if this slot already exists in the all available slots list
                const slotsList = document.querySelector('.slots-list');
                const existingSlots = Array.from(slotsList.querySelectorAll('.slot-item'));
                const existingSlot = existingSlots.find(item => {
                    const existingDate = item.querySelector('.slot-date').textContent;
                    const existingTime = item.querySelector('.slot-time').textContent;
                    return existingDate === formattedDateDisplay && existingTime.startsWith(startTime);
                });
                
                if (slot.classList.contains('available')) {
                    // Changing from available to unavailable
                    slot.classList.remove('available');
                    slot.classList.add('unavailable');
                    slot.innerHTML = `${timeText}<i class="fas fa-times-circle"></i>`;
                    
                    // Remove from all available slots if it exists
                    if (existingSlot) {
                        existingSlot.remove();
                        
                        // Show empty message if no slots remain
                        if (document.querySelector('.slots-list').children.length === 0) {
                            document.querySelector('.slots-empty-message').style.display = 'block';
                        }
                    }
                } else {
                    // Changing from unavailable to available
                    slot.classList.remove('unavailable');
                    slot.classList.add('available');
                    slot.innerHTML = `${timeText}<i class="fas fa-check-circle"></i>`;
                    
                    // Add to all available slots if it doesn't exist
                    if (!existingSlot) {
                        // Hide empty message if visible
                        const emptyMessage = document.querySelector('.slots-empty-message');
                        if (emptyMessage) {
                            emptyMessage.style.display = 'none';
                        }
                        
                        // Create slot item
                        const slotItem = document.createElement('div');
                        slotItem.className = 'slot-item';
                        slotItem.dataset.date = formattedDateDb;
                        slotItem.dataset.startTime = startTime;
                        slotItem.innerHTML = `
                            <span class="slot-date">${formattedDateDisplay}</span>
                            <span class="slot-time">${timeText}</span>
                            <i class="fas fa-times remove-slot"></i>
                        `;
                        
                        // Add remove functionality that syncs with time slots
                        slotItem.querySelector('.remove-slot').addEventListener('click', function() {
                            // Find and update the corresponding time slot if the current date is selected
                            if (selectedDate && 
                                selectedDate.getFullYear() === parseInt(formattedDateDb.split('-')[0]) &&
                                selectedDate.getMonth() + 1 === parseInt(formattedDateDb.split('-')[1]) &&
                                selectedDate.getDate() === parseInt(formattedDateDb.split('-')[2])) {
                                
                                // Find the matching time slot and update it
                                const timeSlots = document.querySelectorAll('#time-slots .time-slot-button');
                                timeSlots.forEach(timeSlot => {
                                    const slotTimeText = timeSlot.textContent.trim().split(/[<\n]/)[0].trim();
                                    const slotStartTime = slotTimeText.split(' - ')[0].trim();
                                    
                                    if (slotStartTime === startTime) {
                                        timeSlot.classList.remove('available');
                                        timeSlot.classList.add('unavailable');
                                        timeSlot.innerHTML = `${slotTimeText}<i class="fas fa-times-circle"></i>`;
                                    }
                                });
                            }
                            
                            // Remove the slot item
                            slotItem.remove();
                            
                            // Show empty message if no slots remain
                            if (document.querySelector('.slots-list').children.length === 0) {
                                document.querySelector('.slots-empty-message').style.display = 'block';
                            }
                        });
                        
                        slotsList.appendChild(slotItem);
                    }
                }
            }
        });
    });
    
    // Modify the fetchTimeSlots function to handle booked slots
function fetchTimeSlots(date) {
    console.log(`Fetching time slots for ${formatDate(date)}`);
    
    // Format the selected date to match database format (YYYY-MM-DD)
    const formattedDate = `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}-${String(date.getDate()).padStart(2, '0')}`;
    const formattedDateDisplay = date.toLocaleDateString('en-US', {month: 'short', day: 'numeric', year: 'numeric'});
    
    // Get all currently available slots from the "All Available Slots" section
    const allAvailableSlots = Array.from(document.querySelectorAll('.slots-list .slot-item'));
    
    // Find initial availability slots for this date from the backend data
    const initialAvailableSlotsForDay = coachAvailability.filter(slot => {
        return slot.date === formattedDate;
    });
    
    // Find booked slots for this date
    const bookedSlotsForDay = bookedSessions.filter(slot => {
        return slot.date === formattedDate;
    });
    
    console.log('Initial available slots for selected day:', initialAvailableSlotsForDay);
    console.log('Booked slots for selected day:', bookedSlotsForDay);
    
    // Reset all slots first
    const timeSlots = document.querySelectorAll('#time-slots .time-slot-button');
    timeSlots.forEach(slot => {
        // Extract time range (e.g., "8:00 - 9:00")
        const timeRangeText = slot.textContent.trim().split(/[<\n]/)[0].trim();
        const startTime = timeRangeText.split(' - ')[0].trim();
        
        // Check if this time slot is booked
        const isBooked = bookedSlotsForDay.some(bookedSlot => {
            const bookedStartTime = bookedSlot.startTime.split(':').slice(0, 2).join(':');
            return bookedStartTime === startTime || bookedStartTime.includes(startTime);
        });
        
        // If booked, mark as booked and continue to next slot
        if (isBooked) {
            slot.classList.remove('available', 'unavailable');
            slot.classList.add('booked');
            slot.innerHTML = `${timeRangeText}<i class="fas fa-calendar-check"></i>`;
            // Make it non-clickable by removing the click event
            slot.style.pointerEvents = 'none';
            return;
        }
        
        // If not booked, check if it's available
        const isInBackendData = initialAvailableSlotsForDay.some(dbSlot => {
            const dbStartTime = dbSlot.startTime.split(':').slice(0, 2).join(':');
            return dbStartTime === startTime || dbStartTime.includes(startTime);
        });
        
        // Check if this time slot exists in the current "All Available Slots" section
        const isInAllAvailableSlots = allAvailableSlots.some(availableSlot => {
            const slotDate = availableSlot.querySelector('.slot-date').textContent;
            const slotTime = availableSlot.querySelector('.slot-time').textContent;
            return slotDate === formattedDateDisplay && slotTime.startsWith(startTime);
        });
        
        // Update slot appearance (only if not booked)
        slot.classList.remove('available', 'unavailable', 'booked');
        slot.style.pointerEvents = 'auto'; // Re-enable clicks for non-booked slots
        
        if (isInBackendData || isInAllAvailableSlots) {
            slot.classList.add('available');
            slot.innerHTML = `${timeRangeText}<i class="fas fa-check-circle"></i>`;
        } else {
            slot.classList.add('unavailable');
            slot.innerHTML = `${timeRangeText}<i class="fas fa-times-circle"></i>`;
        }
    });
}

// Add a new function to populate booked sessions


// Function to populate all available slots from the database
function populateAllAvailableSlots() {
    console.log('Populating all available slots:', coachAvailability);
    
    if (!coachAvailability || coachAvailability.length === 0) {
        console.log('No availability data to display');
        return; // No data to display
    }
    
    // Hide empty message
    const emptyMessage = document.querySelector('.slots-empty-message');
    if (emptyMessage) {
        emptyMessage.style.display = 'none';
    }
    
    // Add each available slot to the list
    const slotsList = document.querySelector('.slots-list');
    
    coachAvailability.forEach(slot => {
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
        slotItem.dataset.coachId = slot.coachId;
        slotItem.dataset.date = slot.date;
        slotItem.dataset.startTime = startTime;
        slotItem.innerHTML = `
            <span class="slot-date">${formattedDate}</span>
            <span class="slot-time">${startTime} - ${endTime}</span>
            <i class="fas fa-times remove-slot"></i>
        `;
        
        // Add enhanced remove functionality that also updates time slots
        slotItem.querySelector('.remove-slot').addEventListener('click', function() {
            // Format the date from the dataset for comparison
            const slotDateObj = new Date(slot.date);
            
            // Update the corresponding time slot if the current date is selected
            if (selectedDate && 
                selectedDate.getFullYear() === slotDateObj.getFullYear() &&
                selectedDate.getMonth() === slotDateObj.getMonth() &&
                selectedDate.getDate() === slotDateObj.getDate()) {
                
                // Find the matching time slot and update it
                const timeSlots = document.querySelectorAll('#time-slots .time-slot-button');
                timeSlots.forEach(timeSlot => {
                    const slotTimeText = timeSlot.textContent.trim().split(/[<\n]/)[0].trim();
                    const slotStartTime = slotTimeText.split(' - ')[0].trim();
                    
                    if (slotStartTime === startTime) {
                        timeSlot.classList.remove('available');
                        timeSlot.classList.add('unavailable');
                        timeSlot.innerHTML = `${slotTimeText}<i class="fas fa-times-circle"></i>`;
                    }
                });
            }
            
            // Remove the slot item
            slotItem.remove();
            
            // Show empty message if no slots remain
            if (document.querySelector('.slots-list').children.length === 0) {
                document.querySelector('.slots-empty-message').style.display = 'block';
            }
        });
        
        slotsList.appendChild(slotItem);
    });
}

    // Month navigation
    prevMonthBtn.addEventListener('click', function() {
        console.log("Previous month clicked");
        currentMonth--;
        if (currentMonth < 0) {
            currentMonth = 11;
            currentYear--;
        }
        console.log(`Navigating to ${getMonthName(currentMonth)} ${currentYear}`);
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
    
    // Recurring pattern functionality
    const recurringDays = document.querySelectorAll('#recurring-patterns .time-slot-button');
    recurringDays.forEach(day => {
        day.addEventListener('click', function() {
            this.classList.toggle('available');
            if (this.classList.contains('available')) {
                this.innerHTML += '<i class="fas fa-check-circle"></i>';
            } else {
                const iconElement = this.querySelector('i');
                if (iconElement) {
                    iconElement.remove();
                }
            }
        });
    });
    
    // Add recurring slots to available slots list
document.querySelector('.add-recurring-slots')?.addEventListener('click', function() {
    // Get date range inputs
    const startDateInput = document.getElementById('start-date');
    const endDateInput = document.getElementById('end-date');
    
    // Validate date range
    if (!startDateInput.value || !endDateInput.value) {
        alert('Please select both start and end dates for the recurring pattern');
        return;
    }
    
    const startDate = new Date(startDateInput.value);
    const endDate = new Date(endDateInput.value);
    
    // Validate date order
    if (startDate > endDate) {
        alert('Start date must be before end date');
        return;
    }
    
    // Get selected days and times
    const selectedDays = document.querySelectorAll('#recurring-patterns .time-slots .time-slot-button.available');
    const selectedTimes = document.querySelectorAll('#recurring-patterns .time-selection-container:nth-child(2) .time-slots .time-slot-button.available');
    
    // Validate selections
    if (selectedDays.length === 0) {
        alert('Please select at least one day of the week');
        return;
    }
    
    if (selectedTimes.length === 0) {
        alert('Please select at least one time slot');
        return;
    }
    
    // Hide empty message if visible
    const emptyMessage = document.querySelector('.slots-empty-message');
    if (emptyMessage) {
        emptyMessage.style.display = 'none';
    }
    
    // Create array of selected day indices (0 = Sunday, 1 = Monday, etc.)
    const selectedDayIndices = Array.from(selectedDays).map(day => {
        const dayText = day.textContent.trim();
        const daysOfWeek = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        return daysOfWeek.indexOf(dayText);
    });
    
    // Create array of all dates in the range that match the selected days
    const recurringDates = [];
    for (let d = new Date(startDate); d <= endDate; d.setDate(d.getDate() + 1)) {
        if (selectedDayIndices.includes(d.getDay())) {
            recurringDates.push(new Date(d));
        }
    }
    
    // Add each date and time combination to the list
    const slotsList = document.querySelector('.slots-list');
    let addedCount = 0;
    
    recurringDates.forEach(date => {
        const formattedDateDb = `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}-${String(date.getDate()).padStart(2, '0')}`;
        const formattedDateDisplay = date.toLocaleDateString('en-US', {month: 'short', day: 'numeric', year: 'numeric'});
        
        selectedTimes.forEach(timeButton => {
            const timeText = timeButton.textContent.trim();
            const startTime = timeText.split(' - ')[0].trim();
            
            // Check if this slot already exists
            const existingSlots = Array.from(slotsList.querySelectorAll('.slot-item'));
            const isDuplicate = existingSlots.some(existingSlot => {
                const existingDate = existingSlot.querySelector('.slot-date').textContent;
                const existingTime = existingSlot.querySelector('.slot-time').textContent;
                return existingDate === formattedDateDisplay && existingTime.startsWith(startTime);
            });
            
            // Skip if already exists
            if (isDuplicate) {
                console.log(`Skipping duplicate slot: ${formattedDateDisplay} at ${startTime}`);
                return;
            }
            
            // Create slot item
            const slotItem = document.createElement('div');
            slotItem.className = 'slot-item';
            slotItem.dataset.date = formattedDateDb;
            slotItem.dataset.startTime = startTime;
            slotItem.innerHTML = `
                <span class="slot-date">${formattedDateDisplay}</span>
                <span class="slot-time">${timeText}</span>
                <i class="fas fa-times remove-slot"></i>
            `;
            
            // Add remove functionality
            slotItem.querySelector('.remove-slot').addEventListener('click', function() {
                // If the slot's date is currently selected, update the corresponding time slot
                if (selectedDate && 
                    selectedDate.getFullYear() === date.getFullYear() &&
                    selectedDate.getMonth() === date.getMonth() &&
                    selectedDate.getDate() === date.getDate()) {
                    
                    // Find and update the matching time slot
                    const timeSlots = document.querySelectorAll('#time-slots .time-slot-button');
                    timeSlots.forEach(timeSlot => {
                        const slotTimeText = timeSlot.textContent.trim().split(/[<\n]/)[0].trim();
                        const slotStartTime = slotTimeText.split(' - ')[0].trim();
                        
                        if (slotStartTime === startTime) {
                            timeSlot.classList.remove('available');
                            timeSlot.classList.add('unavailable');
                            timeSlot.innerHTML = `${slotTimeText}<i class="fas fa-times-circle"></i>`;
                        }
                    });
                }
                
                // Remove the slot item
                slotItem.remove();
                
                // Show empty message if no slots remain
                if (document.querySelector('.slots-list').children.length === 0) {
                    document.querySelector('.slots-empty-message').style.display = 'block';
                }
            });
            
            slotsList.appendChild(slotItem);
            addedCount++;
        });
    });
    
    if (addedCount <= 0) {
        /* alert(`Added ${addedCount} recurring slots successfully!`); */
        alert('No new slots were selected. They may already exist in your availability.');
    }
});
    
    // Clear all time slots
    document.querySelectorAll('.clear-all').forEach(button => {
        button.addEventListener('click', function() {
            const container = this.closest('form');
            const timeSlots = container.querySelectorAll('.time-slot-button');
            
            timeSlots.forEach(slot => {
                slot.classList.remove('available');
                slot.classList.add('unavailable');
                
                // Update icon if present
                if (slot.querySelector('i')) {
                    slot.innerHTML = `${slot.textContent.split('<')[0]}<i class="fas fa-times-circle"></i>`;
                }
            });
        });
    });
    
    // Save availability function
document.querySelector('.save-availability').addEventListener('click', function(e) {
    e.preventDefault();
    
    // Get all current slots from the UI (exclude booked sessions)
    const slotItems = Array.from(document.querySelectorAll('.slot-item:not(.booked)'));
    
    if (slotItems.length === 0 && coachAvailability.length === 0) {
        alert('No changes to save');
        return;
    }
    
    // Collect all slot data from the UI
    const currentSlots = slotItems.map(item => {
        // Get date from the UI in YYYY-MM-DD format
        const dateText = item.dataset.date; // Already in YYYY-MM-DD format from dataset
        
        // Get time from the UI (HH:MM format)
        const timeText = item.querySelector('.slot-time').textContent;
        const startTime = timeText.split(' - ')[0].trim();
        
        return {
            date: dateText,
            startTime: startTime,
            coachId: item.dataset.coachId || '<?php echo isset($_SESSION["user_id"]) ? $_SESSION["user_id"] : ""; ?>'
        };
    });
    
    // Determine which slots to add (in UI but not in DB)
    const slotsToAdd = currentSlots.filter(uiSlot => {
        return !coachAvailability.some(dbSlot => 
            dbSlot.date === uiSlot.date && 
            dbSlot.startTime.startsWith(uiSlot.startTime)
        );
    });
    
    // Determine which slots to delete (in DB but not in UI)
    const slotsToDelete = coachAvailability.filter(dbSlot => {
        const dbStartTime = dbSlot.startTime.split(':').slice(0, 2).join(':');
        return !currentSlots.some(uiSlot => 
            dbSlot.date === uiSlot.date && 
            dbStartTime === uiSlot.startTime
        );
    });
    
    console.log('Current slots in UI:', currentSlots);
    console.log('Slots to add to DB:', slotsToAdd);
    console.log('Slots to delete from DB:', slotsToDelete);
    
    // Prepare data for AJAX request
    const requestData = {
        availability: {
            add: slotsToAdd,
            delete: slotsToDelete
        }
    };
    
    // Send AJAX request to server
    fetch('/GPA-FrontEnd/CoachAvailability/update', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(requestData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Availability saved successfully!');
            // Update the coachAvailability variable to reflect current state
            coachAvailability = currentSlots.map(slot => ({
                coachId: slot.coachId,
                date: slot.date,
                startTime: slot.startTime
            }));
        } else {
            alert('Error saving availability: ' + (data.message || 'Unknown error'));
        }
    })
    .catch(error => {
        console.error('Error saving availability:', error);
        alert('Error saving availability. Please try again.');
    });
});
    
    // Clear recurring selections
    document.querySelector('.clear-recurring')?.addEventListener('click', function() {
        const recurringDays = document.querySelectorAll('#recurring-patterns .time-slot-button');
        recurringDays.forEach(day => {
            day.classList.remove('available');
            const iconElement = day.querySelector('i');
            if (iconElement) {
                iconElement.remove();
            }
        });
    });
    
    
    
    // Call the function after initializing the calendar
    initCalendar();
    populateAllAvailableSlots();
    populateBookedSessions();
});