<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['Coach'])
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coach Availability Calendar</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/styles.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/coach/sessions/updateAvailability.css?v=<?php echo time(); ?>">
</head>

<body>
<?php include APPROOT . '/views/components/navbar.php'; ?>     

    <div class="main-container">
        <div class="availability-container">
            <h2>Coach Availability</h2>
            <p>Manage your coaching schedule and available timeslots.</p>
            
            <div class="toggle-container">
                <div class="toggle-option toggle-active" data-tab="set-availability">Set Availability</div>
                <div class="toggle-option" data-tab="recurring-patterns">Recurring Patterns</div>
            </div>
            
            <div id="set-availability" class="tab-content active">
                <form id="availability-form">
                    <div class="availability-layout">
                        <div class="calendar-container">
                            <div class="calendar-top">
                                <p class="current-date">Tuesday 27</p><span>,</span><p class="current-monthyear">April 2025</p>
                            </div>
                            <div class="calendar-header">
                                <button id="prev-month" type="button" aria-label="Previous Month">&lt;</button>
                                <p id="current-month" aria-live="polite">April 2025</p>
                                <button id="next-month" type="button" aria-label="Next Month">&gt;</button>
                            </div>
                            <div class="calendar-body">
                                <div class="calendar-weekdays" role="rowgroup">
                                    <div role="columnheader">Sun</div>
                                    <div role="columnheader">Mon</div>
                                    <div role="columnheader">Tue</div>
                                    <div role="columnheader">Wed</div>
                                    <div role="columnheader">Thu</div>
                                    <div role="columnheader">Fri</div>
                                    <div role="columnheader">Sat</div>
                                </div>
                                <div class="calendar-grid" id="calendar-grid" role="grid">

                                </div>
                            </div>
                        </div>
                        

                        <div class="time-selection-container">
                            <div class="time-selection">
                                <h3>Available Time Slots</h3>
                                <p>Select time slots for <span id="selected-date-display">selected date</span></p>
                                
                                <div class="time-slots" id="time-slots">

                                    <button class="time-slot-button available" type="button"> 
                                        08:00 - 09:00
                                        <i class="fas fa-check-circle"></i>
                                    </button>
                                    <button class="time-slot-button available" type="button">
                                        09:00 - 10:00
                                        <i class="fas fa-check-circle"></i>
                                    </button>
                                    <button class="time-slot-button unavailable" type="button">
                                        10:00 - 11:00
                                        <i class="fas fa-times-circle"></i>
                                    </button>
                                    <button class="time-slot-button available" type="button">
                                        11:00 - 12:00
                                        <i class="fas fa-check-circle"></i>
                                    </button>
                                    <button class="time-slot-button available" type="button">
                                        12:00 - 13:00
                                        <i class="fas fa-check-circle"></i>
                                    </button>
                                    <button class="time-slot-button available" type="button">
                                        13:00 - 14:00
                                        <i class="fas fa-check-circle"></i>
                                    </button>
                                    <button class="time-slot-button available" type="button">
                                        14:00 - 15:00
                                        <i class="fas fa-check-circle"></i>
                                    </button>
                                    <button class="time-slot-button available" type="button">
                                        15:00 - 16:00
                                        <i class="fas fa-check-circle"></i>
                                    </button>
                                    <button class="time-slot-button available" type="button">
                                        16:00 - 17:00
                                        <i class="fas fa-check-circle"></i>
                                    </button>
                                    <button class="time-slot-button available" type="button">
                                        17:00 - 18:00
                                        <i class="fas fa-check-circle"></i>
                                    </button>
                                    <button class="time-slot-button available" type="button">
                                        18:00 - 19:00
                                        <i class="fas fa-check-circle"></i>
                                    </button>
                                    <button class="time-slot-button available" type="button">
                                        19:00 - 20:00
                                        <i class="fas fa-check-circle"></i>
                                    </button>
                                    <button class="time-slot-button available" type="button">
                                        20:00 - 21:00
                                        <i class="fas fa-check-circle"></i>
                                    </button>
                                    <button class="time-slot-button available" type="button">
                                        21:00 - 22:00
                                        <i class="fas fa-check-circle"></i>
                                    </button>

                                </div>
                                
                                <div class="button-container">
                                    <button type="button" class="clear-all-day">Clear All</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <div id="recurring-patterns" class="tab-content">
                <form id="recurring-form">
                    <div class="availability-layout">
                        <div class="time-selection-container">
                            <h3>Weekly Recurring Schedule</h3>

                            <div class="date-range-container">
                                <div class="date-field">
                                    <label for="start-date">Start Date</label>
                                    <input type="date" id="start-date" class="date-input">
                                </div>
                                <div class="date-field">
                                    <label for="end-date">End Date</label>
                                    <input type="date" id="end-date" class="date-input">
                                </div>
                            </div>
                            <p>Select days of the week for your regular schedule:</p>
                            
                            
                            
                            <div class="time-slots">
                                <button type="button" class="time-slot-button">Monday</button>
                                <button type="button" class="time-slot-button">Tuesday</button>
                                <button type="button" class="time-slot-button">Wednesday</button>
                                <button type="button" class="time-slot-button">Thursday</button>
                                <button type="button" class="time-slot-button">Friday</button>
                                <button type="button" class="time-slot-button">Saturday</button>
                                <button type="button" class="time-slot-button">Sunday</button>
                            </div>
                        </div>
                        
                        <div class="time-selection-container">
                            <h3>Time Slots</h3>
                            <p>Select specific time slots for your availability:</p>
                            
                            <div class="time-slots">
                                <?php
                                for ($hour = 8; $hour < 22; $hour++) {
                                    $startTime = sprintf("%02d:00", $hour);
                                    $endTime = sprintf("%02d:00", $hour + 1);
                                    echo '<button type="button" class="time-slot-button">' . $startTime . ' - ' . $endTime . '</button>';
                                }
                                ?>
                            </div>
                            
                            <div class="button-container">
                                <button type="button" class="add-recurring-slots">Add Recurring Slots</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="available-slots-panel">
            <h3>All Available Slots</h3>
            <p>Overview of all your availability</p>
            
            <div id="slots-container">
                <div class="slots-empty-message">No availability set yet. Select dates and time slots above.</div>
                <div class="slots-list"></div>
            </div>
            
            <div class="button-container">
                <button type="submit" class="save-availability">Save All Availability</button>
            </div>
        </div>
    </div>

    <script>
    let coachAvailability = <?php echo json_encode(array_map(function($item) {

        return [
            'coachId' => $item->coachId ?? $item['coachId'] ?? null,
            'date' => $item->date ?? $item['date'] ?? null,
            'startTime' => $item->startTime ?? $item['startTime'] ?? $item->start_time ?? $item['start_time'] ?? null,
        ];
    }, $data['availability'] ?? [])); ?>;
    

    const bookedSessions = <?php echo json_encode(array_map(function($item) {

        return [
            'privateSessionId' => $item->privateSessionId ?? $item['privateSessionId'] ?? null,
            'date' => $item->date ?? $item['date'] ?? null,
            'startTime' => $item->startTime ?? $item['startTime'] ?? $item->start_time ?? $item['start_time'] ?? null,
            'status' => $item->status ?? $item['status'] ?? null,
        ];
    }, $data['upcomingSessions'] ?? [])); ?>;
    
    console.log('Coach availability data:', coachAvailability);
    console.log('Booked sessions data:', bookedSessions);
</script>
<script src="/GPA-FrontEnd/public/js/coach/sessions/updateAvailability.js?v=<?php echo time(); ?>"></script>
</body>
</html>
