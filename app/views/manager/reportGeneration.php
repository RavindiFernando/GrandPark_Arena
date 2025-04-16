<?php
require_once APPROOT . '/helpers/auth_check.php';
authCheck(['Manager'])
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manager Reports</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/GPA-FrontEnd/public/css/manager/reportGeneration.css?v=<?php echo time(); ?>">
    <!-- Add Chart.js library -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Add jsPDF for PDF generation -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.3/html2pdf.bundle.min.js"></script>
</head>

<body>
    <?php include APPROOT . '/views/components/navbar.php'; ?>
    <div class="reports-page">
        <header>
            <h3>Generate Reports</h3>
            <p>Select and generate reports to monitor and analyze operations effectively.</p>
        </header>
        <br />
        <div class="reports-grid">
            <!-- Academy Reports -->
            <div class="report-box">
                <h4>Academy Reports</h4>
                <ul>
                    <li>
                        <span>Monthly Fees Report</span>
                        <button class="btn-generate" data-report="monthlyFees">Generate</button>
                    </li>
                    <li>
                        <span>Kits & Equipment Purchasing Report</span>
                        <button class="btn-generate" data-report="kitsPurchasing">Generate</button>
                    </li>
                    <li>
                        <span>New Registration Report</span>
                        <button class="btn-generate" data-report="newRegistration">Generate</button>
                    </li>
                </ul>
            </div>

            <!-- Session-Related Reports -->
            <div class="report-box">
                <h4>Session-Related Reports</h4>
                <ul>
                    <li>
                        <span>Private Sessions Report</span>
                        <button class="btn-generate" data-report="privateSessions">Generate</button>
                    </li>
                    <li>
                        <span>New General Player Registration Report</span>
                        <button class="btn-generate" data-report="generalPlayerRegistration">Generate</button>
                    </li>
                </ul>
            </div>

            <!-- Events Reports -->
            <div class="report-box">
                <h4>Events Reports</h4>
                <ul>
                    <li>
                        <span>Event Booking & Income Report</span>
                        <button class="btn-generate" data-report="eventBooking">Generate</button>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Report Modal -->
        <div id="reportModal" class="modal">
            <div class="modal-content">
                <span class="close">&times;</span>
                <div id="reportContent">
                    <!-- Report content will be loaded here -->
                </div>
            </div>
        </div>

        <!-- Month Selection Modal for Monthly Fees Report -->
        <div id="monthSelectionModal" class="modal">
            <div class="modal-content" style="max-width: 400px;">
                <span class="close" id="closeMonthModal">&times;</span>
                <h3>Select Month</h3>
                <div class="month-selector">
                    <input type="month" id="monthSelector" value="<?php echo date('Y-m'); ?>">
                    <button id="generateMonthlyReport" class="btn-action">Generate Report</button>
                </div>
            </div>
        </div>
    </div>

    <script>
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

        // Handle button click to fetch report
        document.querySelectorAll('.btn-generate').forEach(button => {
            button.addEventListener('click', () => {
                const reportType = button.getAttribute('data-report');
                if (reportType === 'monthlyFees') {
                    // Show month selection modal for monthly fees report
                    monthSelectionModal.style.display = "block";
                } else {
                    alert(`Generating ${reportType} report... Feature coming soon.`);
                }
            });
        });

        // Handle monthly report generation with selected month
        generateMonthlyReportBtn.addEventListener('click', () => {
            const selectedMonth = monthSelector.value; // Format: YYYY-MM
            monthSelectionModal.style.display = "none";
            generateMonthlyFeesReport(selectedMonth);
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
                    document.getElementById('printReport').addEventListener('click', () => {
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
                                    @media print {
                                        .chart-container img { max-width: 100%; height: auto; }
                                    }
                                </style>
                            `;
                            
                            window.print();
                            document.body.innerHTML = originalContents;
                            location.reload();
                        });
                    });

                    document.getElementById('downloadPDF').addEventListener('click', () => {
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
                            
                            // Configure the PDF options
                            const options = {
                                margin: [10, 10, 10, 10],
                                filename: `Monthly_Fees_Report_${displayMonth.replace(' ', '_')}.pdf`,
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
                    });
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
    </script>

    <style>
        /* Modal styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.4);
        }

        .modal-content {
            background-color: #fefefe;
            margin: 5% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
            max-width: 1000px;
            border-radius: 8px;
            max-height: 80vh;
            overflow-y: auto;
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }

        .close:hover,
        .close:focus {
            color: black;
            text-decoration: none;
        }

        /* Report styles */
        .report-header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 1px solid #eee;
            padding-bottom: 15px;
        }

        .report-logo {
            max-width: 120px;
            margin-bottom: 10px;
        }

        .report-date {
            color: #666;
            font-size: 14px;
        }

        .report-summary {
            display: flex;
            justify-content: space-between;
            margin: 20px 0;
            flex-wrap: wrap;
        }

        .summary-card {
            background-color: #f5f5f5;
            border-radius: 8px;
            padding: 15px;
            width: 22%;
            min-width: 200px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            margin-bottom: 15px;
        }

        .summary-card h3 {
            margin-top: 0;
            color: #555;
            font-size: 16px;
        }

        .summary-card .number {
            font-size: 24px;
            font-weight: bold;
            margin: 10px 0 0;
            color: #333;
        }

        .report-charts {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            margin: 30px 0;
        }

        .chart-container {
            width: 48%;
            min-width: 300px;
            margin-bottom: 20px;
            background-color: #fff;
            border-radius: 8px;
            padding: 15px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .chart-container h3 {
            margin-top: 0;
            color: #555;
            font-size: 16px;
            margin-bottom: 15px;
        }

        .report-conclusion {
            background-color: #f9f9f9;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
            border-left: 4px solid #4CAF50;
        }

        .report-conclusion h3 {
            margin-top: 0;
            color: #333;
        }

        .report-conclusion ul {
            margin: 10px 0 0;
            padding-left: 20px;
        }

        .report-conclusion li {
            margin-bottom: 8px;
        }

        .report-actions {
            display: flex;
            justify-content: flex-end;
            margin-top: 20px;
        }

        .btn-action {
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 10px 15px;
            margin-left: 10px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 500;
        }

        .btn-action:hover {
            background-color: #45a049;
        }

        .loading {
            text-align: center;
            padding: 40px;
            font-size: 18px;
            color: #666;
        }

        .error {
            background-color: #ffebee;
            border-left: 4px solid #f44336;
            padding: 20px;
            margin: 20px 0;
            border-radius: 4px;
        }

        .error h3 {
            margin-top: 0;
            color: #d32f2f;
        }

        /* Month selection modal */
        .month-selector {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-top: 20px;
        }

        .month-selector input {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
        }

        @media print {
            .report-actions,
            .close {
                display: none;
            }
        }

        @media (max-width: 768px) {
            .summary-card {
                width: 45%;
            }

            .chart-container {
                width: 100%;
            }

            .report-actions {
                flex-direction: column;
                gap: 10px;
            }

            .btn-action {
                margin: 5px 0;
            }
        }
    </style>
</body>

</html>

