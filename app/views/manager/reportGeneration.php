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
    <!-- Add this script tag in the head section of reportGeneration.php -->
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.0.0"></script>

    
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
background-color: #fff;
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
background-color: #000;
color: white;
border: 1px solid #fff;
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

/* Report tables */
.report-tables {
margin: 20px 0;
}

.report-table {
background-color: #fff;
border-radius: 8px;
padding: 15px;
box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
margin-bottom: 30px;
}

.report-table h3 {
margin-top: 0;
color: #555;
font-size: 16px;
margin-bottom: 15px;
}

.report-table table {
width: 100%;
border-collapse: collapse;
}

.report-table th,
.report-table td {
border: 1px solid #ddd;
padding: 8px;
text-align: left;
}

.report-table th {
background-color: #f2f2f2;
font-weight: 600;
}

.report-table tr:nth-child(even) {
background-color: #f9f9f9;
}

.report-table tr:hover {
background-color: #f1f1f1;
}

/* Additional styles */
.chart-container.full-width {
width: 100%;
margin-bottom: 30px;
}

.trend {
font-size: 14px;
margin-top: 5px;
}

.trend.positive {
color: #4CAF50;
}

.trend.negative {
color: #F44336;
}

.percentage {
font-size: 14px;
color: #666;
margin-top: 5px;
}

.ratio {
font-size: 18px;
font-weight: 500;
margin-top: 10px;
}

.ratio .male {
color: #2196F3;
}

.ratio .female {
color: #E91E63;
}

.positive {
color: #4CAF50;
}

.negative {
color: #F44336;
}

.paid-status {
color: #4CAF50;
font-weight: 500;
}

.partial-status {
color: #FFC107;
font-weight: 500;
}

.unpaid-status {
color: #F44336;
font-weight: 500;
}

.critical-stock {
color: #F44336;
font-weight: 500;
}

.low-stock {
color: #FFC107;
font-weight: 500;
}

.sub-text {
font-size: 14px;
color: #666;
margin-top: 5px;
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

.report-table table {
min-width: 600px;
}

.report-table {
overflow-x: auto;
}
}


    #monthSelectionModal .modal-content {
        background-color: #000;
        color: #fff;
        border: 1px solid #333;
    }
    
    #monthSelectionModal .close {
        color: #fff;
    }
    
    #monthSelectionModal .close:hover,
    #monthSelectionModal .close:focus {
        color: #ccc;
    }
    
    #monthSelectionModal .tab-button {
        color: #ccc;
    }
    
    #monthSelectionModal .tab-button.active {
        color: #fff;
    }
    
    #monthSelectionModal label {
        color: #fff;
    }
    
    #monthSelectionModal input {
        background-color: #222;
        color: #fff;
        border: 1px solid #444;
    }
    
    #monthSelectionModal h3 {
        color: #fff;
    }
    
    #monthSelectionModal .date-selection-tabs {
        border-bottom: 1px solid #444;
    }
    input[type="month"]::-webkit-calendar-picker-indicator {
    filter: invert(1); /* This inverts the color, making the icon white */
    opacity: 0.7;
    cursor: pointer;
}
    
    

    

</style>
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
                <h4>GPA Academy </h4>
                <ul>
                    <li>
                        <span>Academy Monthly Fee Payment Report</span>
                        <button class="btn-generate" data-report="monthlyFees">Generate</button>
                    </li>
                    <li>
                        <span>GPA Store Management Report</span>
                        <button class="btn-generate" data-report="kitsPurchasing">Generate</button>
                    </li>
                    <li>
                        <span>New Player Registration Report</span>
                        <button class="btn-generate" data-report="newRegistration">Generate</button>
                    </li>
                </ul>
            </div>

            <!-- Session-Related Reports -->
            <div class="report-box">
                <h4>Private Session</h4>
                <ul>
                    <li>
                        <span>Private Sessions Report</span>
                        <button class="btn-generate" data-report="privateSessions">Generate</button>
                    </li>
                </ul>
            </div>

            <!-- Events Reports -->
            <div class="report-box">
                <h4>Outdoor Reservation</h4>
                <ul>
                    <li>
                        <span>Outdoor Reservsation & Income Report</span>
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

        <!-- Month Selection Modal for Reports -->
<!-- Month Selection Modal for Reports -->
<div id="monthSelectionModal" class="modal">
    <div class="modal-content" style="max-width: 500px;">
        <span class="close" id="closeMonthModal">&times;</span>
        <h3 id="monthSelectionModalTitle">Select Month</h3>
        
        <div class="date-selection-tabs">
            <button class="tab-button active" data-tab="single-month">Single Month</button>
            <button class="tab-button" data-tab="date-range">Month Range</button>
        </div>
        
        <div class="tab-content" id="single-month-tab">
            <div class="month-selector">
                <label for="monthSelector">Select Month:</label>
                <input type="month" id="monthSelector" min="2024-01" max="<?php echo date('Y-m'); ?>" value="<?php echo date('Y-m'); ?>">
            </div>
        </div>
        
        <div class="tab-content" id="date-range-tab" style="display: none;">
            <div class="month-selector">
                <div class="date-range-field">
                    <label for="startMonthSelector">Start Month:</label>
                    <input type="month" id="startMonthSelector" min="2024-01" max="<?php echo date('Y-m'); ?>" value="<?php echo date('Y-m', strtotime('-3 months')); ?>">
                </div>
                <div class="date-range-field">
                    <label for="endMonthSelector">End Month:</label>
                    <input type="month" id="endMonthSelector" min="2024-01" max="<?php echo date('Y-m'); ?>" value="<?php echo date('Y-m'); ?>">
                </div>
            </div>
        </div>
        
        <div class="modal-actions">
            <button id="generateMonthlyReport" class="btn-action" data-report-type="monthlyFees">Generate Report</button>
        </div>
    </div>
</div>
    </div>

</body>
<script type="module" src="/GPA-FrontEnd/public/js/manager/reportgeneration.js"></script>
</html>


