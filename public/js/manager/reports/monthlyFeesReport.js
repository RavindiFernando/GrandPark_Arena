// Monthly Fees Report Module
import { reportModal, reportContent, printReport, downloadPDF } from '../reportgeneration.js';

export function generateMonthlyFeesReport(dateData) {
    // Show loading state
    reportContent.innerHTML = '<div class="loading">Loading report data...</div>';
    reportModal.style.display = "block";

    // Create form data
    const formData = new FormData();
    
    if (typeof dateData === 'string') {
        // Legacy support for single month as string
        formData.append('type', 'single');
        formData.append('month', dateData);
    } else if (dateData.type === 'range') {
        // Date range
        formData.append('type', 'range');
        formData.append('startMonth', dateData.startMonth);
        formData.append('endMonth', dateData.endMonth);
    } else {
        // Single month as object
        formData.append('type', 'single');
        formData.append('month', dateData.month);
    }

    // Fetch data from the server
    fetch('/GPA-FrontEnd/Reports/getMonthlyFeesData', {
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
            // Check if there was an error
            if (data.error) {
                reportContent.innerHTML = `
                    <div class="error">
                        <h3>Error loading report data</h3>
                        <p>${data.errorMessage || 'Unknown error'}</p>
                        <p>${data.errorDetails || 'Please try again later or contact the system administrator.'}</p>
                        <button class="btn-action" onclick="location.reload()">Refresh Page</button>
                    </div>
                `;
                return;
            }
            
            // Check if this is a future date
            if (data.isFutureDate) {
                reportContent.innerHTML = `
                    <div class="notice">
                        <h3>No Data Available</h3>
                        <p>You've selected a future date (${data.month}). No payment data is available for future periods.</p>
                        <button class="btn-action" onclick="location.reload()">Go Back</button>
                    </div>
                `;
                return;
            }
            
            // Generate the appropriate report based on date type
            if (data.dateType === 'range') {
                generateRangeReport(data);
            } else {
                generateSingleMonthReport(data);
            }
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

function generateSingleMonthReport(data) {
    // Format the month for display
    const displayMonth = data.month;

    // Generate the report HTML
    const reportHTML = `
        <div id="reportToPrint">
            <div class="report-header">
                <img src="/GPA-FrontEnd/public/images/logo.png" alt="Grand Park Arena Logo" class="report-logo">
                <h2>Monthly Fees Report - ${displayMonth}</h2>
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
                    <h3>Total Players</h3>
                    <p class="number">${data.totalPlayers}</p>
                </div>
                <div class="summary-card">
                    <h3>Paid</h3>
                    <p class="number">${data.paidCount}</p>
                </div>
                <div class="summary-card">
                    <h3>Unpaid</h3>
                    <p class="number">${data.unpaidCount}</p>
                </div>
                <div class="summary-card">
                    <h3>Total Revenue</h3>
                    <p class="number">Rs. ${parseFloat(data.totalRevenue || 0).toLocaleString()}</p>
                </div>
            </div>

            <div class="report-charts">
                <div class="chart-container">
                    <h3>Payment Status Overview</h3>
                    <canvas id="paymentStatusChart"></canvas>
                </div>
                                <div class="chart-container">
                    <h3>Payment Status by Category</h3>
                    <canvas id="categoryChart"></canvas>
                </div>
            </div>

            ${data.unpaidPlayers && data.unpaidPlayers.length > 0 ? `
            <div class="report-table">
                <h3>Unpaid Players (${displayMonth})</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Player ID</th>
                            <th>Name</th>
                            <th>Age Category</th>
                            <th>Contact Number</th>
                            <th>Emergency Contact</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${data.unpaidPlayers.map(player => `
                            <tr>
                                <td>${player.playerId}</td>
                                <td>${player.firstName} ${player.lastName}</td>
                                <td>${player.ageCategory || 'N/A'}</td>
                                <td>${player.contactNumber || 'N/A'}</td>
                                <td>${player.emergencyContact || 'N/A'}</td>
                            </tr>
                        `).join('')}
                    </tbody>
                </table>
            </div>
            ` : ''}

            <div class="report-conclusion">
                <h3>Conclusions</h3>
                <ul>
                    <li>Payment completion rate: <strong>${Math.round((data.paidCount / (data.totalPlayers || 1)) * 100)}%</strong></li>
                    <li>Outstanding payments: <strong>${data.unpaidCount} players (Est. Rs. ${(data.unpaidCount * 2500).toLocaleString()})</strong></li>
                    <li>Highest payment completion in: <strong>${getHighestPaymentCategory(data.paymentsByCategory)}</strong></li>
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
            labels: ['Paid', 'Unpaid'],
            datasets: [{
                data: [data.paidCount, data.unpaidCount],
                backgroundColor: ['#4CAF50', '#F44336'],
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

    // Create the category chart
    const categoryCtx = document.getElementById('categoryChart').getContext('2d');
    const categories = Object.keys(data.paymentsByCategory || {});
    const paidData = categories.map(cat => data.paymentsByCategory[cat].paid);
    const unpaidData = categories.map(cat => data.paymentsByCategory[cat].unpaid);

    new Chart(categoryCtx, {
        type: 'bar',
        data: {
            labels: categories,
            datasets: [{
                    label: 'Paid',
                    data: paidData,
                    backgroundColor: '#4CAF50',
                    borderWidth: 1
                },
                {
                    label: 'Unpaid',
                    data: unpaidData,
                    backgroundColor: '#F44336',
                    borderWidth: 1
                }
            ]
        },
        options: {
            responsive: true,
            scales: {
                x: {
                    stacked: false,
                },
                y: {
                    beginAtZero: true
                }
            },
            plugins: {
                legend: {
                    position: 'bottom',
                }
            }
        }
    });

    // Add event listeners for action buttons
    document.getElementById('printReport').addEventListener('click', printReport);
    document.getElementById('downloadPDF').addEventListener('click', downloadPDF);
}

function generateRangeReport(data) {
    // Generate the report HTML for date range
    const reportHTML = `
        <div id="reportToPrint">
            <div class="report-header">
                <img src="/GPA-FrontEnd/public/images/logo.png" alt="Grand Park Arena Logo" class="report-logo">
                <h2>Monthly Fees Report - ${data.month}</h2>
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
                    <h3>Total Players</h3>
                    <p class="number">${data.totalPlayers}</p>
                </div>
                <div class="summary-card">
                    <h3>Avg. Monthly Paid</h3>
                    <p class="number">${Math.round(data.avgPaidCount)}</p>
                    <p class="sub-text">Total: ${data.totalPaidCount} payments</p>
                </div>
                <div class="summary-card">
                    <h3>Months Analyzed</h3>
                    <p class="number">${data.monthCount}</p>
                </div>
                <div class="summary-card">
                    <h3>Total Revenue</h3>
                    <p class="number">Rs. ${parseFloat(data.totalRevenue || 0).toLocaleString()}</p>
                    <p class="sub-text">Avg: Rs. ${parseFloat(data.avgRevenue || 0).toLocaleString()}/month</p>
                </div>
            </div>

            <div class="report-charts">
                <div class="chart-container full-width">
                    <h3>Monthly Payment Trends</h3>
                    <canvas id="monthlyTrendChart"></canvas>
                </div>
            </div>

            <div class="monthly-breakdown">
                <h3>Monthly Breakdown</h3>
                
                ${Object.keys(data.monthlyData).map((monthKey) => {
                    const monthData = data.monthlyData[monthKey];
                    return `
                        <div class="month-section">
                            <div class="month-header">
                                <h4>${monthData.display}</h4>
                                <div class="month-stats">
                                    <span class="paid">Paid: ${monthData.paidCount}</span>
                                    <span class="unpaid">Unpaid: ${monthData.unpaidCount}</span>
                                    <span class="revenue">Rs. ${parseFloat(monthData.revenue || 0).toLocaleString()}</span>
                                </div>
                            </div>
                            
                            <div class="month-charts">
                                <div class="chart-container">
                                    <h5>Payment Status</h5>
                                    <canvas id="status-chart-${monthKey}"></canvas>
                                </div>
                                <div class="chart-container">
                                    <h5>By Category</h5>
                                    <canvas id="category-chart-${monthKey}"></canvas>
                                </div>
                            </div>
                            
                            ${monthData.unpaidPlayers && monthData.unpaidPlayers.length > 0 ? `
                            <div class="month-table">
                                <h5>Unpaid Players (${monthData.display})</h5>
                                <table>
                                    <thead>
                                        <tr>
                                            <th>Player ID</th>
                                            <th>Name</th>
                                            <th>Age Category</th>
                                            <th>Contact Number</th>
                                            <th>Emergency Contact</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        ${monthData.unpaidPlayers.map(player => `
                                            <tr>
                                                <td>${player.playerId}</td>
                                                <td>${player.firstName} ${player.lastName}</td>
                                                <td>${player.ageCategory || 'N/A'}</td>
                                                <td>${player.contactNumber || 'N/A'}</td>
                                                <td>${player.emergencyContact || 'N/A'}</td>
                                            </tr>
                                        `).join('')}
                                    </tbody>
                                </table>
                            </div>
                            ` : '<p>All players have paid for this month.</p>'}
                            
                            <hr class="month-divider">
                        </div>
                    `;
                }).join('')}
            </div>

            <div class="report-table">
                <h3>Consistently Unpaid Players</h3>
                <p>Players who missed payments in multiple months during the selected period.</p>
                <table>
                    <thead>
                        <tr>
                            <th>Player ID</th>
                            <th>Name</th>
                            <th>Age Category</th>
                            <th>Contact Number</th>
                            <th>Missed Months</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${data.overallUnpaidPlayers.filter(player => player.missedMonths.length > 1).map(player => `
                            <tr>
                                <td>${player.playerId}</td>
                                <td>${player.firstName} ${player.lastName}</td>
                                <td>${player.ageCategory || 'N/A'}</td>
                                <td>${player.contactNumber || 'N/A'}</td>
                                <td>${player.missedMonths.join(', ')}</td>
                            </tr>
                        `).join('')}
                        ${data.overallUnpaidPlayers.filter(player => player.missedMonths.length > 1).length === 0 ? 
                            '<tr><td colspan="5">No players missed payments in multiple months.</td></tr>' : ''}
                    </tbody>
                </table>
            </div>

            <div class="report-conclusion">
                <h3>Conclusions</h3>
                <ul>
                    <li>Average monthly payment completion rate: <strong>${Math.round((data.avgPaidCount / (data.totalPlayers || 1)) * 100)}%</strong></li>
                    <li>Total revenue collected: <strong>Rs. ${parseFloat(data.totalRevenue || 0).toLocaleString()}</strong> over ${data.monthCount} months</li>
                    <li>Average monthly revenue: <strong>Rs. ${parseFloat(data.avgRevenue || 0).toLocaleString()}</strong></li>
                    <li>Players with multiple missed payments: <strong>${data.overallUnpaidPlayers.filter(player => player.missedMonths.length > 1).length}</strong></li>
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
    const paidCounts = Object.keys(data.monthlyData).map(key => data.monthlyData[key].paidCount);
    const unpaidCounts = Object.keys(data.monthlyData).map(key => data.monthlyData[key].unpaidCount);
    const revenues = Object.keys(data.monthlyData).map(key => data.monthlyData[key].revenue);

    new Chart(monthlyTrendCtx, {
        type: 'bar',
        data: {
            labels: months,
            datasets: [
                {
                    label: 'Paid Players',
                    data: paidCounts,
                    backgroundColor: '#4CAF50',
                    borderWidth: 1,
                    order: 2,
                    yAxisID: 'y'
                },
                {
                    label: 'Unpaid Players',
                    data: unpaidCounts,
                    backgroundColor: '#F44336',
                    borderWidth: 1,
                    order: 3,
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
                    order: 1,
                    yAxisID: 'y1'
                }
            ]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Number of Players'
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
            },
            plugins: {
                legend: {
                    position: 'bottom',
                }
            }
        }
    });

    // Create individual month charts
    Object.keys(data.monthlyData).forEach(monthKey => {
        const monthData = data.monthlyData[monthKey];
        
        // Payment status chart
        const statusCtx = document.getElementById(`status-chart-${monthKey}`).getContext('2d');
        new Chart(statusCtx, {
            type: 'pie',
            data: {
                labels: ['Paid', 'Unpaid'],
                datasets: [{
                    data: [monthData.paidCount, monthData.unpaidCount],
                    backgroundColor: ['#4CAF50', '#F44336'],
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
        
        // Category chart
        const categoryCtx = document.getElementById(`category-chart-${monthKey}`).getContext('2d');
        const categories = Object.keys(monthData.paymentsByCategory || {});
        const paidData = categories.map(cat => monthData.paymentsByCategory[cat].paid);
        const unpaidData = categories.map(cat => monthData.paymentsByCategory[cat].unpaid);

        new Chart(categoryCtx, {
            type: 'bar',
            data: {
                labels: categories,
                datasets: [{
                        label: 'Paid',
                        data: paidData,
                        backgroundColor: '#4CAF50',
                        borderWidth: 1
                    },
                    {
                        label: 'Unpaid',
                        data: unpaidData,
                        backgroundColor: '#F44336',
                        borderWidth: 1
                    }
                ]
            },
            options: {
                responsive: true,
                scales: {
                    x: {
                        stacked: false,
                    },
                    y: {
                        beginAtZero: true
                    }
                },
                plugins: {
                    legend: {
                        position: 'bottom',
                    }
                }
            }
        });
    });

    // Add event listeners for action buttons
    document.getElementById('printReport').addEventListener('click', printReport);
    document.getElementById('downloadPDF').addEventListener('click', downloadPDF);
}

// Helper function to determine the category with highest payment rate
export function getHighestPaymentCategory(categoryData) {
    if (!categoryData || Object.keys(categoryData).length === 0) {
        return 'No category data available';
    }

    let highestRate = 0;
    let highestCategory = '';

    for (const [category, data] of Object.entries(categoryData)) {
        const total = data.paid + data.unpaid;
        if (total === 0) continue;

        const rate = data.paid / total;
        if (rate > highestRate) {
            highestRate = rate;
            highestCategory = category;
        }
    }

    if (!highestCategory) {
        return 'No payments recorded';
    }

    return `${highestCategory} (${Math.round(highestRate * 100)}% paid)`;
}

