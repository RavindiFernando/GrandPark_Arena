// Kits & Equipment Report Module
import { reportModal, reportContent, printReport, downloadPDF } from '../reportgeneration.js';

export function generateKitsEquipmentReport(selectedMonth) {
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
