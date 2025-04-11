document.addEventListener('DOMContentLoaded', function() {
    const toggleOptions = document.querySelectorAll('.toggle-option');
    const tabContents = document.querySelectorAll('.tab-content');
    
    toggleOptions.forEach(option => {
        option.addEventListener('click', function() {
            const tabId = this.getAttribute('data-tab');

            toggleOptions.forEach(opt => opt.classList.remove('toggle-active'));
            this.classList.add('toggle-active');

            tabContents.forEach(tab => {
                if (tab.id === tabId) {
                    tab.classList.add('active');
                } else {
                    tab.classList.remove('active');
                }
            });
        });
    });
    
    const calendarGrid = document.getElementById('calendar-grid');
    const prevMonthBtn = document.getElementById('prev-month');
    const nextMonthBtn = document.getElementById('next-month');
    const currentMonthDisplay = document.getElementById('current-month');
    const selectedDateDisplay = document.getElementById('selected-date-display');
    const currentDateDisplay = document.querySelector('.current-date');
    const currentMonthYearDisplay = document.querySelector('.current-monthyear');
    
    const today = new Date();
    let currentMonth = today.getMonth();
    let currentYear = today.getFullYear();
    let selectedDate = null;
    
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

    // Function to sort slots by date and time
    function sortSlotsByDateTime(slots) {
        return slots.sort((a, b) => {
            // First, compare dates
            const dateA = new Date(a.dataset.date);
            const dateB = new Date(b.dataset.date);
            
            if (dateA.getTime() !== dateB.getTime()) {
                return dateA - dateB; // Sort by date ascending
            }
            
            // If dates are the same, compare times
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
    function reorderAllAvailableSlots() {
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

    document.querySelectorAll('#time-slots').forEach(container => {
            container.addEventListener('click', function(e) {
                if (e.target.classList.contains('time-slot-button')) {
                    const slot = e.target;
                    const timeText = slot.textContent.trim().split(/[<\n]/)[0].trim();
                    
                    if (!selectedDate) {
                        showCustomAlert('Please select a date first');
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
                            reorderAllAvailableSlots();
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
        reorderAllAvailableSlots();
    }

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
    reorderAllAvailableSlots();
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
        showCustomAlert('Please select both start and end dates for the recurring pattern');
        return;
    }
    
    const startDate = new Date(startDateInput.value);
    const endDate = new Date(endDateInput.value);
    
    // Validate date order
    if (startDate > endDate) {
        showCustomAlert('Start date must be before end date');
        return;
    }
    
    // Get selected days and times
    const selectedDays = document.querySelectorAll('#recurring-patterns .time-slots .time-slot-button.available');
    const selectedTimes = document.querySelectorAll('#recurring-patterns .time-selection-container:nth-child(2) .time-slots .time-slot-button.available');
    
    // Validate selections
    if (selectedDays.length === 0) {
        showCustomAlert('Please select at least one day of the week');
        return;
    }
    
    if (selectedTimes.length === 0) {
        showCustomAlert('Please select at least one time slot');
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
        showCustomAlert('No new slots were selected. They may already exist in your availability.');
    }
    reorderAllAvailableSlots();
});
    
    // Clear all time slots for the selected day
document.querySelector('.clear-all-day').addEventListener('click', function() {
    if (!selectedDate) {
        showCustomAlert('Please select a date first');
        return;
    }
    
    // Format the date for comparison
    const formattedDateDb = `${selectedDate.getFullYear()}-${String(selectedDate.getMonth() + 1).padStart(2, '0')}-${String(selectedDate.getDate()).padStart(2, '0')}`;
    const formattedDateDisplay = selectedDate.toLocaleDateString('en-US', {month: 'short', day: 'numeric', year: 'numeric'});
    
    // Get all available (green) time slots for the selected day
    const availableSlots = document.querySelectorAll('#time-slots .time-slot-button.available');
    
    // Change all available slots to unavailable (red)
    availableSlots.forEach(slot => {
        const timeText = slot.textContent.trim().split(/[<\n]/)[0].trim();
        slot.classList.remove('available');
        slot.classList.add('unavailable');
        slot.innerHTML = `${timeText}<i class="fas fa-times-circle"></i>`;
    });
    
    // Remove corresponding slots from the "All Available Slots" section
    const slotsList = document.querySelector('.slots-list');
    const allSlots = Array.from(slotsList.querySelectorAll('.slot-item:not(.booked)'));
    
    // Find and remove slots for the selected date
    let removedCount = 0;
    allSlots.forEach(slotItem => {
        const slotDate = slotItem.querySelector('.slot-date').textContent;
        
        // Check if this slot belongs to the selected date
        if (slotDate === formattedDateDisplay) {
            slotItem.remove();
            removedCount++;
        }
    });
    
    // Show empty message if no slots remain
    if (document.querySelector('.slots-list').children.length === 0) {
        document.querySelector('.slots-empty-message').style.display = 'block';
    }
    
    // Show feedback to the user
    if (removedCount > 0) {
        console.log(`Removed ${removedCount} slots for ${formattedDateDisplay}`);
    }
    reorderAllAvailableSlots();
});

// Save availability function
document.querySelector('.save-availability').addEventListener('click', function(e) {
    e.preventDefault();
    
    // Get all current slots from the UI (exclude booked sessions)
    const slotItems = Array.from(document.querySelectorAll('.slot-item:not(.booked)'));
    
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
    fetch('/GPA-FrontEnd/CoachAvailability/sync', {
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
            showCustomAlert(data.message || 'Availability updated successfully!');
            
            // Update the coachAvailability array contents without reassigning the variable
            // Clear the existing array
            coachAvailability.length = 0;
            
            // Add the new items
            currentSlots.forEach(slot => {
                coachAvailability.push({
                    coachId: slot.coachId,
                    date: slot.date,
                    startTime: slot.startTime
                });
            });
        } else {
            showCustomAlert('Error: ' + (data.message || 'Unknown error'));
        }
    })
    .catch(error => {
        console.error('Error syncing availability:', error);
        showCustomAlert('Error saving availability. Please try again: ' + error.message);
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
    reorderAllAvailableSlots();
});