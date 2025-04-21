// New Player Registration Report Module
import { reportModal, reportContent, printReport, downloadPDF } from '../reportgeneration.js';

export function generateNewPlayerRegistrationReport(dateData) {
    // Show loading state
    reportContent.innerHTML = '<div class="loading">Loading report data...</div>';
    reportModal.style.display = "block";

    // Create form data
    const formData = new FormData();
    
    if (typeof dateData === 'string') {
        // Legacy support for single month as string
        formData.append('type', 'single');
        formData.append('month', dateData);
        generateSingleMonthReport(dateData);
    } else if (dateData.type === 'range') {
        // Date range
        formData.append('type', 'range');
        formData.append('startMonth', dateData.startMonth);
        formData.append('endMonth', dateData.endMonth);
        generateRangeReport(dateData);
    } else {
        // Single month as object
        formData.append('type', 'single');
        formData.append('month', dateData.month);
        generateSingleMonthReport(dateData.month);
    }
}

function generateSingleMonthReport(selectedMonth) {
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

// New function to generate a date range report
function generateRangeReport(dateData) {
    // Create form data
    const formData = new FormData();
    formData.append('startMonth', dateData.startMonth);
    formData.append('endMonth', dateData.endMonth);

    console.log("Fetching new player registration data for range:", dateData.startMonth, "to", dateData.endMonth);

    // Fetch data from the server
    fetch('/GPA-FrontEnd/Reports/getNewPlayerRegistrationDataRange', {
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
            console.log("New player registration range data:", data);
            
            // Format the date range for display
            const startDate = new Date(dateData.startMonth + '-01');
            const endDate = new Date(dateData.endMonth + '-01');
            const displayRange = `${startDate.toLocaleDateString('en-US', { year: 'numeric', month: 'long' })} - ${endDate.toLocaleDateString('en-US', { year: 'numeric', month: 'long' })}`;

            // Generate the report HTML
            const reportHTML = `
            <div id="reportToPrint">
                <div class="report-header">
                    <img src="/GPA-FrontEnd/public/images/logo.png" alt="Grand Park Arena Logo" class="report-logo">
                    <h2>New Player Registration Report - ${displayRange}</h2>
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
                    </div>
                    <div class="summary-card">
                        <h3>Months Analyzed</h3>
                        <p class="number">${data.monthCount}</p>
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
                </div>

                <div class="report-table">
                    <h3>Top Registration Months</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>Month</th>
                                <th>Total Registrations</th>
                                <th>Academy Players</th>
                                <th>General Players</th>
                                <th>Male/Female Ratio</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${Object.keys(data.monthlyData)
                                .sort((a, b) => data.monthlyData[b].totalRegistrations - data.monthlyData[a].totalRegistrations)
                                .slice(0, 5)
                                .map(monthKey => {
                                    const monthData = data.monthlyData[monthKey];
                                    const maleCount = monthData.genderData.Male || 0;
                                    const femaleCount = monthData.genderData.Female || 0;
                                    const ratio = femaleCount > 0 ? (maleCount / femaleCount).toFixed(1) : 'N/A';
                                    
                                    return `<tr>
                                        <td>${monthData.display}</td>
                                        <td>${monthData.totalRegistrations}</td>
                                        <td>${monthData.playerTypeData.Academy || 0}</td>
                                        <td>${monthData.playerTypeData.General || 0}</td>
                                        <td>${maleCount}:${femaleCount} (${ratio})</td>
                                    </tr>`;
                                }).join('')
                            }
                        </tbody>
                    </table>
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
                                        <span>Total: ${monthData.totalRegistrations}</span>
                                        <span>Academy: ${monthData.playerTypeData.Academy || 0}</span>
                                        <span>General: ${monthData.playerTypeData.General || 0}</span>
                                    </div>
                                </div>
                                
                                <div class="month-summary">
                                    <h5>Gender Distribution</h5>
                                    <p>Male: ${monthData.genderData.Male || 0}, Female: ${monthData.genderData.Female || 0}, Other: ${monthData.genderData.Other || 0}</p>
                                    
                                    <h5>Age Categories</h5>
                                    <div class="category-summary">
                                        ${monthData.registrationsByAge && monthData.registrationsByAge.length > 0 ? 
                                            monthData.registrationsByAge.map(category => 
                                                `<p><strong>${category.ageCategory}:</strong> ${category.count} players</p>`
                                            ).join('') : 
                                            '<p>No age category data available for this month.</p>'
                                        }
                                    </div>
                                </div>
                                
                                <hr class="month-divider">
                            </div>
                        `;
                    }).join('')}
                </div>

                
<div class="chart-container full-width">
                    <h3>Monthly Registration Trend - ${displayRange}</h3>
                    <canvas id="monthlyTrendChart"></canvas>
                </div>

                <div class="chart-container full-width">
                    <h3>Age Category Distribution</h3>
                    <canvas id="ageCategoryChart"></canvas>
                </div>

                
                <div class="report-conclusion">
                    <h3>Key Insights</h3>
                    <ul>
                        <li>Total new registrations over the period: <strong>${data.totalRegistrations}</strong> players</li>
                        <li>Average monthly registrations: <strong>${(data.totalRegistrations / data.monthCount).toFixed(1)}</strong> players</li>
                        <li>Player type ratio: <strong>${data.playerTypeData.Academy} Academy</strong> vs <strong>${data.playerTypeData.General} General</strong> players</li>
                        <li>Gender distribution: <strong>${data.genderData.Male} Male</strong>, <strong>${data.genderData.Female} Female</strong>, <strong>${data.genderData.Other || 0} Other</strong></li>
                        <li>Most popular age category: <strong>${getMostPopularCategory(data.registrationsByAge)}</strong></li>
                        <li>Month with highest registrations: <strong>${getMonthWithHighestRegistrations(data.monthlyData)}</strong></li>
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
            const registrations = Object.keys(data.monthlyData).map(key => data.monthlyData[key].totalRegistrations);
            const academyData = Object.keys(data.monthlyData).map(key => data.monthlyData[key].playerTypeData.Academy || 0);
            const generalData = Object.keys(data.monthlyData).map(key => data.monthlyData[key].playerTypeData.General || 0);

            new Chart(monthlyTrendCtx, {
                type: 'bar',
                data: {
                    labels: months,
                    datasets: [
                        {
                            label: 'Academy Players',
                            data: academyData,
                            backgroundColor: '#4CAF50',
                            borderWidth: 1,
                            stack: 'Stack 0'
                        },
                        {
                            label: 'General Players',
                            data: generalData,
                            backgroundColor: '#2196F3',
                            borderWidth: 1,
                            stack: 'Stack 0'
                        },
                        {
                            label: 'Total Registrations',
                            data: registrations,
                            type: 'line',
                            borderColor: '#FFC107',
                            backgroundColor: 'rgba(255, 193, 7, 0.2)',
                            borderWidth: 2,
                            fill: false
                        }
                    ]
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
                            position: 'bottom',
                        }
                    }
                }
            });

            // Create the age category chart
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
        return 'No data available';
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
        return 'No data available';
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
    const date = new Date(selectedMonth + '-' + peakDay.toString().padStart(2, '0'));
    const formattedDate = date.toLocaleDateString('en-US', {
        month: 'short',
        day: 'numeric'
    });

    return `${formattedDate} (${maxCount} registrations)`;
}

// Helper function to get the month with highest registrations
export function getMonthWithHighestRegistrations(monthlyData) {
    if (!monthlyData || Object.keys(monthlyData).length === 0) {
        return 'No data available';
    }

    let maxCount = 0;
    let highestMonth = '';

    Object.keys(monthlyData).forEach(monthKey => {
        const count = monthlyData[monthKey].totalRegistrations;
        if (count > maxCount) {
            maxCount = count;
            highestMonth = monthlyData[monthKey].display;
        }
    });

    return `${highestMonth} (${maxCount} registrations)`;
}

