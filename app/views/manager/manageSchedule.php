<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['Manager'])
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage System Schedule</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/components/navbar.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/styles.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/manager/manageSchedule.css?v=<?php echo time(); ?>">
</head>

<body>
<?php include APPROOT . '/views/components/navbar.php'; ?>     

    <div class="main-container">
        <div class="availability-container">
            <h2>Manage System Schedule</h2>
            <p>View bookings and block unavailable time slots across all venues.</p>
            
            <div class="venue-legend-container" >

                <div class="venue-selector">
                    <label for="venue-select">Filter by Venue:</label>
                    <select id="venue-select">
                    
                        <?php foreach ($data['venues'] as $venue): ?>
                            <option value="<?php echo $venue->name; ?>" >
                                <?php echo htmlspecialchars($venue->name); ?>
                            </option>
                        <?php endforeach; ?>
                        <option value="all">All </option>
                    </select>
                </div>
                
                <div class="slot-legend" style="display: flex; gap: 15px;">
                    <div class="legend-item">
                        <div class="legend-color legend-booked"></div>
                        <span>Booked Session</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-color legend-blocked"></div>
                        <span>Blocked Slot</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-color legend-available"></div>
                        <span>Available</span>
                    </div>
                </div>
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
                                <h3>Time Slots</h3>
                                <p>Manage time slots for <span id="selected-date-display">selected date</span></p>
                                
                                <div id="venue-display" class="venue-display">
                                    <p><strong>Showing:</strong> <span id="current-venue-display">All </span></p>
                                </div>
                                
                                <div class="time-slots" id="time-slots">
                                </div>
                                <div class="select-actions" style="margin-bottom: 15px;">
                                    <button type="button" id="select-all-btn" class="select-all-btn">Select All</button>
                                </div>
                                <div class="button-container">
                                    <button type="button" class="block-slot-btn">Continue</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="available-slots-panel">
            <h3>All Blocked Slots</h3>
            <p>Overview of all blocked slots in the system</p>
            
            <div id="slots-container">
                <div class="slots-empty-message">No slots have been blocked yet.</div>
                <div class="slots-list"></div>
            </div>
            
            <div class="button-container">
                <button type="submit" class="save-availability">Save Changes</button>
            </div>
        </div>
    </div>
    
    <div id="reason-modal" class="reason-modal">
        <div class="reason-modal-content">
            <h3>Block Time Slot</h3>
            <form id="reason-form" class="reason-form">
                <div>
                    <label for="block-reason">Reason for blocking:</label>
                    <textarea id="block-reason" placeholder="Enter a reason for blocking this time slot" maxlength="50"></textarea>
                    <small class="word-limit" style="color: #888; font-style: italic; font-size: smaller;">Maximum 50 characters</small>
                </div>
                <div class="reason-form-buttons">
                    <button type="button" class="reason-cancel">Cancel</button>
                    <button type="submit" class="reason-submit">Add to Blocked Slots</button>
                </div>
            </form>
        </div>
    </div>

    <script>
    let blockedSlots = <?php echo json_encode(array_map(function($item) {
        return [
            'venue' => $item->venue ?? $item['venue'] ?? null,
            'date' => $item->date ?? $item['date'] ?? null,
            'startTime' => $item->startTime ?? $item['startTime'] ?? null,
            'reason' => $item->reason ?? $item['reason'] ?? null
        ];
    }, $data['slots'] ?? [])); ?>;
    
    const bookedSessions = <?php echo json_encode(array_map(function($item) {
        return [
            'privateSessionId' => $item->privateSessionId ?? $item['privateSessionId'] ?? null,
            'date' => $item->date ?? $item['date'] ?? null,
            'startTime' => $item->startTime ?? $item['startTime'] ?? null,
            'venue' => $item->venue ?? $item['venue'] ?? null
        ];
    }, $data['sessions'] ?? [])); ?>;
    
const bookedEvents = <?php echo json_encode(array_map(function($item) {
    return [
        'eventId' => $item->eventId ?? $item['eventId'] ?? null,
        'date' => $item->date ?? $item['date'] ?? null,
        'startTime' => $item->time_from ?? $item['time_from'] ?? null,
        'endTime' => $item->time_to ?? $item['time_to'] ?? null,
        'venue' => 'Outdoor' 
    ];
}, $data['events'] ?? [])); ?>;

    console.log('Blocked slots data:', blockedSlots);
    console.log('Booked sessions data:', bookedSessions);
    console.log('Booked events data:', bookedEvents);
</script>
<script src="/GPA-FrontEnd/public/js/manager/manageSchedule.js?v=<?php echo time(); ?>"></script>
</body>
</html>