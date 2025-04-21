// Kits & Equipment Report Module
import { reportModal, reportContent, printReport, downloadPDF } from '../reportgeneration.js';

export function generateKitsEquipmentReport(dateData) {
    // Add global styles for proper pagination
    const style = document.createElement('style');
    style.textContent = `
        @media print {
            .page-break-before { page-break-before: always; }
            .page-break-after { page-break-after: always; }
            .no-page-break { page-break-inside: avoid; }
            .month-section { page-break-before: always; }
            .month-section:first-child { page-break-before: auto; }
            .report-table { page-break-before: always; }
            .chart-container { page-break-inside: avoid; }
            table { page-break-inside: auto; }
            tr { page-break-inside: avoid; }
            .report-header, .report-summary { page-break-after: avoid; }
        }
    `;
    document.head.appendChild(style);
    
    // Show loading state
    reportContent.innerHTML = '<div class="loading">Loading report data...</div>';
    reportModal.style.display = "block";

    // Check if dateData is a string (legacy support) or an object
    if (typeof dateData === 'string') {
        // Single month as string
        generateSingleMonthReport(dateData);
    } else if (dateData.type === 'range') {
        // Date range
        generateRangeReport(dateData);
    } else {
        // Single month as object
        generateSingleMonthReport(dateData.month);
    }
}

