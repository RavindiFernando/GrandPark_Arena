// Utility functions for report generation

// Function to print a report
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

// Function to download a report as PDF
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
