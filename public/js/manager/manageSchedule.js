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
    let selectedVenue = venueSelect.options[0].value;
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
        
        const firstDay = new Date(currentYear, currentMonth, 1).getDay();
        const daysInMonth = new Date(currentYear, currentMonth + 1, 0).getDate();
        
        for (let i = 0; i < firstDay; i++) {
            const emptyCell = document.createElement('div');
            calendarGrid.appendChild(emptyCell);
        }
        
        for (let day = 1; day <= daysInMonth; day++) {
            const dayElement = document.createElement('div');
            dayElement.className = 'calendar-day';
            dayElement.textContent = day;
            
            const currentDate = new Date(currentYear, currentMonth, day);
            if (currentDate < new Date(today.getFullYear(), today.getMonth(), today.getDate())) {
                dayElement.classList.add('past-date');
            } else {
                dayElement.addEventListener('click', function() {
                    document.querySelectorAll('.calendar-day').forEach(day => {
                        day.classList.remove('selected');
                    });
                    
                    this.classList.add('selected');
                    
                    selectedDate = new Date(currentYear, currentMonth, day);
                    selectedDateDisplay.textContent = formatDate(selectedDate);
                    
                    selectedTimeSlots = [];
                    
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

    function sortSlotsByDateTime(slots) {
        return slots.sort((a, b) => {

            const dateA = new Date(a.dataset.date);
            const dateB = new Date(b.dataset.date);
            
            if (dateA.getTime() !== dateB.getTime()) {
                return dateA - dateB; 
            }
            
            const venueA = a.dataset.venue;
            const venueB = b.dataset.venue;
            
            if (venueA !== venueB) {
                return venueA.localeCompare(venueB); 
            }
            
            const timeA = a.dataset.startTime;
            const timeB = b.dataset.startTime;
            
            const [hoursA, minutesA] = timeA.split(':').map(Number);
            const [hoursB, minutesB] = timeB.split(':').map(Number);
            
            const totalMinutesA = hoursA * 60 + minutesA;
            const totalMinutesB = hoursB * 60 + minutesB;
            
            return totalMinutesA - totalMinutesB; // Sort by time ascending
        });
    }

    function reorderAllBlockedSlots() {
        const slotsList = document.querySelector('.slots-list');
        const allSlots = Array.from(slotsList.querySelectorAll('.slot-item'));
        
        if (allSlots.length <= 1) return; 
        

        const sortedSlots = sortSlotsByDateTime(allSlots);
        
        slotsList.innerHTML = '';
        
        sortedSlots.forEach(slot => {
            slotsList.appendChild(slot);
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        const venueSelect = document.getElementById('venue-select');
        let hasOutdoorOption = false;
        
        for (let i = 0; i < venueSelect.options.length; i++) {
            if (venueSelect.options[i].value === 'Outdoor') {
                hasOutdoorOption = true;
                break;
            }
        }
        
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
        
        const formattedDate = `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}-${String(date.getDate()).padStart(2, '0')}`;
        
        for (let hour = 8; hour < 22; hour++) {
            const startTime = `${hour.toString().padStart(2, '0')}:00`;
            const endTime = `${(hour + 1).toString().padStart(2, '0')}:00`;
            const timeText = `${startTime} - ${endTime}`;
            
            let venues = [];
            
            if (selectedVenue === 'all') {
                const venueSelect = document.getElementById('venue-select');
                venues = Array.from(venueSelect.options)
                    .filter(option => option.value !== 'all')
                    .map(option => option.value);
            } else {
                venues = [selectedVenue];
            }
            
            if (venues.indexOf('Outdoor') === -1 && selectedVenue === 'all') {
                venues.push('Outdoor');
            }
            
            venues.forEach(venue => {
                const isSessionBooked = bookedSessions.some(session => 
                    session.date === formattedDate && 
                    session.startTime.startsWith(startTime) && 
                    session.venue === venue
                );
                
                const isEventBooked = venue === 'Outdoor' && bookedEvents.some(event => {
                    if (event.date !== formattedDate) return false;
                    
                    const eventStartParts = event.startTime.split(':').map(Number);
                    const eventEndParts = event.endTime.split(':').map(Number);
                    const eventStartMinutes = eventStartParts[0] * 60 + (eventStartParts[1] || 0);
                    const eventEndMinutes = eventEndParts[0] * 60 + (eventEndParts[1] || 0);
                    
                    const slotStartMinutes = hour * 60;
                    const slotEndMinutes = (hour + 1) * 60;
                    
                    return (slotStartMinutes < eventEndMinutes) && (slotEndMinutes > eventStartMinutes);
                });
                
                const isBooked = isSessionBooked || isEventBooked;
                
                const isBlocked = blockedSlots.some(slot => 
                    slot.date === formattedDate && 
                    slot.startTime.startsWith(startTime) && 
                    slot.venue === venue 
                );
                
                let blockReason = '';
                if (isBlocked) {
                    const blockedSlot = blockedSlots.find(slot => 
                        slot.date === formattedDate && 
                        slot.startTime.startsWith(startTime) && 
                        slot.venue === venue 
                    );
                    blockReason = blockedSlot ? blockedSlot.reason || '' : '';
                }
                
                const slotButton = document.createElement('button');
                slotButton.type = 'button';
                slotButton.className = 'time-slot-button';
                slotButton.dataset.date = formattedDate;
                slotButton.dataset.startTime = startTime;
                slotButton.dataset.venue = venue;
                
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
                
                if (!isBooked) {
                    slotButton.addEventListener('click', function() {
                        // Toggle selection
                        this.classList.toggle('selected');
                        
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
                            selectedTimeSlots.push(slotInfo);
                        } else {
                            selectedTimeSlots.splice(existingIndex, 1);
                        }
                    });
                }
                
                timeSlots.appendChild(slotButton);
            });
        }
    }

    selectAllBtn.addEventListener('click', function() {
        this.classList.toggle('active');
        
        const availableSlots = document.querySelectorAll('.time-slot-button.available:not(.selected)');
        const selectedSlots = document.querySelectorAll('.time-slot-button.available.selected');
        
        if (availableSlots.length > 0) {
            availableSlots.forEach(slot => {
                slot.click();
            });
            this.textContent = 'Deselect All';
        } else if (selectedSlots.length > 0) {
            selectedSlots.forEach(slot => {
                slot.click();
            });
            this.textContent = 'Select All Available';
        }
    });
    
    function populateAllBlockedSlots() {
        console.log('Populating all blocked slots:', blockedSlots);
        
        const slotsList = document.querySelector('.slots-list');
        slotsList.innerHTML = '';
        
        const emptyMessage = document.querySelector('.slots-empty-message');
        
        const today = new Date();
        today.setHours(0, 0, 0, 0); 
        
        const upcomingBlockedSlots = blockedSlots.filter(slot => {
            const slotDate = new Date(slot.date);
            slotDate.setHours(0, 0, 0, 0);
            
            return slotDate >= today;
        });
        
        if (!upcomingBlockedSlots || upcomingBlockedSlots.length === 0) {
            emptyMessage.style.display = 'block';
            return;
        }
        
        emptyMessage.style.display = 'none';
        
        upcomingBlockedSlots.forEach(slot => {
            const slotDate = new Date(slot.date);
            const formattedDate = slotDate.toLocaleDateString('en-US', {
                month: 'short', 
                day: 'numeric', 
                year: 'numeric'
            });
            
            const startTime = slot.startTime.split(':').slice(0, 2).join(':');
            
            let [hours, minutes] = startTime.split(':').map(num => parseInt(num, 10));
            const endTime = `${(hours + 1).toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}`;
            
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
            
            slotItem.querySelector('.remove-slot').addEventListener('click', function() {
                slotItem.remove();
                
                if (selectedDate && 
                    selectedDate.getFullYear() === slotDate.getFullYear() &&
                    selectedDate.getMonth() === slotDate.getMonth() &&
                    selectedDate.getDate() === slotDate.getDate()) {
                    fetchTimeSlots(selectedDate);
                }
                
                if (document.querySelector('.slots-list').children.length === 0) {
                    document.querySelector('.slots-empty-message').style.display = 'block';
                }
            });
            
            slotsList.appendChild(slotItem);
        });
        
        reorderAllBlockedSlots();
    }
    
document.querySelector('.save-availability').addEventListener('click', function(e) {
    e.preventDefault();
    
    const slotItems = Array.from(document.querySelectorAll('.slots-list .slot-item'));
    
    const currentBlockedSlots = slotItems.map(item => {
        return {
            date: item.dataset.date,
            startTime: item.dataset.startTime,
            venue: item.dataset.venue,
            reason: item.dataset.reason || ''
        };
    });
    
    console.log('Current blocked slots in UI:', currentBlockedSlots);
    
    const today = new Date();
    today.setHours(0, 0, 0, 0); // Start of today
    
    const upcomingDbSlots = blockedSlots.filter(slot => {
        const slotDate = new Date(slot.date);
        slotDate.setHours(0, 0, 0, 0);
        
        return slotDate >= today;
    });
    
    const slotsToAdd = currentBlockedSlots.filter(uiSlot => {
        return !upcomingDbSlots.some(dbSlot => 
            dbSlot.date === uiSlot.date && 
            dbSlot.startTime.startsWith(uiSlot.startTime) &&
            dbSlot.venue === uiSlot.venue
        );
    });
    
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
    
    const requestData = {
        add: slotsToAdd,
        delete: slotsToDelete
    };
    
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
            
            const pastSlots = blockedSlots.filter(slot => {
                const slotDate = new Date(slot.date);
                slotDate.setHours(0, 0, 0, 0);
                return slotDate < today;
            });
            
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
    
    venueSelect.addEventListener('change', function() {
        selectedVenue = this.value;
        currentVenueDisplay.textContent = this.options[this.selectedIndex].text;
        
        if (selectedDate) {
            fetchTimeSlots(selectedDate);
        }
    });

    blockSlotBtn.addEventListener('click', function() {
        if (selectedTimeSlots.length === 0) {
            showCustomAlert('Please select at least one time slot to block');
            return;
        }
        
        reasonModal.style.display = 'block';
    });

    reasonCancel.addEventListener('click', function() {
        reasonModal.style.display = 'none';
    });

    reasonForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const reason = document.getElementById('block-reason').value.trim();
        
        selectedTimeSlots.forEach(slot => {
            slot.reason = reason;
        });
        
        const slotsList = document.querySelector('.slots-list');
        const emptyMessage = document.querySelector('.slots-empty-message');
        
        emptyMessage.style.display = 'none';
        
        selectedTimeSlots.forEach(slot => {
            const existingSlot = Array.from(slotsList.querySelectorAll('.slot-item')).find(item => 
                item.dataset.date === slot.date && 
                item.dataset.startTime === slot.startTime && 
                item.dataset.venue === slot.venue
            );
            
            if (existingSlot) return;
            
            const slotDate = new Date(slot.date);
            const formattedDate = slotDate.toLocaleDateString('en-US', {
                month: 'short', 
                day: 'numeric', 
                year: 'numeric'
            });
            
            // Calculate end time
            let [hours, minutes] = slot.startTime.split(':').map(num => parseInt(num, 10));
            const endTime = `${(hours + 1).toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}`;
            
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
            
            slotItem.querySelector('.remove-slot').addEventListener('click', function() {
                // Remove the slot item
                slotItem.remove();
                
                if (selectedDate && 
                    selectedDate.getFullYear() === slotDate.getFullYear() &&
                    selectedDate.getMonth() === slotDate.getMonth() &&
                    selectedDate.getDate() === slotDate.getDate()) {
                    fetchTimeSlots(selectedDate);
                }
                
                if (document.querySelector('.slots-list').children.length === 0) {
                    document.querySelector('.slots-empty-message').style.display = 'block';
                }
            });
            
            slotsList.appendChild(slotItem);
        });
        
        if (selectedDate) {
            fetchTimeSlots(selectedDate);
        }
        
        selectedTimeSlots = [];
        
        reasonModal.style.display = 'none';
        
        document.getElementById('block-reason').value = '';
        
        reorderAllBlockedSlots();
    });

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
    
    initCalendar();
    populateAllBlockedSlots();
});