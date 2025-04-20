// New Player Registration Report Module
import { reportModal, reportContent, printReport, downloadPDF } from '../reportgeneration.js';

export function generateNewPlayerRegistrationReport(selectedMonth) {
    // Show loading state
    reportContent.innerHTML = '<div class="loading">Loading report data...</div>';
    reportModal.style.display = "block";

    // Create form data
    const formData = new FormData();
    formData.append('month', selectedMonth);

    // Fetch data from the server
    fetch('/GPA-FrontEnd/Reports/getNewPlayerRegistrationData', {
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
            console.log("New player registration data:", data);
            
            // Format the month for display
            const displayMonth = new Date(selectedMonth + '-01').toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'long'
            });

            // Generate the report HTML
            const reportHTML = `
            <div id="reportToPrint">
                <div class="report-header">
                    <img src="/GPA-FrontEnd/public/images/logo.png" alt="Grand Park Arena Logo" class="report-logo">
                    <h2>New Player Registration Report - ${displayMonth}</h2>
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
                        <h3>Total New Players</h3>
                        <p class="number">${data.totalRegistrations}</p>
                        <p class="trend ${data.growthPercentage >= 0 ? 'positive' : 'negative'}">
                            ${data.growthPercentage >= 0 ? '↑' : '↓'} ${Math.abs(data.growthPercentage).toFixed(1)}% from last month
                        </p>
                    </div>
                    <div class="summary-card">
                        <h3>Academy Players</h3>
                        <p class="number">${data.playerTypeData.Academy}</p>
                        <p class="percentage">${data.totalRegistrations > 0 ? ((data.playerTypeData.Academy / data.totalRegistrations) * 100).toFixed(1) : 0}% of total</p>
                    </div>
                    <div class="summary-card">
                        <h3>General Players</h3>
                        <p class="number">${data.playerTypeData.General}</p>
                        <p class="percentage">${data.totalRegistrations > 0 ? ((data.playerTypeData.General / data.totalRegistrations) * 100).toFixed(1) : 0}% of total</p>
                    </div>
                    <div class="summary-card">
                        <h3>Gender Ratio</h3>
                        <p class="ratio">
                            <span class="male">M: ${data.genderData.Male}</span> | 
                            <span class="female">F: ${data.genderData.Female}</span>
                        </p>
                    </div>
                </div>

                <div class="report-charts">
                    <div class="chart-container">
                        <h3>Player Type Distribution</h3>
                        <canvas id="playerTypeChart"></canvas>
                    </div>
                    <div class="chart-container">
                        <h3>Age Category Distribution</h3>
                        <canvas id="ageCategoryChart"></canvas>
                    </div>
                </div>

                <div class="chart-container full-width">
                    <h3>Daily Registration Trend - ${displayMonth}</h3>
                    <canvas id="dailyTrendChart"></canvas>
                </div>

                <div class="report-table">
                    <h3>New Player Details (${displayMonth})</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Player Type</th>
                                <th>Gender</th>
                                <th>Age</th>
                                <th>Registration Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${data.newPlayers && data.newPlayers.length > 0 ? 
                                data.newPlayers.map(player => {
                                    // Calculate age from date of birth
                                    const dob = player.dateOfBirth ? new Date(player.dateOfBirth) : null;
                                    const age = dob ? Math.floor((new Date() - dob) / (365.25 * 24 * 60 * 60 * 1000)) : 'N/A';
                                    
                                    // Format registration date
                                    const regDate = new Date(player.registration_date).toLocaleDateString('en-US', {
                                        year: 'numeric',
                                        month: 'short',
                                        day: 'numeric'
                                    });
                                    
                                    return `<tr>
                                        <td>${player.firstName || ''} ${player.lastName || ''}</td>
                                        <td>${player.email || 'N/A'}</td>
                                        <td>${player.playerType || 'N/A'}</td>
                                        <td>${player.gender || 'N/A'}</td>
                                        <td>${age}</td>
                                        <td>${regDate}</td>
                                    </tr>`;
                                }).join('') : 
                                '<tr><td colspan="6">No new players registered this month</td></tr>'
                            }
                        </tbody>
                    </table>
                </div>

                <div class="report-conclusion">
                    <h3>Key Insights</h3>
                    <ul>
                        <li>Total new registrations: <strong>${data.totalRegistrations}</strong> players in ${displayMonth}</li>
                        <li>Month-over-month growth: <strong class="${data.growthPercentage >= 0 ? 'positive' : 'negative'}">${data.growthPercentage >= 0 ? '+' : ''}${data.growthPercentage.toFixed(1)}%</strong> (${data.previousMonthCount} → ${data.currentMonthCount})</li>
                        <li>Player type ratio: <strong>${data.playerTypeData.Academy} Academy</strong> vs <strong>${data.playerTypeData.General} General</strong> players</li>
                        <li>Gender distribution: <strong>${data.genderData.Male} Male</strong>, <strong>${data.genderData.Female} Female</strong>, <strong>${data.genderData.Other || 0} Other</strong></li>
                        ${data.registrationsByAge && data.registrationsByAge.length > 0 ? 
                            `<li>Most popular age category: <strong>${getMostPopularCategory(data.registrationsByAge)}</strong></li>` : 
                            ''
                        }
                        ${data.dailyRegistrations && data.dailyRegistrations.length > 0 ? 
                            `<li>Peak registration day: <strong>${getPeakRegistrationDay(data.dailyRegistrations, selectedMonth)}</strong></li>` : 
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

            // Create the player type distribution chart
            const playerTypeCtx = document.getElementById('playerTypeChart').getContext('2d');
            new Chart(playerTypeCtx, {
                type: 'pie',
                data: {
                    labels: ['Academy Players', 'General Players'],
                    datasets: [{
                        data: [data.playerTypeData.Academy, data.playerTypeData.General],
                        backgroundColor: ['#4CAF50', '#2196F3'],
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

            // Create the age category distribution chart
            if (data.registrationsByAge && data.registrationsByAge.length > 0) {
                const ageCategoryCtx = document.getElementById('ageCategoryChart').getContext('2d');
                const categories = data.registrationsByAge.map(item => item.ageCategory);
                const counts = data.registrationsByAge.map(item => item.count);

                new Chart(ageCategoryCtx, {
                    type: 'bar',
                    data: {
                        labels: categories,
                        datasets: [{
                            label: 'Number of Players',
                            data: counts,
                            backgroundColor: '#FFC107',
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

            // Create the daily registration trend chart
            if (data.dailyRegistrations && data.dailyRegistrations.length > 0) {
                const dailyTrendCtx = document.getElementById('dailyTrendChart').getContext('2d');

                // Get the number of days in the selected month
                const daysInMonth = new Date(selectedMonth.split('-')[0], selectedMonth.split('-')[1], 0).getDate();

                // Create an array for all days in the month
                const days = Array.from({length: daysInMonth}, (_, i) => i + 1);

                // Create a map of day -> count for quick lookup
                const dayCountMap = {};
                data.dailyRegistrations.forEach(item => {
                    dayCountMap[item.day] = item.count;
                });

                // Create the counts array with 0 for days with no registrations
                const counts = days.map(day => dayCountMap[day] || 0);

                new Chart(dailyTrendCtx, {
                    type: 'line',
                    data: {
                        labels: days,
                        datasets: [{
                            label: 'New Registrations',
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

// Helper function to get the most popular age category
export function getMostPopularCategory(registrationsByAge) {
    if (!registrationsByAge || registrationsByAge.length === 0) {
        return 'N/A';
    }

    let maxCount = 0;
    let popularCategory = '';

    registrationsByAge.forEach(category => {
        if (category.count > maxCount) {
            maxCount = category.count;
            popularCategory = category.ageCategory;
        }
    });

    return `${popularCategory} (${maxCount} players)`;
}

// Helper function to get the peak registration day
export function getPeakRegistrationDay(dailyRegistrations, selectedMonth) {
    if (!dailyRegistrations || dailyRegistrations.length === 0) {
        return 'N/A';
    }

    let maxCount = 0;
    let peakDay = 0;

    dailyRegistrations.forEach(day => {
        if (day.count > maxCount) {
            maxCount = day.count;
            peakDay = day.day;
        }
    });

    // Format the date
    const year = selectedMonth.split('-')[0];
    const month = selectedMonth.split('-')[1];
    const date = new Date(year, month - 1, peakDay);

    const formattedDate = date.toLocaleDateString('en-US', {
        month: 'short',
        day: 'numeric',
        weekday: 'short'
    });

    return `${formattedDate} (${maxCount} registrations)`;
}
