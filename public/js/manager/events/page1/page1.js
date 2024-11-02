function showContent(tabId) {
    const tabs = document.querySelectorAll('.tab');
    tabs.forEach(tab => tab.classList.remove('active'));

    const contents = document.querySelectorAll('.tab-content');
    contents.forEach(content => content.classList.remove('active-content'));

    document.getElementById(`${tabId}-tab`).classList.add('active');
    document.getElementById(`${tabId}-content`).classList.add('active-content');
}

document.addEventListener("DOMContentLoaded", function() {
    // Get all accept buttons and attach event listeners
    const acceptButtons = document.querySelectorAll(".accept-button");
    acceptButtons.forEach(button => {
        button.addEventListener("click", function(event) {
            event.preventDefault();
            // Show the confirmation modal for accepting
            document.getElementById('confirmationModal').style.display = 'flex';
        });
    });

    // Handle Yes and No buttons in the accept confirmation modal
    document.getElementById('confirmYes').addEventListener('click', function() {
        window.location.href = "../../../../../app/views/manager/events/page3/page3.php";
        document.getElementById('confirmationModal').style.display = 'none';
    });
    document.getElementById('confirmNo').addEventListener('click', function() {
        document.getElementById('confirmationModal').style.display = 'none';
    });

    // Get all decline buttons and attach event listeners
    const declineButtons = document.querySelectorAll(".decline-button");
    declineButtons.forEach(button => {
        button.addEventListener("click", function(event) {
            event.preventDefault();
            // Show the confirmation modal for declining
            document.getElementById('confirmationModal2').style.display = 'flex';
        });
    });

    // Handle Yes and No buttons in the decline confirmation modal
    document.getElementById('confirmYes2').addEventListener('click', function() {
        window.location.href = "../../../../../app/views/manager/events/page1/page1.php";
        document.getElementById('confirmationModal2').style.display = 'none';
    });
    document.getElementById('confirmNo2').addEventListener('click', function() {
        document.getElementById('confirmationModal2').style.display = 'none';
    });
});
