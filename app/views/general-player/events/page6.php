<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['Academy-Player','General-Player'])
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Booking</title>
    <link rel="stylesheet" href="../../../../public/css/general-player/sessions/bookingHistory.css">
    <link rel="stylesheet" href="../../../../public/css/components/navbar.css" />
    <link rel="stylesheet" href="../../../../public/css/styles.css">
    <link rel="stylesheet" href="../../../../public/css/components/buttons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<body>
    <?php include '../../components/navbar.php'; ?>     
<!--     <script>
        localStorage.setItem('userRole', 'general-player'); 
    </script> -->

    <div class="booking-container">
        <div class="tab-header">
            <button class="tab-button active" id="upcoming-button">Upcoming</button>
            <button class="tab-button" id="completed-button">Completed</button>
        </div>
        <div class="filter-section">
            <div class="filter-dropdown">
                <input type="date" id="category" name="category" onchange="filterByDate()">
            </div>
            <button class="clear-all">Clear All</button>
        </div>
        
        <div class="booking-table" id="upcoming-section">
            <div class="table-row">
                <div class="table-cell head">Name</div>
                <div class="table-cell head">Date</div>
                <div class="table-cell head">Time</div>
                <div class="table-cell head">Email</div>
                <div class="table-cell head">Type</div>
                <div class="table-cell head">Contact No</div>
                <div class="table-cell head">Status</div>
                <div class="table-cell head">Pay Status</div>
                <div class="table-cell head">Payment</div>
                <div class="table-cell head">Action</div>
            </div>
            <!-- Dynamic rows will be inserted here -->
        </div>
        
        <div class="booking-table" id="completed-section" style="display:none;">
            <div class="table-row">
                <div class="table-cell head">Name</div>
                <div class="table-cell head">Date</div>
                <div class="table-cell head">Time</div>
                <div class="table-cell head">Email</div>
                <div class="table-cell head">Type</div>
                <div class="table-cell head">Contact No</div>
                <div class="table-cell head">Status</div>
                <div class="table-cell head">Pay Status</div>
                <div class="table-cell head">Payment</div>
                <div class="table-cell head">Action</div>
            </div>
            <!-- Dynamic rows will be inserted here -->
        </div>
    </div>

    <script type="module" src="../../../../public/js/components/buttons.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const upcomingSection = document.getElementById('upcoming-section');
            const completedSection = document.getElementById('completed-section');
            const upcomingButton = document.getElementById('upcoming-button');
            const completedButton = document.getElementById('completed-button');

            function filterByDate() {
                const selectedDate = document.getElementById('category').value;
                if (!selectedDate) {
                    showAllRows();
                    return;
                }

                const rows = upcomingSection.querySelectorAll('.table-row');
                rows.forEach(row => {
                    const dateCell = row.querySelector('.table-cell:nth-child(2)');
                    if (dateCell) {
                        const rowDate = dateCell.textContent.trim();
                        row.style.display = rowDate === selectedDate ? 'flex' : 'none';
                    }
                });
            }

            function showAllRows() {
                const rows = upcomingSection.querySelectorAll('.table-row');
                rows.forEach(row => {
                    row.style.display = 'flex';
                });
            }

            document.querySelector('.clear-all').addEventListener('click', () => {
                document.getElementById('category').value = '';
                showAllRows();
            });

            function fetchBookingData() {
                fetch('request.json')
                    .then(response => response.json())
                    .then(data => {
                        updateTable('upcoming', data.upcoming, upcomingSection);
                        updateTable('completed', data.completed, completedSection);
                    })
                    .catch(error => console.error('Error fetching data:', error));
            }

            function updateTable(type, bookings, section) {
                section.innerHTML = `
                    <div class="table-row">
                        <div class="table-cell head">Name</div>
                        <div class="table-cell head">Date</div>
                        <div class="table-cell head">Time</div>
                        <div class="table-cell head">Email</div>
                        <div class="table-cell head">Type</div>
                        <div class="table-cell head">Contact No</div>
                        <div class="table-cell head">Status</div>
                        <div class="table-cell head">Pay Status</div>
                        <div class="table-cell head">Payment</div>
                        <div class="table-cell head">Action</div>
                    </div>
                `;

                bookings.forEach(booking => {
                    const row = `
                        <div class="table-row">
                            <div class="table-cell date">${booking.name}</div>
                            <div class="table-cell">${booking.date}</div>
                            <div class="table-cell">${booking.time}</div>
                            <div class="table-cell">${booking.Email}</div>
                            <div class="table-cell">${booking.Type}</div>
                            <div class="table-cell">${booking.contact}</div>
                            <div class="table-cell">${booking.status || ''}</div>
                            <div class="table-cell">${booking.pay_status}</div>
                            <div class="table-cell">${booking.payment}</div>
                            ${type === 'upcoming' ? '<div class="table-cell"><button class="pay-button">Pay</button><button class="cancel-button">Cancel</button></div>' : ''}
                        </div>
                    `;
                    section.innerHTML += row;
                });
            }

            upcomingButton.addEventListener('click', () => {
                upcomingSection.style.display = 'block';
                completedSection.style.display = 'none';
                upcomingButton.classList.add('active');
                completedButton.classList.remove('active');
            });

            completedButton.addEventListener('click', () => {
                upcomingSection.style.display = 'none';
                completedSection.style.display = 'block';
                completedButton.classList.add('active');
                upcomingButton.classList.remove('active');
            });

            fetchBookingData();
        });
    </script>

    <script src="../../../../public/js/components/navbar.js"></script>
</body>

</html>
