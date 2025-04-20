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


// Improved chart conversion function
function convertChartsToImages() {
    const charts = document.querySelectorAll('#reportToPrint canvas');
    const chartImages = [];
    
    // Force charts to render completely
    window.dispatchEvent(new Event('resize'));
    
    return Promise.all(Array.from(charts).map((canvas, index) => {
        return new Promise((resolve, reject) => {
            try {
                // Ensure canvas has content
                if (canvas.width === 0 || canvas.height === 0) {
                    console.warn('Canvas has zero dimensions, might not render properly');
                }
                
                const image = new Image();
                image.src = canvas.toDataURL('image/png');
                image.style.width = '100%';
                image.style.maxHeight = '300px';
                image.setAttribute('alt', 'Chart ' + (index + 1));
                
                // Add a timeout to prevent hanging
                const timeout = setTimeout(() => {
                    reject(new Error('Canvas conversion timed out'));
                }, 3000);
                
                image.onload = () => {
                    clearTimeout(timeout);
                    chartImages.push(image);
                    resolve(image);
                };
                
                image.onerror = () => {
                    clearTimeout(timeout);
                    reject(new Error('Failed to load image from canvas'));
                };
            } catch (error) {
                reject(error);
            }
        });
    })).then(() => chartImages);
}

export function printReport() {
    // Create a new window for printing
    const printWindow = window.open('', '_blank');
    
    if (!printWindow) {
        alert("Please allow pop-ups to print the report.");
        return;
    }
    
    // Get the original report content
    const reportElement = document.getElementById('reportToPrint');
    
    // First convert all charts to images
    const charts = reportElement.querySelectorAll('canvas');
    const chartPromises = Array.from(charts).map((canvas) => {
        return new Promise((resolve) => {
            try {
                const image = new Image();
                image.src = canvas.toDataURL('image/png');
                image.style.width = '100%';
                image.style.maxHeight = '300px';
                image.onload = () => {
                    resolve({canvas, image});
                };
                image.onerror = () => {
                    console.error('Failed to load chart image');
                    resolve({canvas, image: null}); // Continue despite error
                };
            } catch (e) {
                console.error('Error converting chart to image:', e);
                resolve({canvas, image: null}); // Continue despite error
            }
        });
    });
    
    Promise.all(chartPromises).then((results) => {
        // Clone the report to avoid modifying the original
        const clonedReport = reportElement.cloneNode(true);
        
        // Replace charts with images in the clone
        results.forEach(({canvas, image}) => {
            if (image) {
                // Find the corresponding canvas in the clone
                const canvasId = canvas.id;
                const clonedCanvas = clonedReport.querySelector(`canvas#${canvasId}`);
                if (clonedCanvas && clonedCanvas.parentNode) {
                    clonedCanvas.parentNode.replaceChild(image, clonedCanvas);
                }
            }
        });
        
        // Write the print document
        printWindow.document.open();
        printWindow.document.write(`
            <!DOCTYPE html>
            <html>
            <head>
                <title>Print Report</title>
                <style>
                    @page {
                        size: A4;
                        margin: 10mm;
                    }
                    body {
                        font-family: 'Arial', sans-serif;
                        margin: 0;
                        padding: 20px;
                    }
                    .report-logo {
                        max-width: 150px;
                    }
                    .report-header {
                        text-align: center;
                        margin-bottom: 20px;
                        page-break-after: avoid;
                    }
                    .report-summary {
                        display: flex;
                        flex-wrap: wrap;
                        justify-content: space-between;
                        margin: 20px 0;
                        page-break-after: avoid;
                    }
                    .summary-card {
                        border: 1px solid #ddd;
                        padding: 15px;
                        width: 22%;
                        margin-bottom: 10px;
                    }
                    .chart-container {
                        width: 100%;
                        margin-bottom: 20px;
                        page-break-inside: avoid;
                    }
                    .report-table {
                        margin-bottom: 30px;
                        page-break-before: always;
                    }
                    table {
                        width: 100%;
                        border-collapse: collapse;
                        page-break-inside: auto;
                    }
                    tr {
                        page-break-inside: avoid;
                        page-break-after: auto;
                    }
                    th, td {
                        border: 1px solid #ddd;
                        padding: 8px;
                        text-align: left;
                    }
                    th {
                        background-color: #f2f2f2 !important;
                        -webkit-print-color-adjust: exact;
                        print-color-adjust: exact;
                    }
                    .month-section {
                        page-break-before: always;
                    }
                    .month-section:first-child {
                        page-break-before: auto;
                    }
                    img {
                        max-width: 100%;
                    }
                    @media print {
                        .no-print {
                            display: none;
                        }
                    }
                </style>
            </head>
            <body>
                ${clonedReport.outerHTML}
                <div class="no-print" style="margin-top: 20px; text-align: center;">
                    <button onclick="window.print()">Print</button>
                    <button onclick="window.close()">Close</button>
                </div>
                <script>
                    // Auto-print
                    window.onload = function() {
                        setTimeout(function() {
                            window.print();
                        }, 500);
                    };
                </script>
            </body>
            </html>
        `);
        printWindow.document.close();
    });
}

