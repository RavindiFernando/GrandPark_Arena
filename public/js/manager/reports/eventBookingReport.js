// Event Booking Report Module
import { reportModal, reportContent, printReport, downloadPDF } from '../reportgeneration.js';

export function generateEventBookingReport(selectedMonth) {
    // Show loading state
    reportContent.innerHTML = '<div class="loading">Loading report data...</div>';
    reportModal.style.display = "block";

    // Create form data
    const formData = new FormData();
    formData.append('month', selectedMonth);

    // Fetch data from the server
    fetch('/GPA-FrontEnd/Reports/getEventBookingData', {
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
        // Format the month for display
        const displayMonth = new Date(selectedMonth + '-01').toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'long'
        });

        // Calculate confirmation rate
        const totalEvents = data.totalEvents || 0;
        const confirmedEvents = (data.eventsByStatus && data.eventsByStatus['Confirmed']) || 0;
        const confirmationRate = totalEvents > 0 ? ((confirmedEvents / totalEvents) * 100).toFixed(1) : 0;

        // Calculate payment collection rate
        const paidEvents = (data.eventsByPayStatus && data.eventsByPayStatus['Paid']) || 0;
        const paymentRate = confirmedEvents > 0 ? ((paidEvents / confirmedEvents) * 100).toFixed(1) : 0;

        // Generate the report HTML
        const reportHTML = `
        <div id="reportToPrint">
            <div class="report-header">
                <img src="/GPA-FrontEnd/public/images/logo.png" alt="Grand Park Arena Logo" class="report-logo">
                <h2>Event Booking & Income Report - ${displayMonth}</h2>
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
                    <h3>Total Bookings</h3>
                    <p class="number">${data.totalEvents}</p>
                    <p class="trend ${data.growth.bookings.percentage >= 0 ? 'positive' : 'negative'}">
                        ${data.growth.bookings.percentage >= 0 ? '↑' : '↓'} ${Math.abs(data.growth.bookings.percentage)}% from last month
                    </p>
                </div>
                <div class="summary-card">
                    <h3>Confirmed Rate</h3>
                    <p class="number">${confirmationRate}%</p>
                    <p class="sub-text">${confirmedEvents} of ${totalEvents} events confirmed</p>
                </div>
                <div class="summary-card">
                    <h3>Total Revenue</h3>
                    <p class="number">Rs. ${parseFloat(data.totalRevenue || 0).toLocaleString()}</p>
                    <p class="trend ${data.growth.revenue.percentage >= 0 ? 'positive' : 'negative'}">
                        ${data.growth.revenue.percentage >= 0 ? '↑' : '↓'} ${Math.abs(data.growth.revenue.percentage)}% from last month
                    </p>
                </div>
                <div class="summary-card">
                    <h3>Potential Revenue</h3>
                    <p class="number">Rs. ${parseFloat(data.potentialRevenue || 0).toLocaleString()}</p>
                    <p class="sub-text">From confirmed but unpaid events</p>
                </div>
            </div>

            <div class="report-charts">
                <div class="chart-container">
                    <h3>Event Status Distribution</h3>
                    <canvas id="eventStatusChart"></canvas>
                </div>
                <div class="chart-container">
                    <h3>Payment Status</h3>
                    <canvas id="paymentStatusChart"></canvas>
                </div>
            </div>

            <div class="report-charts">
                <div class="chart-container">
                    <h3>Events by Type</h3>
                    <canvas id="eventTypeChart"></canvas>
                </div>
                <div class="chart-container">
                    <h3>Revenue by Event Type</h3>
                    <canvas id="revenueByTypeChart"></canvas>
                </div>
            </div>

            <div class="chart-container full-width">
                <h3>Daily Booking Trend - ${displayMonth}</h3>
                <canvas id="dailyTrendChart"></canvas>
            </div>

            <div class="report-table">
                <h3>Recent Event Bookings (${displayMonth})</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Event Type</th>
                            <th>Organizer</th>
                            <th>Status</th>
                            <th>Payment</th>
                            <th>Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${data.recentEvents && data.recentEvents.length > 0 ? 
                            data.recentEvents.map(event => {
                                // Format date
                                const eventDate = new Date(event.date).toLocaleDateString('en-US', {
                                    year: 'numeric',
                                    month: 'short',
                                    day: 'numeric'
                                });
                                
                                // Format time
                                const timeFrom = event.time_from ? event.time_from.substring(0, 5) : 'N/A';
                                const timeTo = event.time_to ? event.time_to.substring(0, 5) : 'N/A';
                                const timeRange = `${timeFrom} - ${timeTo}`;
                                
                                // Determine status class
                                let statusClass = '';
                                if (event.status === 'Confirmed') statusClass = 'paid-status';
                                else if (event.status === 'Pending') statusClass = 'partial-status';
                                else if (event.status === 'Cancelled') statusClass = 'unpaid-status';
                                
                                // Determine payment status class
                                let payStatusClass = '';
                                if (event.pay_status === 'Paid') payStatusClass = 'paid-status';
                                else if (event.pay_status === 'Pending') payStatusClass = 'partial-status';
                                else payStatusClass = 'unpaid-status';
                                
                                return `
                                    <tr>
                                        <td>${eventDate}</td>
                                        <td>${timeRange}</td>
                                        <td>${event.event_type || 'N/A'}</td>
                                        <td>${event.name || 'N/A'}</td>
                                        <td class="${statusClass}">${event.status || 'N/A'}</td>
                                        <td class="${payStatusClass}">${event.pay_status || 'N/A'}</td>
                                        <td>Rs. ${parseFloat(event.payment || 0).toLocaleString()}</td>
                                    </tr>
                                `;
                            }).join('') : 
                            '<tr><td colspan="7">No events booked this month</td></tr>'
                        }
                    </tbody>
                </table>
            </div>

            <div class="report-conclusion">
                <h3>Key Insights</h3>
                <ul>
                    <li>Total event bookings: <strong>${data.totalEvents}</strong> in ${displayMonth}</li>
                    <li>Confirmation rate: <strong>${confirmationRate}%</strong> (${confirmedEvents} of ${totalEvents} events confirmed)</li>
                    <li>Payment collection rate: <strong>${paymentRate}%</strong> of confirmed events</li>
                    <li>Total revenue: <strong>Rs. ${parseFloat(data.totalRevenue || 0).toLocaleString()}</strong></li>
                    <li>Potential additional revenue: <strong>Rs. ${parseFloat(data.potentialRevenue || 0).toLocaleString()}</strong> from confirmed but unpaid events</li>
                    ${data.eventsByType && data.eventsByType.length > 0 ? 
                        `<li>Most popular event type: <strong>${data.eventsByType[0].type}</strong> with ${data.eventsByType[0].count} bookings</li>` : 
                        ''
                    }
                    ${data.growth.bookings.percentage !== 0 ? 
                        `<li>Month-over-month booking growth: <strong class="${data.growth.bookings.percentage >= 0 ? 'positive' : 'negative'}">${data.growth.bookings.percentage >= 0 ? '+' : ''}${data.growth.bookings.percentage}%</strong></li>` : 
                        ''
                    }
                    ${data.growth.revenue.percentage !== 0 ? 
                        `<li>Month-over-month revenue growth: <strong class="${data.growth.revenue.percentage >= 0 ? 'positive' : 'negative'}">${data.growth.revenue.percentage >= 0 ? '+' : ''}${data.growth.revenue.percentage}%</strong></li>` : 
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

        // Create the event status chart
        if (data.eventsByStatus && Object.keys(data.eventsByStatus).length > 0) {
            const statusCtx = document.getElementById('eventStatusChart').getContext('2d');
            const statusLabels = Object.keys(data.eventsByStatus);
            const statusData = statusLabels.map(label => data.eventsByStatus[label]);
            
            // Define colors for different statuses
            const statusColors = {
                'Confirmed': '#4CAF50',
                'Pending': '#FFC107',
                'Cancelled': '#F44336',
                'Declined': '#9E9E9E'
            };
            
            // Map colors to labels, defaulting to a standard color if not found
            const backgroundColors = statusLabels.map(label => 
                statusColors[label] || `hsl(${Math.floor(Math.random() * 360)}, 70%, 60%)`
            );

            new Chart(statusCtx, {
                type: 'pie',
                data: {
                    labels: statusLabels,
                    datasets: [{
                        data: statusData,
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

        // Create the payment status chart
        if (data.eventsByPayStatus && Object.keys(data.eventsByPayStatus).length > 0) {
            const payStatusCtx = document.getElementById('paymentStatusChart').getContext('2d');
            const payStatusLabels = Object.keys(data.eventsByPayStatus);
            const payStatusData = payStatusLabels.map(label => data.eventsByPayStatus[label]);
            
            // Define colors for different payment statuses
            const payStatusColors = {
                'Paid': '#4CAF50',
                'Pending': '#FFC107',
                'Cancelled': '#F44336',
                'Refunded': '#9C27B0'
            };
            
            // Map colors to labels, defaulting to a standard color if not found
            const backgroundColors = payStatusLabels.map(label => 
                payStatusColors[label] || `hsl(${Math.floor(Math.random() * 360)}, 70%, 60%)`
            );

            new Chart(payStatusCtx, {
                type: 'doughnut',
                data: {
                    labels: payStatusLabels,
                    datasets: [{
                        data: payStatusData,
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

        // Create the event type chart
        if (data.eventsByType && data.eventsByType.length > 0) {
            const typeCtx = document.getElementById('eventTypeChart').getContext('2d');
            const types = data.eventsByType.map(item => item.type);
            const typeCounts = data.eventsByType.map(item => item.count);
            
            // Generate colors for each type
            const backgroundColors = types.map((_, index) => {
                const hue = (index * 137) % 360; // Use golden angle approximation for nice color distribution
                return `hsl(${hue}, 70%, 60%)`;
            });

            new Chart(typeCtx, {
                type: 'bar',
                data: {
                    labels: types,
                    datasets: [{
                        label: 'Number of Events',
                        data: typeCounts,
                        backgroundColor: backgroundColors,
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

        // Create the revenue by type chart
        if (data.eventsByType && data.eventsByType.length > 0) {
            const revenueCtx = document.getElementById('revenueByTypeChart').getContext('2d');
            const types = data.eventsByType.map(item => item.type);
            const revenues = data.eventsByType.map(item => item.revenue);
            
            // Generate colors for each type (offset from the previous chart)
            const backgroundColors = types.map((_, index) => {
                const hue = ((index * 137) + 60) % 360; // Offset from the type chart colors
                return `hsl(${hue}, 70%, 60%)`;
            });

            new Chart(revenueCtx, {
                type: 'bar',
                data: {
                    labels: types,
                    datasets: [{
                        label: 'Revenue (Rs.)',
                        data: revenues,
                        backgroundColor: backgroundColors,
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return 'Rs. ' + value.toLocaleString();
                                }
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return 'Rs. ' + context.raw.toLocaleString();
                                }
                            }
                        }
                    }
                }
            });
        }

        // Create the daily trend chart
        if (data.dailyBookings && data.dailyBookings.length > 0) {
            const dailyTrendCtx = document.getElementById('dailyTrendChart').getContext('2d');
            
            // Get the number of days in the selected month
            const daysInMonth = new Date(selectedMonth.split('-')[0], selectedMonth.split('-')[1], 0).getDate();
            
            // Create an array for all days in the month
            const days = Array.from({length: daysInMonth}, (_, i) => i + 1);
            
            // Create a map of day -> count for quick lookup
            const dayCountMap = {};
            data.dailyBookings.forEach(item => {
                dayCountMap[item.day] = item.count;
            });
            
            // Create the counts array with 0 for days with no bookings
            const counts = days.map(day => dayCountMap[day] || 0);

            new Chart(dailyTrendCtx, {
                type: 'line',
                data: {
                    labels: days,
                    datasets: [{
                        label: 'Number of Bookings',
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
   
