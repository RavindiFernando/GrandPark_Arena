// Private Sessions Report Module
import { reportModal, reportContent, printReport, downloadPDF } from '../reportgeneration.js';

export function generatePrivateSessionsReport(selectedMonth) {
    // Show loading state
    reportContent.innerHTML = '<div class="loading">Loading report data...</div>';
    reportModal.style.display = "block";

    // Create form data
    const formData = new FormData();
    formData.append('month', selectedMonth);

    console.log("Fetching private sessions data for month:", selectedMonth);

    // Fetch data from the server
    fetch('/GPA-FrontEnd/Reports/getPrivateSessionsData', {
            method: 'POST',
            body: formData
        })
        .then(response => {
            console.log("Response status:", response.status);
            if (!response.ok) {
                throw new Error(`Server responded with status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            console.log("Received data:", data);
            
            // Format the month for display
            const displayMonth = new Date(selectedMonth + '-01').toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'long'
            });

            // Calculate collection rate
            const collectionRate = data.totalRevenue > 0 ? 
                ((data.totalPaid / data.totalRevenue) * 100).toFixed(1) : 0;

            // Generate the report HTML
            const reportHTML = `
            <div id="reportToPrint">
                <div class="report-header">
                    <img src="/GPA-FrontEnd/public/images/logo.png" alt="Grand Park Arena Logo" class="report-logo">
                    <h2>Private Sessions Report - ${displayMonth}</h2>
                    <p class="report-date">Generated on: ${new Date().toLocaleDateString('en-US', {
                        year: 'numeric',
                        month: 'long',
                        day: 'numeric',
                        hour: '2-digit',
                        minute: '2-digit'
                    })}</p>
                </div>
                
                <div class="report-summary">
                    <div class="summary-card">
                        <h3>Total Sessions</h3>
                        <p class="number">${data.totalSessions}</p>
                        <p class="trend ${data.growth.sessions.percentage >= 0 ? 'positive' : 'negative'}">
                            ${data.growth.sessions.percentage >= 0 ? '↑' : '↓'} ${Math.abs(data.growth.sessions.percentage)}% from last month
                        </p>
                    </div>
                    <div class="summary-card">
                        <h3>Total Revenue</h3>
                        <p class="number">Rs. ${parseFloat(data.totalRevenue || 0).toLocaleString()}</p>
                        <p class="trend ${data.growth.revenue.percentage >= 0 ? 'positive' : 'negative'}">
                            ${data.growth.revenue.percentage >= 0 ? '↑' : '↓'} ${Math.abs(data.growth.revenue.percentage)}% from last month
                        </p>
                    </div>
                    <div class="summary-card">
                        <h3>Collection Rate</h3>
                        <p class="number">${collectionRate}%</p>
                        <p class="sub-text">Rs. ${parseFloat(data.totalPaid || 0).toLocaleString()} collected</p>
                    </div>
                    <div class="summary-card">
                        <h3>Outstanding Amount</h3>
                        <p class="number">Rs. ${parseFloat(data.outstandingAmount || 0).toLocaleString()}</p>
                        <p class="sub-text">${data.paymentStatus.unpaid + data.paymentStatus.partiallyPaid} sessions with pending payments</p>
                    </div>
                </div>

                <div class="report-charts">
                    <div class="chart-container">
                        <h3>Payment Status Overview</h3>
                        <canvas id="paymentStatusChart"></canvas>
                    </div>
                    <div class="chart-container">
                        <h3>Sessions by Type</h3>
                        <canvas id="sessionTypeChart"></canvas>
                    </div>
                </div>

                <div class="report-charts">
                    <div class="chart-container">
                        <h3>Sessions by Day of Week</h3>
                        <canvas id="dayOfWeekChart"></canvas>
                    </div>
                    <div class="chart-container">
                        <h3>Sessions by Venue</h3>
                        <canvas id="venueChart"></canvas>
                    </div>
                </div>

                <div class="chart-container full-width">
                    <h3>Daily Session Trend - ${displayMonth}</h3>
                    <canvas id="dailyTrendChart"></canvas>
                </div>

                <div class="report-table">
                    <h3>Top Coaches (${displayMonth})</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>Coach Name</th>
                                <th>Sessions Conducted</th>
                                <th>Revenue Generated</th>
                                <th>Average Session Value</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${data.topCoaches && data.topCoaches.length > 0 ? 
                                data.topCoaches.map(coach => {
                                    const avgSessionValue = coach.sessionCount > 0 ? 
                                        (coach.totalRevenue / coach.sessionCount).toFixed(2) : 0;
                                    
                                    return `<tr>
                                        <td>${coach.name}</td>
                                        <td>${coach.sessionCount}</td>
                                        <td>Rs. ${parseFloat(coach.totalRevenue).toLocaleString()}</td>
                                        <td>Rs. ${parseFloat(avgSessionValue).toLocaleString()}</td>
                                    </tr>`;
                                }).join('') : 
                                '<tr><td colspan="4">No coach data available for this month</td></tr>'
                            }
                        </tbody>
                    </table>
                </div>

                <div class="report-table">
                    <h3>Recent Private Sessions (${displayMonth})</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Player</th>
                                <th>Coach</th>
                                <th>Type</th>
                                <th>Venue</th>
                                <th>Amount</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${data.recentSessions && data.recentSessions.length > 0 ? 
                                data.recentSessions.map(session => {
                                    // Format date
                                    const sessionDate = new Date(session.date).toLocaleDateString('en-US', {
                                        year: 'numeric',
                                        month: 'short',
                                        day: 'numeric'
                                    });
                                    
                                    // Format time
                                    const timeStr = session.startTime;
                                    const timeParts = timeStr.split(':');
                                    const hours = parseInt(timeParts[0]);
                                    const minutes = timeParts[1];
                                    const formattedTime = `${hours}:${minutes}`;
                                    
                                    // Calculate payment status
                                    let paymentStatus = 'Unpaid';
                                    if (session.amountPaid >= session.totalAmount) {
                                        paymentStatus = 'Paid';
                                    } else if (session.amountPaid > 0) {
                                        paymentStatus = 'Partial';
                                    }
                                    
                                    return `<tr>
                                        <td>${sessionDate}</td>
                                        <td>${formattedTime}</td>
                                        <td>${session.playerFirstName} ${session.playerLastName}</td>
                                        <td>${session.coachName}</td>
                                        <td>${session.type}</td>
                                        <td>${session.venue}</td>
                                        <td>Rs. ${parseFloat(session.totalAmount).toLocaleString()}</td>
                                        <td class="${paymentStatus.toLowerCase()}-status">${paymentStatus}</td>
                                    </tr>`;
                                }).join('') : 
                                '<tr><td colspan="8">No sessions found for this month</td></tr>'
                            }
                        </tbody>
                    </table>
                </div>

                <div class="report-conclusion">
                    <h3>Key Insights</h3>
                    <ul>
                        <li>Total private sessions conducted: <strong>${data.totalSessions}</strong> in ${displayMonth}</li>
                        <li>Month-over-month growth: <strong class="${data.growth.sessions.percentage >= 0 ? 'positive' : 'negative'}">${data.growth.sessions.percentage >= 0 ? '+' : ''}${data.growth.sessions.percentage}%</strong> in session count</li>
                        <li>Revenue generated: <strong>Rs. ${parseFloat(data.totalRevenue || 0).toLocaleString()}</strong> (${data.growth.revenue.percentage >= 0 ? '+' : ''}${data.growth.revenue.percentage}% from previous month)</li>
                        <li>Payment collection rate: <strong>${collectionRate}%</strong> with <strong>Rs. ${parseFloat(data.outstandingAmount || 0).toLocaleString()}</strong> still outstanding</li>
                        ${data.sessionsByType && data.sessionsByType.length > 0 ? 
                            `<li>Most popular session type: <strong>${data.sessionsByType[0].type}</strong> with ${data.sessionsByType[0].sessionCount} sessions</li>` : 
                            ''
                        }
                        ${data.sessionsByVenue && data.sessionsByVenue.length > 0 ? 
                            `<li>Most utilized venue: <strong>${data.sessionsByVenue[0].venue}</strong> with ${data.sessionsByVenue[0].sessionCount} sessions</li>` : 
                            ''
                        }
                        ${data.sessionsByDay && data.sessionsByDay.length > 0 ? 
                            `<li>Busiest day of the week: <strong>${data.sessionsByDay[0].dayOfWeek}</strong> with ${data.sessionsByDay[0].sessionCount} sessions</li>` : 
                            ''
                        }
                    </ul>
                </div>
            </div>
            <div class="report-actions">
                <button id="printReport" class="btn-action">Print Report</button>
                <button id="downloadPDF" class="btn-action">Download as PDF</button>
            </div>
        `;

            reportContent.innerHTML = reportHTML;

            // Create the payment status chart
            const paymentStatusCtx = document.getElementById('paymentStatusChart').getContext('2d');
            new Chart(paymentStatusCtx, {
                type: 'pie',
                data: {
                    labels: ['Fully Paid', 'Partially Paid', 'Unpaid'],
                    datasets: [{
                        data: [
                            data.paymentStatus.fullyPaid, 
                            data.paymentStatus.partiallyPaid, 
                            data.paymentStatus.unpaid
                        ],
                        backgroundColor: ['#4CAF50', '#FFC107', '#F44336'],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom',
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const value = context.raw;
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const percentage = ((value / total) * 100).toFixed(1);
                                    return `${context.label}: ${value} sessions (${percentage}%)`;
                                }
                            }
                        }
                    }
                }
            });

            // Create the session type chart
            if (data.sessionsByType && data.sessionsByType.length > 0) {
                const sessionTypeCtx = document.getElementById('sessionTypeChart').getContext('2d');
                const types = data.sessionsByType.map(item => item.type);
                const typeCounts = data.sessionsByType.map(item => item.sessionCount);
                
                // Generate colors for each type
                const backgroundColors = types.map((_, index) => {
                    const hue = (index * 137) % 360; // Use golden angle approximation for nice color distribution
                    return `hsl(${hue}, 70%, 60%)`;
                });

                new Chart(sessionTypeCtx, {
                    type: 'doughnut',
                    data: {
                        labels: types,
                        datasets: [{
                            data: typeCounts,
                            backgroundColor: backgroundColors,
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                position: 'bottom',
                            }
                        }
                    }
                });
            }

            // Create the day of week chart
            if (data.sessionsByDay && data.sessionsByDay.length > 0) {
                const dayOfWeekCtx = document.getElementById('dayOfWeekChart').getContext('2d');
                const days = data.sessionsByDay.map(item => item.dayOfWeek);
                const dayCounts = data.sessionsByDay.map(item => item.sessionCount);

                new Chart(dayOfWeekCtx, {
                    type: 'bar',
                    data: {
                        labels: days,
                        datasets: [{
                            label: 'Number of Sessions',
                            data: dayCounts,
                            backgroundColor: '#2196F3',
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    precision: 0
                                }
                            }
                        },
                        plugins: {
                            legend: {
                                display: false
                            }
                        }
                    }
                });
            }

            // Create the venue chart
            if (data.sessionsByVenue && data.sessionsByVenue.length > 0) {
                const venueCtx = document.getElementById('venueChart').getContext('2d');
                const venues = data.sessionsByVenue.map(item => item.venue);
                const venueCounts = data.sessionsByVenue.map(item => item.sessionCount);
                
                // Generate colors for each venue
                const backgroundColors = venues.map((_, index) => {
                    const hue = (index * 137 + 60) % 360; // Offset from the type chart colors
                    return `hsl(${hue}, 70%, 60%)`;
                });

                new Chart(venueCtx, {
                    type: 'pie',
                    data: {
                        labels: venues,
                        datasets: [{
                            data: venueCounts,
                            backgroundColor: backgroundColors,
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                position: 'bottom',
                            }
                        }
                    }
                });
            }

            // Create the daily trend chart
            if (data.dailySessions && data.dailySessions.length > 0) {
                const dailyTrendCtx = document.getElementById('dailyTrendChart').getContext('2d');
                
                // Get the number of days in the selected month
                const daysInMonth = new Date(selectedMonth.split('-')[0], selectedMonth.split('-')[1], 0).getDate();
                
                // Create an array for all days in the month
                const days = Array.from({length: daysInMonth}, (_, i) => i + 1);
                
                // Create a map of day -> count for quick lookup
                const dayCountMap = {};
                data.dailySessions.forEach(item => {
                    dayCountMap[item.day] = item.sessionCount;
                });
                
                // Create the counts array with 0 for days with no sessions
                const counts = days.map(day => dayCountMap[day] || 0);

                new Chart(dailyTrendCtx, {
                    type: 'line',
                    data: {
                        labels: days,
                        datasets: [{
                            label: 'Number of Sessions',
                            data: counts,
                            borderColor: '#9C27B0',
                            backgroundColor: 'rgba(156, 39, 176, 0.1)',
                            borderWidth: 2,
                            fill: true,
                            tension: 0.4
                        }]
                    },
                    options: {
                        responsive: true,
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    precision: 0
                                }
                            },
                            x: {
                                title: {
                                    display: true,
                                    text: 'Day of Month'
                                }
                            }
                        }
                    }
                });
            }

            // Add event listeners for action buttons
            document.getElementById('printReport').addEventListener('click', printReport);
            document.getElementById('downloadPDF').addEventListener('click', downloadPDF);
        })
        .catch(error => {
            console.error('Error fetching report data:', error);
            reportContent.innerHTML = `
            <div class="error">
                <h3>Error loading report data</h3>
                <p>${error.message}</p>
                <p>Please try again later or contact the system administrator.</p>
                <button class="btn-action" onclick="location.reload()">Refresh Page</button>
            </div>
        `;
        });
}
   
