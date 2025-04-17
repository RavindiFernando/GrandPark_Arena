// Get the modals
        const reportModal = document.getElementById('reportModal');
        const monthSelectionModal = document.getElementById('monthSelectionModal');
        const reportContent = document.getElementById('reportContent');
        const closeBtn = document.getElementsByClassName('close')[0];
        const closeMonthBtn = document.getElementById('closeMonthModal');
        const monthSelector = document.getElementById('monthSelector');
        const generateMonthlyReportBtn = document.getElementById('generateMonthlyReport');

        // Close the report modal when clicking the close button
        closeBtn.onclick = function() {
            reportModal.style.display = "none";
        }

        // Close the month selection modal when clicking the close button
        closeMonthBtn.onclick = function() {
            monthSelectionModal.style.display = "none";
        }

        // Close the modals when clicking outside of them
        window.onclick = function(event) {
            if (event.target == reportModal) {
                reportModal.style.display = "none";
            }
            if (event.target == monthSelectionModal) {
                monthSelectionModal.style.display = "none";
            }
        }

        // Update the monthly report generation handler
generateMonthlyReportBtn.addEventListener('click', () => {
    const selectedMonth = monthSelector.value; // Format: YYYY-MM
    const reportType = generateMonthlyReportBtn.getAttribute('data-report-type') || 'monthlyFees';
    monthSelectionModal.style.display = "none";

    if (reportType === 'monthlyFees') {
        generateMonthlyFeesReport(selectedMonth);
    } else if (reportType === 'kitsPurchasing') {
        generateKitsEquipmentReport(selectedMonth);
    } else if (reportType === 'newRegistration') {
        generateNewPlayerRegistrationReport(selectedMonth);
    } else if (reportType === 'privateSessions') {
        generatePrivateSessionsReport(selectedMonth);
    } else if (reportType === 'generalPlayerRegistration') {
        generateGeneralPlayerRegistrationReport(selectedMonth);
    } else if (reportType === 'eventBooking') {
        generateEventBookingReport(selectedMonth);
    }
});


        function generateMonthlyFeesReport(selectedMonth) {
            // Show loading state
            reportContent.innerHTML = '<div class="loading">Loading report data...</div>';
            reportModal.style.display = "block";

            // Create form data
            const formData = new FormData();
            formData.append('month', selectedMonth);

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

        // Helper function to determine the category with highest payment rate
        function getHighestPaymentCategory(categoryData) {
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

        // Add this new function for generating the Kits & Equipment report
        function generateKitsEquipmentReport(selectedMonth) {
            // Show loading state
            reportContent.innerHTML = '<div class="loading">Loading report data...</div>';
            reportModal.style.display = "block";

            // Create form data
            const formData = new FormData();
            formData.append('month', selectedMonth);

            console.log("Fetching kits equipment data for month:", selectedMonth);

            // Fetch data from the server
            fetch('/GPA-FrontEnd/Reports/getKitsEquipmentData', {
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

                    // Generate the report HTML
                    const reportHTML = `
                    <div id="reportToPrint">
                        <div class="report-header">
                                                        <img src="/GPA-FrontEnd/public/images/logo.png" alt="Grand Park Arena Logo" class="report-logo">
                            <h2>Kits & Equipment Purchasing Report - ${displayMonth}</h2>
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
                                <h3>Total Orders</h3>
                                <p class="number">${data.salesSummary.orderCount || 0}</p>
                            </div>
                            <div class="summary-card">
                                <h3>Total Sales</h3>
                                <p class="number">Rs. ${parseFloat(data.salesSummary.totalSales || 0).toLocaleString()}</p>
                            </div>
                            <div class="summary-card">
                                <h3>Low Stock Items</h3>
                                <p class="number">${data.lowStockItems.length}</p>
                            </div>
                            <div class="summary-card">
                                <h3>Categories</h3>
                                <p class="number">${data.inventoryByCategory.length}</p>
                            </div>
                        </div>

                        <div class="report-charts">
                            <div class="chart-container">
                                <h3>Sales by Category</h3>
                                <canvas id="salesByCategoryChart"></canvas>
                            </div>
                            <div class="chart-container">
                                <h3>Top Selling Items</h3>
                                <canvas id="topSellingItemsChart"></canvas>
                            </div>
                        </div>

                        <div class="report-tables">
                            <div class="report-table">
                                <h3>Low Stock Items (Quantity ≤ 5)</h3>
                                <table>
                                    <thead>
                                        <tr>
                                            <th>Item Name</th>
                                            <th>Category</th>
                                            <th>Price</th>
                                            <th>Quantity Left</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        ${data.lowStockItems.length > 0 ? 
                                            data.lowStockItems.map(item => `
                                                <tr>
                                                    <td>${item.name}</td>
                                                    <td>${item.category}</td>
                                                    <td>Rs. ${parseFloat(item.price).toLocaleString()}</td>
                                                    <td>${item.quantity}</td>
                                                </tr>
                                            `).join('') : 
                                            '<tr><td colspan="4">No low stock items found</td></tr>'
                                        }
                                    </tbody>
                                </table>
                            </div>

                            <div class="report-table">
                                <h3>Top Selling Items (${displayMonth})</h3>
                                <table>
                                    <thead>
                                        <tr>
                                            <th>Item Name</th>
                                            <th>Category</th>
                                            <th>Quantity Sold</th>
                                            <th>Revenue</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        ${data.topSellingItems.length > 0 ? 
                                            data.topSellingItems.map(item => `
                                                <tr>
                                                    <td>${item.name}</td>
                                                    <td>${item.category}</td>
                                                    <td>${item.totalQuantitySold}</td>
                                                    <td>Rs. ${parseFloat(item.totalRevenue).toLocaleString()}</td>
                                                </tr>
                                            `).join('') : 
                                            '<tr><td colspan="4">No sales data for this month</td></tr>'
                                        }
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="report-conclusion">
                            <h3>Recommendations</h3>
                            <ul>
                                <li>Consider restocking the ${data.lowStockItems.length} items with low inventory levels.</li>
                                <li>The top selling category is ${data.salesByCategory.length > 0 ? data.salesByCategory[0].category : 'N/A'} with ${data.salesByCategory.length > 0 ? 'Rs. ' + parseFloat(data.salesByCategory[0].totalRevenue).toLocaleString() : '0'} in sales.</li>
                            </ul>
                        </div>
                    </div>
                    <div class="report-actions">
                        <button id="printReport" class="btn-action">Print Report</button>
                        <button id="downloadPDF" class="btn-action">Download as PDF</button>
                    </div>
                `;

                    reportContent.innerHTML = reportHTML;

                    // Create the sales by category chart
                    if (data.salesByCategory && data.salesByCategory.length > 0) {
                        const categoryCtx = document.getElementById('salesByCategoryChart').getContext('2d');
                        const categories = data.salesByCategory.map(item => item.category);
                        const salesData = data.salesByCategory.map(item => item.totalRevenue);

                        new Chart(categoryCtx, {
                            type: 'pie',
                            data: {
                                labels: categories,
                                datasets: [{
                                    data: salesData,
                                    backgroundColor: [
                                        '#4CAF50', '#2196F3', '#FFC107', '#F44336',
                                        '#9C27B0', '#FF5722', '#795548', '#607D8B',
                                        '#E91E63', '#00BCD4'
                                    ],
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

                    // Create the top selling items chart
                    if (data.topSellingItems && data.topSellingItems.length > 0) {
                        const itemsCtx = document.getElementById('topSellingItemsChart').getContext('2d');
                        const items = data.topSellingItems.slice(0, 5).map(item => item.name);
                        const quantitySold = data.topSellingItems.slice(0, 5).map(item => item.totalQuantitySold);

                        new Chart(itemsCtx, {
                            type: 'bar',
                            data: {
                                labels: items,
                                datasets: [{
                                    label: 'Quantity Sold',
                                    data: quantitySold,
                                    backgroundColor: '#4CAF50',
                                    borderWidth: 1
                                }]
                            },
                            options: {
                                responsive: true,
                                scales: {
                                    y: {
                                        beginAtZero: true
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

        // Add this new function for generating the New Player Registration report
        function generateNewPlayerRegistrationReport(selectedMonth) {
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

        // Function to generate Private Sessions Report
        function generatePrivateSessionsReport(selectedMonth) {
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

        // Helper function to get the most popular age category
        function getMostPopularCategory(registrationsByAge) {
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
        function getPeakRegistrationDay(dailyRegistrations, selectedMonth) {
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

        // Extract the print and download functionality into reusable functions
        function printReport() {
            // First convert all charts to images
            const charts = document.querySelectorAll('canvas');
            const chartImages = [];

            // Create a promise for each chart conversion
            const promises = Array.from(charts).map((canvas, index) => {
                return new Promise((resolve) => {
                    const image = new Image();
                    image.src = canvas.toDataURL('image/png');
                    image.style.width = '100%';
                    image.style.maxHeight = '300px';
                    chartImages.push(image);
                    image.onload = resolve;
                });
            });

            // When all charts are converted to images
            Promise.all(promises).then(() => {
                // Replace each canvas with its image version
                charts.forEach((canvas, index) => {
                    const parent = canvas.parentNode;
                    parent.replaceChild(chartImages[index], canvas);
                });

                // Now print the document
                const printContents = document.getElementById('reportToPrint').innerHTML;
                const originalContents = document.body.innerHTML;

                document.body.innerHTML = `
                <div class="print-container">
                    ${printContents}
                </div>
                <style>
                    .report-actions, .close { display: none; }
                    body { font-family: 'Poppins', sans-serif; }
                    .report-header { text-align: center; margin-bottom: 20px; }
                    .report-logo { max-width: 150px; }
                    .report-date { color: #666; }
                    .report-summary { display: flex; justify-content: space-between; margin: 20px 0; flex-wrap: wrap; }
                    .summary-card { border: 1px solid #ddd; padding: 15px; width: 22%; }
                    .chart-container { width: 48%; margin-bottom: 20px; }
                    .report-conclusion { border: 1px solid #ddd; padding: 15px; margin: 20px 0; }
                    .report-tables { margin: 20px 0; }
                    .report-table { margin-bottom: 30px; }
                    .report-table table { width: 100%; border-collapse: collapse; }
                    .report-table th, .report-table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                    .report-table th { background-color: #f2f2f2; }
                    @media print {
                        .chart-container img { max-width: 100%; height: auto; }
                    }
                </style>
            `;

                window.print();
                document.body.innerHTML = originalContents;
                location.reload();
            });
        }

        function downloadPDF() {
            // Show loading indicator
            const button = document.getElementById('downloadPDF');
            const originalText = button.textContent;
            button.textContent = 'Preparing PDF...';
            button.disabled = true;

            // First convert all charts to images
            const charts = document.querySelectorAll('canvas');
            const chartImages = [];

            // Create a promise for each chart conversion
            const promises = Array.from(charts).map((canvas) => {
                return new Promise((resolve) => {
                    const image = new Image();
                    image.src = canvas.toDataURL('image/png');
                    image.style.width = '100%';
                    image.style.maxHeight = '300px';
                    chartImages.push(image);
                    image.onload = resolve;
                });
            });

            // When all charts are converted to images
            Promise.all(promises).then(() => {
                // Replace each canvas with its image version
                charts.forEach((canvas, index) => {
                    const parent = canvas.parentNode;
                    parent.replaceChild(chartImages[index], canvas);
                });

                // Hide the action buttons during PDF generation
                const actionButtons = document.querySelector('.report-actions');
                if (actionButtons) {
                    actionButtons.style.display = 'none';
                }

                // Get the report element
                const reportElement = document.getElementById('reportToPrint');

                // Get the report title for the filename
                const reportTitle = reportElement.querySelector('h2').textContent.split('-')[0].trim().replace(/\s+/g, '_');
                const monthYear = reportElement.querySelector('h2').textContent.split('-')[1].trim().replace(/\s+/g, '_');

// Configure the PDF options
const options = {
    margin: [10, 10, 10, 10],
    filename: `${reportTitle}_${monthYear}.pdf`,
    image: {
        type: 'jpeg',
        quality: 0.98
    },
    html2canvas: {
        scale: 2,
        useCORS: true,
        logging: false
    },
    jsPDF: {
        unit: 'mm',
        format: 'a4',
        orientation: 'portrait'
    }
};

// Generate the PDF
html2pdf()
    .from(reportElement)
    .set(options)
    .save()
    .then(() => {
        // Restore the action buttons
        if (actionButtons) {
            actionButtons.style.display = 'flex';
        }

        // Restore the button
        button.textContent = originalText;
        button.disabled = false;

        // Reload the page to restore the charts
        setTimeout(() => {
            location.reload();
        }, 1000);
    })
    .catch(error => {
        console.error('Error generating PDF:', error);
        alert('There was an error generating the PDF. Please try again.');

        // Restore the action buttons
        if (actionButtons) {
            actionButtons.style.display = 'flex';
        }

        // Restore the button
        button.textContent = originalText;
        button.disabled = false;
    });
});
}

// Update the event listener for the generate buttons
document.querySelectorAll('.btn-generate').forEach(button => {
button.addEventListener('click', () => {
const reportType = button.getAttribute('data-report');
if (reportType === 'monthlyFees') {
    // Show month selection modal for monthly fees report
    document.getElementById('monthSelectionModalTitle').textContent = "Select Month for Monthly Fees Report";
    document.getElementById('generateMonthlyReport').setAttribute('data-report-type', 'monthlyFees');
    monthSelectionModal.style.display = "block";
} else if (reportType === 'kitsPurchasing') {
    // Show month selection modal for kits & equipment report
    document.getElementById('monthSelectionModalTitle').textContent = "Select Month for Kits & Equipment Report";
    document.getElementById('generateMonthlyReport').setAttribute('data-report-type', 'kitsPurchasing');
    monthSelectionModal.style.display = "block";
} else if (reportType === 'newRegistration') {
    // Show month selection modal for new player registration report
    document.getElementById('monthSelectionModalTitle').textContent = "Select Month for New Player Registration Report";
    document.getElementById('generateMonthlyReport').setAttribute('data-report-type', 'newRegistration');
    monthSelectionModal.style.display = "block";
} else if (reportType === 'privateSessions') {
    // Show month selection modal for private sessions report
    document.getElementById('monthSelectionModalTitle').textContent = "Select Month for Private Sessions Report";
    document.getElementById('generateMonthlyReport').setAttribute('data-report-type', 'privateSessions');
    monthSelectionModal.style.display = "block";
} else if (reportType === 'generalPlayerRegistration') {
    // Show month selection modal for general player registration report
    document.getElementById('monthSelectionModalTitle').textContent = "Select Month for General Player Registration Report";
    document.getElementById('generateMonthlyReport').setAttribute('data-report-type', 'generalPlayerRegistration');
    monthSelectionModal.style.display = "block";
} else if (reportType === 'eventBooking') {
    // Show month selection modal for event booking report
    document.getElementById('monthSelectionModalTitle').textContent = "Select Month for Event Booking & Income Report";
    document.getElementById('generateMonthlyReport').setAttribute('data-report-type', 'eventBooking');
    monthSelectionModal.style.display = "block";
} else {
    alert(`Report type '${reportType}' is coming soon.`);
}
});
});



// Add this function to your reportGeneration.php file
function generateEventBookingReport(selectedMonth) {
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


