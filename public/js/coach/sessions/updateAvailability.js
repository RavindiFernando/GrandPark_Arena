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
    
        // If we're viewing the current month and year, select today's date
        if (currentMonth === today.getMonth() && currentYear === today.getFullYear()) {
            const dayElements = document.querySelectorAll('.calendar-day');
            dayElements.forEach(dayEl => {
                if (parseInt(dayEl.textContent) === today.getDate() && !dayEl.classList.contains('past-date')) {
                    dayEl.classList.add('selected');
                    selectedDate = new Date(currentYear, currentMonth, today.getDate());
                    selectedDateDisplay.textContent = formatDate(selectedDate);
                    
                    // When selecting today, fetch time slots to ensure past time slots are properly handled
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
                    
                    fetchTimeSlots(selectedDate);
                });
                
            }
            
            calendarGrid.appendChild(dayElement);
        }
    }
    function getMonthName(monthIndex) {
        const months = ['January', 'February', 'March', 'April', 'May', 'June', 
                        'July', 'August', 'September', 'October', 'November', 'December'];
        return months[monthIndex];
    }
    
    function formatDate(date) {
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        return date.toLocaleDateString('en-US', options);
    }

    function sortSlotsByTime(slots) {
        return slots.sort((a, b) => {

            const timeA = a.dataset.startTime;
            const timeB = b.dataset.startTime;
            
            const [hoursA, minutesA] = timeA.split(':').map(Number);
            const [hoursB, minutesB] = timeB.split(':').map(Number);
            
            const totalMinutesA = hoursA * 60 + minutesA;
            const totalMinutesB = hoursB * 60 + minutesB;
            
            return totalMinutesA - totalMinutesB; 
        });
    }

    function reorderAllAvailableSlots() {
        const slotsList = document.querySelector('.slots-list');
        const allSlots = Array.from(slotsList.querySelectorAll('.slot-item'));
        
        if (allSlots.length <= 0) {
            return; 
        }
        
        const slotsByDate = {};
        
        allSlots.forEach(slot => {
            const dateObj = new Date(slot.dataset.date);
            const dateKey = slot.dataset.date; // Using YYYY-MM-DD as key
            
            if (!slotsByDate[dateKey]) {
                const formattedDate = dateObj.toLocaleDateString('en-US', {
                    weekday: 'long',
                    month: 'long', 
                    day: 'numeric', 
                    year: 'numeric'
                });
                
                slotsByDate[dateKey] = {
                    formattedDate: formattedDate,
                    dateObj: dateObj,
                    slots: []
                };
            }
            
            slotsByDate[dateKey].slots.push(slot);
        });
        
        Object.keys(slotsByDate).forEach(dateKey => {
            slotsByDate[dateKey].slots = sortSlotsByTime(slotsByDate[dateKey].slots);
        });
        
        const sortedDates = Object.keys(slotsByDate).sort((a, b) => {
            return new Date(a) - new Date(b);
        });
        
        slotsList.innerHTML = '';
        
        sortedDates.forEach(dateKey => {
            const dateGroup = slotsByDate[dateKey];
            const slotsCount = dateGroup.slots.length;
            
            const dateGroupElement = document.createElement('div');
            dateGroupElement.className = 'date-group';
            
            const dateHeader = document.createElement('div');
            dateHeader.className = 'date-group-header';
            dateHeader.innerHTML = `
                <span class="date-group-title">${dateGroup.formattedDate}</span>
                <span class="date-group-count">${slotsCount} slot${slotsCount !== 1 ? 's' : ''}</span>
                <i class="fas fa-chevron-down date-group-toggle"></i>
            `;
            
            const slotsContainer = document.createElement('div');
            slotsContainer.className = 'date-group-slots';
            
            const innerSlotsContainer = document.createElement('div');
            innerSlotsContainer.className = 'date-slots-container';
            
            dateGroup.slots.forEach(slot => {
                innerSlotsContainer.appendChild(slot);
            });
            
            slotsContainer.appendChild(innerSlotsContainer);
            dateGroupElement.appendChild(dateHeader);
            dateGroupElement.appendChild(slotsContainer);
            slotsList.appendChild(dateGroupElement);
            
            dateHeader.addEventListener('click', function() {
                const toggle = this.querySelector('.date-group-toggle');
                const slotsSection = this.nextElementSibling;
                
                toggle.classList.toggle('expanded');
                slotsSection.classList.toggle('expanded');
            });
        });
        
        if (sortedDates.length > 0) {
            const firstGroup = slotsList.querySelector('.date-group');
            if (firstGroup) {
                const toggle = firstGroup.querySelector('.date-group-toggle');
                const slotsSection = firstGroup.querySelector('.date-group-slots');
                
                toggle.classList.add('expanded');
                slotsSection.classList.add('expanded');
            }
        }
    }

    document.querySelectorAll('#time-slots').forEach(container => {
        container.addEventListener('click', function(e) {
            if (e.target.classList.contains('time-slot-button')) {
                const slot = e.target;
                
                // Skip if slot is marked as past-date or booked
                if (slot.classList.contains('past-date') || slot.classList.contains('booked')) {
                    return;
                }
                
                const timeText = slot.textContent.trim().split(/[<\n]/)[0].trim();
                
                if (!selectedDate) {
                    showCustomAlert('Please select a date first');
                    return;
                }
                
                // Get current date and time
                const now = new Date();
                const today = new Date();
                today.setHours(0, 0, 0, 0);
                
                const isToday = selectedDate.getFullYear() === today.getFullYear() && 
                                selectedDate.getMonth() === today.getMonth() && 
                                selectedDate.getDate() === today.getDate();
                
                if (isToday) {
                    const startTime = timeText.split(' - ')[0].trim();
                    const [hours, minutes] = startTime.split(':').map(Number);
                    const slotTime = new Date();
                    slotTime.setHours(hours, minutes, 0, 0);
                    
                    if (slotTime < now) {
                        showCustomAlert('Cannot select a time slot that is in the past');
                        return;
                    }
                }
                
                const formattedDateDb = `${selectedDate.getFullYear()}-${String(selectedDate.getMonth() + 1).padStart(2, '0')}-${String(selectedDate.getDate()).padStart(2, '0')}`;
                const formattedDateDisplay = selectedDate.toLocaleDateString('en-US', {month: 'short', day: 'numeric', year: 'numeric'});
                const startTime = timeText.split(' - ')[0].trim();
                
                let dateGroup = findOrCreateDateGroup(selectedDate, formattedDateDb);
                
                const slotsContainer = dateGroup.querySelector('.date-slots-container');
                const existingSlot = Array.from(slotsContainer.querySelectorAll('.slot-item')).find(item => {
                    const slotTime = item.querySelector('.slot-time').textContent;
                    return slotTime.startsWith(startTime);
                });
                
                if (slot.classList.contains('available')) {
                    slot.classList.remove('available');
                    slot.classList.add('unavailable');
                    slot.innerHTML = `${timeText}<i class="fas fa-times-circle"></i>`;
                    
                    if (existingSlot) {
                        existingSlot.remove();
                        
                        const remainingSlots = slotsContainer.querySelectorAll('.slot-item').length;
                        if (remainingSlots === 0) {
                            dateGroup.remove();
                        } else {
                            const countElement = dateGroup.querySelector('.date-group-count');
                            if (countElement) {
                                countElement.textContent = `${remainingSlots} slot${remainingSlots !== 1 ? 's' : ''}`;
                            }
                        }
                        
                        if (document.querySelector('.slots-list').children.length === 0) {
                            document.querySelector('.slots-empty-message').style.display = 'block';
                        }
                    }
                } else {
                    slot.classList.remove('unavailable');
                    slot.classList.add('available');
                    slot.innerHTML = `${timeText}<i class="fas fa-check-circle"></i>`;
                    
                    if (!existingSlot) {
                        const emptyMessage = document.querySelector('.slots-empty-message');
                        if (emptyMessage) {
                            emptyMessage.style.display = 'none';
                        }
                        
                        const slotItem = document.createElement('div');
                        slotItem.className = 'slot-item';
                        slotItem.dataset.date = formattedDateDb;
                        slotItem.dataset.startTime = startTime;
                        slotItem.innerHTML = `
                            <span class="slot-date">${formattedDateDisplay}</span>
                            <span class="slot-time">${timeText}</span>
                            <i class="fas fa-times remove-slot"></i>
                        `;
                        
                        slotItem.querySelector('.remove-slot').addEventListener('click', function(e) {

                            e.stopPropagation();
                            
                            if (selectedDate && 
                                selectedDate.getFullYear() === parseInt(formattedDateDb.split('-')[0]) &&
                                selectedDate.getMonth() + 1 === parseInt(formattedDateDb.split('-')[1]) &&
                                selectedDate.getDate() === parseInt(formattedDateDb.split('-')[2])) {
                                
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
                            
                            slotItem.remove();
                            
                            const groupElement = this.closest('.date-group');
                            if (groupElement) {
                                const slotsContainer = groupElement.querySelector('.date-slots-container');
                                const remainingSlots = slotsContainer.querySelectorAll('.slot-item').length;
                                
                                if (remainingSlots === 0) {
                                    groupElement.remove();
                                } else {
                                    const countElement = groupElement.querySelector('.date-group-count');
                                    if (countElement) {
                                        countElement.textContent = `${remainingSlots} slot${remainingSlots !== 1 ? 's' : ''}`;
                                    }
                                }
                            }
                            
                            if (document.querySelector('.slots-list').children.length === 0) {
                                document.querySelector('.slots-empty-message').style.display = 'block';
                            }
                        });
                        
                        slotsContainer.appendChild(slotItem);
                        
                        const totalSlots = slotsContainer.querySelectorAll('.slot-item').length;
                        const countElement = dateGroup.querySelector('.date-group-count');
                        if (countElement) {
                            countElement.textContent = `${totalSlots} slot${totalSlots !== 1 ? 's' : ''}`;
                        }
                        
                        sortSlotsInGroup(slotsContainer);
                        
                        const slotsSection = dateGroup.querySelector('.date-group-slots');
                        const toggle = dateGroup.querySelector('.date-group-toggle');
                        if (slotsSection && toggle) {
                            toggle.classList.add('expanded');
                            slotsSection.classList.add('expanded');
                        }
                    }
                }
            }
        });
    });
    
    function fetchTimeSlots(date) {
        console.log(`Fetching time slots for ${formatDate(date)}`);
        
        const now = new Date();
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        
        const isPastDate = date < today;
        
        const isToday = date.getFullYear() === today.getFullYear() && 
                        date.getMonth() === today.getMonth() && 
                        date.getDate() === today.getDate();
        
        const formattedDate = `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}-${String(date.getDate()).padStart(2, '0')}`;
        const formattedDateDisplay = date.toLocaleDateString('en-US', {month: 'short', day: 'numeric', year: 'numeric'});
        
        const allAvailableSlots = Array.from(document.querySelectorAll('.slots-list .slot-item'));
        
        const initialAvailableSlotsForDay = coachAvailability.filter(slot => {
            return slot.date === formattedDate;
        });
        
        const bookedSlotsForDay = bookedSessions.filter(slot => {
            return slot.date === formattedDate;
        });
        
        console.log('Initial available slots for selected day:', initialAvailableSlotsForDay);
        console.log('Booked slots for selected day:', bookedSlotsForDay);
        
        const timeSlots = document.querySelectorAll('#time-slots .time-slot-button');
        timeSlots.forEach(slot => {
            const timeRangeText = slot.textContent.trim().split(/[<\n]/)[0].trim();
            const startTime = timeRangeText.split(' - ')[0].trim();
            
            if (isPastDate) {
                slot.classList.remove('available', 'unavailable', 'booked');
                slot.classList.add('past-date');
                slot.innerHTML = `${timeRangeText}<i class="fas fa-calendar-times"></i>`;
                slot.style.pointerEvents = 'none';
                return;
            }
            
            if (isToday) {
                const [hours, minutes] = startTime.split(':').map(Number);
                const slotTime = new Date();
                slotTime.setHours(hours, minutes, 0, 0);
                
                if (slotTime < now) {
                    slot.classList.remove('available', 'unavailable', 'booked');
                    slot.classList.add('past-date');
                    slot.innerHTML = `${timeRangeText}<i class="fas fa-calendar-times"></i>`;
                    slot.style.pointerEvents = 'none';
                    return;
                }
            }
            
            const isBooked = bookedSlotsForDay.some(bookedSlot => {
                const bookedStartTime = bookedSlot.startTime.split(':').slice(0, 2).join(':');
                return bookedStartTime === startTime || bookedStartTime.includes(startTime);
            });
            
            if (isBooked) {
                slot.classList.remove('available', 'unavailable', 'past-date');
                slot.classList.add('booked');
                slot.innerHTML = `${timeRangeText}<i class="fas fa-calendar-check"></i>`;
                slot.style.pointerEvents = 'none';
                return;
            }
            
            const isInBackendData = initialAvailableSlotsForDay.some(dbSlot => {
                const dbStartTime = dbSlot.startTime.split(':').slice(0, 2).join(':');
                return dbStartTime === startTime || dbStartTime.includes(startTime);
            });
            
            const isInAllAvailableSlots = allAvailableSlots.some(availableSlot => {
                const slotDate = availableSlot.querySelector('.slot-date').textContent;
                const slotTime = availableSlot.querySelector('.slot-time').textContent;
                return slotDate === formattedDateDisplay && slotTime.startsWith(startTime);
            });
            
            slot.classList.remove('available', 'unavailable', 'booked', 'past-date');
            slot.style.pointerEvents = 'auto'; 
            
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

    function populateAllAvailableSlots() {
        console.log('Populating all available slots:', coachAvailability);
        
        if (!coachAvailability || coachAvailability.length === 0) {
            console.log('No availability data to display');
            return; // No data to display
        }
        
        // Get today's date at midnight for accurate date comparison
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        
        const slotsList = document.querySelector('.slots-list');
        let futureSlotCount = 0;
        
        coachAvailability.forEach(slot => {
            const slotDate = new Date(slot.date);
            slotDate.setHours(0, 0, 0, 0); 
            
            if (slotDate < today) {
                console.log(`Skipping past slot: ${slot.date} at ${slot.startTime}`);
                return;
            }
            
            futureSlotCount++;
            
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
            slotItem.querySelector('.remove-slot').addEventListener('click', function(e) {

                e.stopPropagation();
                
                const slotDateObj = new Date(slot.date);
                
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
                
                // Update slot count or remove group if empty
                const groupElement = this.closest('.date-group');
                if (groupElement) {
                    const slotsContainer = groupElement.querySelector('.date-slots-container');
                    const remainingSlots = slotsContainer.querySelectorAll('.slot-item').length;
                    
                    if (remainingSlots === 0) {
                        // If this was the last slot in the group, remove the entire group
                        groupElement.remove();
                    } else {
                        // Otherwise update the count
                        const countElement = groupElement.querySelector('.date-group-count');
                        if (countElement) {
                            countElement.textContent = `${remainingSlots} slot${remainingSlots !== 1 ? 's' : ''}`;
                        }
                    }
                }
                
                if (document.querySelector('.slots-list').children.length === 0) {
                    document.querySelector('.slots-empty-message').style.display = 'block';
                }
            });
            
            slotsList.appendChild(slotItem);
        });
        
        const emptyMessage = document.querySelector('.slots-empty-message');
        if (emptyMessage) {
            if (futureSlotCount > 0) {
                emptyMessage.style.display = 'none';
            } else {
                emptyMessage.style.display = 'block';
            }
        }
        
        reorderAllAvailableSlots();
    }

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
    
document.querySelector('.add-recurring-slots')?.addEventListener('click', function() {

    const startDateInput = document.getElementById('start-date');
    const endDateInput = document.getElementById('end-date');
    
    if (!startDateInput.value || !endDateInput.value) {
        showCustomAlert('Please select both start and end dates for the recurring pattern');
        return;
    }
    
    const startDate = new Date(startDateInput.value);
    const endDate = new Date(endDateInput.value);
    
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    
    if (startDate < today) {
        showCustomAlert('Start date cannot be in the past. Please select a future date.');
        return;
    }
    
    if (startDate > endDate) {
        showCustomAlert('Start date must be before end date');
        return;
    }
    
    const selectedDays = document.querySelectorAll('#recurring-patterns .time-slots .time-slot-button.available');
    const selectedTimes = document.querySelectorAll('#recurring-patterns .time-selection-container:nth-child(2) .time-slots .time-slot-button.available');
    
    if (selectedDays.length === 0) {
        showCustomAlert('Please select at least one day of the week');
        return;
    }
    
    if (selectedTimes.length === 0) {
        showCustomAlert('Please select at least one time slot');
        return;
    }
    
    const emptyMessage = document.querySelector('.slots-empty-message');
    if (emptyMessage) {
        emptyMessage.style.display = 'none';
    }
    
    const selectedDayIndices = Array.from(selectedDays).map(day => {
        const dayText = day.textContent.trim();
        const daysOfWeek = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        return daysOfWeek.indexOf(dayText);
    });
    
    const recurringDates = [];
    for (let d = new Date(startDate); d <= endDate; d.setDate(d.getDate() + 1)) {
        // Only include dates on or after today
        if (d >= today && selectedDayIndices.includes(d.getDay())) {
            recurringDates.push(new Date(d));
        }
    }
    
    const slotsList = document.querySelector('.slots-list');
    let addedCount = 0;
    
    recurringDates.forEach(date => {
        const formattedDateDb = `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}-${String(date.getDate()).padStart(2, '0')}`;
        const formattedDateDisplay = date.toLocaleDateString('en-US', {month: 'short', day: 'numeric', year: 'numeric'});
        
        selectedTimes.forEach(timeButton => {
            const timeText = timeButton.textContent.trim();
            const startTime = timeText.split(' - ')[0].trim();
            
            const existingSlots = Array.from(slotsList.querySelectorAll('.slot-item'));
            const isDuplicate = existingSlots.some(existingSlot => {
                const existingDate = existingSlot.querySelector('.slot-date').textContent;
                const existingTime = existingSlot.querySelector('.slot-time').textContent;
                return existingDate === formattedDateDisplay && existingTime.startsWith(startTime);
            });
            
            if (isDuplicate) {
                console.log(`Skipping duplicate slot: ${formattedDateDisplay} at ${startTime}`);
                return;
            }
            
            const slotItem = document.createElement('div');
            slotItem.className = 'slot-item';
            slotItem.dataset.date = formattedDateDb;
            slotItem.dataset.startTime = startTime;
            slotItem.innerHTML = `
                <span class="slot-date">${formattedDateDisplay}</span>
                <span class="slot-time">${timeText}</span>
                <i class="fas fa-times remove-slot"></i>
            `;
            
            slotItem.querySelector('.remove-slot').addEventListener('click', function() {
                if (selectedDate && 
                    selectedDate.getFullYear() === date.getFullYear() &&
                    selectedDate.getMonth() === date.getMonth() &&
                    selectedDate.getDate() === date.getDate()) {
                    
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
                
                slotItem.remove();
                
                if (document.querySelector('.slots-list').children.length === 0) {
                    document.querySelector('.slots-empty-message').style.display = 'block';
                }
            });
            
            slotsList.appendChild(slotItem);
            addedCount++;
        });
    });
    
    if (addedCount <= 0) {
        showCustomAlert('No new slots were added. The dates may be in the past or slots may already exist in your availability.');
    } else {
        showCustomAlert(`Added ${addedCount} recurring slots successfully!`);
    }
    reorderAllAvailableSlots();
});
    
document.querySelector('.clear-all-day').addEventListener('click', function() {
    if (!selectedDate) {
        showCustomAlert('Please select a date first');
        return;
    }
    
    const formattedDateDb = `${selectedDate.getFullYear()}-${String(selectedDate.getMonth() + 1).padStart(2, '0')}-${String(selectedDate.getDate()).padStart(2, '0')}`;
    const formattedDateDisplay = selectedDate.toLocaleDateString('en-US', {
        weekday: 'long',
        month: 'long', 
        day: 'numeric', 
        year: 'numeric'
    });
    
    const availableSlots = document.querySelectorAll('#time-slots .time-slot-button.available');
    
    availableSlots.forEach(slot => {
        const timeText = slot.textContent.trim().split(/[<\n]/)[0].trim();
        slot.classList.remove('available');
        slot.classList.add('unavailable');
        slot.innerHTML = `${timeText}<i class="fas fa-times-circle"></i>`;
    });
    
    const dateGroups = document.querySelectorAll('.date-group');
    let dateGroupToRemove = null;
    
    dateGroups.forEach(group => {
        const titleElement = group.querySelector('.date-group-title');
        if (titleElement && titleElement.textContent === formattedDateDisplay) {
            dateGroupToRemove = group;
        }
    });
    
    if (dateGroupToRemove) {
        dateGroupToRemove.remove();
    }
    
    if (document.querySelector('.slots-list').children.length === 0) {
        document.querySelector('.slots-empty-message').style.display = 'block';
    }
});

document.querySelector('.save-availability').addEventListener('click', function(e) {
    e.preventDefault();
    
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    
    const slotItems = Array.from(document.querySelectorAll('.slot-item:not(.booked)'));
    
    const currentSlots = slotItems
        .filter(item => {
            const slotDate = new Date(item.dataset.date);
            return slotDate >= today;
        })
        .map(item => {
            const dateText = item.dataset.date; 
            
            const timeText = item.querySelector('.slot-time').textContent;
            const startTime = timeText.split(' - ')[0].trim();
            
            return {
                date: dateText,
                startTime: startTime,
                coachId: item.dataset.coachId || '<?php echo isset($_SESSION["user_id"]) ? $_SESSION["user_id"] : ""; ?>'
            };
        });
    const futureDbSlots = coachAvailability.filter(dbSlot => {
        const dbDate = new Date(dbSlot.date);
        dbDate.setHours(0, 0, 0, 0);
        return dbDate >= today;
    });
    
    const slotsToAdd = currentSlots.filter(uiSlot => {
        return !futureDbSlots.some(dbSlot => 
            dbSlot.date === uiSlot.date && 
            dbSlot.startTime.startsWith(uiSlot.startTime)
        );
    });
    
    const slotsToDelete = futureDbSlots.filter(dbSlot => {
        const dbStartTime = dbSlot.startTime.split(':').slice(0, 2).join(':');
        return !currentSlots.some(uiSlot => 
            dbSlot.date === uiSlot.date && 
            dbStartTime === uiSlot.startTime
        );
    });
    
    console.log('Current slots in UI (future only):', currentSlots);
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
            
            coachAvailability.length = 0;
            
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
    
    initCalendar();
    populateAllAvailableSlots();
    reorderAllAvailableSlots();
});

function setupDateInputValidation() {
    const startDateInput = document.getElementById('start-date');
    const endDateInput = document.getElementById('end-date');
    
    const today = new Date();
    const year = today.getFullYear();
    const month = String(today.getMonth() + 1).padStart(2, '0');
    const day = String(today.getDate()).padStart(2, '0');
    const todayFormatted = `${year}-${month}-${day}`;
    
    startDateInput.setAttribute('min', todayFormatted);
    endDateInput.setAttribute('min', todayFormatted);
    
    startDateInput.addEventListener('change', function() {
        validateDateInput(this);
        
        if (endDateInput.value && new Date(endDateInput.value) < new Date(this.value)) {
            endDateInput.value = this.value;
        }
        
        endDateInput.setAttribute('min', this.value || todayFormatted);
    });
    
    endDateInput.addEventListener('change', function() {
        validateDateInput(this);
        
        if (startDateInput.value && new Date(this.value) < new Date(startDateInput.value)) {
            this.value = startDateInput.value;
            showCustomAlert('End date cannot be before start date');
        }
    });
    
    function validateDateInput(inputElement) {
        const selectedDate = new Date(inputElement.value);
        const currentDate = new Date();
        currentDate.setHours(0, 0, 0, 0); 
        
        if (selectedDate < currentDate) {
            showCustomAlert('Please select a date today or in the future');
            inputElement.value = '';
        }
    }
}

setupDateInputValidation();

function findOrCreateDateGroup(dateObj, dateDbFormat) {
    const slotsList = document.querySelector('.slots-list');
    
    const formattedDate = dateObj.toLocaleDateString('en-US', {
        weekday: 'long',
        month: 'long', 
        day: 'numeric', 
        year: 'numeric'
    });
    
    const allGroups = slotsList.querySelectorAll('.date-group');
    for (const group of allGroups) {
        const titleEl = group.querySelector('.date-group-title');
        if (titleEl && titleEl.textContent === formattedDate) {
            return group;
        }
    }
    
    const dateGroupElement = document.createElement('div');
    dateGroupElement.className = 'date-group';
    
    const dateHeader = document.createElement('div');
    dateHeader.className = 'date-group-header';
    dateHeader.innerHTML = `
        <span class="date-group-title">${formattedDate}</span>
        <span class="date-group-count">0 slots</span>
        <i class="fas fa-chevron-down date-group-toggle"></i>
    `;
    
    const slotsContainer = document.createElement('div');
    slotsContainer.className = 'date-group-slots';
    
    const innerSlotsContainer = document.createElement('div');
    innerSlotsContainer.className = 'date-slots-container';
    
    slotsContainer.appendChild(innerSlotsContainer);
    dateGroupElement.appendChild(dateHeader);
    dateGroupElement.appendChild(slotsContainer);
    
    dateHeader.addEventListener('click', function() {
        const toggle = this.querySelector('.date-group-toggle');
        const slotsSection = this.nextElementSibling;
        
        toggle.classList.toggle('expanded');
        slotsSection.classList.toggle('expanded');
    });
    
    const dateToInsert = new Date(dateDbFormat);
    let insertBefore = null;
    
    for (const group of allGroups) {
        const sampleSlot = group.querySelector('.slot-item');
        if (sampleSlot) {
            const groupDate = new Date(sampleSlot.dataset.date);
            if (dateToInsert < groupDate) {
                insertBefore = group;
                break;
            }
        }
    }
    
    if (insertBefore) {
        slotsList.insertBefore(dateGroupElement, insertBefore);
    } else {
        slotsList.appendChild(dateGroupElement);
    }
    
    return dateGroupElement;
}

function sortSlotsInGroup(slotsContainer) {
    const slots = Array.from(slotsContainer.querySelectorAll('.slot-item'));
    if (slots.length <= 1) return;
    
    const sortedSlots = sortSlotsByTime(slots);
    
    slotsContainer.innerHTML = '';
    sortedSlots.forEach(slot => {
        slotsContainer.appendChild(slot);
    });
}