export function downloadPDF() {
    // Show loading indicator
    const button = document.getElementById('downloadPDF');
    const originalText = button.textContent;
    button.textContent = 'Preparing PDF...';
    button.disabled = true;

    // Create a clone of the report content to work with
    const originalReport = document.getElementById('reportToPrint');
    const clonedReport = originalReport.cloneNode(true);
    
    // Create a temporary container for the cloned report
    const tempContainer = document.createElement('div');
    tempContainer.style.position = 'absolute';
    tempContainer.style.left = '-9999px';
    tempContainer.appendChild(clonedReport);
    document.body.appendChild(tempContainer);

    // First convert all charts to images in the cloned report
    const charts = clonedReport.querySelectorAll('canvas');
    const chartPromises = Array.from(charts).map((canvas) => {
        return new Promise((resolve) => {
            // Get the original canvas from the document
            const originalCanvas = document.querySelector(`canvas#${canvas.id}`);
            if (!originalCanvas) {
                resolve(); // Skip if original canvas not found
                return;
            }
            
            try {
                const image = new Image();
                image.src = originalCanvas.toDataURL('image/png');
                image.style.width = '100%';
                image.style.maxHeight = '300px';
                image.onload = () => {
                    // Replace canvas with image in the cloned report
                    canvas.parentNode.replaceChild(image, canvas);
                    resolve();
                };
                image.onerror = () => {
                    console.error('Failed to load chart image');
                    resolve(); // Continue despite error
                };
            } catch (e) {
                console.error('Error converting chart to image:', e);
                resolve(); // Continue despite error
            }
        });
    });

    // Process tables for better pagination
    const tables = clonedReport.querySelectorAll('table');
    tables.forEach(table => {
        // Add page-break-inside: auto to tables
        table.style.pageBreakInside = 'auto';
        
        // Add page-break-inside: avoid to rows
        const rows = table.querySelectorAll('tr');
        rows.forEach(row => {
            row.style.pageBreakInside = 'avoid';
        });
    });

    // Add explicit page break hints
    const monthSections = clonedReport.querySelectorAll('.month-section');
    monthSections.forEach((section, index) => {
        if (index > 0) {
            section.style.pageBreakBefore = 'always';
        }
    });

    // Add page break hints to report tables
    const reportTables = clonedReport.querySelectorAll('.report-table');
    reportTables.forEach(table => {
        table.style.pageBreakBefore = 'always';
    });

    // Prevent page breaks inside chart containers
    const chartContainers = clonedReport.querySelectorAll('.chart-container');
    chartContainers.forEach(container => {
        container.style.pageBreakInside = 'avoid';
    });

    // When all charts are converted to images
    Promise.all(chartPromises).then(() => {
        // Get the report title for the filename
        const reportTitle = clonedReport.querySelector('h2')?.textContent.split('-')[0].trim().replace(/\s+/g, '_') || 'Report';
        const monthYear = clonedReport.querySelector('h2')?.textContent.split('-')[1]?.trim().replace(/\s+/g, '_') || 'Date';

        // Add custom CSS for PDF generation
        const style = document.createElement('style');
        style.textContent = `
            @page {
                margin: 10mm;
                size: A4;
            }
            body {
                font-family: 'Arial', sans-serif;
            }
            table {
                width: 100%;
                border-collapse: collapse;
                page-break-inside: auto;
            }
            tr {
                page-break-inside: avoid;
                page-break-after: auto;
            }
            td, th {
                border: 1px solid #ddd;
                padding: 8px;
                text-align: left;
            }
            th {
                background-color: #f2f2f2;
            }
            .month-section {
                page-break-before: always;
            }
            .chart-container {
                page-break-inside: avoid;
                margin-bottom: 20px;
            }
            .report-table {
                page-break-before: always;
            }
            .report-header, .report-summary {
                page-break-after: avoid;
            }
        `;
        clonedReport.appendChild(style);

        // Configure the PDF options with explicit page break settings
        const options = {
            margin: [15, 15, 15, 15],
            filename: `${reportTitle}_${monthYear}.pdf`,
            image: {
                type: 'jpeg',
                quality: 0.98
            },
            html2canvas: {
                scale: 2,
                useCORS: true,
                logging: true,
                allowTaint: true,
                letterRendering: true
            },
            jsPDF: {
                unit: 'mm',
                format: 'a4',
                orientation: 'portrait',
                compress: true
            },
            pagebreak: {
                mode: ['avoid-all', 'css', 'legacy'],
                before: '.page-break-before, .month-section:not(:first-child), .report-table',
                after: '.page-break-after, .report-header, .report-summary',
                avoid: '.no-page-break, .chart-container'
            }
        };

        // Use a more reliable approach with worker
        html2pdf().from(clonedReport).set(options).toPdf().get('pdf')
            .then(pdf => {
                // Check total pages
                const totalPages = pdf.internal.getNumberOfPages();
                console.log(`Generated PDF with ${totalPages} pages`);
                
                // Add page numbers
                for (let i = 1; i <= totalPages; i++) {
                    pdf.setPage(i);
                    pdf.setFontSize(10);
                    pdf.setTextColor(100);
                    pdf.text(`Page ${i} of ${totalPages}`, pdf.internal.pageSize.getWidth() - 30, pdf.internal.pageSize.getHeight() - 10);
                }
                
                return pdf;
            })
            .save()
            .then(() => {
                // Clean up
                document.body.removeChild(tempContainer);
                
                // Restore the button
                button.textContent = originalText;
                button.disabled = false;
            })
            .catch(error => {
                console.error('Error generating PDF:', error);
                alert('There was an error generating the PDF. Please try again.');
                
                // Clean up
                document.body.removeChild(tempContainer);
                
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
