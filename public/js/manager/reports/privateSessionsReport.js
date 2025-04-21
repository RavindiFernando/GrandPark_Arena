// Private Sessions Report Module
import { reportModal, reportContent, printReport, downloadPDF } from '../reportgeneration.js';

export function generatePrivateSessionsReport(dateData) {
    // Show loading state
    reportContent.innerHTML = '<div class="loading">Loading report data...</div>';
    reportModal.style.display = "block";

    if (typeof dateData === 'string') {
        // Legacy support for single month as string
        generateSingleMonthReport(dateData);
    } else if (dateData.type === 'range') {
        // Date range
        generateRangeReport(dateData);
    } else {
        // Single month as object
        generateSingleMonthReport(dateData.month);
    }
}


function generateSingleMonthReport(selectedMonth) {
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
                const venueRevenues = data.sessionsByVenue.map(item => item.venueRevenue);

                new Chart(venueCtx, {
                    type: 'bar',
                    data: {
                        labels: venues,
                        datasets: [{
                            label: 'Number of Sessions',
                            data: venueCounts,
                            backgroundColor: '#9C27B0',
                            borderWidth: 1,
                            yAxisID: 'y'
                        }, {
                            label: 'Revenue (Rs.)',
                            data: venueRevenues,
                            backgroundColor: '#FF9800',
                            borderWidth: 1,
                            yAxisID: 'y1'
                        }]
                    },
                    options: {
                        responsive: true,
                        scales: {
                            y: {
                                beginAtZero: true,
                                position: 'left',
                                title: {
                                    display: true,
                                    text: 'Number of Sessions'
                                },
                                ticks: {
                                    precision: 0
                                }
                            },
                            y1: {
                                beginAtZero: true,
                                position: 'right',
                                title: {
                                    display: true,
                                    text: 'Revenue (Rs.)'
                                },
                                grid: {
                                    drawOnChartArea: false
                                }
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
                            borderColor: '#4CAF50',
                            backgroundColor: 'rgba(76, 175, 80, 0.1)',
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

function generateRangeReport(dateData) {
    // Create form data
    const formData = new FormData();
    formData.append('startMonth', dateData.startMonth);
    formData.append('endMonth', dateData.endMonth);

    console.log("Fetching private sessions data for range:", dateData.startMonth, "to", dateData.endMonth);

    // Fetch data from the server
    fetch('/GPA-FrontEnd/Reports/getPrivateSessionsDataRange', {
            method: 'POST',
            body: formData
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            console.log("Received range data:", data);
            
            // Format the date range for display
            const startDate = new Date(dateData.startMonth + '-01');
            const endDate = new Date(dateData.endMonth + '-01');
            const displayRange = `${startDate.toLocaleDateString('en-US', { year: 'numeric', month: 'long' })} - ${endDate.toLocaleDateString('en-US', { year: 'numeric', month: 'long' })}`;

            // Calculate overall collection rate
            const collectionRate = data.totalRevenue > 0 ? 
                ((data.totalPaid / data.totalRevenue) * 100).toFixed(1) : 0;

            // Generate the report HTML
            const reportHTML = `
            <div id="reportToPrint">
                <div class="report-header">
                    <img src="/GPA-FrontEnd/public/images/logo.png" alt="Grand Park Arena Logo" class="report-logo">
                    <h2>Private Sessions Report - ${displayRange}</h2>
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
                        <p class="sub-text">Across ${data.monthCount} months</p>
                    </div>
                    <div class="summary-card">
                        <h3>Total Revenue</h3>
                        <p class="number">Rs. ${parseFloat(data.totalRevenue || 0).toLocaleString()}</p>
                        <p class="sub-text">Avg: Rs. ${parseFloat(data.avgMonthlyRevenue || 0).toLocaleString()}/month</p>
                    </div>
                    <div class="summary-card">
                        <h3>Collection Rate</h3>
                        <p class="number">${collectionRate}%</p>
                        <p class="sub-text">Rs. ${parseFloat(data.totalPaid || 0).toLocaleString()} collected</p>
                    </div>
                    <div class="summary-card">
                        <h3>Outstanding Amount</h3>
                        <p class="number">Rs. ${parseFloat(data.outstandingAmount || 0).toLocaleString()}</p>
                        <p class="sub-text">${data.totalUnpaidSessions} sessions with pending payments</p>
                    </div>
                </div>

                <div class="chart-container full-width">
                    <h3>Monthly Sessions & Revenue Trend</h3>
                    <canvas id="monthlyTrendChart"></canvas>
                </div>

                <div class="report-table">
                    <h3>Monthly Sessions Breakdown</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>Month</th>
                                <th>Total Sessions</th>
                                <th>Revenue (Rs.)</th>
                                <th>Amount Paid (Rs.)</th>
                                <th>Collection Rate</th>
                                <th>Outstanding (Rs.)</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${Object.keys(data.monthlyData).map(monthKey => {
                                const monthData = data.monthlyData[monthKey];
                                const monthCollectionRate = monthData.totalRevenue > 0 ? 
                                    ((monthData.totalPaid / monthData.totalRevenue) * 100).toFixed(1) : 0;
                                const outstanding = monthData.totalRevenue - monthData.totalPaid;
                                
                                return `<tr>
                                    <td>${monthData.display}</td>
                                    <td>${monthData.totalSessions}</td>
                                    <td>${parseFloat(monthData.totalRevenue || 0).toLocaleString()}</td>
                                    <td>${parseFloat(monthData.totalPaid || 0).toLocaleString()}</td>
                                    <td>${monthCollectionRate}%</td>
                                    <td>${parseFloat(outstanding || 0).toLocaleString()}</td>
                                </tr>`;
                            }).join('')}
                        </tbody>
                        <tfoot>
                            <tr>
                                <th>Total</th>
                                <th>${data.totalSessions}</th>
                                <th>${parseFloat(data.totalRevenue || 0).toLocaleString()}</th>
                                <th>${parseFloat(data.totalPaid || 0).toLocaleString()}</th>
                                <th>${collectionRate}%</th>
                                <th>${parseFloat(data.outstandingAmount || 0).toLocaleString()}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="report-charts">
                    <div class="chart-container">
                        <h3>Overall Session Types</h3>
                        <canvas id="sessionTypeChart"></canvas>
                    </div>
                    <div class="chart-container">
                        <h3>Overall Venues Used</h3>
                        <canvas id="venueChart"></canvas>
                    </div>
                </div>

                <div class="report-table">
                    <h3>Top Coaches (${displayRange})</h3>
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
                                '<tr><td colspan="4">No coach data available for this period</td></tr>'
                            }
                        </tbody>
                    </table>
                </div>

                <div class="monthly-breakdown">
                    <h3>Monthly Details</h3>
                    
                    ${Object.keys(data.monthlyData).map((monthKey) => {
                        const monthData = data.monthlyData[monthKey];
                        return `
                            <div class="month-section">
                                <div class="month-header">
                                    <h4>${monthData.display}</h4>
                                    <div class="month-stats">
                                        <span>Sessions: ${monthData.totalSessions}</span>
                                        <span>Revenue: Rs. ${parseFloat(monthData.totalRevenue || 0).toLocaleString()}</span>
                                        <span>Collection: ${monthData.totalRevenue > 0 ? ((monthData.totalPaid / monthData.totalRevenue) * 100).toFixed(1) : 0}%</span>
                                    </div>
                                </div>
                                
                                <div class="month-summary">
                                    <h5>Session Types</h5>
                                    <div class="category-summary">
                                        ${monthData.sessionsByType && monthData.sessionsByType.length > 0 ? 
                                            monthData.sessionsByType.map(type => 
                                                `<p><strong>${type.type}:</strong> ${type.sessionCount} sessions (Rs. ${parseFloat(type.typeRevenue || 0).toLocaleString()})</p>`
                                            ).join('') : 
                                            '<p>No session type data available for this month.</p>'
                                        }
                                    </div>
                                    
                                    <h5>Venues Used</h5>
                                    <div class="category-summary">
                                        ${monthData.sessionsByVenue && monthData.sessionsByVenue.length > 0 ? 
                                            monthData.sessionsByVenue.map(venue => 
                                                `<p><strong>${venue.venue}:</strong> ${venue.sessionCount} sessions (Rs. ${parseFloat(venue.venueRevenue || 0).toLocaleString()})</p>`
                                            ).join('') : 
                                            '<p>No venue data available for this month.</p>'
                                        }
                                    </div>
                                    
                                    <h5>Payment Status</h5>
                                    <p>Fully Paid: ${monthData.paymentStatus.fullyPaid} sessions</p>
                                    <p>Partially Paid: ${monthData.paymentStatus.partiallyPaid} sessions</p>
                                    <p>Unpaid: ${monthData.paymentStatus.unpaid} sessions</p>
                                </div>
                                
                                <hr class="month-divider">
                            </div>
                        `;
                    }).join('')}
                </div>

                              <div class="report-conclusion">
                    <h3>Key Insights</h3>
                    <ul>
                        <li>Total private sessions conducted: <strong>${data.totalSessions}</strong> across ${data.monthCount} months</li>
                        <li>Average monthly sessions: <strong>${(data.totalSessions / data.monthCount).toFixed(1)}</strong> sessions per month</li>
                        <li>Total revenue generated: <strong>Rs. ${parseFloat(data.totalRevenue || 0).toLocaleString()}</strong></li>
                        <li>Average monthly revenue: <strong>Rs. ${parseFloat(data.avgMonthlyRevenue || 0).toLocaleString()}</strong></li>
                        <li>Overall payment collection rate: <strong>${collectionRate}%</strong> with <strong>Rs. ${parseFloat(data.outstandingAmount || 0).toLocaleString()}</strong> still outstanding</li>
                        ${data.topSessionType ? 
                            `<li>Most popular session type: <strong>${data.topSessionType.type}</strong> with ${data.topSessionType.sessionCount} sessions</li>` : 
                            ''
                        }
                        ${data.topVenue ? 
                            `<li>Most utilized venue: <strong>${data.topVenue.venue}</strong> with ${data.topVenue.sessionCount} sessions</li>` : 
                            ''
                        }
                        ${data.topCoaches && data.topCoaches.length > 0 ? 
                            `<li>Top performing coach: <strong>${data.topCoaches[0].name}</strong> with ${data.topCoaches[0].sessionCount} sessions</li>` : 
                            ''
                        }
                        ${data.bestMonth ? 
                            `<li>Month with highest sessions: <strong>${data.bestMonth.display}</strong> with ${data.bestMonth.totalSessions} sessions</li>` : 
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

            // Create the monthly trend chart
            const monthlyTrendCtx = document.getElementById('monthlyTrendChart').getContext('2d');
            const months = Object.keys(data.monthlyData).map(key => data.monthlyData[key].display);
            const sessionCounts = Object.keys(data.monthlyData).map(key => data.monthlyData[key].totalSessions);
            const revenues = Object.keys(data.monthlyData).map(key => data.monthlyData[key].totalRevenue);

            new Chart(monthlyTrendCtx, {
                type: 'bar',
                data: {
                    labels: months,
                    datasets: [
                        {
                            label: 'Number of Sessions',
                            data: sessionCounts,
                            backgroundColor: '#4CAF50',
                            borderWidth: 1,
                            yAxisID: 'y'
                        },
                        {
                            label: 'Revenue (Rs.)',
                            data: revenues,
                            type: 'line',
                            borderColor: '#2196F3',
                            backgroundColor: 'rgba(33, 150, 243, 0.2)',
                            borderWidth: 2,
                            fill: false,
                            yAxisID: 'y1'
                        }
                    ]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            position: 'left',
                            title: {
                                display: true,
                                text: 'Number of Sessions'
                            },
                            ticks: {
                                precision: 0
                            }
                        },
                        y1: {
                            beginAtZero: true,
                            position: 'right',
                            title: {
                                display: true,
                                text: 'Revenue (Rs.)'
                            },
                            grid: {
                                drawOnChartArea: false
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

            // Create the venue chart
            if (data.sessionsByVenue && data.sessionsByVenue.length > 0) {
                const venueCtx = document.getElementById('venueChart').getContext('2d');
                const venues = data.sessionsByVenue.map(item => item.venue);
                const venueCounts = data.sessionsByVenue.map(item => item.sessionCount);
                const venueRevenues = data.sessionsByVenue.map(item => item.venueRevenue);

                new Chart(venueCtx, {
                    type: 'bar',
                    data: {
                        labels: venues,
                        datasets: [{
                            label: 'Number of Sessions',
                            data: venueCounts,
                            backgroundColor: '#9C27B0',
                            borderWidth: 1,
                            yAxisID: 'y'
                        }, {
                            label: 'Revenue (Rs.)',
                            data: venueRevenues,
                            backgroundColor: '#FF9800',
                            borderWidth: 1,
                            yAxisID: 'y1'
                        }]
                    },
                    options: {
                        responsive: true,
                        scales: {
                            y: {
                                beginAtZero: true,
                                position: 'left',
                                title: {
                                    display: true,
                                    text: 'Number of Sessions'
                                },
                                ticks: {
                                    precision: 0
                                }
                            },
                            y1: {
                                beginAtZero: true,
                                position: 'right',
                                title: {
                                    display: true,
                                    text: 'Revenue (Rs.)'
                                },
                                grid: {
                                    drawOnChartArea: false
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
  
