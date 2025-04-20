// Export the shared elements and functions
export const reportModal = document.getElementById('reportModal');
export const monthSelectionModal = document.getElementById('monthSelectionModal');
export const reportContent = document.getElementById('reportContent');
export const closeBtn = document.getElementsByClassName('close')[0];
export const closeMonthBtn = document.getElementById('closeMonthModal');
export const monthSelector = document.getElementById('monthSelector');
export const generateMonthlyReportBtn = document.getElementById('generateMonthlyReport');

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

// Import all report generation functions
import { generateMonthlyFeesReport } from './reports/monthlyFeesReport.js';
import { generateKitsEquipmentReport } from './reports/kitsEquipmentReport.js';
import { generateNewPlayerRegistrationReport } from './reports/newPlayerRegistrationReport.js';
import { generatePrivateSessionsReport } from './reports/privateSessionsReport.js';
import { generateGeneralPlayerRegistrationReport } from './reports/generalPlayerRegistrationReport.js';
import { generateEventBookingReport } from './reports/eventBookingReport.js';

// Tab switching for date selection
document.querySelectorAll('.tab-button').forEach(button => {
    button.addEventListener('click', () => {
        // Remove active class from all tabs
        document.querySelectorAll('.tab-button').forEach(btn => {
            btn.classList.remove('active');
        });
        
        // Hide all tab contents
        document.querySelectorAll('.tab-content').forEach(content => {
            content.style.display = 'none';
        });
        
        // Add active class to clicked tab
        button.classList.add('active');
        
        // Show the corresponding tab content
        const tabId = button.getAttribute('data-tab');
        document.getElementById(tabId + '-tab').style.display = 'block';
    });
});

// Update the monthly report generation handler
generateMonthlyReportBtn.addEventListener('click', () => {
    const reportType = generateMonthlyReportBtn.getAttribute('data-report-type') || 'monthlyFees';
    const activeTab = document.querySelector('.tab-button.active').getAttribute('data-tab');
    
    let dateData;
    
    if (activeTab === 'single-month') {
        dateData = {
            type: 'single',
            month: monthSelector.value // Format: YYYY-MM
        };
    } else {
        dateData = {
            type: 'range',
            startMonth: document.getElementById('startMonthSelector').value, // Format: YYYY-MM
            endMonth: document.getElementById('endMonthSelector').value // Format: YYYY-MM
        };
    }
    
    monthSelectionModal.style.display = "none";

    if (reportType === 'monthlyFees') {
        generateMonthlyFeesReport(dateData);
    } else if (reportType === 'kitsPurchasing') {
        generateKitsEquipmentReport(dateData.type === 'single' ? dateData.month : dateData);
    } else if (reportType === 'newRegistration') {
        generateNewPlayerRegistrationReport(dateData.type === 'single' ? dateData.month : dateData);
    } else if (reportType === 'privateSessions') {
        generatePrivateSessionsReport(dateData.type === 'single' ? dateData.month : dateData);
    } else if (reportType === 'generalPlayerRegistration') {
        generateGeneralPlayerRegistrationReport(dateData.type === 'single' ? dateData.month : dateData);
    } else if (reportType === 'eventBooking') {
        generateEventBookingReport(dateData.type === 'single' ? dateData.month : dateData);
    }
});



// Export utility functions for reports
export function printReport() {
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

export function downloadPDF() {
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
