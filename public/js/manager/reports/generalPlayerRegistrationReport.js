// General Player Registration Report Module
import { reportModal, reportContent, printReport, downloadPDF } from '../reportgeneration.js';
import { getMostPopularCategory, getPeakRegistrationDay } from './newPlayerRegistrationReport.js';

export function generateGeneralPlayerRegistrationReport(selectedMonth) {
    // Show loading state
    reportContent.innerHTML = '<div class="loading">Loading report data...</div>';
    reportModal.style.display = "block";

    // Create form data
    const formData = new FormData();
    formData.append('month', selectedMonth);

    // Fetch data from the server
    fetch('/GPA-FrontEnd/Reports/getGeneralPlayerRegistrationData', {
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
            console.log("General player registration data:", data);
            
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
                    <h2>General Player Registration Report - ${displayMonth}</h2>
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
                        <h3>Total General Players</h3>
                        <p class="number">${data.totalRegistrations}</p>
                        <p class="trend ${data.growthPercentage >= 0 ? 'positive' : 'negative'}">
                            ${data.growthPercentage >= 0 ? '↑' : '↓'} ${Math.abs(data.growthPercentage).toFixed(1)}% from last month
                        </p>
                    </div>
                    <div class="summary-card">
                        <h3>Active Players</h3>
                        <p class="number">${data.activePlayers}</p>
                        <p class="percentage">${data.totalRegistrations > 0 ? ((data.activePlayers / data.totalRegistrations) * 100).toFixed(1) : 0}% of total</p>
                    </div>
                    <div class="summary-card">
                        <h3>Gender Ratio</h3>
                        <p class="ratio">
                            <span class="male">M: ${data.genderData.Male}</span> | 
                            <span class="female">F: ${data.genderData.Female}</span>
                        </p>
                    </div>
                    <div class="summary-card">
                        <h3>Average Age</h3>
                        <p class="number">${data.averageAge || 'N/A'}</p>
                        <p class="sub-text">years</p>
                    </div>
                </div>

                <div class="report-charts">
                    <div class="chart-container">
                        <h3>Age Distribution</h3>
                        <canvas id="ageDistributionChart"></canvas>
                    </div>
                    <div class="chart-container">
                        <h3>Gender Distribution</h3>
                        <canvas id="genderDistributionChart"></canvas>
                    </div>
                </div>

                <div class="report-charts">
                    <div class="chart-container">
                        <h3>Membership Duration</h3>
                        <canvas id="membershipDurationChart"></canvas>
                    </div>
                    <div class="chart-container">
                        <h3>Activity Status</h3>
                        <canvas id="activityStatusChart"></canvas>
                    </div>
                </div>

                <div class="chart-container full-width">
                    <h3>Monthly Registration Trend</h3>
                    <canvas id="monthlyTrendChart"></canvas>
                </div>

                <div class="report-table">
                    <h3>Recent General Player Registrations (${displayMonth})</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Gender</th>
                                <th>Age</th>
                                <th>Registration Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${data.recentPlayers && data.recentPlayers.length > 0 ? 
                                data.recentPlayers.map(player => {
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
                                        <td>${player.gender || 'N/A'}</td>
                                        <td>${age}</td>
                                        <td>${regDate}</td>
                                        <td class="${player.status === 'Active' ? 'paid-status' : 'unpaid-status'}">${player.status || 'N/A'}</td>
                                    </tr>`;
                                }).join('') : 
                                '<tr><td colspan="6">No new general players registered this month</td></tr>'
                            }
                        </tbody>
                    </table>
                </div>

                <div class="report-conclusion">
                    <h3>Key Insights</h3>
                    <ul>
                        <li>Total general player registrations: <strong>${data.totalRegistrations}</strong> players</li>
                        <li>Month-over-month growth: <strong class="${data.growthPercentage >= 0 ? 'positive' : 'negative'}">${data.growthPercentage >= 0 ? '+' : ''}${data.growthPercentage.toFixed(1)}%</strong> (${data.previousMonthCount} → ${data.currentMonthCount})</li>
                        <li>Active players: <strong>${data.activePlayers}</strong> (${data.totalRegistrations > 0 ? ((data.activePlayers / data.totalRegistrations) * 100).toFixed(1) : 0}% of total)</li>
                        <li>Gender distribution: <strong>${data.genderData.Male} Male</strong>, <strong>${data.genderData.Female} Female</strong>, <strong>${data.genderData.Other || 0} Other</strong></li>
                        <li>Average age of general players: <strong>${data.averageAge || 'N/A'} years</strong></li>
                        ${data.mostCommonAgeGroup ? 
                            `<li>Most common age group: <strong>${data.mostCommonAgeGroup}</strong></li>` : 
                            ''
                        }
                        ${data.averageMembershipDuration ? 
                            `<li>Average membership duration: <strong>${data.averageMembershipDuration} months</strong></li>` : 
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

            // Create the age distribution chart
            if (data.ageDistribution && data.ageDistribution.length > 0) {
                const ageDistributionCtx = document.getElementById('ageDistributionChart').getContext('2d');
                const ageGroups = data.ageDistribution.map(item => item.ageGroup);
                const ageCounts = data.ageDistribution.map(item => item.count);

                new Chart(ageDistributionCtx, {
                    type: 'bar',
                    data: {
                        labels: ageGroups,
                        datasets: [{
                            label: 'Number of Players',
                            data: ageCounts,
                            backgroundColor: '#4CAF50',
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

            // Create the gender distribution chart
            if (data.genderData) {
                const genderDistributionCtx = document.getElementById('genderDistributionChart').getContext('2d');
                const genderLabels = Object.keys(data.genderData);
                const genderCounts = genderLabels.map(label => data.genderData[label]);
                
                // Define colors for different genders
                const genderColors = {
                    'Male': '#2196F3',
                    'Female': '#E91E63',
                    'Other': '#9C27B0'
                };
                
                // Map colors to labels, defaulting to a standard color if not found
                const backgroundColors = genderLabels.map(label => 
                    genderColors[label] || `hsl(${Math.floor(Math.random() * 360)}, 70%, 60%)`
                );

                new Chart(genderDistributionCtx, {
                    type: 'pie',
                    data: {
                        labels: genderLabels,
                        datasets: [{
                            data: genderCounts,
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

            // Create the membership duration chart
            if (data.membershipDuration && data.membershipDuration.length > 0) {
                const membershipDurationCtx = document.getElementById('membershipDurationChart').getContext('2d');
                const durationGroups = data.membershipDuration.map(item => item.durationGroup);
                const durationCounts = data.membershipDuration.map(item => item.count);

                new Chart(membershipDurationCtx, {
                    type: 'bar',
                    data: {
                        labels: durationGroups,
                        datasets: [{
                            label: 'Number of Players',
                            data: durationCounts,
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

            // Create the activity status chart
            if (data.activityStatus) {
                const activityStatusCtx = document.getElementById('activityStatusChart').getContext('2d');
                const statusLabels = Object.keys(data.activityStatus);
                const statusCounts = statusLabels.map(label => data.activityStatus[label]);
                
                // Define colors for different statuses
                const statusColors = {
                    'Active': '#4CAF50',
                    'Inactive': '#F44336',
                    'Suspended': '#FFC107',
                    'Expired': '#9E9E9E'
                };
                
                // Map colors to labels, defaulting to a standard color if not found
                const backgroundColors = statusLabels.map(label => 
                    statusColors[label] || `hsl(${Math.floor(Math.random() * 360)}, 70%, 60%)`
                );

                new Chart(activityStatusCtx, {
                    type: 'doughnut',
                    data: {
                        labels: statusLabels,
                        datasets: [{
                            data: statusCounts,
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

            // Create the monthly trend chart
            if (data.monthlyTrend && data.monthlyTrend.length > 0) {
                const monthlyTrendCtx = document.getElementById('monthlyTrendChart').getContext('2d');
                const months = data.monthlyTrend.map(item => item.month);
                const registrationCounts = data.monthlyTrend.map(item => item.count);

                new Chart(monthlyTrendCtx, {
                    type: 'line',
                    data: {
                        labels: months,
                        datasets: [{
                            label: 'New Registrations',
                            data: registrationCounts,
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
