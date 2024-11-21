const toBeReceivedBtn = document.getElementById("toBeReceivedBtn");
const receivedBtn = document.getElementById("receivedBtn");
const viewCartBtn = document.getElementById("viewCartBtn");
const searchBar = document.getElementById("searchBar");
const orderCards = document.querySelectorAll(".order-card");

// Filter orders by status
function filterOrders(status) {
    orderCards.forEach(card => {
        const cardStatus = card.getAttribute("data-status");
        if (status === "all" || cardStatus === status) {
            card.style.display = "flex";
        } else {
            card.style.display = "none";
        }
    });
}

// Event Listeners
toBeReceivedBtn.addEventListener("click", () => {
    filterOrders("to-be-received");
    toBeReceivedBtn.classList.add("active-tab");
    receivedBtn.classList.remove("active-tab");
});

receivedBtn.addEventListener("click", () => {
    filterOrders("received");
    receivedBtn.classList.add("active-tab");
    toBeReceivedBtn.classList.remove("active-tab");
});

searchBar.addEventListener("input", () => {
    const query = searchBar.value.toLowerCase();
    orderCards.forEach(card => {
        const itemName = card.querySelector(".order-details p:nth-child(2)").textContent.toLowerCase();
        card.style.display = itemName.includes(query) ? "flex" : "none";
    });
});

// Initial Display
filterOrders("to-be-received");