// Keep the existing function but rename it to generateSingleMonthReport
function generateSingleMonthReport(selectedMonth) {
    // Create form data
    const formData = new FormData();
    formData.append('month', selectedMonth);

    console.log("Fetching kits equipment data for month:", selectedMonth);

    // Fetch data from the server
    fetch('/GPA-frontEnd/Reports/getKitsEquipmentData', {
            method: 'POST',
            body: formData
        })
        .then(response => {
            console.log("Response status:", response.status);
            if (!response.ok) {
                throw new Error(`Server responded with status: ${response.status}`);
            }
            return response.text(); // Get the raw text first to check for issues
        })
        .then(text => {
            // Try to parse the response as JSON
            try {
                console.log("Raw response:", text.substring(0, 500)); // Log the first 500 chars for debugging
                return JSON.parse(text);
            } catch (e) {
                console.error("Failed to parse JSON:", e);
                throw new Error(`Invalid JSON response: ${text.substring(0, 100)}...`);
            }
        })
        .then(data => {
            console.log("Received data:", data);
            
            // Check if there was an error
            if (data.error) {
                reportContent.innerHTML = `
                    <div class="error">
                        <h3>Error loading report data</h3>
                        <p>${data.message || 'Unknown error'}</p>
                        <p>${data.details || 'Please try again later or contact the system administrator.'}</p>
                        <button class="btn-action" onclick="location.reload()">Refresh Page</button>
                    </div>
                `;
                return;
            }
            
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

                <div class="report-charts no-page-break">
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
                    <div class="report-table page-break-before">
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

                    <div class="report-table page-break-before">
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

                <div class="report-conclusion no-page-break">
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
                        },
                        animation: {
                            duration: 500 // Shorter animation to ensure chart renders quickly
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
                        },
                        animation: {
                            duration: 500 // Shorter animation to ensure chart renders quickly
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
// New function to generate a date range report
function generateRangeReport(dateData) {
    // Create form data
    const formData = new FormData();
    formData.append('type', 'range');
    formData.append('startMonth', dateData.startMonth);
    formData.append('endMonth', dateData.endMonth);

    console.log("Fetching kits equipment data for range:", dateData.startMonth, "to", dateData.endMonth);

    // Fetch data from the server - use the correct endpoint
    fetch('/GPA-frontEnd/Reports/getKitsEquipmentDataRange', {
            method: 'POST',
            body: formData
        })
        .then(response => {
            console.log("Response status:", response.status);
            if (!response.ok) {
                throw new Error(`Server responded with status: ${response.status}`);
            }
            
            // Check content type
            const contentType = response.headers.get('content-type');
            if (!contentType || !contentType.includes('application/json')) {
                return response.text().then(text => {
                    console.error("Non-JSON response:", text.substring(0, 500));
                    throw new Error(`Expected JSON response but got ${contentType}`);
                });
            }
            
            return response.json();
        })
        .then(data => {
            console.log("Received range data:", data);
            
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
            // Format the date range for display
            const startMonth = new Date(dateData.startMonth + '-01').toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'long'
            });
            
            const endMonth = new Date(dateData.endMonth + '-01').toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'long'
            });

            // Generate the report HTML for range data
            const reportHTML = `
            <div id="reportToPrint">
                <div class="report-header">
                    <img src="/GPA-FrontEnd/public/images/logo.png" alt="Grand Park Arena Logo" class="report-logo">
                    <h2>Kits & Equipment Purchasing Report - ${startMonth} to ${endMonth}</h2>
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
                        <p class="number">${data.totalOrders || 0}</p>
                        <p class="sub-text">Avg: ${Math.round((data.totalOrders || 0) / data.monthCount)} per month</p>
                    </div>
                    <div class="summary-card">
                        <h3>Total Sales</h3>
                        <p class="number">Rs. ${parseFloat(data.totalSales || 0).toLocaleString()}</p>
                        <p class="sub-text">Avg: Rs. ${parseFloat((data.totalSales || 0) / data.monthCount).toLocaleString()} per month</p>
                    </div>
                    <div class="summary-card">
                        <h3>Low Stock Items</h3>
                        <p class="number">${data.lowStockItems.length}</p>
                    </div>
                    <div class="summary-card">
                        <h3>Months Analyzed</h3>
                        <p class="number">${data.monthCount}</p>
                    </div>
                </div>

                <div class="report-charts no-page-break">
                    <div class="chart-container full-width">
                        <h3>Monthly Sales Trend</h3>
                        <canvas id="monthlySalesChart"></canvas>
                    </div>
                </div>
                
                <div class="report-charts no-page-break">
                    <div class="chart-container">
                        <h3>Overall Sales by Category</h3>
                        <canvas id="overallSalesByCategoryChart"></canvas>
                    </div>
                    <div class="chart-container">
                        <h3>Top Selling Items (Overall)</h3>
                        <canvas id="overallTopSellingItemsChart"></canvas>
                    </div>
                </div>

                                <div class="report-table page-break-before">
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

                <div class="report-table page-break-before">
                    <h3>Top Selling Items (Overall)</h3>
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
                            ${data.overallTopSellingItems.length > 0 ? 
                                data.overallTopSellingItems.map(item => `
                                    <tr>
                                        <td>${item.name}</td>
                                        <td>${item.category}</td>
                                        <td>${item.totalQuantitySold}</td>
                                        <td>Rs. ${parseFloat(item.totalRevenue).toLocaleString()}</td>
                                    </tr>
                                `).join('') : 
                                '<tr><td colspan="4">No sales data for this period</td></tr>'
                            }
                        </tbody>
                    </table>
                </div>

                <div class="monthly-breakdown">
                    <h3>Monthly Breakdown</h3>
                    
                    ${Object.keys(data.monthlyData).map((monthKey, monthIndex) => {
                        const monthData = data.monthlyData[monthKey];
                        return `
                            <div class="month-section ${monthIndex > 0 ? 'page-break-before' : ''}">
                                <div class="month-header">
                                    <h4>${monthData.display}</h4>
                                    <div class="month-stats">
                                        <span class="orders">Orders: ${monthData.orderCount}</span>
                                        <span class="revenue">Revenue: Rs. ${parseFloat(monthData.totalSales || 0).toLocaleString()}</span>
                                    </div>
                                </div>
                                
                                <div class="month-summary">
                                    <h5>Sales by Category</h5>
                                    <div class="category-summary">
                                        ${monthData.salesByCategory.length > 0 ? 
                                            monthData.salesByCategory.map(category => `
                                                <p><strong>${category.category}:</strong> Rs. ${parseFloat(category.totalRevenue).toLocaleString()} 
                                                (${category.totalQuantitySold} items sold)</p>
                                            `).join('') : 
                                            '<p>No category data available for this month.</p>'
                                        }
                                    </div>
                                </div>
                                
                                <div class="month-table">
                                    <h5>Top Selling Items (${monthData.display})</h5>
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
                                            ${monthData.topSellingItems.length > 0 ? 
                                                monthData.topSellingItems.slice(0, 5).map(item => `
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
                                
                                <hr class="month-divider">
                            </div>
                        `;
                    }).join('')}
                </div>

                <div class="report-conclusion no-page-break">
                    <h3>Insights & Recommendations</h3>
                    <ul>
                        <li>The highest sales month was <strong>${data.highestSalesMonth.display}</strong> with <strong>Rs. ${parseFloat(data.highestSalesMonth.totalSales).toLocaleString()}</strong> in revenue.</li>
                        <li>The top selling category overall is <strong>${data.overallSalesByCategory.length > 0 ? data.overallSalesByCategory[0].category : 'N/A'}</strong> with <strong>${data.overallSalesByCategory.length > 0 ? 'Rs. ' + parseFloat(data.overallSalesByCategory[0].totalRevenue).toLocaleString() : '0'}</strong> in sales.</li>
                        <li>Consider restocking the <strong>${data.lowStockItems.length}</strong> items with low inventory levels.</li>
                        <li>Average monthly sales: <strong>Rs. ${parseFloat((data.totalSales || 0) / data.monthCount).toLocaleString()}</strong></li>
                    </ul>
                </div>
            </div>
            <div class="report-actions">
                <button id="printReport" class="btn-action">Print Report</button>
                <button id="downloadPDF" class="btn-action">Download as PDF</button>
            </div>
        `;

            reportContent.innerHTML = reportHTML;

            // Create the monthly sales trend chart
            const monthlyTrendCtx = document.getElementById('monthlySalesChart').getContext('2d');
            const months = Object.keys(data.monthlyData).map(key => data.monthlyData[key].display);
            const orderCounts = Object.keys(data.monthlyData).map(key => data.monthlyData[key].orderCount);
            const salesData = Object.keys(data.monthlyData).map(key => data.monthlyData[key].totalSales);

            new Chart(monthlyTrendCtx, {
                type: 'bar',
                data: {
                    labels: months,
                    datasets: [
                        {
                            label: 'Orders',
                            data: orderCounts,
                            backgroundColor: '#4CAF50',
                            borderWidth: 1,
                            order: 2,
                            yAxisID: 'y'
                        },
                        {
                            label: 'Revenue (Rs.)',
                            data: salesData,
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
                                text: 'Number of Orders'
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
                    },
                    animation: {
                        duration: 500 // Shorter animation to ensure chart renders quickly
                    }
                }
            });

            // Create the overall sales by category chart
            if (data.overallSalesByCategory && data.overallSalesByCategory.length > 0) {
                const categoryCtx = document.getElementById('overallSalesByCategoryChart').getContext('2d');
                const categories = data.overallSalesByCategory.map(item => item.category);
                const categorySalesData = data.overallSalesByCategory.map(item => item.totalRevenue);

                new Chart(categoryCtx, {
                    type: 'pie',
                    data: {
                        labels: categories,
                        datasets: [{
                            data: categorySalesData,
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
                        },
                        animation: {
                            duration: 500 // Shorter animation to ensure chart renders quickly
                        }
                    }
                });
            }

            // Create the overall top selling items chart
            if (data.overallTopSellingItems && data.overallTopSellingItems.length > 0) {
                const itemsCtx = document.getElementById('overallTopSellingItemsChart').getContext('2d');
                const items = data.overallTopSellingItems.slice(0, 5).map(item => item.name);
                const quantitySold = data.overallTopSellingItems.slice(0, 5).map(item => item.totalQuantitySold);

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
                        },
                        animation: {
                            duration: 500 // Shorter animation to ensure chart renders quickly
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

