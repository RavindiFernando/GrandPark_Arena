function showContent(tabId) {
    const tabs = document.querySelectorAll('.tab');
    tabs.forEach(tab => tab.classList.remove('active'));

    const contents = document.querySelectorAll('.tab-content');
    contents.forEach(content => content.classList.remove('active-content'));

    document.getElementById(`${tabId}-tab`).classList.add('active');
    document.getElementById(`${tabId}-content`).classList.add('active-content');
}

window.addEventListener("click", function (event) {
    if (event.target === confirmationModal) {
        confirmationModal.style.display = "none";
    }
});


