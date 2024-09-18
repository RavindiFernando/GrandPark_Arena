document.addEventListener("DOMContentLoaded", function() {
    // Select all buttons in the menu
    const buttons = document.querySelectorAll(".btn");

    // Add event listener to each button to handle clicks
    buttons.forEach(button => {
        button.addEventListener("click", function() {
            // Perform actions based on the button text
            switch (button.innerText) {
                case "Update Schedule":
                    handleUpdateSchedule();
                    break;
                case "View Payments":
                    handleViewPayments();
                    break;
                case "Manage Inventory":
                    handleManageInventory();
                    break;
                case "View Orders":
                    handleViewOrders();
                    break;
                default:
                    alert("Button not recognized!");
            }
        });
    });

    // Function to handle "Update Schedule" button click
    function handleUpdateSchedule() {
        alert("Redirecting to Update Schedule page...");
        // Here you could add your navigation or AJAX logic
        // Example: window.location.href = "schedule-page.html";
    }

    // Function to handle "View Payments" button click
    function handleViewPayments() {
        alert("Redirecting to View Payments page...");
        // Navigation or AJAX logic
    }

    // Function to handle "Manage Inventory" button click
    function handleManageInventory() {
        alert("Redirecting to Manage Inventory page...");
        // Navigation or AJAX logic
    }

    // Function to handle "View Orders" button click
    function handleViewOrders() {
        alert("Redirecting to View Orders page...");
        // Navigation or AJAX logic
    }
});
